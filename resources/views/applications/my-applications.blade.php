@extends('layouts.app')

@section('title', 'My Applications')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">My Applications</h1>
        <p class="text-gray-600">Track your job applications and their status</p>
    </div>

    <!-- Application Stats -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="text-center">
                <p class="text-3xl font-bold text-blue-600">{{ $totalApplications ?? 0 }}</p>
                <p class="text-sm text-gray-600">Total Applications</p>
            </div>
            <div class="text-center">
                <p class="text-3xl font-bold text-yellow-600">{{ $pendingApplications ?? 0 }}</p>
                <p class="text-sm text-gray-600">Pending Review</p>
            </div>
            <div class="text-center">
                <p class="text-3xl font-bold text-green-600">{{ $acceptedApplications ?? 0 }}</p>
                <p class="text-sm text-gray-600">Accepted</p>
            </div>
            <div class="text-center">
                <p class="text-3xl font-bold text-red-600">{{ $rejectedApplications ?? 0 }}</p>
                <p class="text-sm text-gray-600">Rejected</p>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <form method="GET" action="{{ route('applications.my-applications') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" id="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="reviewed" {{ request('status') == 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                        <option value="shortlisted" {{ request('status') == 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                        <option value="interviewed" {{ request('status') == 'interviewed' ? 'selected' : '' }}>Interviewed</option>
                        <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Accepted</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                
                <div>
                    <label for="job_type" class="block text-sm font-medium text-gray-700 mb-1">Job Type</label>
                    <select name="job_type" id="job_type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">All Types</option>
                        <option value="fulltime" {{ request('job_type') == 'fulltime' ? 'selected' : '' }}>Full Time</option>
                        <option value="parttime" {{ request('job_type') == 'parttime' ? 'selected' : '' }}>Part Time</option>
                        <option value="freelance" {{ request('job_type') == 'freelance' ? 'selected' : '' }}>Freelance</option>
                        <option value="internship" {{ request('job_type') == 'internship' ? 'selected' : '' }}>Internship</option>
                    </select>
                </div>
                
                <div>
                    <label for="date_range" class="block text-sm font-medium text-gray-700 mb-1">Date Range</label>
                    <select name="date_range" id="date_range" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">All Time</option>
                        <option value="week" {{ request('date_range') == 'week' ? 'selected' : '' }}>This Week</option>
                        <option value="month" {{ request('date_range') == 'month' ? 'selected' : '' }}>This Month</option>
                        <option value="quarter" {{ request('date_range') == 'quarter' ? 'selected' : '' }}>This Quarter</option>
                        <option value="year" {{ request('date_range') == 'year' ? 'selected' : '' }}>This Year</option>
                    </select>
                </div>
            </div>
            
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <i class="fas fa-search mr-2"></i>Filter
                    </button>
                    <a href="{{ route('applications.my-applications') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                        Clear
                    </a>
                </div>
                
                <div class="text-sm text-gray-600">
                    {{ $applications->total() }} applications found
                </div>
            </div>
        </form>
    </div>

    <!-- Applications List -->
    @if($applications->count() > 0)
        <div class="space-y-6">
            @foreach($applications as $application)
            <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-200">
                <div class="p-6">
                    <!-- Application Header -->
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-gray-900 mb-2">
                                <a href="{{ route('jobs.show', $application->job->id) }}" class="hover:text-blue-600">
                                    {{ $application->job->title }}
                                </a>
                            </h3>
                            <p class="text-gray-600 font-medium">{{ $application->job->mitra->company_name }}</p>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full {{ $application->status_badge_class }}">
                                {{ $application->status_text }}
                            </span>
                            <p class="text-sm text-gray-500 mt-1">Applied {{ $application->created_at->diffForHumans() }}</p>
                        </div>
                    </div>

                    <!-- Job Details -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-map-marker-alt mr-2 text-blue-500"></i>
                            {{ $application->job->location }}
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-clock mr-2 text-green-500"></i>
                            {{ ucfirst($application->job->type) }}
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-user mr-2 text-purple-500"></i>
                            {{ ucfirst($application->job->experience_level) }}
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-money-bill-wave mr-2 text-yellow-500"></i>
                            @if($application->job->salary_min && $application->job->salary_max)
                                {{ $application->job->salary_min }} - {{ $application->job->salary_max }}
                            @else
                                Salary not specified
                            @endif
                        </div>
                    </div>

                    <!-- Application Timeline -->
                    <div class="mb-4">
                        <div class="flex items-center space-x-4 text-sm">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-blue-500 rounded-full mr-2"></div>
                                <span class="text-gray-600">Applied</span>
                                <span class="text-gray-400 ml-1">{{ $application->created_at->format('M d, Y') }}</span>
                            </div>
                            
                            @if($application->reviewed_at)
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-yellow-500 rounded-full mr-2"></div>
                                <span class="text-gray-600">Reviewed</span>
                                <span class="text-gray-400 ml-1">{{ $application->reviewed_at->format('M d, Y') }}</span>
                            </div>
                            @endif
                            
                            @if($application->interview_scheduled_at)
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                                <span class="text-gray-600">Interview Scheduled</span>
                                <span class="text-gray-400 ml-1">{{ $application->interview_scheduled_at->format('M d, Y') }}</span>
                            </div>
                            @endif
                            
                            @if($application->status == 'accepted')
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                                <span class="text-green-600 font-medium">Accepted</span>
                            </div>
                            @elseif($application->status == 'rejected')
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-red-500 rounded-full mr-2"></div>
                                <span class="text-red-600 font-medium">Rejected</span>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Notes (if any) -->
                    @if($application->admin_notes || $application->mitra_notes)
                    <div class="mb-4 p-4 bg-gray-50 rounded-lg">
                        <h4 class="text-sm font-medium text-gray-700 mb-2">Notes from Company:</h4>
                        @if($application->mitra_notes)
                            <p class="text-sm text-gray-600">{{ $application->mitra_notes }}</p>
                        @elseif($application->admin_notes)
                            <p class="text-sm text-gray-600">{{ $application->admin_notes }}</p>
                        @endif
                    </div>
                    @endif

                    <!-- Application Footer -->
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-calendar mr-1"></i>
                            Last updated {{ $application->updated_at->diffForHumans() }}
                        </div>
                        <div class="flex space-x-2">
                            <a href="{{ route('jobs.show', $application->job->id) }}" class="px-3 py-1 bg-blue-100 text-blue-800 text-xs rounded-full hover:bg-blue-200">
                                View Job
                            </a>
                            <a href="{{ route('applications.show', $application->id) }}" class="px-3 py-1 bg-gray-100 text-gray-700 text-xs rounded-full hover:bg-gray-200">
                                View Details
                            </a>
                            @if($application->status == 'accepted')
                                <span class="px-3 py-1 bg-green-100 text-green-800 text-xs rounded-full">
                                    <i class="fas fa-check mr-1"></i>Congratulations!
                                </span>
                            @elseif($application->status == 'rejected')
                                <span class="px-3 py-1 bg-red-100 text-red-800 text-xs rounded-full">
                                    <i class="fas fa-times mr-1"></i>Not Selected
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $applications->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <i class="fas fa-file-alt text-4xl text-gray-400 mb-4"></i>
            <h3 class="text-xl font-bold text-gray-900 mb-2">No applications found</h3>
            <p class="text-gray-600 mb-4">
                @if(request('status') || request('job_type') || request('date_range'))
                    No applications match your current filters.
                @else
                    You haven't applied to any jobs yet. Start exploring job opportunities!
                @endif
            </p>
            <div class="flex justify-center space-x-4">
                @if(request('status') || request('job_type') || request('date_range'))
                    <a href="{{ route('applications.my-applications') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        <i class="fas fa-refresh mr-2"></i>Clear Filters
                    </a>
                @else
                    <a href="{{ route('jobs.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        <i class="fas fa-search mr-2"></i>Browse Jobs
                    </a>
                    <a href="{{ route('jobs.recommendations') }}" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                        <i class="fas fa-star mr-2"></i>View Recommendations
                    </a>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection 