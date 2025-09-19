<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'pelamar_id',
        'cover_letter',
        'resume_file',
        'additional_info',
        'disability_type',
        'accessibility_needs',
        'status',
        'admin_notes',
        'mitra_notes',
        'reviewed_at',
        'interview_scheduled_at',
        'interview_type',
        'interview_date',
        'interview_time',
        'interview_duration',
        'interview_location',
        'interviewer_name',
        'interview_instructions',
        'interview_notes',
        'interview_status',
        'interview_confirmed_at',
        'interview_completed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'interview_scheduled_at' => 'datetime',
    ];

    /**
     * Get the job for this application
     */
    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    /**
     * Get the pelamar for this application
     */
    public function pelamar()
    {
        return $this->belongsTo(User::class, 'pelamar_id');
    }

    /**
     * Scope for applications by status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope for pending applications
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for reviewed applications
     */
    public function scopeReviewed($query)
    {
        return $query->where('status', '!=', 'pending');
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeClassAttribute()
    {
        return match($this->status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'reviewed' => 'bg-blue-100 text-blue-800',
            'shortlisted' => 'bg-green-100 text-green-800',
            'interviewed' => 'bg-purple-100 text-purple-800',
            'accepted' => 'bg-green-100 text-green-800',
            'rejected' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Get status text in Indonesian
     */
    public function getStatusTextAttribute()
    {
        return match($this->status) {
            'pending' => 'Menunggu Review',
            'reviewed' => 'Sudah Direview',
            'shortlisted' => 'Shortlist',
            'interviewed' => 'Diinterview',
            'accepted' => 'Diterima',
            'rejected' => 'Ditolak',
            default => 'Unknown',
        };
    }
} 