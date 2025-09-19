<?php

namespace App\Services;

use App\Models\Job;
use App\Models\User;
use App\Models\Recommendation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class RecommendationService
{
    private const CACHE_TTL = 3600; // 1 hour
    private const SIMILARITY_THRESHOLD = 0.3;
    private const HIGH_SIMILARITY_THRESHOLD = 0.7;

    /**
     * Generate recommendations for a user with enhanced caching and optimization
     */
    public function generateRecommendations(User $user, int $limit = 10): array
    {
        $cacheKey = "user_recommendations_{$user->id}_{$limit}";
        
        // Try to get from cache first
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        // Get active jobs with eager loading
        $activeJobs = Job::active()
            ->with(['mitra', 'applications'])
            ->whereDoesntHave('applications', function($query) use ($user) {
                $query->where('pelamar_id', $user->id);
            })
            ->get();
        
        $recommendations = [];
        $batchSize = 100; // Process in batches for better performance
        
        foreach ($activeJobs->chunk($batchSize) as $jobChunk) {
            foreach ($jobChunk as $job) {
            // Skip if user already has a recommendation for this job
            if ($user->recommendations()->where('job_id', $job->id)->exists()) {
                continue;
            }
            
                // Calculate similarity score with caching
                $similarityScore = $this->getCachedSimilarityScore($user, $job);
            
                // Only include jobs with similarity score >= threshold
                if ($similarityScore >= self::SIMILARITY_THRESHOLD) {
                $matchingReasons = $job->getMatchingReasons($user);
                
                $recommendations[] = [
                    'job' => $job,
                    'similarity_score' => $similarityScore,
                    'matching_reasons' => $matchingReasons,
                        'priority_score' => $this->calculatePriorityScore($job, $similarityScore),
                ];
                }
            }
        }
        
        // Sort by priority score (highest first)
        usort($recommendations, function ($a, $b) {
            return $b['priority_score'] <=> $a['priority_score'];
        });
        
        // Limit results
        $recommendations = array_slice($recommendations, 0, $limit);
        
        // Save recommendations to database in batch
        $this->saveRecommendationsBatch($user, $recommendations);
        
        // Cache the results
        Cache::put($cacheKey, $recommendations, self::CACHE_TTL);
        
        return $recommendations;
    }

    /**
     * Get cached similarity score for better performance
     */
    private function getCachedSimilarityScore(User $user, Job $job): float
    {
        $cacheKey = "similarity_score_{$user->id}_{$job->id}";
        
        // Clear old cache to force recalculation with new algorithm
        Cache::forget($cacheKey);
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function() use ($user, $job) {
            return $job->calculateSimilarityScore($user);
        });
    }

    /**
     * Calculate priority score based on multiple factors
     */
    private function calculatePriorityScore(Job $job, float $similarityScore): float
    {
        $priorityScore = $similarityScore;
        
        // Bonus for urgent jobs (deadline approaching)
        if ($job->deadline) {
            $daysLeft = now()->diffInDays($job->deadline, false);
            if ($daysLeft <= 3 && $daysLeft > 0) {
                $priorityScore += 0.2; // High urgency
            } elseif ($daysLeft <= 7 && $daysLeft > 0) {
                $priorityScore += 0.1; // Medium urgency
            }
        }
        
        // Bonus for jobs with few remaining slots
        if ($job->canAcceptApplications()) {
            $remainingSlots = $job->remaining_slots;
            if ($remainingSlots <= 2) {
                $priorityScore += 0.15; // Very few slots
            } elseif ($remainingSlots <= 5) {
                $priorityScore += 0.1; // Few slots
            }
        }
        
        // Bonus for high similarity scores
        if ($similarityScore >= self::HIGH_SIMILARITY_THRESHOLD) {
            $priorityScore += 0.1;
        }
        
        return min(1.0, $priorityScore);
    }

    /**
     * Save recommendations in batch for better performance
     */
    private function saveRecommendationsBatch(User $user, array $recommendations): void
    {
        $batchData = [];
        
        foreach ($recommendations as $rec) {
            $batchData[] = [
                'user_id' => $user->id,
                'job_id' => $rec['job']->id,
                'similarity_score' => $rec['similarity_score'],
                'matching_reasons' => json_encode($rec['matching_reasons']),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        if (!empty($batchData)) {
            Recommendation::insert($batchData);
        }
    }
    
    /**
     * Get existing recommendations for a user with enhanced caching
     */
    public function getUserRecommendations(User $user, int $limit = 10): array
    {
        $cacheKey = "user_existing_recommendations_{$user->id}_{$limit}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function() use ($user, $limit) {
        return $user->recommendations()
                ->with(['job.mitra', 'job.applications'])
            ->orderBy('similarity_score', 'desc')
            ->limit($limit)
            ->get()
            ->toArray();
        });
    }
    
    /**
     * Update recommendations for all users with progress tracking
     */
    public function updateAllRecommendations(): void
    {
        $pelamars = User::where('role', 'pelamar')->get();
        $totalUsers = $pelamars->count();
        $processedUsers = 0;
        
        Log::info("Starting recommendation update for {$totalUsers} users");
        
        foreach ($pelamars as $pelamar) {
            try {
            // Clear old recommendations
            $pelamar->recommendations()->delete();
                
                // Clear user cache
                Cache::forget("user_recommendations_{$pelamar->id}_10");
                Cache::forget("user_existing_recommendations_{$pelamar->id}_10");
            
            // Generate new recommendations
            $this->generateRecommendations($pelamar);
                
                $processedUsers++;
                
                // Log progress every 10 users
                if ($processedUsers % 10 === 0) {
                    Log::info("Processed {$processedUsers}/{$totalUsers} users");
                }
                
            } catch (\Exception $e) {
                Log::error("Error updating recommendations for user {$pelamar->id}: " . $e->getMessage());
                continue;
            }
        }
        
        Log::info("Completed recommendation update for {$processedUsers}/{$totalUsers} users");
        
        // Clear global cache
        Cache::tags(['recommendations'])->flush();
    }
    
    /**
     * Get job statistics for recommendations with caching
     */
    public function getRecommendationStats(): array
    {
        $cacheKey = 'recommendation_stats';
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function() {
        $stats = [
            'total_recommendations' => Recommendation::count(),
            'viewed_recommendations' => Recommendation::where('is_viewed', true)->count(),
            'applied_recommendations' => Recommendation::where('is_applied', true)->count(),
                'average_similarity_score' => round(Recommendation::avg('similarity_score'), 4),
                'high_similarity_recommendations' => Recommendation::where('similarity_score', '>=', self::HIGH_SIMILARITY_THRESHOLD)->count(),
            'top_recommended_jobs' => $this->getTopRecommendedJobs(),
                'recommendation_effectiveness' => $this->calculateRecommendationEffectiveness(),
        ];
        
        return $stats;
        });
    }
    
    /**
     * Calculate recommendation effectiveness metrics
     */
    private function calculateRecommendationEffectiveness(): array
    {
        $totalRecommendations = Recommendation::count();
        $viewedRecommendations = Recommendation::where('is_viewed', true)->count();
        $appliedRecommendations = Recommendation::where('is_applied', true)->count();
        
        if ($totalRecommendations === 0) {
            return [
                'view_rate' => 0,
                'application_rate' => 0,
                'conversion_rate' => 0,
            ];
        }
        
        return [
            'view_rate' => round(($viewedRecommendations / $totalRecommendations) * 100, 2),
            'application_rate' => round(($appliedRecommendations / $totalRecommendations) * 100, 2),
            'conversion_rate' => $viewedRecommendations > 0 ? round(($appliedRecommendations / $viewedRecommendations) * 100, 2) : 0,
        ];
    }
    
    /**
     * Get top recommended jobs with enhanced analysis
     */
    private function getTopRecommendedJobs(int $limit = 5): array
    {
        return Job::select('jobs.*', 
                DB::raw('COUNT(recommendations.id) as recommendation_count'),
                DB::raw('AVG(recommendations.similarity_score) as avg_similarity'),
                DB::raw('COUNT(CASE WHEN recommendations.is_applied = 1 THEN 1 END) as application_count')
            )
            ->join('recommendations', 'jobs.id', '=', 'recommendations.job_id')
            ->groupBy('jobs.id')
            ->orderBy('recommendation_count', 'desc')
            ->orderBy('avg_similarity', 'desc')
            ->limit($limit)
            ->get()
            ->toArray();
    }
    
    /**
     * Get personalized job suggestions based on user preferences with enhanced filtering
     */
    public function getPersonalizedSuggestions(User $user, array $filters = []): array
    {
        $cacheKey = "personalized_suggestions_{$user->id}_" . md5(serialize($filters));
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function() use ($user, $filters) {
        $query = Job::active()->with('mitra');
        
        // Apply filters
        if (isset($filters['type'])) {
            $query->byType($filters['type']);
        }
        
        if (isset($filters['location'])) {
            $query->byLocation($filters['location']);
        }
        
        if (isset($filters['experience_level'])) {
            $query->where('experience_level', $filters['experience_level']);
        }
            
            if (isset($filters['education_level'])) {
                $query->where('education_level', $filters['education_level']);
            }
            
            if (isset($filters['salary_min'])) {
                $query->where('salary_max', '>=', $filters['salary_min']);
            }
            
            if (isset($filters['salary_max'])) {
                $query->where('salary_min', '<=', $filters['salary_max']);
        }
        
        $jobs = $query->get();
        
        $suggestions = [];
        
        foreach ($jobs as $job) {
                $similarityScore = $this->getCachedSimilarityScore($user, $job);
            
            if ($similarityScore >= 0.4) {
                $suggestions[] = [
                    'job' => $job,
                    'similarity_score' => $similarityScore,
                    'matching_reasons' => $job->getMatchingReasons($user),
                        'priority_score' => $this->calculatePriorityScore($job, $similarityScore),
                ];
            }
        }
        
            // Sort by priority score
        usort($suggestions, function ($a, $b) {
                return $b['priority_score'] <=> $a['priority_score'];
        });
        
        return $suggestions;
        });
    }

    /**
     * Get trending jobs based on recent recommendations and applications
     */
    public function getTrendingJobs(int $limit = 10): array
    {
        $cacheKey = "trending_jobs_{$limit}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function() use ($limit) {
            return Job::select('jobs.*',
                    DB::raw('COUNT(DISTINCT recommendations.id) as recent_recommendations'),
                    DB::raw('COUNT(DISTINCT applications.id) as recent_applications'),
                    DB::raw('(COUNT(DISTINCT recommendations.id) * 0.3 + COUNT(DISTINCT applications.id) * 0.7) as trend_score')
                )
                ->leftJoin('recommendations', function($join) {
                    $join->on('jobs.id', '=', 'recommendations.job_id')
                         ->where('recommendations.created_at', '>=', now()->subDays(7));
                })
                ->leftJoin('applications', function($join) {
                    $join->on('jobs.id', '=', 'applications.job_id')
                         ->where('applications.created_at', '>=', now()->subDays(7));
                })
                ->where('jobs.status', 'active')
                ->groupBy('jobs.id')
                ->orderBy('trend_score', 'desc')
                ->limit($limit)
                ->get()
                ->toArray();
        });
    }

    /**
     * Clear all recommendation caches for a user
     */
    public function clearUserCache(User $user): void
    {
        Cache::forget("user_recommendations_{$user->id}_10");
        Cache::forget("user_existing_recommendations_{$user->id}_10");
        Cache::forget("personalized_suggestions_{$user->id}_" . md5(serialize([])));
    }
} 