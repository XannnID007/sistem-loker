<?php

namespace App\Services;

use App\Models\Job;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class TfIdfService
{
    private const CACHE_TTL = 7200; // 2 hours
    
    /**
     * Calculate TF-IDF similarity between user and job
     */
    public function calculateTfIdfSimilarity(User $user, Job $job): float
    {
        $cacheKey = "tfidf_similarity_{$user->id}_{$job->id}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function() use ($user, $job) {
            // Get user profile text
            $userText = $this->getUserProfileText($user);
            
            // Get job description text
            $jobText = $this->getJobDescriptionText($job);
            
            // Calculate TF-IDF vectors
            $userVector = $this->calculateTfIdfVector($userText, 'user');
            $jobVector = $this->calculateTfIdfVector($jobText, 'job');
            
            // Calculate cosine similarity
            return $this->calculateCosineSimilarity($userVector, $jobVector);
        });
    }
    
    /**
     * Get user profile text for analysis
     */
    private function getUserProfileText(User $user): string
    {
        $textParts = [];
        
        // Skills
        if (!empty($user->skills_array)) {
            $textParts[] = implode(' ', $user->skills_array);
        }
        
        // Experience
        if ($user->experience) {
            $textParts[] = $user->experience;
        }
        
        // Education
        if ($user->education) {
            $textParts[] = $user->education;
        }
        
        // Certificates
        if (!empty($user->certificates_array)) {
            $textParts[] = implode(' ', $user->certificates_array);
        }
        
        // Preferences
        if (!empty($user->preferences_array)) {
            $textParts[] = implode(' ', $user->preferences_array);
        }
        
        return strtolower(implode(' ', $textParts));
    }
    
    /**
     * Get job description text for analysis
     */
    private function getJobDescriptionText(Job $job): string
    {
        $textParts = [];
        
        // Title
        if ($job->title) {
            $textParts[] = $job->title;
        }
        
        // Description
        if ($job->description) {
            $textParts[] = $job->description;
        }
        
        // Requirements
        if ($job->requirements) {
            $textParts[] = $job->requirements;
        }
        
        // Responsibilities
        if ($job->responsibilities) {
            $textParts[] = $job->responsibilities;
        }
        
        // Skills required
        if (!empty($job->skills_required_array)) {
            $textParts[] = implode(' ', $job->skills_required_array);
        }
        
        // Benefits
        if (!empty($job->benefits_array)) {
            $textParts[] = implode(' ', $job->benefits_array);
        }
        
        return strtolower(implode(' ', $textParts));
    }
    
    /**
     * Calculate TF-IDF vector for given text
     */
    private function calculateTfIdfVector(string $text, string $type): array
    {
        // Tokenize text
        $tokens = $this->tokenizeText($text);
        
        // Calculate term frequency (TF)
        $termFreq = array_count_values($tokens);
        
        // Calculate inverse document frequency (IDF)
        $idf = $this->calculateIdf($tokens, $type);
        
        // Calculate TF-IDF
        $tfIdfVector = [];
        foreach ($termFreq as $term => $freq) {
            $tf = $freq / count($tokens);
            $tfIdfVector[$term] = $tf * ($idf[$term] ?? 1);
        }
        
        return $tfIdfVector;
    }
    
    /**
     * Tokenize text into words
     */
    private function tokenizeText(string $text): array
    {
        // Remove special characters and numbers
        $text = preg_replace('/[^a-zA-Z\s]/', ' ', $text);
        
        // Split into words
        $words = preg_split('/\s+/', trim($text));
        
        // Filter out common stop words
        $stopWords = $this->getStopWords();
        $words = array_filter($words, function($word) use ($stopWords) {
            return !in_array(strtolower($word), $stopWords) && strlen($word) > 2;
        });
        
        return array_values($words);
    }
    
    /**
     * Get Indonesian and English stop words
     */
    private function getStopWords(): array
    {
        return [
            // Indonesian stop words
            'yang', 'dan', 'atau', 'dengan', 'untuk', 'dari', 'ke', 'di', 'pada', 'oleh',
            'sebagai', 'dalam', 'adalah', 'akan', 'sudah', 'belum', 'tidak', 'bukan',
            'ini', 'itu', 'saya', 'anda', 'kami', 'mereka', 'dia', 'mereka',
            
            // English stop words
            'the', 'a', 'an', 'and', 'or', 'but', 'in', 'on', 'at', 'to', 'for',
            'of', 'with', 'by', 'is', 'are', 'was', 'were', 'be', 'been', 'being',
            'have', 'has', 'had', 'do', 'does', 'did', 'will', 'would', 'could',
            'should', 'may', 'might', 'can', 'this', 'that', 'these', 'those',
            
            // Common words in job context
            'job', 'work', 'position', 'role', 'company', 'team', 'project',
            'pekerjaan', 'posisi', 'perusahaan', 'tim', 'proyek', 'kerja'
        ];
    }
    
    /**
     * Calculate Inverse Document Frequency (IDF)
     */
    private function calculateIdf(array $tokens, string $type): array
    {
        $cacheKey = "idf_calculation_{$type}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function() use ($type) {
            $idf = [];
            
            if ($type === 'user') {
                // Calculate IDF based on user profiles
                $totalUsers = \App\Models\User::where('role', 'pelamar')->count();
                
                foreach ($this->getAllUserTerms() as $term => $userCount) {
                    $idf[$term] = log($totalUsers / ($userCount + 1));
                }
            } else {
                // Calculate IDF based on job postings
                $totalJobs = \App\Models\Job::active()->count();
                
                foreach ($this->getAllJobTerms() as $term => $jobCount) {
                    $idf[$term] = log($totalJobs / ($jobCount + 1));
                }
            }
            
            return $idf;
        });
    }
    
    /**
     * Get all terms from user profiles
     */
    private function getAllUserTerms(): array
    {
        $cacheKey = 'all_user_terms';
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function() {
            $users = \App\Models\User::where('role', 'pelamar')->get();
            $termCounts = [];
            
            foreach ($users as $user) {
                $userText = $this->getUserProfileText($user);
                $tokens = $this->tokenizeText($userText);
                
                foreach (array_unique($tokens) as $token) {
                    $termCounts[$token] = ($termCounts[$token] ?? 0) + 1;
                }
            }
            
            return $termCounts;
        });
    }
    
    /**
     * Get all terms from job postings
     */
    private function getAllJobTerms(): array
    {
        $cacheKey = 'all_job_terms';
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function() {
            $jobs = \App\Models\Job::active()->get();
            $termCounts = [];
            
            foreach ($jobs as $job) {
                $jobText = $this->getJobDescriptionText($job);
                $tokens = $this->tokenizeText($jobText);
                
                foreach (array_unique($tokens) as $token) {
                    $termCounts[$token] = ($termCounts[$token] ?? 0) + 1;
                }
            }
            
            return $termCounts;
        });
    }
    
    /**
     * Calculate cosine similarity between two vectors
     */
    private function calculateCosineSimilarity(array $vector1, array $vector2): float
    {
        if (empty($vector1) || empty($vector2)) {
            return 0.0;
        }
        
        // Get all unique terms
        $allTerms = array_unique(array_merge(array_keys($vector1), array_keys($vector2)));
        
        $dotProduct = 0;
        $magnitude1 = 0;
        $magnitude2 = 0;
        
        foreach ($allTerms as $term) {
            $val1 = $vector1[$term] ?? 0;
            $val2 = $vector2[$term] ?? 0;
            
            $dotProduct += $val1 * $val2;
            $magnitude1 += $val1 * $val1;
            $magnitude2 += $val2 * $val2;
        }
        
        $magnitude1 = sqrt($magnitude1);
        $magnitude2 = sqrt($magnitude2);
        
        if ($magnitude1 == 0 || $magnitude2 == 0) {
            return 0.0;
        }
        
        return $dotProduct / ($magnitude1 * $magnitude2);
    }
    
    /**
     * Get semantic similarity using word embeddings (simplified)
     */
    public function getSemanticSimilarity(User $user, Job $job): float
    {
        $cacheKey = "semantic_similarity_{$user->id}_{$job->id}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function() use ($user, $job) {
            // Simple semantic analysis using word categories
            $userCategories = $this->getUserCategories($user);
            $jobCategories = $this->getJobCategories($job);
            
            $matchingCategories = array_intersect($userCategories, $jobCategories);
            $totalCategories = array_unique(array_merge($userCategories, $jobCategories));
            
            if (empty($totalCategories)) {
                return 0.0;
            }
            
            return count($matchingCategories) / count($totalCategories);
        });
    }
    
    /**
     * Get user skill categories
     */
    private function getUserCategories(User $user): array
    {
        $categories = [];
        
        if (!empty($user->skills_array)) {
            foreach ($user->skills_array as $skill) {
                $skillLower = strtolower($skill);
                
                if (str_contains($skillLower, 'programming') || str_contains($skillLower, 'coding')) {
                    $categories[] = 'programming';
                }
                if (str_contains($skillLower, 'design') || str_contains($skillLower, 'graphic')) {
                    $categories[] = 'design';
                }
                if (str_contains($skillLower, 'marketing') || str_contains($skillLower, 'sales')) {
                    $categories[] = 'marketing';
                }
                if (str_contains($skillLower, 'management') || str_contains($skillLower, 'leadership')) {
                    $categories[] = 'management';
                }
                if (str_contains($skillLower, 'analysis') || str_contains($skillLower, 'data')) {
                    $categories[] = 'analysis';
                }
            }
        }
        
        return array_unique($categories);
    }
    
    /**
     * Get job categories
     */
    private function getJobCategories(Job $job): array
    {
        $categories = [];
        
        $jobText = strtolower($job->title . ' ' . $job->description . ' ' . $job->requirements);
        
        if (str_contains($jobText, 'programming') || str_contains($jobText, 'coding') || str_contains($jobText, 'developer')) {
            $categories[] = 'programming';
        }
        if (str_contains($jobText, 'design') || str_contains($jobText, 'graphic') || str_contains($jobText, 'ui/ux')) {
            $categories[] = 'design';
        }
        if (str_contains($jobText, 'marketing') || str_contains($jobText, 'sales') || str_contains($jobText, 'promotion')) {
            $categories[] = 'marketing';
        }
        if (str_contains($jobText, 'management') || str_contains($jobText, 'leadership') || str_contains($jobText, 'supervisor')) {
            $categories[] = 'management';
        }
        if (str_contains($jobText, 'analysis') || str_contains($jobText, 'data') || str_contains($jobText, 'research')) {
            $categories[] = 'analysis';
        }
        
        return array_unique($categories);
    }
    
    /**
     * Clear all TF-IDF related caches
     */
    public function clearCache(): void
    {
        Cache::forget('all_user_terms');
        Cache::forget('all_job_terms');
        Cache::forget('idf_calculation_user');
        Cache::forget('idf_calculation_job');
    }
}
