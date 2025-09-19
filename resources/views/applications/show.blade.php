@extends('layouts.app')

@section('title', 'Application Details')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <nav class="mb-6">
        <ol class="flex items-center space-x-2 text-sm text-gray-600">
            <li><a href="{{ route('applications.index') }}" class="hover:text-blue-600">Applications</a></li>
            <li><i class="fas fa-chevron-right text-xs"></i></li>
            <li class="text-gray-900">Application Details</li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            <!-- Application Header -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 mb-2">Application for {{ $application->job->title }}</h1>
                        <p class="text-gray-600">{{ $application->job->mitra->company_name }}</p>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full {{ $application->status_badge_class }}">
                            {{ $application->status_text }}
                        </span>
                        <p class="text-sm text-gray-500 mt-1">Applied {{ $application->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>

            <!-- Cover Letter -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Cover Letter</h2>
                <div class="prose max-w-none">
                    <p class="text-gray-700 leading-relaxed">{{ $application->cover_letter }}</p>
                </div>
            </div>

            <!-- Additional Information -->
            @if($application->additional_info)
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Additional Information</h2>
                <div class="prose max-w-none">
                    <p class="text-gray-700 leading-relaxed">{{ $application->additional_info }}</p>
                </div>
            </div>
            @endif

            <!-- Application Timeline -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Application Timeline</h2>
                <div class="space-y-4">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-paper-plane text-blue-600 text-sm"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-900">Application Submitted</p>
                            <p class="text-sm text-gray-500">{{ $application->created_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                    
                    @if($application->reviewed_at)
                    <div class="flex items-center">
                        <div class="flex-shrink-0 w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-eye text-yellow-600 text-sm"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-900">Application Reviewed</p>
                            <p class="text-sm text-gray-500">{{ $application->reviewed_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                    @endif
                    
                    @if($application->interview_scheduled_at)
                    <div class="flex items-center">
                        <div class="flex-shrink-0 w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-calendar text-green-600 text-sm"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-900">Interview Scheduled</p>
                            <p class="text-sm text-gray-500">{{ $application->interview_scheduled_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                    @endif
                    
                    <div class="flex items-center">
                        <div class="flex-shrink-0 w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-clock text-gray-600 text-sm"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-900">Current Status: {{ ucfirst($application->status) }}</p>
                            <p class="text-sm text-gray-500">Last updated {{ $application->updated_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notes Section -->
            @if(auth()->user()->isAdmin() || auth()->user()->isMitra())
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Notes</h2>
                
                @if($application->admin_notes || $application->mitra_notes)
                <div class="space-y-4">
                    @if($application->admin_notes)
                    <div>
                        <h3 class="text-sm font-medium text-gray-700 mb-2">Admin Notes</h3>
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <p class="text-sm text-blue-800">{{ $application->admin_notes }}</p>
                        </div>
                    </div>
                    @endif
                    
                    @if($application->mitra_notes)
                    <div>
                        <h3 class="text-sm font-medium text-gray-700 mb-2">Company Notes</h3>
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <p class="text-sm text-green-800">{{ $application->mitra_notes }}</p>
                        </div>
                    </div>
                    @endif
                </div>
                @else
                <p class="text-gray-500 text-center py-4">No notes available</p>
                @endif
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <!-- Applicant Information -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Applicant Information</h3>
                
                <div class="flex items-center mb-4">
                    <div class="flex-shrink-0 h-16 w-16">
                        @if($application->pelamar->profile_picture)
                            <img class="h-16 w-16 rounded-full object-cover" 
                                 src="{{ asset('storage/' . $application->pelamar->profile_picture) }}" 
                                 alt="{{ $application->pelamar->name }}">
                        @else
                            <div class="h-16 w-16 rounded-full bg-gray-200 flex items-center justify-center">
                                <i class="fas fa-user text-gray-400 text-xl"></i>
                            </div>
                        @endif
                    </div>
                    <div class="ml-4">
                        <h4 class="text-lg font-medium text-gray-900">{{ $application->pelamar->name }}</h4>
                        <p class="text-sm text-gray-600">{{ $application->pelamar->email }}</p>
                    </div>
                </div>
                
                <div class="space-y-3 text-sm">
                    @if($application->pelamar->phone)
                    <div class="flex items-center">
                        <i class="fas fa-phone text-gray-500 mr-2 w-4"></i>
                        <span class="text-gray-700">{{ $application->pelamar->phone }}</span>
                    </div>
                    @endif
                    
                    @if($application->pelamar->address)
                    <div class="flex items-start">
                        <i class="fas fa-map-marker-alt text-gray-500 mr-2 w-4 mt-1"></i>
                        <span class="text-gray-700">{{ $application->pelamar->address }}</span>
                    </div>
                    @endif
                    
                    @if($application->pelamar->disability_type)
                    <div class="flex items-center">
                        <i class="fas fa-wheelchair text-gray-500 mr-2 w-4"></i>
                        <span class="text-gray-700">{{ ucfirst($application->pelamar->disability_type) }}</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Job Information -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Job Information</h3>
                
                <div class="space-y-3 text-sm">
                    <div>
                        <span class="font-medium text-gray-700">Position:</span>
                        <p class="text-gray-900">{{ $application->job->title }}</p>
                    </div>
                    
                    <div>
                        <span class="font-medium text-gray-700">Company:</span>
                        <p class="text-gray-900">{{ $application->job->mitra->company_name }}</p>
                    </div>
                    
                    <div>
                        <span class="font-medium text-gray-700">Location:</span>
                        <p class="text-gray-900">{{ $application->job->location }}</p>
                    </div>
                    
                    <div>
                        <span class="font-medium text-gray-700">Job Type:</span>
                        <p class="text-gray-900">{{ ucfirst($application->job->type) }}</p>
                    </div>
                    
                    @if($application->job->salary_min && $application->job->salary_max)
                    <div>
                        <span class="font-medium text-gray-700">Salary:</span>
                        <p class="text-gray-900">{{ $application->job->salary_min }} - {{ $application->job->salary_max }}</p>
                    </div>
                    @endif
                </div>
                
                <div class="mt-4">
                    <a href="{{ route('jobs.show', $application->job->id) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                        <i class="fas fa-external-link-alt mr-1"></i>View Job Details
                    </a>
                </div>
            </div>

            <!-- Resume Download -->
            @if($application->resume_file)
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Resume</h3>
                
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-file-pdf text-red-500 mr-3"></i>
                        <div>
                            <p class="text-sm font-medium text-gray-900">Resume</p>
                            <p class="text-xs text-gray-500">Submitted {{ $application->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                    <a href="{{ route('applications.download-resume', $application->id) }}" 
                       class="px-3 py-1 bg-blue-600 text-white text-xs rounded-md hover:bg-blue-700">
                        <i class="fas fa-download mr-1"></i>Download
                    </a>
                </div>
            </div>
            @endif

            <!-- Actions -->
            @if(auth()->user()->isAdmin() || auth()->user()->isMitra())
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Actions</h3>
                
                <div class="space-y-3">
                    <button onclick="openStatusModal()" 
                            class="w-full px-4 py-2 bg-yellow-600 text-white rounded-md hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                        <i class="fas fa-edit mr-2"></i>Update Status
                    </button>
                    
                    @if($application->status == 'shortlisted' || $application->status == 'reviewed')
                    <button onclick="openInterviewModal()" 
                            class="w-full px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                        <i class="fas fa-calendar mr-2"></i>Schedule Interview
                    </button>
                    @endif
                    
                    <a href="mailto:{{ $application->pelamar->email }}" 
                       class="w-full px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 text-center block">
                        <i class="fas fa-envelope mr-2"></i>Send Email
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Status Update Modal -->
<div id="statusModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Update Application Status</h3>
            <form action="{{ route('applications.update-status', $application->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" id="status" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="pending" {{ $application->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="reviewed" {{ $application->status == 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                        <option value="shortlisted" {{ $application->status == 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                        <option value="interviewed" {{ $application->status == 'interviewed' ? 'selected' : '' }}>Interviewed</option>
                        <option value="accepted" {{ $application->status == 'accepted' ? 'selected' : '' }}>Accepted</option>
                        <option value="rejected" {{ $application->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                    <textarea name="notes" id="notes" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                              placeholder="Add notes about this application...">{{ auth()->user()->isAdmin() ? $application->admin_notes : $application->mitra_notes }}</textarea>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeStatusModal()" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Update Status
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Interview Schedule Modal -->
<div id="interviewModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Schedule Interview</h3>
            <form action="{{ route('applications.schedule-interview', $application->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                
                <div>
                    <label for="interview_date" class="block text-sm font-medium text-gray-700 mb-2">Interview Date & Time</label>
                    <input type="datetime-local" name="interview_scheduled_at" id="interview_date" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label for="interview_notes" class="block text-sm font-medium text-gray-700 mb-2">Interview Notes</label>
                    <textarea name="interview_notes" id="interview_notes" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                              placeholder="Add interview details, location, or special instructions..."></textarea>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeInterviewModal()" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                        Schedule Interview
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openStatusModal() {
    document.getElementById('statusModal').classList.remove('hidden');
}

function closeStatusModal() {
    document.getElementById('statusModal').classList.add('hidden');
}

function openInterviewModal() {
    document.getElementById('interviewModal').classList.remove('hidden');
}

function closeInterviewModal() {
    document.getElementById('interviewModal').classList.add('hidden');
}

// Close modals when clicking outside
document.getElementById('statusModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeStatusModal();
    }
});

document.getElementById('interviewModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeInterviewModal();
    }
});
</script>
@endsection 