<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\RecommendationService;
use App\Services\TfIdfService;
use App\Models\User;
use App\Models\Job;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class OptimizeRecommendations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'recommendations:optimize 
                            {--users : Optimize for specific users}
                            {--jobs : Optimize job data}
                            {--cache : Clear and rebuild cache}
                            {--tfidf : Recalculate TF-IDF matrices}
                            {--all : Run all optimizations}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Optimize the recommendation system for better performance and accuracy';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Starting recommendation system optimization...');
        
        if ($this->option('all') || $this->option('users')) {
            $this->optimizeUserProfiles();
        }
        
        if ($this->option('all') || $this->option('jobs')) {
            $this->optimizeJobData();
        }
        
        if ($this->option('all') || $this->option('cache')) {
            $this->optimizeCache();
        }
        
        if ($this->option('all') || $this->option('tfidf')) {
            $this->optimizeTfIdf();
        }
        
        $this->info('✅ Recommendation system optimization completed!');
    }
    
    /**
     * Optimize user profiles for better recommendations
     */
    private function optimizeUserProfiles(): void
    {
        $this->info('👥 Optimizing user profiles...');
        
        $users = User::where('role', 'pelamar')->get();
        $bar = $this->output->createProgressBar($users->count());
        $bar->start();
        
        $optimizedCount = 0;
        
        foreach ($users as $user) {
            try {
                // Normalize skills data
                if (!empty($user->skills) && is_string($user->skills)) {
                    $skills = $user->skills;
            
            // Handle skills whether it's already an array or JSON string
            if (is_string($skills)) {
                $skills = json_decode($skills, true) ?: [];
            } elseif (is_array($skills)) {
                $skills = $skills;
            } else {
                $skills = [];
            }
                    if (is_array($skills)) {
                        // Clean and normalize skills
                        $cleanedSkills = array_map(function($skill) {
                            return trim(strtolower($skill));
                        }, $skills);
                        
                        $cleanedSkills = array_unique($cleanedSkills);
                        $cleanedSkills = array_filter($cleanedSkills, function($skill) {
                            return strlen($skill) > 2;
                        });
                        
                        $user->update(['skills' => $cleanedSkills]);
                        $optimizedCount++;
                    }
                }
                
                // Normalize experience data
                if ($user->experience) {
                    $experience = strtolower(trim($user->experience));
                    if (strlen($experience) > 0) {
                        $user->update(['experience' => $experience]);
                        $optimizedCount++;
                    }
                }
                
                // Normalize education data
                if ($user->education) {
                    $education = strtolower(trim($user->education));
                    if (strlen($education) > 0) {
                        $user->update(['education' => $education]);
                        $optimizedCount++;
                    }
                }
                
                $bar->advance();
                
            } catch (\Exception $e) {
                Log::error("Error optimizing user {$user->id}: " . $e->getMessage());
                continue;
            }
        }
        
        $bar->finish();
        $this->newLine();
        $this->info("✅ Optimized {$optimizedCount} user profiles");
    }
    
    /**
     * Optimize job data for better recommendations
     */
    private function optimizeJobData(): void
    {
        $this->info('💼 Optimizing job data...');
        
        $jobs = Job::active()->get();
        $bar = $this->output->createProgressBar($jobs->count());
        $bar->start();
        
        $optimizedCount = 0;
        
        foreach ($jobs as $job) {
            try {
                // Normalize skills required
                if (!empty($job->skills_required) && is_string($job->skills_required)) {
                    $skills = json_decode($job->skills_required, true);
                    if (is_array($skills)) {
                        // Clean and normalize skills
                        $cleanedSkills = array_map(function($skill) {
                            return trim(strtolower($skill));
                        }, $skills);
                        
                        $cleanedSkills = array_unique($cleanedSkills);
                        $cleanedSkills = array_filter($cleanedSkills, function($skill) {
                            return strlen($skill) > 2;
                        });
                        
                        $job->update(['skills_required' => $cleanedSkills]);
                        $optimizedCount++;
                    }
                }
                
                // Normalize requirements text
                if ($job->requirements) {
                    $requirements = strtolower(trim($job->requirements));
                    if (strlen($requirements) > 0) {
                        $job->update(['requirements' => $requirements]);
                        $optimizedCount++;
                    }
                }
                
                // Normalize description text
                if ($job->description) {
                    $description = strtolower(trim($job->description));
                    if (strlen($description) > 0) {
                        $job->update(['description' => $description]);
                        $optimizedCount++;
                    }
                }
                
                $bar->advance();
                
            } catch (\Exception $e) {
                Log::error("Error optimizing job {$job->id}: " . $e->getMessage());
                continue;
            }
        }
        
        $bar->finish();
        $this->newLine();
        $this->info("✅ Optimized {$optimizedCount} job postings");
    }
    
    /**
     * Optimize cache system
     */
    private function optimizeCache(): void
    {
        $this->info('🗄️ Optimizing cache system...');
        
        // Clear all recommendation caches
        $this->info('Clearing recommendation caches...');
        Cache::tags(['recommendations'])->flush();
        
        // Clear specific caches
        $keysToClear = [
            'recommendation_stats',
            'all_user_terms',
            'all_job_terms',
            'idf_calculation_user',
            'idf_calculation_job'
        ];
        
        foreach ($keysToClear as $key) {
            Cache::forget($key);
        }
        
        // Clear user-specific caches
        $users = User::where('role', 'pelamar')->get();
        foreach ($users as $user) {
            Cache::forget("user_recommendations_{$user->id}_10");
            Cache::forget("user_existing_recommendations_{$user->id}_10");
            Cache::forget("personalized_suggestions_{$user->id}_" . md5(serialize([])));
        }
        
        // Clear job-specific caches
        $jobs = Job::all();
        foreach ($jobs as $job) {
            Cache::forget("similarity_score_{$job->id}");
        }
        
        $this->info('✅ Cache optimization completed');
    }
    
    /**
     * Optimize TF-IDF matrices
     */
    private function optimizeTfIdf(): void
    {
        $this->info('📊 Optimizing TF-IDF matrices...');
        
        try {
            $tfidfService = app(TfIdfService::class);
            
            // Clear TF-IDF cache
            $tfidfService->clearCache();
            
            // Recalculate TF-IDF matrices
            $this->info('Recalculating TF-IDF matrices...');
            
            // Force recalculation by accessing the methods
            $users = User::where('role', 'pelamar')->limit(5)->get();
            $jobs = Job::active()->limit(5)->get();
            
            if ($users->count() > 0 && $jobs->count() > 0) {
                $user = $users->first();
                $job = $jobs->first();
                
                // This will trigger recalculation of TF-IDF matrices
                $tfidfService->calculateTfIdfSimilarity($user, $job);
                $tfidfService->getSemanticSimilarity($user, $job);
                
                $this->info('✅ TF-IDF matrices recalculated');
            } else {
                $this->warn('⚠️ No users or jobs found for TF-IDF calculation');
            }
            
        } catch (\Exception $e) {
            $this->error('❌ Error optimizing TF-IDF: ' . $e->getMessage());
            Log::error('TF-IDF optimization error: ' . $e->getMessage());
        }
    }
    
    /**
     * Show optimization statistics
     */
    private function showStats(): void
    {
        $this->info('📈 Optimization Statistics:');
        
        $totalUsers = User::where('role', 'pelamar')->count();
        $totalJobs = Job::active()->count();
        $totalRecommendations = \App\Models\Recommendation::count();
        
        $this->table(
            ['Metric', 'Count'],
            [
                ['Total Users (Pelamar)', $totalUsers],
                ['Active Jobs', $totalJobs],
                ['Total Recommendations', $totalRecommendations],
            ]
        );
    }
}
