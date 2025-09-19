<?php

namespace App\Services;

use App\Models\User;
use App\Models\Recommendation;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ProfileUpdateService
{
    /**
     * Update user profile and refresh recommendations
     */
    public function updateProfileAndRefresh(User $user, array $data): bool
    {
        try {
            DB::beginTransaction();
            
            // Update user profile
            $user->update($data);
            
            // Clear old recommendations and cache
            $this->clearUserRecommendations($user);
            
            // Generate new recommendations based on updated profile
            $this->generateNewRecommendations($user);
            
            DB::commit();
            
            Log::info("Profile updated and recommendations refreshed for user {$user->id}");
            return true;
            
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("Error updating profile and refreshing recommendations for user {$user->id}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Clear user recommendations and cache
     */
    private function clearUserRecommendations(User $user): void
    {
        try {
            // Clear old recommendations from database
            $user->recommendations()->delete();
            
            // Clear all related caches
            $this->clearUserCache($user);
            
            Log::info("Cleared recommendations and cache for user {$user->id}");
            
        } catch (\Exception $e) {
            Log::error("Error clearing recommendations for user {$user->id}: " . $e->getMessage());
        }
    }

    /**
     * Generate new recommendations for user
     */
    private function generateNewRecommendations(User $user): void
    {
        try {
            $recommendationService = app(RecommendationService::class);
            
            // Generate new recommendations
            $recommendations = $recommendationService->generateRecommendations($user, 10);
            
            Log::info("Generated " . count($recommendations) . " new recommendations for user {$user->id}");
            
        } catch (\Exception $e) {
            Log::error("Error generating recommendations for user {$user->id}: " . $e->getMessage());
        }
    }

    /**
     * Clear user cache
     */
    private function clearUserCache(User $user): void
    {
        try {
            // Clear recommendation caches
            Cache::forget("user_recommendations_{$user->id}_10");
            Cache::forget("user_existing_recommendations_{$user->id}_10");
            Cache::forget("personalized_suggestions_{$user->id}_" . md5(serialize([])));
            
            // Clear TF-IDF related caches
            Cache::forget("tfidf_similarity_{$user->id}");
            Cache::forget("semantic_similarity_{$user->id}");
            
            // Clear global caches that might contain user data
            Cache::forget('all_user_terms');
            Cache::forget('idf_calculation_user');
            
            Log::info("Cleared cache for user {$user->id}");
            
        } catch (\Exception $e) {
            Log::error("Error clearing cache for user {$user->id}: " . $e->getMessage());
        }
    }

    /**
     * Manual refresh recommendations
     */
    public function manualRefreshRecommendations(User $user): bool
    {
        try {
            // Clear old recommendations
            $this->clearUserRecommendations($user);
            
            // Generate new recommendations
            $this->generateNewRecommendations($user);
            
            Log::info("Manually refreshed recommendations for user {$user->id}");
            return true;
            
        } catch (\Exception $e) {
            Log::error("Error manually refreshing recommendations for user {$user->id}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if user has recent recommendations
     */
    public function hasRecentRecommendations(User $user): bool
    {
        return $user->recommendations()
            ->where('created_at', '>=', now()->subHours(1))
            ->exists();
    }

    /**
     * Get recommendation count for user
     */
    public function getRecommendationCount(User $user): int
    {
        return $user->recommendations()->count();
    }

    /**
     * Force regenerate all recommendations for all users
     */
    public function regenerateAllRecommendations(): array
    {
        $users = User::where('role', 'pelamar')->get();
        $results = [
            'total_users' => $users->count(),
            'successful' => 0,
            'failed' => 0,
            'errors' => []
        ];

        foreach ($users as $user) {
            try {
                $this->clearUserRecommendations($user);
                $this->generateNewRecommendations($user);
                $results['successful']++;
                
                Log::info("Regenerated recommendations for user {$user->id}");
                
            } catch (\Exception $e) {
                $results['failed']++;
                $results['errors'][] = "User {$user->id}: " . $e->getMessage();
                
                Log::error("Error regenerating recommendations for user {$user->id}: " . $e->getMessage());
            }
        }

        return $results;
    }
}

