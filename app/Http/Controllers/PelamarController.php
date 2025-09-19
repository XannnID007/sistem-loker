<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\Application;
use App\Models\Recommendation;
use App\Services\RecommendationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use App\Models\User;

class PelamarController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:pelamar');
    }

    public function dashboard()
    {
        $user = Auth::user();
        
        $stats = [
            'total_applications' => Application::where('pelamar_id', $user->id)->count(),
            'pending_applications' => Application::where('pelamar_id', $user->id)->where('status', 'pending')->count(),
            'accepted_applications' => Application::where('pelamar_id', $user->id)->where('status', 'accepted')->count(),
            'scheduled_interviews' => Application::where('pelamar_id', $user->id)
                ->whereNotNull('interview_status')
                ->where('interview_status', '!=', 'cancelled')
                ->where('interview_status', '!=', 'completed')
                ->count(),
        ];

        $recent_applications = Application::where('pelamar_id', $user->id)
            ->with('job')
            ->latest()
            ->take(5)
            ->get();

        // Force regenerate recommendations (no cache) to ensure accurate scores
        $activeJobs = Job::with('mitra')->where('status', 'active')->get();
        $recommendations = [];
        
        // Debug: Log the recommendation process
        \Log::info("Generating fresh recommendations for user: {$user->id}");
        \Log::info("Active jobs count: " . $activeJobs->count());
        
        foreach ($activeJobs as $job) {
            $similarityScore = $job->calculateSimilarityScore($user);
            $matchingReasons = $job->getMatchingReasons($user);
            $similarityBreakdown = $job->getSimilarityBreakdown($user);
            
            // Calculate total score from breakdown (not from similarity_score)
            $totalScore = 0;
            if (isset($similarityBreakdown['total_score'])) {
                $totalScore = $similarityBreakdown['total_score'];
            } else {
                // Fallback: calculate from individual breakdown scores
                $breakdownScores = array_values(array_filter($similarityBreakdown, function($key) {
                    return in_array($key, ['skills', 'tfidf', 'education', 'experience', 'location']);
                }, ARRAY_FILTER_USE_KEY));
                
                if (!empty($breakdownScores)) {
                    $totalScore = array_sum($breakdownScores) / count($breakdownScores);
                }
            }
            
            // Debug: Log each job score
            \Log::info("Job: {$job->title}");
            \Log::info("  - Similarity Score: " . number_format($similarityScore * 100, 2) . "%");
            \Log::info("  - Total Score: " . number_format($totalScore * 100, 2) . "%");
            \Log::info("  - Breakdown: " . json_encode($similarityBreakdown));
            
            $recommendations[] = [
                'job' => $job,
                'similarity_score' => $totalScore, // Use calculated total score
                'matching_reasons' => $matchingReasons,
                'similarity_breakdown' => $similarityBreakdown,
            ];
        }
        
        // Sort by total score (highest first)
        usort($recommendations, function ($a, $b) {
            return $b['similarity_score'] <=> $a['similarity_score'];
        });
        
        // Take top 8 recommendations
        $recommendations = array_slice($recommendations, 0, 8);

        // Update stats with recommendation count
        $stats['new_recommendations'] = count($recommendations);

        // Get scheduled interviews
        $scheduled_interviews = Application::where('pelamar_id', $user->id)
            ->whereNotNull('interview_status')
            ->where('interview_status', '!=', 'cancelled')
            ->where('interview_status', '!=', 'completed')
            ->with(['job.mitra'])
            ->orderBy('interview_date', 'asc')
            ->get();

        // Debug: Log final recommendations data
        \Log::info("=== FINAL RECOMMENDATIONS DATA ===");
        foreach ($recommendations as $index => $rec) {
            \Log::info("Recommendation {$index}:");
            \Log::info("  - Job: " . $rec['job']->title);
            \Log::info("  - Score: " . $rec['similarity_score']);
            \Log::info("  - Score %: " . number_format($rec['similarity_score'] * 100, 2) . "%");
            \Log::info("  - Breakdown: " . json_encode($rec['similarity_breakdown']));
            
            // Additional debug: Check if data is corrupted
            \Log::info("  - Raw Score Type: " . gettype($rec['similarity_score']));
            \Log::info("  - Raw Score Value: " . var_export($rec['similarity_score'], true));
        }
        
        // Debug: Log the exact data being sent to view
        \Log::info("=== DATA BEING SENT TO VIEW ===");
        \Log::info("Total recommendations: " . count($recommendations));
        \Log::info("First 3 scores: " . json_encode(array_slice(array_column($recommendations, 'similarity_score'), 0, 3)));

        return view('pelamar.dashboard', compact('stats', 'recent_applications', 'recommendations', 'scheduled_interviews'));
    }

    public function jobs()
    {
        $jobs = Job::where('status', 'active')
            ->with('mitra')
            ->latest()
            ->paginate(15);

        return view('pelamar.jobs.index', compact('jobs'));
    }

    public function showJob(Job $job)
    {
        $user = Auth::user();
        $hasApplied = Application::where('job_id', $job->id)
            ->where('pelamar_id', $user->id)
            ->exists();

        $recommendation = Recommendation::where('job_id', $job->id)
            ->where('user_id', $user->id)
            ->first();

        return view('jobs.show', compact('job', 'hasApplied', 'recommendation'));
    }

    public function applyJob(Request $request, Job $job)
    {
        $user = Auth::user();

        // Check if already applied
        if (Application::where('job_id', $job->id)->where('pelamar_id', $user->id)->exists()) {
            return redirect()->back()->with('error', 'Anda sudah melamar untuk posisi ini!');
        }

        $request->validate([
            'cover_letter' => 'required|string|min:100',
            'resume' => 'required|file|mimes:pdf,doc,docx|max:2048',
            'additional_info' => 'nullable|string',
        ]);

        $resumePath = $request->file('resume')->store('resumes', 'public');

        Application::create([
            'job_id' => $job->id,
            'pelamar_id' => $user->id,
            'cover_letter' => $request->cover_letter,
            'resume_path' => $resumePath,
            'additional_info' => $request->additional_info,
            'status' => 'pending',
        ]);

        // Mark recommendation as applied if exists
        if ($recommendation = Recommendation::where('job_id', $job->id)->where('user_id', $user->id)->first()) {
            $recommendation->update(['applied' => true]);
        }

        return redirect()->route('pelamar.applications.index')->with('success', 'Lamaran berhasil dikirim!');
    }

    public function applications(Request $request)
    {
        $user = Auth::user();
        $query = Application::where('pelamar_id', $user->id)->with('job');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('date_range')) {
            switch ($request->date_range) {
                case 'today':
                    $query->whereDate('created_at', today());
                    break;
                case 'week':
                    $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                    break;
                case 'month':
                    $query->whereMonth('created_at', now()->month);
                    break;
                case 'quarter':
                    $query->whereBetween('created_at', [now()->subMonths(3), now()]);
                    break;
            }
        }

        $applications = $query->latest()->paginate(15);

        // Calculate statistics
        $stats = [
            'total' => Application::where('pelamar_id', $user->id)->count(),
            'pending' => Application::where('pelamar_id', $user->id)->where('status', 'pending')->count(),
            'accepted' => Application::where('pelamar_id', $user->id)->where('status', 'accepted')->count(),
            'rejected' => Application::where('pelamar_id', $user->id)->where('status', 'rejected')->count(),
        ];

        return view('pelamar.applications.index', compact('applications', 'stats'));
    }

    public function showApplication(Application $application)
    {
        if ($application->pelamar_id !== Auth::id()) {
            abort(403);
        }

        return view('pelamar.applications.show', compact('application'));
    }

    public function recommendations()
    {
        $user = Auth::user();
        
        // Get all jobs for recommendation calculation
        $jobs = Job::with('mitra')->get();
        $recommendations = [];
        
        // Calculate recommendations using Content-Based Filtering algorithm
        foreach ($jobs as $job) {
            $similarityScore = $job->calculateSimilarityScore($user);
            $similarityBreakdown = $job->getSimilarityBreakdown($user);
            $matchingReasons = $job->getMatchingReasons($user);
            
            if ($similarityScore > 0.3) { // Only show jobs with >30% similarity
                $recommendations[] = [
                    'job' => $job,
                    'similarity_score' => $similarityScore,
                    'similarity_breakdown' => $similarityBreakdown,
                    'matching_reasons' => $matchingReasons
                ];
            }
        }
        
        // Sort by similarity score descending
        usort($recommendations, function($a, $b) {
            return $b['similarity_score'] <=> $a['similarity_score'];
        });
        
        // Take top 10 recommendations
        $recommendations = array_slice($recommendations, 0, 10);
        
        $stats = [
            'total_recommendations' => count($recommendations),
            'unviewed_recommendations' => 0, // Not applicable for real-time calculation
            'applied_recommendations' => 0, // Not applicable for real-time calculation
            'avg_similarity' => count($recommendations) > 0 ? array_sum(array_column($recommendations, 'similarity_score')) / count($recommendations) : 0,
        ];

        return view('pelamar.recommendations.index', compact('recommendations', 'stats'));
    }

    public function markRecommendationViewed(Recommendation $recommendation)
    {
        if ($recommendation->user_id !== Auth::id()) {
            abort(403);
        }

        $recommendation->update(['is_viewed' => true]);

        return response()->json(['success' => true]);
    }

    public function refreshRecommendations()
    {
        $user = Auth::user();
        $recommendationService = new RecommendationService();
        
        $recommendationService->generateRecommendations($user);

        return redirect()->back()->with('success', 'Rekomendasi berhasil diperbarui!');
    }

    public function forceRegenerate()
    {
        $user = Auth::user();
        $recommendationService = new RecommendationService();
        
        // Clear existing recommendations
        Recommendation::where('user_id', $user->id)->delete();
        
        // Generate new recommendations
        $recommendationService->generateRecommendations($user);

        return redirect()->back()->with('success', 'Rekomendasi berhasil di-regenerate ulang!');
    }

    public function profile()
    {
        $user = Auth::user();
        return view('pelamar.profile', compact('user'));
    }

    /**
     * Update user profile and refresh recommendations
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'disability_type' => 'nullable|string|max:100',
            'disability_description' => 'nullable|string|max:500',
            'skills' => 'nullable|array',
            'skills.*' => 'string|max:100',
            'experience' => 'nullable|string|max:500',
            'education' => 'nullable|string|max:100',
            'certificates' => 'nullable|array',
            'certificates.*' => 'string|max:200',
            'preferences' => 'nullable|array',
            'preferences.*' => 'string|max:100',
        ]);

        try {
            DB::beginTransaction();
            
            // Update user profile
            $user->update([
                'name' => $request->name,
                'phone' => $request->phone,
                'address' => $request->address,
                'disability_type' => $request->disability_type,
                'disability_description' => $request->disability_description,
                'skills' => $request->skills,
                'experience' => $request->experience,
                'education' => $request->education,
                'certificates' => $request->certificates,
                'preferences' => $request->preferences,
            ]);

            // Clear old recommendations and cache
            $this->clearUserRecommendations($user);
            
            // Generate new recommendations based on updated profile
            $this->generateNewRecommendations($user);
            
            DB::commit();
            
            return redirect()->route('pelamar.profile')->with('success', 'Profil berhasil diperbarui dan rekomendasi telah di-refresh!');
            
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error updating profile: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memperbarui profil.');
        }
    }

    /**
     * Clear user recommendations and cache
     */
    private function clearUserRecommendations(User $user): void
    {
        try {
            // Clear old recommendations from database
            $user->recommendations()->delete();
            
            // Clear all related caches
            $this->clearUserCache($user);
            
            Log::info("Cleared recommendations and cache for user {$user->id}");
            
        } catch (\Exception $e) {
            Log::error("Error clearing recommendations for user {$user->id}: " . $e->getMessage());
        }
    }

    /**
     * Generate new recommendations for user
     */
    private function generateNewRecommendations(User $user): void
    {
        try {
            $recommendationService = app(\App\Services\RecommendationService::class);
            
            // Generate new recommendations
            $recommendations = $recommendationService->generateRecommendations($user, 10);
            
            Log::info("Generated {$recommendations} new recommendations for user {$user->id}");
            
        } catch (\Exception $e) {
            Log::error("Error generating recommendations for user {$user->id}: " . $e->getMessage());
        }
    }

    /**
     * Clear user cache
     */
    private function clearUserCache(User $user): void
    {
        try {
            // Clear recommendation caches
            Cache::forget("user_recommendations_{$user->id}_10");
            Cache::forget("user_existing_recommendations_{$user->id}_10");
            Cache::forget("personalized_suggestions_{$user->id}_" . md5(serialize([])));
            
            // Clear TF-IDF related caches
            Cache::forget("tfidf_similarity_{$user->id}");
            Cache::forget("semantic_similarity_{$user->id}");
            
            // Clear global caches that might contain user data
            Cache::forget('all_user_terms');
            Cache::forget('idf_calculation_user');
            
            Log::info("Cleared cache for user {$user->id}");
            
        } catch (\Exception $e) {
            Log::error("Error clearing cache for user {$user->id}: " . $e->getMessage());
        }
    }


    

    public function savedJobs()
    {
        $user = Auth::user();
        $savedJobs = $user->savedJobs()->with('mitra')->paginate(15);

        return view('pelamar.saved-jobs.index', compact('savedJobs'));
    }

    public function saveJob(Job $job)
    {
        $user = Auth::user();
        
        if (!$user->savedJobs()->where('job_id', $job->id)->exists()) {
            $user->savedJobs()->attach($job->id);
            return redirect()->back()->with('success', 'Lowongan berhasil disimpan!');
        }

        return redirect()->back()->with('info', 'Lowongan sudah tersimpan!');
    }

    public function unsaveJob(Job $job)
    {
        $user = Auth::user();
        $user->savedJobs()->detach($job->id);

        return redirect()->back()->with('success', 'Lowongan berhasil dihapus dari simpanan!');
    }
} 

