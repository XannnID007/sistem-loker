<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Job;
use Illuminate\Support\Facades\Cache;

class ForceRefreshDashboard extends Command
{
    protected $signature = 'dashboard:force-refresh {user_id}';
    protected $description = 'Force refresh dashboard data and clear all caches';

    public function handle()
    {
        $userId = $this->argument('user_id');
        $user = User::find($userId);

        if (!$user) {
            $this->error("User not found!");
            return;
        }

        $this->info("=== FORCE REFRESH DASHBOARD FOR: {$user->name} ===");
        
        // Clear all caches
        $this->info("Clearing all caches...");
        Cache::flush();
        
        // Force recalculate recommendations
        $this->info("Recalculating recommendations...");
        $activeJobs = Job::with('mitra')->where('status', 'active')->get();
        $recommendations = [];
        
        foreach ($activeJobs as $job) {
            $similarityScore = $job->calculateSimilarityScore($user);
            $matchingReasons = $job->getMatchingReasons($user);
            $similarityBreakdown = $job->getSimilarityBreakdown($user);
            
            $recommendations[] = [
                'job' => $job,
                'similarity_score' => $similarityScore,
                'matchingReasons' => $matchingReasons,
                'similarity_breakdown' => $similarityBreakdown,
            ];
            
            $this->line("Job: {$job->title} - Score: " . number_format($similarityScore * 100, 2) . "%");
        }
        
        // Sort by score (highest first)
        usort($recommendations, function ($a, $b) {
            return $b['similarity_score'] <=> $a['similarity_score'];
        });
        
        // Take top 8
        $recommendations = array_slice($recommendations, 0, 8);
        
        $this->info("\n=== TOP RECOMMENDATIONS ===");
        foreach ($recommendations as $index => $rec) {
            $rank = $index + 1;
            $score = number_format($rec['similarity_score'] * 100, 2);
            $this->line("{$rank}. {$rec['job']->title} - {$score}%");
        }
        
        $this->info("\n✅ Dashboard data refreshed! Now test in browser.");
    }
}
