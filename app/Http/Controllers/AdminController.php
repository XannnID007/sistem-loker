<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Job;
use App\Models\Application;
use App\Models\Recommendation;
use App\Services\RecommendationService;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin');
    }

    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_jobs' => Job::count(),
            'total_mitra' => User::where('role', 'mitra')->count(),
            'total_pelamar' => User::where('role', 'pelamar')->count(),
            'active_jobs' => Job::where('status', 'active')->count(),
        ];

        $recent_applications = Application::with(['pelamar', 'job.mitra'])
            ->latest()
            ->take(5)
            ->get();

        $recent_jobs = Job::with('mitra')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_applications', 'recent_jobs'));
    }

    public function users(Request $request)
    {
        $query = User::withCount(['applications', 'jobs']);
        
        // Filter berdasarkan role
        if ($request->has('role') && $request->role !== 'all') {
            $query->where('role', $request->role);
        }
        
        $users = $query->latest()->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function showUser(User $user)
    {
        // Load relasi yang diperlukan
        $user->load(['applications.job.mitra', 'jobs']);
        
        return view('admin.users.show', compact('user'));
    }

    public function deleteUser(User $user)
    {
        try {
            // Hapus user dan data terkait
            $user->delete();
            
            return redirect()->route('admin.users')->with('success', 'Pengguna berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('admin.users')->with('error', 'Gagal menghapus pengguna. Silakan coba lagi.');
        }
    }

    public function statistics()
    {
        $totalUsers = User::count();
        $totalJobs = Job::count();
        $totalMitra = User::where('role', 'mitra')->count();
        $totalPelamar = User::where('role', 'pelamar')->count();
        $activeJobs = Job::where('status', 'active')->count();

        // Statistik jenis lowongan
        $jobTypeStats = Job::selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            ->get();

        // Top 5 mitra berdasarkan jumlah lowongan
        $topMitra = User::where('role', 'mitra')
            ->withCount('jobs')
            ->orderBy('jobs_count', 'desc')
            ->take(5)
            ->get();

        // Top 5 pelamar berdasarkan jumlah lamaran
        $topPelamar = User::where('role', 'pelamar')
            ->withCount('applications')
            ->orderBy('applications_count', 'desc')
            ->take(5)
            ->get();

        return view('admin.statistics', compact(
            'totalUsers',
            'totalJobs', 
            'totalMitra',
            'totalPelamar',
            'activeJobs',
            'jobTypeStats',
            'topMitra',
            'topPelamar'
        ));
    }
} 