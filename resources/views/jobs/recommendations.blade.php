@extends('layouts.app')

@section('title', 'Job Recommendations')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Job Recommendations</h1>
        <p class="text-gray-600">Personalized job recommendations based on your skills and preferences</p>
    </div>

    <!-- Recommendation Stats -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="text-center">
                <p class="text-3xl font-bold text-blue-600">{{ $totalRecommendations ?? 0 }}</p>
                <p class="text-sm text-gray-600">Total Recommendations</p>
            </div>
            <div class="text-center">
                <p class="text-3xl font-bold text-green-600">{{ $unviewedRecommendations ?? 0 }}</p>
                <p class="text-sm text-gray-600">Unviewed</p>
            </div>
            <div class="text-center">
                <p class="text-3xl font-bold text-yellow-600">{{ $appliedRecommendations ?? 0 }}</p>
                <p class="text-sm text-gray-600">Applied</p>
            </div>
            <div class="text-center">
                <p class="text-3xl font-bold text-purple-600">{{ $avgSimilarityScore ?? '0%' }}</p>
                <p class="text-sm text-gray-600">Avg Match Score</p>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-4 sm:space-y-0">
            <div>
                <h2 class="text-lg font-bold text-gray-900 mb-2">Recommendation Settings</h2>
                <p class="text-sm text-gray-600">Update your profile to get better recommendations</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('profile.pelamar') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <i class="fas fa-user-edit mr-2"></i>Update Profile
                </a>
                <button onclick="refreshRecommendations()" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                    <i class="fas fa-sync-alt mr-2"></i>Refresh Recommendations
                </button>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <form method="GET" action="{{ route('jobs.recommendations') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="similarity" class="block text-sm font-medium text-gray-700 mb-1">Match Score</label>
                    <select name="similarity" id="similarity" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">All Scores</option>
                        <option value="high" {{ request('similarity') == 'high' ? 'selected' : '' }}>High (80%+)</option>
                        <option value="medium" {{ request('similarity') == 'medium' ? 'selected' : '' }}>Medium (50-79%)</option>
                        <option value="low" {{ request('similarity') == 'low' ? 'selected' : '' }}>Low (Below 50%)</option>
                    </select>
                </div>
                
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">View Status</label>
                    <select name="status" id="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">All</option>
                        <option value="unviewed" {{ request('status') == 'unviewed' ? 'selected' : '' }}>Unviewed</option>
                        <option value="viewed" {{ request('status') == 'viewed' ? 'selected' : '' }}>Viewed</option>
                        <option value="applied" {{ request('status') == 'applied' ? 'selected' : '' }}>Applied</option>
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
            </div>
            
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <i class="fas fa-search mr-2"></i>Filter
                    </button>
                    <a href="{{ route('jobs.recommendations') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                        Clear
                    </a>
                </div>
                
                <div class="text-sm text-gray-600">
                    {{ $recommendations->total() }} recommendations found
                </div>
            </div>
        </form>
    </div>

    <!-- Recommendations List -->
    @if($recommendations->count() > 0)
        <div class="space-y-6">
            @foreach($recommendations as $recommendation)
            <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-200">
                <div class="p-6">
                    <!-- Recommendation Header -->
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <div class="flex items-center mb-3">
                                @if($recommendation->job->mitra->company_logo)
                                    <img src="{{ asset('storage/' . $recommendation->job->mitra->company_logo) }}" alt="{{ $recommendation->job->mitra->company_name }}" class="w-14 h-14 rounded-2xl object-cover mr-4 shadow-lg border-2 border-gray-100">
                                @else
                                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center text-white font-bold text-lg mr-4 shadow-lg">
                                        {{ substr($recommendation->job->mitra->company_name, 0, 1) }}
                                    </div>
                                @endif
                                <div>
                                    <div class="flex items-center space-x-3 mb-1">
                                        <h3 class="text-xl font-bold text-gray-900">
                                            <a href="{{ route('jobs.show', $recommendation->job->id) }}" class="hover:text-blue-600">
                                                {{ $recommendation->job->title }}
                                            </a>
                                        </h3>
                                        @if($recommendation->is_applied)
                                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">
                                                <i class="fas fa-check mr-1"></i>Applied
                                            </span>
                                        @endif
                                        @if(!$recommendation->is_viewed)
                                            <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">
                                                <i class="fas fa-eye mr-1"></i>New
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-gray-600 font-medium">{{ $recommendation->job->mitra->company_name }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-2xl font-bold {{ $recommendation->similarity_percentage >= 80 ? 'text-green-600' : ($recommendation->similarity_percentage >= 50 ? 'text-yellow-600' : 'text-red-600') }}">
                                {{ $recommendation->similarity_percentage }}%
                            </div>
                            <div class="text-sm text-gray-500">Match Score</div>
                        </div>
                    </div>

                    <!-- Job Details -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-map-marker-alt mr-2 text-blue-500"></i>
                            {{ $recommendation->job->location }}
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-clock mr-2 text-green-500"></i>
                            {{ ucfirst($recommendation->job->type) }}
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-user mr-2 text-purple-500"></i>
                            {{ ucfirst($recommendation->job->experience_level) }}
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-money-bill-wave mr-2 text-yellow-500"></i>
                            @if($recommendation->job->salary_min && $recommendation->job->salary_max)
                                {{ $recommendation->job->salary_min }} - {{ $recommendation->job->salary_max }}
                            @else
                                Salary not specified
                            @endif
                        </div>
                    </div>

                    <!-- Matching Reasons -->
                    @if($recommendation->matching_reasons && count($recommendation->matching_reasons) > 0)
                    <div class="mb-4">
                        <p class="text-sm font-medium text-gray-700 mb-2">Why this job matches you:</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($recommendation->matching_reasons as $reason)
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">
                                {{ $reason }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Job Description Preview -->
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                        {{ Str::limit($recommendation->job->description, 200) }}
                    </p>

                    <!-- Skills -->
                    @if($recommendation->job->skills_required)
                    <div class="mb-4">
                        <h4 class="text-xs font-semibold text-gray-700 mb-2">Skills:</h4>
                        <div class="flex flex-wrap gap-1">
                            @php
                                $skills = [];
                                if (is_array($recommendation->job->skills_required)) {
                                    $skills = $recommendation->job->skills_required;
                                } elseif (is_string($recommendation->job->skills_required)) {
                                    // Try to decode as JSON first
                                    $decoded = json_decode($recommendation->job->skills_required, true);
                                    if (is_array($decoded)) {
                                        $skills = $decoded;
                                    } else {
                                        // If not JSON, split by comma
                                        $skills = array_map('trim', explode(',', $recommendation->job->skills_required));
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

                    <!-- Disability Friendly Features -->
                    @if($recommendation->job->disability_friendly_features_array && count($recommendation->job->disability_friendly_features_array) > 0)
                    <div class="mb-4">
                        <p class="text-sm font-medium text-gray-700 mb-2">Disability Friendly Features:</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($recommendation->job->disability_friendly_features_array as $feature)
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">
                                <i class="fas fa-wheelchair mr-1"></i>{{ $feature }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Recommendation Footer -->
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-calendar mr-1"></i>
                            Posted {{ $recommendation->job->created_at->diffForHumans() }}
                            @if($recommendation->is_viewed)
                                • Viewed {{ $recommendation->viewed_at->diffForHumans() }}
                            @endif
                        </div>
                        <div class="flex space-x-2">
                            @if(!$recommendation->is_applied)
                                <a href="{{ route('jobs.apply', $recommendation->job->id) }}" class="px-3 py-1 bg-blue-600 text-white text-xs rounded-full hover:bg-blue-700">
                                    Apply Now
                                </a>
                            @else
                                <span class="px-3 py-1 bg-green-100 text-green-800 text-xs rounded-full">
                                    Already Applied
                                </span>
                            @endif
                            <a href="{{ route('jobs.show', $recommendation->job->id) }}" class="px-3 py-1 bg-gray-100 text-gray-700 text-xs rounded-full hover:bg-gray-200">
                                View Details
                            </a>
                            @if(!$recommendation->is_viewed)
                                <button onclick="markAsViewed({{ $recommendation->id }})" class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full hover:bg-yellow-200">
                                    Mark as Viewed
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $recommendations->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <i class="fas fa-search text-4xl text-gray-400 mb-4"></i>
            <h3 class="text-xl font-bold text-gray-900 mb-2">No recommendations found</h3>
            <p class="text-gray-600 mb-4">Try updating your profile with more skills and preferences to get better recommendations.</p>
            <div class="flex justify-center space-x-4">
                <a href="{{ route('profile.pelamar') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    <i class="fas fa-user-edit mr-2"></i>Update Profile
                </a>
                <button onclick="refreshRecommendations()" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                    <i class="fas fa-sync-alt mr-2"></i>Refresh Recommendations
                </button>
            </div>
        </div>
    @endif
</div>

<script>
function refreshRecommendations() {
    if (confirm('This will regenerate your job recommendations. Continue?')) {
        window.location.href = '{{ route("dashboard.generate-recommendations") }}';
    }
}

function markAsViewed(recommendationId) {
    fetch(`/recommendations/${recommendationId}/mark-viewed`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}
</script>
@endsection 