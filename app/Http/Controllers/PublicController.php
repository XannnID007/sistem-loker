<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\User;
use App\Models\Recommendation;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        // Get real-time statistics
        $totalMitra = User::where('role', 'mitra')->where('status', 'active')->count();
        $totalLowongan = Job::where('status', 'active')->count();
        
        // Show recent job listings for all users (logged-in or not)
        $recentJobs = Job::with('mitra')
            ->where('status', 'active')
            ->latest()
            ->take(8)
            ->get();
        
        return view('welcome', compact('recentJobs', 'totalMitra', 'totalLowongan'));
    }

    public function searchJobs(Request $request)
    {
        $query = Job::with('mitra')->where('status', 'active');

        // Search by title
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Filter by location
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        // Filter by job type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by experience
        if ($request->filled('experience')) {
            $query->where('experience_level', $request->experience);
        }

        // Handle sorting
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'salary_high':
                $query->orderBy('salary_max', 'desc');
                break;
            case 'salary_low':
                $query->orderBy('salary_min', 'asc');
                break;
            case 'deadline':
                $query->orderBy('deadline', 'asc');
                break;
            case 'latest':
            default:
                $query->latest();
                break;
        }

        $jobs = $query->paginate(12);

        return view('public.jobs.search', compact('jobs'));
    }



    public function searchCompanies(Request $request)
    {
        $query = User::where('role', 'mitra')->where('status', 'active');

        // Search by company name
        if ($request->filled('search')) {
            $query->where('company_name', 'like', '%' . $request->search . '%');
        }

        // Filter by location - menggunakan company_address sebagai field lokasi
        if ($request->filled('location')) {
            $query->where('company_address', 'like', '%' . $request->location . '%');
        }

        $companies = $query->latest()->paginate(12);

        return view('public.companies.search', compact('companies'));
    }



    public function showMitraProfile($id)
    {
        $mitra = User::where('role', 'mitra')
                     ->where('status', 'active')
                     ->findOrFail($id);
        
        $jobs = Job::where('mitra_id', $id)
                   ->where('status', 'active')
                   ->latest()
                   ->paginate(10);

        return view('public.mitra.profile', compact('mitra', 'jobs'));
    }

    public function homeSearch(Request $request)
    {
        $query = Job::with('mitra')->where('status', 'active');

        // Search by title
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Filter by location
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        // Filter by job type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by experience
        if ($request->filled('experience')) {
            $query->where('experience_level', $request->experience);
        }

        // Filter by disability friendly
        if ($request->filled('disability_friendly')) {
            $query->whereNotNull('disability_friendly_features');
        }

        // Handle sorting
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'salary_high':
                $query->orderBy('salary_max', 'desc');
                break;
            case 'salary_low':
                $query->orderBy('salary_min', 'asc');
                break;
            case 'deadline':
                $query->orderBy('deadline', 'asc');
                break;
            case 'latest':
            default:
                $query->latest();
                break;
        }

        $jobs = $query->paginate(12);

        return view('public.jobs.search', compact('jobs'));
    }
} 