<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Job;

class CheckUserData extends Command
{
    protected $signature = 'user:check {user_id}';
    protected $description = 'Check user data and test recommendation algorithm';

    public function handle()
    {
        $userId = $this->argument('user_id');
        $user = User::find($userId);

        if (!$user) {
            $this->error("User not found!");
            return;
        }

        $this->info("=== USER DATA CHECK ===");
        $this->line("ID: {$user->id}");
        $this->line("Name: {$user->name}");
        $this->line("Email: {$user->email}");
        $this->line("Role: {$user->role}");
        $this->line("Education: " . ($user->education ?? 'NULL'));
        $this->line("Experience: " . ($user->experience ?? 'NULL'));
        $this->line("Skills: " . json_encode($user->skills ?? []));
        $this->line("Address: " . ($user->address ?? 'NULL'));
        
        $this->info("\n=== TESTING ALGORITHM ===");
        
        // Test with first 3 jobs
        $jobs = Job::where('status', 'active')->take(3)->get();
        
        foreach ($jobs as $job) {
            $this->line("\nJob: {$job->title}");
            $this->line("Requirements: {$job->requirements}");
            $this->line("Skills Required: " . json_encode($job->skills_required ?? []));
            
            $score = $job->calculateSimilarityScore($user);
            $breakdown = $job->getSimilarityBreakdown($user);
            
            $this->line("Similarity Score: " . number_format($score * 100, 2) . "%");
            $this->line("Breakdown:");
            foreach ($breakdown as $factor => $value) {
                $this->line("  - {$factor}: " . number_format($value * 100, 1) . "%");
            }
        }
    }
}
