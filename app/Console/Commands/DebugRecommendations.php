<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Job;

class DebugRecommendations extends Command
{
    protected $signature = 'recommendations:debug {user_id}';
    protected $description = 'Debug recommendations for specific user';

    public function handle()
    {
        $userId = $this->argument('user_id');
        $user = User::find($userId);
        
        if (!$user) {
            $this->error("User not found!");
            return;
        }
        
        $this->info("Debugging recommendations for: {$user->name}");
        $this->line("Skills: " . json_encode($user->skills_array));
        $this->line("Education: {$user->education}");
        $this->line("Experience: {$user->experience}");
        
        $jobs = Job::active()->limit(3)->get();
        
        foreach ($jobs as $job) {
            $score = $job->calculateSimilarityScore($user);
            $this->line("Job: {$job->title} - Score: " . number_format($score * 100, 2) . "%");
        }
    }
}
