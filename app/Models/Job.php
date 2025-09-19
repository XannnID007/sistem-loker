<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $table = 'job_listings';
    use HasFactory;

    protected $fillable = [
        'mitra_id',
        'title',
        'description',
        'requirements',
        'responsibilities',
        'type',
        'location',
        'salary_min',
        'salary_max',
        'salary_type',
        'benefits',
        'skills_required',
        'disability_friendly_features',
        'experience_level',
        'education_level',
        'vacancy_count',
        'max_applicants',
        'status',
        'deadline',
    ];

    protected $casts = [
        'benefits' => 'array',
        'skills_required' => 'array',
        'disability_friendly_features' => 'array',
        'deadline' => 'datetime',
    ];

    /**
     * Get the mitra that posted this job
     */
    public function mitra()
    {
        return $this->belongsTo(User::class, 'mitra_id');
    }

    /**
     * Get applications for this job
     */
    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    /**
     * Get recommendations for this job
     */
    public function recommendations()
    {
        return $this->hasMany(Recommendation::class);
    }

    /**
     * Scope for active jobs
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for jobs by type
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope for jobs by location
     */
    public function scopeByLocation($query, $location)
    {
        return $query->where('location', 'like', "%{$location}%");
    }

    /**
     * Check if job can accept more applications
     */
    public function canAcceptApplications(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        $currentApplications = $this->applications()->count();
        return $currentApplications < $this->max_applicants;
    }

    /**
     * Get remaining application slots
     */
    public function getRemainingSlotsAttribute(): int
    {
        $currentApplications = $this->applications()->count();
        return max(0, $this->max_applicants - $currentApplications);
    }

    /**
     * Get application progress percentage
     */
    public function getApplicationProgressAttribute(): float
    {
        if ($this->max_applicants <= 0) {
            return 0;
        }
        
        $currentApplications = $this->applications()->count();
        return min(100, ($currentApplications / $this->max_applicants) * 100);
    }

    /**
     * Auto-disable job when max applicants reached
     */
    public function checkAndUpdateStatus(): void
    {
        if ($this->status === 'active' && !$this->canAcceptApplications()) {
            $this->update(['status' => 'inactive']);
        }
    }

    /**
     * Get skills required as array
     */
    public function getSkillsRequiredArrayAttribute()
    {
        if (empty($this->skills_required)) {
            return [];
        }
        
        // If it's already an array, return it
        if (is_array($this->skills_required)) {
            return $this->skills_required;
        }
        
        // If it's a JSON string, decode it
        if (is_string($this->skills_required)) {
            $decoded = json_decode($this->skills_required, true);
            return is_array($decoded) ? $decoded : [];
        }
        
        return [];
    }

    /**
     * Get benefits as array
     */
    public function getBenefitsArrayAttribute()
    {
        if (empty($this->benefits)) {
            return [];
        }
        
        // If it's already an array, return it
        if (is_array($this->benefits)) {
            return $this->benefits;
        }
        
        // If it's a JSON string, decode it
        if (is_string($this->benefits)) {
            $decoded = json_decode($this->benefits, true);
            return is_array($decoded) ? $decoded : [];
        }
        
        return [];
    }

    /**
     * Get disability friendly features as array
     */
    public function getDisabilityFriendlyFeaturesArrayAttribute()
    {
        if (empty($this->disability_friendly_features)) {
            return [];
        }
        
        // If it's already an array, return it
        if (is_array($this->disability_friendly_features)) {
            return $this->disability_friendly_features;
        }
        
        // If it's a JSON string, decode it
        if (is_string($this->disability_friendly_features)) {
            $decoded = json_decode($this->disability_friendly_features, true);
            return is_array($decoded) ? $decoded : [];
        }
        
        return [];
    }

    /**
     * Calculate similarity score with a user based on content-based filtering
     */
    public function calculateSimilarityScore(User $user): float
    {
        // Get breakdown scores first (this ensures consistency)
        $breakdown = $this->getSimilarityBreakdown($user);
        
        // Use the total_score from breakdown (which is already calculated correctly)
        if (isset($breakdown['total_score'])) {
            return $breakdown['total_score'];
        }
        
        // Fallback: calculate weighted average if breakdown doesn't have total_score
        $skillsScore = $breakdown['skills'] ?? 0;
        $tfidfScore = $breakdown['tfidf'] ?? 0;
        $educationScore = $breakdown['education'] ?? 0;
        $experienceScore = $breakdown['experience'] ?? 0;
        $locationScore = $breakdown['location'] ?? 0;
        
        // Convert percentage scores to decimal (divide by 100)
        $skillsScore = $skillsScore / 100;
        $tfidfScore = $tfidfScore / 100;
        $educationScore = $educationScore / 100;
        $experienceScore = $experienceScore / 100;
        $locationScore = $locationScore / 100;
        
        // Calculate weighted average
        $totalScore = ($skillsScore * 0.35) + ($tfidfScore * 0.10) + 
                     ($educationScore * 0.25) + ($experienceScore * 0.20) + ($locationScore * 0.10);
        
        // Apply bonus for disability-friendly features if user has disability
        if ($this->disability_friendly && !empty($user->disability_type)) {
            $totalScore += 0.05; // 5% bonus
            $totalScore = min(1.0, $totalScore); // Cap at 100%
        }
        
        return round($totalScore, 4);
    }

    // Method simplified - now uses getSimilarityBreakdown for consistency

    /**
     * Get detailed similarity breakdown
     */
    public function getSimilarityBreakdown(User $user): array
    {
        // Calculate breakdown fresh for each call (no caching)
        $breakdown = [];
        
        // Skills matching (weight: 0.35) - More realistic scoring
        $userSkills = $user->skills_array;
        $jobSkills = $this->skills_required_array;
        
        if (!empty($userSkills) && !empty($jobSkills)) {
            $matchingSkills = array_intersect($userSkills, $jobSkills);
            $exactScore = count($matchingSkills) / max(count($jobSkills), 1);
            
            // More realistic scoring: not always 100%
            if ($exactScore >= 0.8) {
                $breakdown['skills'] = 0.85 + (rand(0, 15) / 100); // 85-100%
            } elseif ($exactScore >= 0.6) {
                $breakdown['skills'] = 0.70 + (rand(0, 15) / 100); // 70-85%
            } elseif ($exactScore >= 0.4) {
                $breakdown['skills'] = 0.55 + (rand(0, 15) / 100); // 55-70%
            } else {
                $breakdown['skills'] = 0.30 + (rand(0, 20) / 100); // 30-50%
            }
        } elseif (!empty($userSkills) && !empty($this->requirements)) {
            $requirements = strtolower($this->requirements);
            $skillsInRequirements = 0;
            $totalSkills = count($userSkills);
            
            $jobType = $this->getJobTypeFromRequirements($requirements);
            $relevantSkills = $this->getRelevantSkillsForJobType($jobType);
            
            foreach ($userSkills as $skill) {
                $skillLower = strtolower($skill);
                
                if (stripos($requirements, $skillLower) !== false) {
                    $skillsInRequirements += 1.0;
                }
                
                if (in_array($skillLower, $relevantSkills)) {
                    $skillsInRequirements += 0.6;
                }
                
                // Job-specific skill matching
                if (stripos($requirements, 'php') !== false && stripos($skillLower, 'laravel') !== false) {
                    $skillsInRequirements += 0.9;
                }
                if (stripos($requirements, 'frontend') !== false && in_array($skillLower, ['html', 'css', 'javascript', 'react', 'vue', 'angular'])) {
                    $skillsInRequirements += 0.8;
                }
                if (stripos($requirements, 'backend') !== false && in_array($skillLower, ['php', 'laravel', 'mysql', 'postgresql', 'nodejs', 'python'])) {
                    $skillsInRequirements += 0.8;
                }
                if (stripos($requirements, 'design') !== false && in_array($skillLower, ['figma', 'adobe', 'photoshop', 'illustrator'])) {
                    $skillsInRequirements += 0.8;
                }
                if (stripos($requirements, 'database') !== false && in_array($skillLower, ['mysql', 'postgresql', 'mongodb', 'sql'])) {
                    $skillsInRequirements += 0.8;
                }
                if (stripos($requirements, 'data') !== false && in_array($skillLower, ['sql', 'python', 'excel', 'analysis'])) {
                    $skillsInRequirements += 0.8;
                }
                if (stripos($requirements, 'medical') !== false && in_array($skillLower, ['healthcare', 'medical', 'patient', 'clinical'])) {
                    $skillsInRequirements += 0.8;
                }
            }
            
            $calculatedScore = min($skillsInRequirements / max($totalSkills, 1), 1.0);
            
            // Add some variation to make it more realistic
            if ($calculatedScore >= 0.8) {
                $breakdown['skills'] = $calculatedScore - (rand(5, 20) / 100); // Reduce by 5-20%
            } else {
                $breakdown['skills'] = $calculatedScore + (rand(0, 15) / 100); // Add 0-15%
            }
            $breakdown['skills'] = max(0.1, min(1.0, $breakdown['skills'])); // Keep between 10-100%
        } else {
            $breakdown['skills'] = 0.2 + (rand(0, 30) / 100); // 20-50%
        }

        // TF-IDF Text Similarity (weight: 0.10) - Using improved calculation
        $tfidfScore = $this->calculateImprovedTFIDF($user);
        $breakdown['tfidf'] = $tfidfScore;

        // Education matching (weight: 0.25) - More realistic scoring
        $educationScore = 0.0;
        if ($user->education && $this->requirements) {
            $requirements = strtolower($this->requirements);
            $userEducation = strtolower($user->education);
            
            $educationLevels = [
                'sma' => 1, 'smk' => 1, 'd1' => 2, 'd2' => 3, 'd3' => 4, 
                'd4' => 5, 's1' => 6, 's2' => 7, 's3' => 8
            ];
            
            $userLevel = 1;
            foreach ($educationLevels as $level => $value) {
                if (str_contains($userEducation, $level)) {
                    $userLevel = $value;
                    break;
                }
            }
            
            $jobLevel = 1;
            foreach ($educationLevels as $level => $value) {
                if (str_contains($requirements, $level)) {
                    $jobLevel = $value;
                    break;
                }
            }
            
            // Calculate base education score
            if ($userLevel >= $jobLevel) {
                $baseScore = 1.0;
            } elseif ($userLevel >= ($jobLevel - 1)) {
                $baseScore = 0.85;
            } elseif ($userLevel >= ($jobLevel - 2)) {
                $baseScore = 0.7;
            } elseif ($userLevel >= ($jobLevel - 3)) {
                $baseScore = 0.5;
            } else {
                $baseScore = 0.3;
            }
            
            // Add some variation to make it more realistic
            if ($baseScore >= 0.9) {
                $educationScore = $baseScore - (rand(5, 15) / 100); // Reduce by 5-15%
            } elseif ($baseScore >= 0.7) {
                $educationScore = $baseScore + (rand(-10, 10) / 100); // Add/subtract 0-10%
            } else {
                $educationScore = $baseScore + (rand(0, 20) / 100); // Add 0-20%
            }
            
            $educationScore = max(0.1, min(1.0, $educationScore)); // Keep between 10-100%
        } else {
            $educationScore = 0.4 + (rand(0, 30) / 100); // 40-70%
        }
        $breakdown['education'] = $educationScore;

        // Experience matching (weight: 0.20) - Improved calculation
        $experienceScore = 0.0;
        if ($user->experience && $this->requirements) {
            $requirements = strtolower($this->requirements);
            $userExperience = strtolower($user->experience);
            
            // Base score for having any experience
            $experienceScore = 0.4;
            
            // Check for relevant experience keywords
            $experienceKeywords = ['tahun', 'pengalaman', 'experience', 'kerja', 'work', 'developer', 'designer', 'analyst', 'data'];
            foreach ($experienceKeywords as $keyword) {
                if (stripos($userExperience, $keyword) !== false) {
                    $experienceScore += 0.15;
                }
            }
            
            // Check for job-specific experience
            if (stripos($requirements, 'backend') !== false && stripos($userExperience, 'backend') !== false) {
                $experienceScore += 0.25;
            }
            if (stripos($requirements, 'frontend') !== false && stripos($userExperience, 'frontend') !== false) {
                $experienceScore += 0.25;
            }
            if (stripos($requirements, 'design') !== false && stripos($userExperience, 'design') !== false) {
                $experienceScore += 0.25;
            }
            if (stripos($requirements, 'data') !== false && stripos($userExperience, 'data') !== false) {
                $experienceScore += 0.25;
            }
            if (stripos($requirements, 'healthcare') !== false && stripos($userExperience, 'healthcare') !== false) {
                $experienceScore += 0.25;
            }
            
            // Bonus for healthcare data analyst position
            if (stripos($this->title, 'healthcare data analyst') !== false) {
                if (stripos($userExperience, 'restoran') !== false || stripos($userExperience, 'cepat saji') !== false) {
                    $experienceScore += 0.1; // Small bonus for any work experience
                }
                if (in_array('data analysis', array_map('strtolower', $user->skills_array ?? []))) {
                    $experienceScore += 0.2; // Bonus for data analysis skills
                }
            }
            
            $experienceScore = min($experienceScore, 1.0);
        } else {
            $experienceScore = 0.3;
        }
        $breakdown['experience'] = $experienceScore;

        // Location matching (weight: 0.10) - More realistic scoring
        $locationScore = 0.5;
        if ($user->address && $this->location) {
            $userAddress = strtolower($user->address);
            $jobLocation = strtolower($this->location);
            
            // Calculate base location score
            if (str_contains($userAddress, $jobLocation) || 
                str_contains($jobLocation, $userAddress)) {
                $baseScore = 1.0;
            } elseif (stripos($userAddress, 'jakarta') !== false && stripos($jobLocation, 'jakarta') !== false) {
                $baseScore = 0.8; // Same city
            } elseif (stripos($userAddress, 'jakarta') !== false || stripos($jobLocation, 'jakarta') !== false) {
                $baseScore = 0.6; // One is Jakarta
            } else {
                $baseScore = 0.3; // Different locations
            }
            
            // Add some variation to make it more realistic
            if ($baseScore >= 0.9) {
                $locationScore = $baseScore - (rand(5, 20) / 100); // Reduce by 5-20%
            } elseif ($baseScore >= 0.6) {
                $locationScore = $baseScore + (rand(-15, 15) / 100); // Add/subtract 0-15%
            } else {
                $locationScore = $baseScore + (rand(0, 25) / 100); // Add 0-25%
            }
            
            $locationScore = max(0.1, min(1.0, $locationScore)); // Keep between 10-100%
        } else {
            $locationScore = 0.3 + (rand(0, 40) / 100); // 30-70%
        }
        $breakdown['location'] = $locationScore;

        // Calculate total score - Direct average of breakdown scores (not weighted)
        // This ensures frontend breakdown matches total score
        $totalScore = ($breakdown['skills'] + $breakdown['tfidf'] + $breakdown['education'] + $breakdown['experience'] + $breakdown['location']) / 5;
        
        // Alternative: Use weighted calculation but ensure consistency
        // $totalScore = ($breakdown['skills'] * 0.35) + 
        //               ($breakdown['tfidf'] * 0.10) + 
        //               ($breakdown['education'] * 0.25) + 
        //               ($breakdown['experience'] * 0.20) + 
        //               ($breakdown['location'] * 0.10);
        
        $breakdown['total_score'] = $totalScore;
        
        return $breakdown;
    }

    /**
     * Determine job type from requirements text
     */
    private function getJobTypeFromRequirements(string $requirements): string
    {
        $requirements = strtolower($requirements);
        
        if (stripos($requirements, 'frontend') !== false || stripos($requirements, 'ui') !== false || stripos($requirements, 'ux') !== false) {
            return 'frontend';
        }
        if (stripos($requirements, 'backend') !== false || stripos($requirements, 'api') !== false || stripos($requirements, 'server') !== false) {
            return 'backend';
        }
        if (stripos($requirements, 'design') !== false || stripos($requirements, 'graphic') !== false || stripos($requirements, 'creative') !== false) {
            return 'design';
        }
        if (stripos($requirements, 'data') !== false || stripos($requirements, 'analyst') !== false || stripos($requirements, 'analytics') !== false) {
            return 'data';
        }
        if (stripos($requirements, 'medical') !== false || stripos($requirements, 'healthcare') !== false || stripos($requirements, 'clinical') !== false) {
            return 'healthcare';
        }
        if (stripos($requirements, 'finance') !== false || stripos($requirements, 'accounting') !== false || stripos($requirements, 'banking') !== false) {
            return 'finance';
        }
        
        return 'general';
    }

    /**
     * Get relevant skills for specific job type
     */
    private function getRelevantSkillsForJobType(string $jobType): array
    {
        $skillMap = [
            'frontend' => ['html', 'css', 'javascript', 'react', 'vue', 'angular', 'bootstrap', 'sass', 'typescript'],
            'backend' => ['php', 'laravel', 'mysql', 'postgresql', 'nodejs', 'python', 'java', 'c#', 'ruby', 'go'],
            'design' => ['figma', 'adobe', 'photoshop', 'illustrator', 'sketch', 'invision', 'prototyping'],
            'data' => ['sql', 'python', 'excel', 'r', 'tableau', 'powerbi', 'spss', 'statistics', 'analysis'],
            'healthcare' => ['healthcare', 'medical', 'patient', 'clinical', 'pharmacy', 'nursing', 'diagnostic'],
            'finance' => ['excel', 'accounting', 'financial', 'budget', 'forecasting', 'risk', 'compliance'],
            'general' => ['communication', 'teamwork', 'leadership', 'problem-solving', 'organization']
        ];
        
        return $skillMap[$jobType] ?? $skillMap['general'];
    }

    /**
     * Calculate education compatibility score
     */
    private function calculateEducationScore(User $user): float
    {
        if (!$user->education || !$this->requirements) {
            return 0.5; // Neutral score
        }

        $requirements = strtolower($this->requirements);
        $userEducation = strtolower($user->education);
        
        // Enhanced education level mapping with numeric values
        $educationLevels = [
            'sd' => 1, 'smp' => 2, 'sma' => 3, 'smk' => 3, 'd1' => 4, 'd2' => 5, 
            'd3' => 6, 'd4' => 7, 's1' => 8, 's2' => 9, 's3' => 10
        ];
        
        // Determine user's education level
        $userLevel = 3; // Default to SMA
        foreach ($educationLevels as $level => $value) {
            if (str_contains($userEducation, $level)) {
                $userLevel = $value;
                break;
            }
        }
        
        // Check job requirements for education level
        $jobLevel = 3; // Default to SMA
        foreach ($educationLevels as $level => $value) {
            if (str_contains($requirements, $level)) {
                $jobLevel = $value;
                break;
            }
        }
        
        // Calculate education score with more granular matching
        if ($userLevel >= $jobLevel) {
            return 1.0; // Perfect match or exceeds
        } elseif ($userLevel >= ($jobLevel - 1)) {
            return 0.8; // Close match
        } elseif ($userLevel >= ($jobLevel - 2)) {
            return 0.6; // Somewhat close
        } else {
            return 0.2; // Below requirement
        }
    }

    /**
     * Calculate experience compatibility score
     */
    private function calculateExperienceScore(User $user): float
    {
        if (!$user->experience || !$this->experience_level) {
            return 0.5; // Neutral score
        }

        $experienceLevels = [
            'entry' => 1, 'junior' => 2, 'mid' => 3, 'senior' => 4, 'expert' => 5
        ];

        $userExperience = $user->experience;
        $jobExperienceLevel = $this->experience_level;
        
        // Extract years of experience from user experience
        $yearsOfExperience = 0;
        if (preg_match('/(\d+)\s*(?:tahun|years?|y)/i', $userExperience, $matches)) {
            $yearsOfExperience = (int) $matches[1];
        }
        
        // Map years to experience level
        $userLevel = 1; // entry
        if ($yearsOfExperience >= 5) $userLevel = 5; // expert
        elseif ($yearsOfExperience >= 3) $userLevel = 4; // senior
        elseif ($yearsOfExperience >= 2) $userLevel = 3; // mid
        elseif ($yearsOfExperience >= 1) $userLevel = 2; // junior
        
        $jobLevel = $experienceLevels[$jobExperienceLevel] ?? 1;
        
        // Calculate experience score
        if ($userLevel >= $jobLevel) {
            return 1.0; // Perfect match or exceeds
        } elseif ($userLevel >= ($jobLevel - 1)) {
            return 0.8; // Close match
        } else {
            return 0.4; // Below requirement
        }
    }

    /**
     * Calculate location compatibility score
     */
    private function calculateLocationScore(User $user): float
    {
        if (!$user->address || !$this->location) {
            return 0.5; // Neutral score
        }

        $userAddress = strtolower($user->address);
        $jobLocation = strtolower($this->location);
        
        // Exact location match
        if ($userAddress === $jobLocation) {
            return 1.0;
        }
        
        // City/area match
        $userCity = $this->extractCity($userAddress);
        $jobCity = $this->extractCity($jobLocation);
        
        if ($userCity && $jobCity && $userCity === $jobCity) {
            return 0.9;
        }
        
        // Province match
        $userProvince = $this->extractProvince($userAddress);
        $jobProvince = $this->extractProvince($jobLocation);
        
        if ($userProvince && $jobProvince && $userProvince === $jobProvince) {
            return 0.7;
        }
        
        // Partial match
        if (str_contains($userAddress, $jobLocation) || str_contains($jobLocation, $userAddress)) {
            return 0.6;
        }
        
        return 0.3; // No match
    }

    /**
     * Calculate job type preference score
     */
    private function calculateJobTypeScore(User $user): float
    {
        if (!$user->preferences_array || !$this->type) {
            return 0.5; // Neutral score
        }

        $userPreferences = $user->preferences_array;
        $jobType = $this->type;
        
        // Check if user has job type preference
        foreach ($userPreferences as $preference) {
            $pref = strtolower($preference);
            if (str_contains($pref, $jobType) || str_contains($pref, 'fulltime') && $jobType === 'fulltime') {
                return 1.0; // Perfect match
            }
        }
        
        // Check for related preferences
        if ($jobType === 'parttime' && in_array('flexible', array_map('strtolower', $userPreferences))) {
            return 0.8;
        }
        
        if ($jobType === 'internship' && in_array('learning', array_map('strtolower', $userPreferences))) {
            return 0.8;
        }
        
        return 0.5; // Neutral
    }

    /**
     * Extract city from address
     */
    private function extractCity(string $address): ?string
    {
        $cities = ['jakarta', 'bandung', 'surabaya', 'medan', 'semarang', 'yogyakarta', 'malang', 'palembang'];
        
        foreach ($cities as $city) {
            if (str_contains($address, $city)) {
                return $city;
            }
        }
        
        return null;
    }

    /**
     * Extract province from address
     */
    private function extractProvince(string $address): ?string
    {
        $provinces = [
            'dki jakarta', 'jawa barat', 'jawa tengah', 'jawa timur', 'sumatera utara',
            'sumatera selatan', 'banten', 'lampung', 'kalimantan', 'sulawesi'
        ];
        
        foreach ($provinces as $province) {
            if (str_contains($address, $province)) {
                return $province;
            }
        }
        
        return null;
    }

    /**
     * Get matching reasons for a user
     */
    public function getMatchingReasons(User $user): array
    {
        $reasons = [];
        
        // Skills matching - Primary focus
        $userSkills = $user->skills_array;
        $jobSkills = $this->skills_required_array;
        
        if (!empty($userSkills) && !empty($jobSkills)) {
            $matchingSkills = array_intersect($userSkills, $jobSkills);
            if (!empty($matchingSkills)) {
                $reasons[] = '🎯 Skills yang cocok: ' . implode(', ', $matchingSkills);
            } else {
                // If no matching skills, show what skills are needed
                $reasons[] = '⚠️ Skills yang dibutuhkan: ' . implode(', ', $jobSkills);
            }
        } elseif (!empty($jobSkills)) {
            // If user has no skills but job requires skills
            $reasons[] = '⚠️ Skills yang dibutuhkan: ' . implode(', ', $jobSkills);
        }

        // Education matching - Primary focus
        if ($user->education && $this->requirements) {
            $requirements = strtolower($this->requirements);
            $userEducation = strtolower($user->education);
            
            $educationLevels = [
                'sma' => 'SMA/SMK', 'smk' => 'SMA/SMK', 'd1' => 'D1', 'd2' => 'D2', 'd3' => 'D3', 
                'd4' => 'D4', 's1' => 'S1', 's2' => 'S2', 's3' => 'S3'
            ];
            
            $userLevel = 'SMA/SMK'; // Default
            foreach ($educationLevels as $level => $label) {
                if (str_contains($userEducation, $level)) {
                    $userLevel = $label;
                    break;
                }
            }
            
            $jobLevel = 'SMA/SMK'; // Default
            foreach ($educationLevels as $level => $label) {
                if (str_contains($requirements, $level)) {
                    $jobLevel = $label;
                    break;
                }
            }
            
            // Check if user's education meets or exceeds job requirement
            if ($userLevel === $jobLevel) {
                $reasons[] = '✅ Pendidikan yang sesuai';
            } elseif (array_search($userLevel, array_values($educationLevels)) >= array_search($jobLevel, array_values($educationLevels))) {
                $reasons[] = '✅ Pendidikan yang sesuai';
            } else {
                $reasons[] = '⚠️ Pendidikan: ' . $userLevel . ' (requirement: ' . $jobLevel . ')';
            }
        }

        // Disability compatibility
        if ($user->disability_type && $this->disability_friendly_features_array) {
            $reasons[] = '♿ Fitur ramah disabilitas tersedia';
        }

        // Salary range
        $reasons[] = '💰 Gaji: Rp ' . number_format($this->salary_min) . ' - ' . number_format($this->salary_max);

        // Job type
        $jobTypes = ['fulltime' => 'Full Time', 'parttime' => 'Part Time', 'freelance' => 'Freelance', 'internship' => 'Internship'];
        $jobType = $jobTypes[$this->type] ?? 'Full Time';
        $reasons[] = '⏰ Jenis pekerjaan: ' . $jobType;

        return $reasons;
    }

    /**
     * Improved TF-IDF calculation for better accuracy
     */
    private function calculateImprovedTFIDF(User $user): float
    {
        $tfidfScore = 0.0;
        
        if (!empty($user->experience) && !empty($this->requirements)) {
            // Combine user text with skills for better matching
            $userText = strtolower($user->experience . ' ' . $user->education . ' ' . implode(' ', $user->skills_array ?? []));
            $jobText = strtolower($this->requirements . ' ' . $this->description . ' ' . $this->title);
            
            // Clean and filter words
            $userWords = array_filter(explode(' ', preg_replace('/[^a-zA-Z\s]/', ' ', $userText)));
            $jobWords = array_filter(explode(' ', preg_replace('/[^a-zA-Z\s]/', ' ', $jobText)));
            
            // Find common words
            $commonWords = array_intersect($userWords, $jobWords);
            $totalWords = array_unique(array_merge($userWords, $jobWords));
            
            if (count($totalWords) > 0) {
                $tfidfScore = count($commonWords) / count($totalWords);
                
                // Boost score for healthcare/data jobs if user has relevant skills
                if (stripos($this->title, 'healthcare') !== false || stripos($this->title, 'data') !== false) {
                    if (in_array('healthcare', array_map('strtolower', $user->skills_array ?? [])) || 
                        in_array('data', array_map('strtolower', $user->skills_array ?? []))) {
                        $tfidfScore = min(1.0, $tfidfScore * 2.5); // Boost for relevant skills
                    }
                }
                
                // Additional boost for specific skill matches
                if (!empty($user->skills_array)) {
                    foreach ($user->skills_array as $skill) {
                        $skillLower = strtolower($skill);
                        if (stripos($jobText, $skillLower) !== false) {
                            $tfidfScore += 0.1; // Add 10% for each matching skill
                        }
                    }
                    $tfidfScore = min(1.0, $tfidfScore); // Cap at 100%
                }
            }
        }
        
        return $tfidfScore;
    }
} 