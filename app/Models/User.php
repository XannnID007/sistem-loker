<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'profile_picture',
        
        // Fields for pelamar (job seekers)
        'disability_type',
        'disability_description',
        'skills',
        'experience',
        'education',
        'certificates',
        'preferences',
        
        // Fields for mitra (partners)
        'company_name',
        'company_description',
        'company_logo',
        'company_website',
        'contact_person',
        'contact_phone',
        'contact_email',
        'npwp',
        'business_field',
        'company_address',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'skills' => 'array',
        'certificates' => 'array',
        'preferences' => 'array',
    ];

    /**
     * Check if user is admin
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is mitra
     */
    public function isMitra()
    {
        return $this->role === 'mitra';
    }

    /**
     * Check if user is pelamar
     */
    public function isPelamar()
    {
        return $this->role === 'pelamar';
    }

    /**
     * Check if user has specific role
     */
    public function hasRole($role)
    {
        return $this->role === $role;
    }

    /**
     * Get jobs posted by this user (for mitra)
     */
    public function jobs()
    {
        return $this->hasMany(Job::class, 'mitra_id');
    }

    /**
     * Get applications submitted by this user (for pelamar)
     */
    public function applications()
    {
        return $this->hasMany(Application::class, 'pelamar_id');
    }

    /**
     * Get recommendations for this user (for pelamar)
     */
    public function recommendations()
    {
        return $this->hasMany(Recommendation::class, 'user_id');
    }

    /**
     * Get saved jobs for this user (for pelamar)
     */
    public function savedJobs()
    {
        return $this->belongsToMany(Job::class, 'saved_jobs', 'user_id', 'job_id')->withTimestamps();
    }

    /**
     * Get skills as array
     */
    public function getSkillsArrayAttribute()
    {
        if (is_array($this->skills)) {
            return $this->skills;
        }
        
        if (is_string($this->skills)) {
            $decoded = json_decode($this->skills, true);
            return is_array($decoded) ? $decoded : [];
        }
        
        return [];
    }

    /**
     * Get certificates as array
     */
    public function getCertificatesArrayAttribute()
    {
        return is_array($this->certificates) ? $this->certificates : [];
    }

    /**
     * Get preferences as array
     */
    public function getPreferencesArrayAttribute()
    {
        return is_array($this->preferences) ? $this->preferences : [];
    }
}
