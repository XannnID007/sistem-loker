<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use App\Models\User;

class ClearRecommendationCache extends Command
{
    protected $signature = 'cache:clear-recommendations {--user-id= : Clear cache for specific user}';
    protected $description = 'Clear recommendation cache and force regeneration';

    public function handle()
    {
        $userId = $this->option('user-id');
        
        if ($userId) {
            // Clear cache for specific user
            $cacheKey = "fixed_recommendations_{$userId}";
            $cleared = Cache::forget($cacheKey);
            
            if ($cleared) {
                $this->info("✅ Cache cleared for user ID: {$userId}");
            } else {
                $this->info("ℹ️ No cache found for user ID: {$userId}");
            }
        } else {
            // Clear all recommendation caches
            $this->info("🧹 Clearing all recommendation caches...");
            
            $users = User::where('role', 'pelamar')->get();
            $clearedCount = 0;
            
            foreach ($users as $user) {
                $cacheKey = "fixed_recommendations_{$user->id}";
                if (Cache::forget($cacheKey)) {
                    $clearedCount++;
                }
            }
            
            $this->info("✅ Cleared recommendation cache for {$clearedCount} users");
        }
        
        $this->info("🔄 Recommendations will be regenerated on next dashboard visit");
        
        return 0;
    }
}
