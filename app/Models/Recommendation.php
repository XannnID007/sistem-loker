<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recommendation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'job_id',
        'similarity_score',
        'matching_reasons',
        'is_viewed',
        'is_applied',
        'viewed_at',
    ];

    protected $casts = [
        'matching_reasons' => 'array',
        'is_viewed' => 'boolean',
        'is_applied' => 'boolean',
        'viewed_at' => 'datetime',
    ];

    /**
     * Get the user for this recommendation
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the job for this recommendation
     */
    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    /**
     * Scope for recommendations by similarity score
     */
    public function scopeBySimilarity($query, $minScore = 0.5)
    {
        return $query->where('similarity_score', '>=', $minScore);
    }

    /**
     * Scope for unviewed recommendations
     */
    public function scopeUnviewed($query)
    {
        return $query->where('is_viewed', false);
    }

    /**
     * Scope for viewed recommendations
     */
    public function scopeViewed($query)
    {
        return $query->where('is_viewed', true);
    }

    /**
     * Scope for applied recommendations
     */
    public function scopeApplied($query)
    {
        return $query->where('is_applied', true);
    }

    /**
     * Mark recommendation as viewed
     */
    public function markAsViewed()
    {
        $this->update([
            'is_viewed' => true,
            'viewed_at' => now(),
        ]);
    }

    /**
     * Mark recommendation as applied
     */
    public function markAsApplied()
    {
        $this->update([
            'is_applied' => true,
        ]);
    }

    /**
     * Get similarity percentage
     */
    public function getSimilarityPercentageAttribute()
    {
        return round($this->similarity_score * 100, 1);
    }

    /**
     * Get similarity badge class
     */
    public function getSimilarityBadgeClassAttribute()
    {
        if ($this->similarity_score >= 0.8) {
            return 'bg-green-100 text-green-800';
        } elseif ($this->similarity_score >= 0.6) {
            return 'bg-blue-100 text-blue-800';
        } elseif ($this->similarity_score >= 0.4) {
            return 'bg-yellow-100 text-yellow-800';
        } else {
            return 'bg-gray-100 text-gray-800';
        }
    }
} 