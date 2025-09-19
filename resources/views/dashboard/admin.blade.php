@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Welcome Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg p-6 mb-8">
        <h1 class="text-3xl font-bold mb-2">Selamat Datang, {{ auth()->user()->name }}!</h1>
        <p class="text-blue-100">Kelola website dan hubungkan pelamar dengan mitra</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-users text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Users</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalUsers ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-building text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Active Mitra</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $activeMitra ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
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
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-file-alt text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Pending Applications</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $pendingApplications ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Quick Actions</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('admin.users') }}" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                <i class="fas fa-users text-blue-600 mr-3"></i>
                <span class="text-blue-900 font-medium">Kelola Users</span>
            </a>
            <a href="{{ route('admin.applications') }}" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                <i class="fas fa-file-alt text-green-600 mr-3"></i>
                <span class="text-green-900 font-medium">Review Applications</span>
            </a>
            <a href="{{ route('admin.jobs') }}" class="flex items-center p-4 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition-colors">
                <i class="fas fa-briefcase text-yellow-600 mr-3"></i>
                <span class="text-yellow-900 font-medium">Manage Jobs</span>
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
                        <span class="px-3 py-1 text-xs font-medium rounded-full {{ $application->status_badge_class }}">
                            {{ $application->status_text }}
                        </span>
                    </div>
                    @endforeach
                </div>
                <div class="mt-4">
                    <a href="{{ route('admin.applications') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                        View All Applications →
                    </a>
                </div>
            @else
                <p class="text-gray-500 text-center py-8">No recent applications</p>
            @endif
        </div>

        <!-- Recent Jobs -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Recent Job Postings</h2>
            @if(isset($recentJobs) && $recentJobs->count() > 0)
                <div class="space-y-4">
                    @foreach($recentJobs as $job)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <p class="font-medium text-gray-900">{{ $job->title }}</p>
                            <p class="text-sm text-gray-600">{{ $job->mitra->company_name }}</p>
                            <p class="text-xs text-gray-500">{{ $job->created_at->diffForHumans() }}</p>
                        </div>
                        <span class="px-3 py-1 text-xs font-medium rounded-full {{ $job->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($job->status) }}
                        </span>
                    </div>
                    @endforeach
                </div>
                <div class="mt-4">
                    <a href="{{ route('admin.jobs') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                        View All Jobs →
                    </a>
                </div>
            @else
                <p class="text-gray-500 text-center py-8">No recent job postings</p>
            @endif
        </div>
    </div>
</div>
@endsection 