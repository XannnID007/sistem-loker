<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Application;
use App\Services\RecommendationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class JobController extends Controller
{
    protected $recommendationService;

    public function __construct(RecommendationService $recommendationService)
    {
        $this->recommendationService = $recommendationService;
    }

    /**
     * Display a listing of jobs
     */
    public function index(Request $request)
    {
        $query = Job::active()->with('mitra');

        // Apply filters
        if ($request->filled('type')) {
            $query->byType($request->type);
        }

        if ($request->filled('location')) {
            $query->byLocation($request->location);
        }

        if ($request->filled('experience_level')) {
            $query->where('experience_level', $request->experience_level);
        }

        $jobs = $query->latest()->paginate(12);

        return view('jobs.index', compact('jobs'));
    }

    /**
     * Show the form for creating a new job
     */
    public function create()
    {
        if (!auth()->user()->isMitra()) {
            return redirect()->route('pelamar.dashboard')->with('error', 'Hanya mitra yang dapat membuat lowongan.');
        }

        return view('jobs.create');
    }

    /**
     * Store a newly created job
     */
    public function store(Request $request)
    {
        if (!auth()->user()->isMitra()) {
            return redirect()->route('pelamar.dashboard')->with('error', 'Hanya mitra yang dapat membuat lowongan.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'responsibilities' => 'required|string',
            'type' => 'required|in:fulltime,parttime',
            'location' => 'required|string|max:255',
            'salary_min' => 'nullable|string',
            'salary_max' => 'nullable|string',
            'salary_type' => 'required|in:hourly,daily,weekly,monthly,yearly',
            'benefits' => 'nullable|array',
            'skills_required' => 'nullable|array',
            'disability_friendly_features' => 'nullable|array',
            'experience_level' => 'required|in:entry,junior,mid,senior,expert',
            'education_level' => 'nullable|in:sd,smp,sma,d3,s1,s2,s3',
            'vacancy_count' => 'required|integer|min:1',
            'deadline' => 'nullable|date',
        ]);

        $job = Job::create([
            'mitra_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'requirements' => $request->requirements,
            'responsibilities' => $request->responsibilities,
            'type' => $request->type,
            'location' => $request->location,
            'salary_min' => $request->salary_min,
            'salary_max' => $request->salary_max,
            'salary_type' => $request->salary_type,
            'benefits' => $request->benefits,
            'skills_required' => $request->skills_required,
            'disability_friendly_features' => $request->disability_friendly_features,
            'experience_level' => $request->experience_level,
            'education_level' => $request->education_level,
            'vacancy_count' => $request->vacancy_count,
            'deadline' => $request->deadline,
        ]);

        return redirect()->route('jobs.show', $job)->with('success', 'Lowongan berhasil dibuat!');
    }

    /**
     * Display the specified job
     */
    public function show(Job $job)
    {
        $job->load('mitra');
        
        // Check and update job status if needed
        $job->checkAndUpdateStatus();
        
        // Check if user has applied
        $hasApplied = false;
        if (Auth::check() && Auth::user()->isPelamar()) {
            $hasApplied = $job->applications()->where('pelamar_id', Auth::id())->exists();
        }

        // Get similar jobs
        $similarJobs = Job::active()
            ->where('id', '!=', $job->id)
            ->where('type', $job->type)
            ->orWhere('location', $job->location)
            ->limit(4)
            ->get();

        return view('public.jobs.show', compact('job', 'hasApplied', 'similarJobs'));
    }

    /**
     * Show the form for editing the specified job
     */
    public function edit(Job $job)
    {
        if (Auth::id() !== $job->mitra_id) {
            return redirect()->route('mitra.dashboard')->with('error', 'Anda tidak memiliki akses untuk mengedit lowongan ini.');
        }

        return view('jobs.edit', compact('job'));
    }

    /**
     * Update the specified job
     */
    public function update(Request $request, Job $job)
    {
        if (Auth::id() !== $job->mitra_id) {
            return redirect()->route('mitra.dashboard')->with('error', 'Anda tidak memiliki akses untuk mengedit lowongan ini.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'responsibilities' => 'required|string',
            'type' => 'required|in:fulltime,parttime',
            'location' => 'required|string|max:255',
            'salary_min' => 'nullable|string',
            'salary_max' => 'nullable|string',
            'salary_type' => 'required|in:hourly,daily,weekly,monthly,yearly',
            'benefits' => 'nullable|array',
            'skills_required' => 'nullable|array',
            'disability_friendly_features' => 'nullable|array',
            'experience_level' => 'required|in:entry,junior,mid,senior,expert',
            'education_level' => 'nullable|in:sd,smp,sma,d3,s1,s2,s3',
            'vacancy_count' => 'required|integer|min:1',
            'deadline' => 'nullable|date',
        ]);

        $job->update($request->all());

        return redirect()->route('jobs.show', $job)->with('success', 'Lowongan berhasil diperbarui!');
    }

    /**
     * Remove the specified job
     */
    public function destroy(Job $job)
    {
        if (Auth::id() !== $job->mitra_id) {
            return redirect()->route('mitra.dashboard')->with('error', 'Anda tidak memiliki akses untuk menghapus lowongan ini.');
        }

        $job->delete();

        return redirect()->route('mitra.dashboard')->with('success', 'Lowongan berhasil dihapus!');
    }

    /**
     * Show the application form for a job
     */
    public function showApplyForm(Job $job)
    {
        // Allow access for all users (both authenticated and non-authenticated)
        // This makes the form accessible for viewing purposes
        return view('jobs.apply', compact('job'));
    }

    /**
     * Apply for a job
     */
    public function apply(Request $request, Job $job)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login.pelamar')->with('error', 'Silakan login terlebih dahulu untuk melamar pekerjaan.');
        }

        // Check if user is pelamar
        if (!Auth::user()->isPelamar()) {
            return redirect()->back()->with('error', 'Hanya pelamar yang dapat melamar pekerjaan.');
        }

        // Check if already applied
        if ($job->applications()->where('pelamar_id', Auth::id())->exists()) {
            return redirect()->back()->with('error', 'Anda sudah melamar untuk lowongan ini.');
        }

        // Check if job can accept more applications
        if (!$job->canAcceptApplications()) {
            return redirect()->back()->with('error', 'Lowongan ini sudah tidak menerima lamaran baru karena telah mencapai batas maksimal pelamar.');
        }

        $request->validate([
            'cover_letter' => 'required|string|min:100',
            'resume_file' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'additional_info' => 'nullable|string',
            'accessibility_needs' => 'nullable|string',
        ]);

        $user = Auth::user();
        
        $data = [
            'job_id' => $job->id,
            'pelamar_id' => $user->id,
            'cover_letter' => $request->cover_letter,
            'additional_info' => $request->additional_info,
            'disability_type' => $user->disability_type, // Use from user profile
            'accessibility_needs' => $request->accessibility_needs,
        ];

        // Handle file upload
        if ($request->hasFile('resume_file')) {
            $path = $request->file('resume_file')->store('resumes', 'public');
            $data['resume_file'] = $path;
        }

        Application::create($data);

        // Check and update job status after new application
        $job->checkAndUpdateStatus();

        return redirect()->route('jobs.show', $job->id)->with('success', 'Lamaran berhasil dikirim! Terima kasih telah melamar.');
    }

    /**
     * Get personalized job recommendations
     */
    public function recommendations(Request $request)
    {
        if (!Auth::user()->isPelamar()) {
            return redirect()->route('pelamar.dashboard')->with('error', 'Hanya pelamar yang dapat melihat rekomendasi.');
        }

        $filters = $request->only(['type', 'location', 'experience_level']);
        
        $recommendations = $this->recommendationService->getPersonalizedSuggestions(
            Auth::user(), 
            $filters
        );

        return view('jobs.recommendations', compact('recommendations'));
    }
} 