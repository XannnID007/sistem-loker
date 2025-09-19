@extends('layouts.app')

@section('title', 'Job Listings')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Job Listings</h1>
        <p class="text-gray-600">Temukan pekerjaan yang sesuai dengan kemampuan dan kebutuhan Anda</p>
    </div>

    <!-- Search and Filters -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <form method="GET" action="{{ route('jobs.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Job title, company, or keywords">
                </div>
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Job Type</label>
                    <select name="type" id="type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">All Types</option>
                        <option value="fulltime" {{ request('type') == 'fulltime' ? 'selected' : '' }}>Full Time</option>
                        <option value="parttime" {{ request('type') == 'parttime' ? 'selected' : '' }}>Part Time</option>
                        <option value="freelance" {{ request('type') == 'freelance' ? 'selected' : '' }}>Freelance</option>
                        <option value="internship" {{ request('type') == 'internship' ? 'selected' : '' }}>Internship</option>
                    </select>
                </div>
                <div>
                    <label for="location" class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                    <input type="text" name="location" id="location" value="{{ request('location') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="City or region">
                </div>
                <div>
                    <label for="experience" class="block text-sm font-medium text-gray-700 mb-1">Experience Level</label>
                    <select name="experience" id="experience" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">All Levels</option>
                        <option value="entry" {{ request('experience') == 'entry' ? 'selected' : '' }}>Entry Level</option>
                        <option value="junior" {{ request('experience') == 'junior' ? 'selected' : '' }}>Junior</option>
                        <option value="mid" {{ request('experience') == 'mid' ? 'selected' : '' }}>Mid Level</option>
                        <option value="senior" {{ request('experience') == 'senior' ? 'selected' : '' }}>Senior</option>
                        <option value="expert" {{ request('experience') == 'expert' ? 'selected' : '' }}>Expert</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="disability_friendly" value="1" {{ request('disability_friendly') ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Disability Friendly</span>
                    </label>
                </div>
                <div class="flex space-x-2">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <i class="fas fa-search mr-2"></i>Search
                    </button>
                    <a href="{{ route('jobs.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                        Clear
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Results Count -->
    <div class="mb-6">
        <p class="text-gray-600">{{ $jobs->total() }} jobs found</p>
    </div>

    <!-- Job Listings -->
    @if($jobs->count() > 0)
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach($jobs as $job)
            <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-200">
                <div class="p-6">
                    <!-- Job Header -->
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <div class="flex items-center mb-3">
                                @if($job->mitra->company_logo)
                                    <img src="{{ asset('storage/' . $job->mitra->company_logo) }}" alt="{{ $job->mitra->company_name }}" class="w-14 h-14 rounded-2xl object-cover mr-4 shadow-lg border-2 border-gray-100">
                                @else
                                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center text-white font-bold text-lg mr-4 shadow-lg">
                                        {{ substr($job->mitra->company_name, 0, 1) }}
                                    </div>
                                @endif
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900 mb-1">
                                        <a href="{{ route('jobs.show', $job->id) }}" class="hover:text-blue-600">
                                            {{ $job->title }}
                                        </a>
                                    </h3>
                                    <p class="text-gray-600 font-medium">{{ $job->mitra->company_name }}</p>
                                </div>
                            </div>
                        </div>
                        @if($job->disability_friendly_features_array && count($job->disability_friendly_features_array) > 0)
                        <div class="ml-4">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-wheelchair mr-1"></i>Disability Friendly
                            </span>
                        </div>
                        @endif
                    </div>

                    <!-- Job Details -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-map-marker-alt mr-2 text-blue-500"></i>
                            {{ $job->location }}
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-clock mr-2 text-green-500"></i>
                            {{ ucfirst($job->type) }}
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-user mr-2 text-purple-500"></i>
                            {{ ucfirst($job->experience_level) }}
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-money-bill-wave mr-2 text-yellow-500"></i>
                            @if($job->salary_min && $job->salary_max)
                                {{ $job->salary_min }} - {{ $job->salary_max }}
                            @else
                                Salary not specified
                            @endif
                        </div>
                    </div>

                    <!-- Job Description Preview -->
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                        {{ Str::limit($job->description, 150) }}
                    </p>

                    <!-- Skills -->
                    @if($job->skills_required)
                    <div class="mb-4">
                        <h4 class="text-xs font-semibold text-gray-700 mb-2">Skills:</h4>
                        <div class="flex flex-wrap gap-1">
                            @php
                                $skills = [];
                                if (is_array($job->skills_required)) {
                                    $skills = $job->skills_required;
                                } elseif (is_string($job->skills_required)) {
                                    // Try to decode as JSON first
                                    $decoded = json_decode($job->skills_required, true);
                                    if (is_array($decoded)) {
                                        $skills = $decoded;
                                    } else {
                                        // If not JSON, split by comma
                                        $skills = array_map('trim', explode(',', $job->skills_required));
                                    }
                                }
                            @endphp
                            @foreach(array_slice($skills, 0, 3) as $skill)
                                @if(trim($skill))
                                    <span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full">{{ trim($skill) }}</span>
                                @endif
                            @endforeach
                            @if(count($skills) > 3)
                                <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">+{{ count($skills) - 3 }}</span>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Job Footer -->
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-calendar mr-1"></i>
                            Posted {{ $job->created_at->diffForHumans() }}
                        </div>
                        <div class="flex space-x-2">
                            @auth
                                @if(auth()->user()->isPelamar())
                                    @if($job->applications->where('pelamar_id', auth()->id())->count() > 0)
                                        <span class="px-3 py-1 bg-green-100 text-green-800 text-xs rounded-full">
                                            Applied
                                        </span>
                                    @else
                                        <a href="{{ route('jobs.apply', $job->id) }}" class="px-3 py-1 bg-blue-600 text-white text-xs rounded-full hover:bg-blue-700">
                                            Apply Now
                                        </a>
                                    @endif
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="px-3 py-1 bg-blue-600 text-white text-xs rounded-full hover:bg-blue-700">
                                    Login to Apply
                                </a>
                            @endauth
                            <a href="{{ route('jobs.show', $job->id) }}" class="px-3 py-1 bg-gray-100 text-gray-700 text-xs rounded-full hover:bg-gray-200">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $jobs->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <i class="fas fa-search text-4xl text-gray-400 mb-4"></i>
            <h3 class="text-xl font-bold text-gray-900 mb-2">No jobs found</h3>
            <p class="text-gray-600 mb-4">Try adjusting your search criteria or check back later for new opportunities.</p>
            <a href="{{ route('jobs.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                <i class="fas fa-refresh mr-2"></i>Clear Filters
            </a>
        </div>
    @endif
</div>
@endsection 