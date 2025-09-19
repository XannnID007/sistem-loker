@extends('layouts.app')

@section('title', 'Mitra Dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Welcome Section -->
    <div class="bg-gradient-to-r from-green-600 to-blue-600 text-white rounded-lg p-6 mb-8">
        <h1 class="text-3xl font-bold mb-2">Selamat Datang, {{ auth()->user()->company_name }}!</h1>
        <p class="text-green-100">Kelola lowongan kerja dan terima aplikasi dari pelamar</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-briefcase text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Active Jobs</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $activeJobs ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-file-alt text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Applications</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalApplications ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-clock text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Pending Reviews</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $pendingReviews ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-eye text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Job Views</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $jobViews ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Quick Actions</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('jobs.create') }}" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                <i class="fas fa-plus text-green-600 mr-3"></i>
                <span class="text-green-900 font-medium">Post New Job</span>
            </a>
            <a href="{{ route('mitra.applications') }}" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                <i class="fas fa-file-alt text-blue-600 mr-3"></i>
                <span class="text-blue-900 font-medium">Review Applications</span>
            </a>
            <a href="{{ route('mitra.profile') }}" class="flex items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                <i class="fas fa-building text-purple-600 mr-3"></i>
                <span class="text-purple-900 font-medium">Company Profile</span>
            </a>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Applications -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Recent Applications</h2>
            @if(isset($recentApplications) && $recentApplications->count() > 0)
                <div class="space-y-4">
                    @foreach($recentApplications as $application)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <p class="font-medium text-gray-900">{{ $application->pelamar->name }}</p>
                            <p class="text-sm text-gray-600">{{ $application->job->title }}</p>
                            <p class="text-xs text-gray-500">{{ $application->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="text-right">
                            <span class="px-3 py-1 text-xs font-medium rounded-full {{ $application->status_badge_class }}">
                                {{ $application->status_text }}
                            </span>
                            <div class="mt-2">
                                <a href="{{ route('applications.show', $application->id) }}" class="text-blue-600 hover:text-blue-800 text-xs">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="mt-4">
                    <a href="{{ route('mitra.applications') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                        View All Applications →
                    </a>
                </div>
            @else
                <p class="text-gray-500 text-center py-8">No recent applications</p>
            @endif
        </div>

        <!-- Active Jobs -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Active Job Postings</h2>
            @if(isset($activeJobsList) && $activeJobsList->count() > 0)
                <div class="space-y-4">
                    @foreach($activeJobsList as $job)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <p class="font-medium text-gray-900">{{ $job->title }}</p>
                            <p class="text-sm text-gray-600">{{ $job->location }} • {{ ucfirst($job->type) }}</p>
                            <p class="text-xs text-gray-500">{{ $job->applications_count ?? 0 }} applications</p>
                        </div>
                        <div class="text-right">
                            <span class="px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                Active
                            </span>
                            <div class="mt-2">
                                <a href="{{ route('jobs.edit', $job->id) }}" class="text-blue-600 hover:text-blue-800 text-xs">
                                    Edit
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="mt-4">
                    <a href="{{ route('jobs.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                        View All Jobs →
                    </a>
                </div>
            @else
                <p class="text-gray-500 text-center py-8">No active job postings</p>
                <div class="text-center">
                    <a href="{{ route('jobs.create') }}" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        <i class="fas fa-plus mr-2"></i>
                        Post Your First Job
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Company Statistics -->
    <div class="bg-white rounded-lg shadow-md p-6 mt-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Company Statistics</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <p class="text-3xl font-bold text-blue-600">{{ $totalJobsPosted ?? 0 }}</p>
                <p class="text-sm text-gray-600">Total Jobs Posted</p>
            </div>
            <div class="text-center">
                <p class="text-3xl font-bold text-green-600">{{ $totalHires ?? 0 }}</p>
                <p class="text-sm text-gray-600">Successful Hires</p>
            </div>
            <div class="text-center">
                <p class="text-3xl font-bold text-purple-600">{{ $avgResponseTime ?? 'N/A' }}</p>
                <p class="text-sm text-gray-600">Avg Response Time</p>
            </div>
        </div>
    </div>
</div>
@endsection 