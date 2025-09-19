<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\Application;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MitraController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:mitra');
    }

    public function dashboard()
    {
        $user = Auth::user();
        
        $stats = [
            'active_jobs' => Job::where('mitra_id', $user->id)->where('status', 'active')->count(),
            'total_jobs' => Job::where('mitra_id', $user->id)->count(),
            'total_applications' => Application::whereHas('job', function($query) use ($user) {
                $query->where('mitra_id', $user->id);
            })->count(),
            'pending_applications' => Application::whereHas('job', function($query) use ($user) {
                $query->where('mitra_id', $user->id);
            })->where('status', 'pending')->count(),
        ];

        $recent_applications = Application::whereHas('job', function($query) use ($user) {
            $query->where('mitra_id', $user->id);
        })->with(['job', 'pelamar'])
        ->latest()
        ->take(5)
        ->get();

        $active_jobs = Job::where('mitra_id', $user->id)
            ->where('status', 'active')
            ->withCount('applications')
            ->latest()
            ->take(5)
            ->get();

        return view('mitra.dashboard', compact('stats', 'recent_applications', 'active_jobs'));
    }

    public function jobs()
    {
        $user = Auth::user();
        $jobs = Job::where('mitra_id', $user->id)
            ->withCount('applications')
            ->latest()
            ->paginate(15);

        return view('mitra.jobs.index', compact('jobs'));
    }

    public function createJob()
    {
        return view('mitra.jobs.create');
    }

    public function storeJob(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:fulltime,parttime',
            'location' => 'required|string|max:255',
            'experience_level' => 'required|in:entry,junior,mid,senior,expert',
            'education_level' => 'nullable|in:sd,smp,sma,d3,s1,s2,s3',
            'max_applicants' => 'required|integer|min:1',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'responsibilities' => 'required|string',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0',
            'skills_required' => 'nullable|string',
            'benefits' => 'nullable|string',
            'disability_friendly_features' => 'nullable|string',
            'deadline' => 'nullable|date|after:today',
        ]);

        $job = Job::create([
            'mitra_id' => Auth::id(),
            'title' => $request->title,
            'type' => $request->type,
            'location' => $request->location,
            'experience_level' => $request->experience_level,
            'education_level' => $request->education_level,
            'max_applicants' => $request->max_applicants,
            'description' => $request->description,
            'requirements' => $request->requirements,
            'responsibilities' => $request->responsibilities,
            'salary_min' => $request->salary_min,
            'salary_max' => $request->salary_max,
            'skills_required' => $request->skills_required,
            'benefits' => $request->benefits,
            'disability_friendly_features' => $request->disability_friendly_features,
            'deadline' => $request->deadline,
            'status' => 'active',
        ]);

        return redirect()->route('mitra.jobs.index')->with('success', 'Lowongan berhasil dibuat!');
    }

    public function editJob(Job $job)
    {
        if ($job->mitra_id !== Auth::id()) {
            abort(403);
        }

        return view('mitra.jobs.edit', compact('job'));
    }

    public function updateJob(Request $request, Job $job)
    {
        if ($job->mitra_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:fulltime,parttime',
            'location' => 'required|string|max:255',
            'experience_level' => 'required|in:entry,junior,mid,senior,expert',
            'education_level' => 'nullable|in:sd,smp,sma,d3,s1,s2,s3',
            'max_applicants' => 'required|integer|min:1',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'responsibilities' => 'required|string',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0',
            'skills_required' => 'nullable|string',
            'benefits' => 'nullable|string',
            'disability_friendly_features' => 'nullable|string',
            'deadline' => 'nullable|date',
            'status' => 'required|in:active,inactive',
        ]);

        $job->update($request->all());

        return redirect()->route('mitra.jobs.index')->with('success', 'Lowongan berhasil diperbarui!');
    }

    public function deleteJob(Job $job)
    {
        if ($job->mitra_id !== Auth::id()) {
            abort(403);
        }

        $job->delete();

        return redirect()->route('mitra.jobs.index')->with('success', 'Lowongan berhasil dihapus!');
    }

    public function applications()
    {
        $user = Auth::user();
        $applications = Application::whereHas('job', function($query) use ($user) {
            $query->where('mitra_id', $user->id);
        })->with(['job', 'pelamar'])
        ->latest()
        ->paginate(15);

        return view('mitra.applications.index', compact('applications'));
    }

    public function showApplication(Application $application)
    {
        if ($application->job->mitra_id !== Auth::id()) {
            abort(403);
        }

        return view('mitra.applications.show', compact('application'));
    }

    public function updateApplicationStatus(Request $request, Application $application)
    {
        if ($application->job->mitra_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,reviewed,accepted,rejected',
            'notes' => 'nullable|string',
        ]);

        $application->update([
            'status' => $request->status,
            'notes' => $request->notes,
        ]);

        return redirect()->back()->with('success', 'Status lamaran berhasil diperbarui!');
    }

    public function profile()
    {
        $user = Auth::user();
        return view('mitra.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'email' => 'required|email|unique:users,email,' . $user->id,
            'company_name' => 'required|string|max:255',
            'npwp' => 'required|string|max:50',
            'business_field' => 'required|string|max:100',
            'company_address' => 'required|string',
            'contact_phone' => 'required|string|max:20',
            'company_description' => 'nullable|string',
            'company_website' => 'nullable|url',
            'company_logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except(['company_logo']);

        if ($request->hasFile('company_logo')) {
            $data['company_logo'] = $request->file('company_logo')->store('company_logos', 'public');
        }

        $user->update($data);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function downloadResume(Application $application)
    {
        if ($application->job->mitra_id !== Auth::id()) {
            abort(403);
        }

        if (!$application->resume_file) {
            abort(404, 'Resume tidak ditemukan');
        }

        $path = storage_path('app/public/' . $application->resume_file);
        
        if (!file_exists($path)) {
            abort(404, 'File resume tidak ditemukan');
        }

        return response()->download($path, 'resume_' . $application->pelamar->name . '.pdf');
    }

    public function viewResume(Application $application)
    {
        if ($application->job->mitra_id !== Auth::id()) {
            abort(403);
        }

        if (!$application->resume_file) {
            abort(404, 'Resume tidak ditemukan');
        }

        $path = storage_path('app/public/' . $application->resume_file);
        
        if (!file_exists($path)) {
            abort(404, 'File resume tidak ditemukan');
        }

        $mimeType = mime_content_type($path);
        
        return response()->file($path, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . basename($application->resume_file) . '"'
        ]);
    }

    public function scheduleInterview(Request $request, Application $application)
    {
        \Log::info('Schedule Interview Request', [
            'application_id' => $application->id,
            'request_data' => $request->all(),
            'user_id' => Auth::id()
        ]);

        if ($application->job->mitra_id !== Auth::id()) {
            \Log::error('Unauthorized access attempt', [
                'application_id' => $application->id,
                'user_id' => Auth::id(),
                'job_mitra_id' => $application->job->mitra_id
            ]);
            abort(403);
        }

        // Check if interview is already scheduled
        if ($application->interview_status && $application->interview_status !== 'cancelled') {
            \Log::warning('Interview already scheduled', [
                'application_id' => $application->id,
                'interview_status' => $application->interview_status
            ]);
            return redirect()->back()->with('error', 'Interview sudah dijadwalkan sebelumnya!');
        }

        try {
            $validatedData = $request->validate([
                'interview_type' => 'required|in:online,offline,phone',
                'interview_date' => 'required|date|after_or_equal:today',
                'interview_time' => 'required',
                'interview_duration' => 'required|integer|min:15|max:240',
                'interview_location' => 'required|string|max:255',
                'interviewer_name' => 'required|string|max:255',
                'interview_instructions' => 'nullable|string|max:2000',
                'interview_notes' => 'nullable|string|max:2000',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation failed', [
                'errors' => $e->errors(),
                'request_data' => $request->all()
            ]);
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput()
                ->with('error', 'Data yang dimasukkan tidak valid. Silakan periksa kembali.');
        }

        // Update application with interview details
        try {
            // Use database transaction for data integrity
            \DB::transaction(function () use ($application, $validatedData) {
                $updateData = [
                    'interview_type' => $validatedData['interview_type'],
                    'interview_date' => $validatedData['interview_date'],
                    'interview_time' => $validatedData['interview_time'],
                    'interview_duration' => (int) $validatedData['interview_duration'],
                    'interview_location' => $validatedData['interview_location'],
                    'interviewer_name' => $validatedData['interviewer_name'],
                    'interview_instructions' => $validatedData['interview_instructions'] ?? null,
                    'interview_notes' => $validatedData['interview_notes'] ?? null,
                    'interview_status' => 'scheduled',
                    'interview_scheduled_at' => now(),
                    'status' => 'interviewed', // Update application status
                ];

                \Log::info('Updating application with interview data', [
                    'application_id' => $application->id,
                    'update_data' => $updateData
                ]);

                $application->update($updateData);
                
                // Force refresh to ensure data is saved
                $application->refresh();
                
                \Log::info('Interview scheduled successfully', [
                    'application_id' => $application->id,
                    'interview_status' => $application->interview_status,
                    'interview_date' => $application->interview_date,
                    'interview_time' => $application->interview_time
                ]);
            });

        } catch (\Exception $e) {
            \Log::error('Failed to update application', [
                'application_id' => $application->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()->with('error', 'Gagal menjadwalkan interview: ' . $e->getMessage());
        }

        // TODO: Send email notification to candidate
        // TODO: Send calendar invitation
        // TODO: Create calendar event

        return redirect()->back()->with('success', 'Interview berhasil dijadwalkan! Data telah tersimpan dengan baik.');
    }

    public function completeInterview(Request $request, Application $application)
    {
        if ($application->job->mitra_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'interview_result' => 'required|in:accepted,rejected',
            'interview_feedback' => 'nullable|string',
            'final_notes' => 'nullable|string',
        ]);

        // Update interview status to completed
        $application->update([
            'interview_status' => 'completed',
            'interview_completed_at' => now(),
            'status' => $request->interview_result, // accepted or rejected
            'mitra_notes' => $request->final_notes, // Use mitra_notes instead of notes
        ]);

        $resultMessage = $request->interview_result === 'accepted' 
            ? 'Selamat! Anda telah diterima untuk posisi ini.' 
            : 'Terima kasih atas partisipasi Anda dalam proses rekrutmen.';

        return redirect()->back()->with('success', 'Interview telah diselesaikan! Status lamaran berhasil diperbarui.');
    }
} 