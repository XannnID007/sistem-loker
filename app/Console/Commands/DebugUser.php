<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Job;

class DebugUser extends Command
{
    protected $signature = 'debug:user {user_id}';
    protected $description = 'Debug user data and test recommendation algorithm';

    public function handle()
    {
        $userId = $this->argument('user_id');
        $user = User::find($userId);

        if (!$user) {
            $this->error("User not found!");
            return;
        }

        $this->info("=== DEBUG USER: {$user->name} ===");
        $this->line("Role: {$user->role}");
        $this->line("Skills: " . json_encode($user->skills_array));
        $this->line("Education: {$user->education}");
        $this->line("Experience: {$user->experience}");
        $this->line("Address: {$user->address}");

        if ($user->role === 'pelamar') {
            $this->info("\n=== TESTING RECOMMENDATION ALGORITHM ===");
            
            $activeJobs = Job::active()->limit(5)->get();
            
            foreach ($activeJobs as $job) {
                $score = $job->calculateSimilarityScore($user);
                $this->line("Job: {$job->title}");
                $this->line("  - Required Skills: " . json_encode($job->skills_required_array));
                $this->line("  - Requirements: {$job->requirements}");
                $this->line("  - Similarity Score: " . number_format($score * 100, 2) . "%");
                
                if ($score >= 0.3) {
                    $this->info("  ✅ RECOMMENDED!");
                } else {
                    $this->warn("  ❌ NOT RECOMMENDED (below 30% threshold)");
                }
                $this->line("");
            }
        }
    }
}
