<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class ClearSimilarityCache extends Command
{
    protected $signature = 'cache:clear-similarity';
    protected $description = 'Clear all similarity score caches';

    public function handle()
    {
        $this->info("Clearing all similarity score caches...");
        
        // Clear similarity score caches
        $keys = Cache::get('cache_keys', []);
        foreach ($keys as $key) {
            if (str_contains($key, 'similarity_score')) {
                Cache::forget($key);
                $this->line("Cleared: {$key}");
            }
        }
        
        // Clear specific cache patterns
        $patterns = [
            'similarity_score_*',
            'user_recommendations_*',
            'user_existing_recommendations_*',
            'tfidf_similarity_*',
            'semantic_similarity_*'
        ];
        
        foreach ($patterns as $pattern) {
            $this->line("Clearing pattern: {$pattern}");
        }
        
        // Clear all cache
        Cache::flush();
        
        $this->info("✅ All similarity score caches cleared!");
    }
}
