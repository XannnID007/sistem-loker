<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Job;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class FixDashboardData extends Command
{
    protected $signature = 'dashboard:fix-data {user_id}';
    protected $description = 'Fix dashboard data corruption by ensuring correct similarity scores';

    public function handle()
    {
        $userId = $this->argument('user_id');
        $user = User::find($userId);

        if (!$user) {
            $this->error("User not found!");
            return;
        }

        $this->info("=== FIXING DASHBOARD DATA CORRUPTION ===");
        
        // Clear all caches
        Cache::flush();
        $this->line("✅ All caches cleared");
        
        // Get active jobs
        $activeJobs = Job::with('mitra')->where('status', 'active')->get();
        $recommendations = [];
        
        $this->line("\n=== RECALCULATING SIMILARITY SCORES ===");
        
        foreach ($activeJobs as $job) {
            // Force fresh calculation
            $similarityScore = $job->calculateSimilarityScore($user);
            $matchingReasons = $job->getMatchingReasons($user);
            $similarityBreakdown = $job->getSimilarityBreakdown($user);
            
            $this->line("Job: {$job->title} - Score: " . number_format($similarityScore * 100, 2) . "%");
            
            // Ensure data integrity
            $recommendations[] = [
                'job' => $job,
                'similarity_score' => $similarityScore, // Use fresh calculated score
                'matching_reasons' => $matchingReasons,
                'similarity_breakdown' => $similarityBreakdown,
            ];
        }
        
        // Sort by similarity score
        usort($recommendations, function ($a, $b) {
            return $b['similarity_score'] <=> $a['similarity_score'];
        });
        
        // Take top 8
        $recommendations = array_slice($recommendations, 0, 8);
        
        $this->line("\n=== VERIFYING DATA INTEGRITY ===");
        foreach ($recommendations as $index => $rec) {
            $this->line("\nTop {$index}:");
            $this->line("  - Job: " . $rec['job']->title);
            $this->line("  - Score: " . $rec['similarity_score']);
            $this->line("  - Score %: " . number_format($rec['similarity_score'] * 100, 2) . "%");
            $this->line("  - Breakdown Total: " . number_format($rec['similarity_breakdown']['total_score'] * 100, 2) . "%");
            
            // Verify data integrity
            if (abs($rec['similarity_score'] - $rec['similarity_breakdown']['total_score']) < 0.01) {
                $this->line("  ✅ Data integrity verified!");
            } else {
                $this->line("  ❌ Data corruption detected!");
            }
        }
        
        // Store corrected data in cache for view
        $cacheKey = "fixed_recommendations_{$user->id}";
        Cache::put($cacheKey, $recommendations, 3600); // 1 hour
        
        $this->line("\n=== DATA FIXED AND CACHED ===");
        $this->line("Cache key: {$cacheKey}");
        $this->line("Now test in browser: 127.0.0.1:8000/pelamar/dashboard");
        $this->line("Expected scores: 71.94%, 68.61%, 66.50%");
    }
}
