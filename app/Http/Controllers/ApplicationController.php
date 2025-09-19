<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    /**
     * Display a listing of applications for admin
     */
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (!Auth::user()->isAdmin() && !Auth::user()->isMitra()) {
            return redirect()->route('pelamar.dashboard')->with('error', 'Akses ditolak.');
        }

        $query = Application::with(['job.mitra', 'pelamar']);

        // Apply filters
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        if ($request->filled('job_id')) {
            $query->where('job_id', $request->job_id);
        }

        $applications = $query->latest()->paginate(20);

        return view('applications.index', compact('applications'));
    }

    /**
     * Display applications for a specific job (mitra view)
     */
    public function jobApplications(Job $job)
    {
        if (!Auth::user()->isMitra()) {
            return redirect()->route('pelamar.dashboard')->with('error', 'Anda tidak memiliki akses untuk melihat lamaran ini.');
        }

        $applications = $job->applications()->with('pelamar')->latest()->paginate(20);

        return view('applications.job-applications', compact('job', 'applications'));
    }

    /**
     * Display user's own applications
     */
    public function myApplications()
    {
        if (!Auth::user()->isPelamar()) {
            return redirect()->route('pelamar.dashboard')->with('error', 'Hanya pelamar yang dapat melihat lamaran mereka.');
        }

        $applications = Auth::user()->applications()->with('job.mitra')->latest()->paginate(20);

        return view('applications.my-applications', compact('applications'));
    }

    /**
     * Show the specified application
     */
    public function show(Application $application)
    {
        // Check access rights
        if (Auth::user()->isAdmin() || 
            Auth::id() === $application->pelamar_id || 
            Auth::id() === $application->job->mitra_id) {
            
            $application->load(['job.mitra', 'pelamar']);
            return view('applications.show', compact('application'));
        }

        return redirect()->route('pelamar.dashboard')->with('error', 'Anda tidak memiliki akses untuk melihat lamaran ini.');
    }

    /**
     * Update application status (admin/mitra only)
     */
    public function updateStatus(Request $request, Application $application)
    {
        $user = Auth::user();
        
        if (!Auth::user()->isMitra() || Auth::id() !== $application->job->mitra_id) {
            return redirect()->route('pelamar.dashboard')->with('error', 'Akses ditolak.');
        }

        $request->validate([
            'status' => 'required|in:pending,reviewed,shortlisted,interviewed,accepted,rejected',
            'notes' => 'nullable|string',
        ]);

        $data = [
            'status' => $request->status,
        ];

        // Add notes based on user role
        if ($user->isAdmin()) {
            $data['admin_notes'] = $request->notes;
        } else {
            $data['mitra_notes'] = $request->notes;
        }

        // Set reviewed_at if status is being changed from pending
        if ($application->status === 'pending' && $request->status !== 'pending') {
            $data['reviewed_at'] = now();
        }

        $application->update($data);

        return redirect()->back()->with('success', 'Status lamaran berhasil diperbarui!');
    }

    /**
     * Schedule interview
     */
    public function scheduleInterview(Request $request, Application $application)
    {
        $user = Auth::user();
        
        if (!$user->isAdmin() && $user->id !== $application->job->mitra_id) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk menjadwalkan interview.');
        }

        $request->validate([
            'interview_scheduled_at' => 'required|date|after:now',
            'notes' => 'nullable|string',
        ]);

        $application->update([
            'status' => 'interviewed',
            'interview_scheduled_at' => $request->interview_scheduled_at,
            'mitra_notes' => $request->notes,
        ]);

        return redirect()->back()->with('success', 'Interview berhasil dijadwalkan!');
    }

    /**
     * Download resume
     */
    public function downloadResume(Application $application)
    {
        $user = Auth::user();
        
        if (!$user->isAdmin() && $user->id !== $application->pelamar_id && $user->id !== $application->job->mitra_id) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk mengunduh resume ini.');
        }

        if (!$application->resume_file) {
            return redirect()->back()->with('error', 'Resume tidak tersedia.');
        }

        $path = storage_path('app/public/' . $application->resume_file);
        
        if (!file_exists($path)) {
            return redirect()->back()->with('error', 'File resume tidak ditemukan.');
        }

        return response()->download($path);
    }

    /**
     * Get application statistics
     */
    public function statistics()
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak.');
        }

        $stats = [
            'total_applications' => Application::count(),
            'pending_applications' => Application::pending()->count(),
            'reviewed_applications' => Application::reviewed()->count(),
            'accepted_applications' => Application::where('status', 'accepted')->count(),
            'rejected_applications' => Application::where('status', 'rejected')->count(),
            'interviewed_applications' => Application::where('status', 'interviewed')->count(),
        ];

        // Monthly applications chart data
        $monthlyApplications = Application::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('applications.statistics', compact('stats', 'monthlyApplications'));
    }
} 