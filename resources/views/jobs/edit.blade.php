@extends('layouts.app')

@section('title', 'Edit Job - ' . $job->title)

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Edit Job</h1>
        <p class="text-gray-600">Update your job listing information</p>
    </div>

    <div class="max-w-4xl mx-auto">
        <form action="{{ route('jobs.update', $job->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')
            
            <!-- Basic Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Basic Information</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Job Title *</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $job->title) }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="e.g., Software Developer">
                        @error('title')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Job Type *</label>
                        <select name="type" id="type" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Job Type</option>
                            <option value="fulltime" {{ old('type', $job->type) == 'fulltime' ? 'selected' : '' }}>Full Time</option>
                            <option value="parttime" {{ old('type', $job->type) == 'parttime' ? 'selected' : '' }}>Part Time</option>
                            <option value="freelance" {{ old('type', $job->type) == 'freelance' ? 'selected' : '' }}>Freelance</option>
                            <option value="internship" {{ old('type', $job->type) == 'internship' ? 'selected' : '' }}>Internship</option>
                        </select>
                        @error('type')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Location *</label>
                        <input type="text" name="location" id="location" value="{{ old('location', $job->location) }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="e.g., Jakarta, Indonesia">
                        @error('location')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="experience_level" class="block text-sm font-medium text-gray-700 mb-2">Experience Level *</label>
                        <select name="experience_level" id="experience_level" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Experience Level</option>
                            <option value="entry" {{ old('experience_level', $job->experience_level) == 'entry' ? 'selected' : '' }}>Entry Level</option>
                            <option value="junior" {{ old('experience_level', $job->experience_level) == 'junior' ? 'selected' : '' }}>Junior</option>
                            <option value="mid" {{ old('experience_level', $job->experience_level) == 'mid' ? 'selected' : '' }}>Mid Level</option>
                            <option value="senior" {{ old('experience_level', $job->experience_level) == 'senior' ? 'selected' : '' }}>Senior</option>
                            <option value="expert" {{ old('experience_level', $job->experience_level) == 'expert' ? 'selected' : '' }}>Expert</option>
                        </select>
                        @error('experience_level')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="education_level" class="block text-sm font-medium text-gray-700 mb-2">Education Level</label>
                        <select name="education_level" id="education_level"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Education Level</option>
                            <option value="sd" {{ old('education_level', $job->education_level) == 'sd' ? 'selected' : '' }}>SD</option>
                            <option value="smp" {{ old('education_level', $job->education_level) == 'smp' ? 'selected' : '' }}>SMP</option>
                            <option value="sma" {{ old('education_level', $job->education_level) == 'sma' ? 'selected' : '' }}>SMA</option>
                            <option value="d3" {{ old('education_level', $job->education_level) == 'd3' ? 'selected' : '' }}>D3</option>
                            <option value="s1" {{ old('education_level', $job->education_level) == 's1' ? 'selected' : '' }}>S1</option>
                            <option value="s2" {{ old('education_level', $job->education_level) == 's2' ? 'selected' : '' }}>S2</option>
                            <option value="s3" {{ old('education_level', $job->education_level) == 's3' ? 'selected' : '' }}>S3</option>
                        </select>
                        @error('education_level')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="vacancy_count" class="block text-sm font-medium text-gray-700 mb-2">Number of Vacancies *</label>
                        <input type="number" name="vacancy_count" id="vacancy_count" value="{{ old('vacancy_count', $job->vacancy_count) }}" min="1" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('vacancy_count')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Job Details -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Job Details</h2>
                
                <div class="space-y-6">
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Job Description *</label>
                        <textarea name="description" id="description" rows="6" required
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                  placeholder="Describe the role, responsibilities, and what makes this position exciting...">{{ old('description', $job->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="requirements" class="block text-sm font-medium text-gray-700 mb-2">Requirements *</label>
                        <textarea name="requirements" id="requirements" rows="4" required
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                  placeholder="List the qualifications, skills, and experience required...">{{ old('requirements', $job->requirements) }}</textarea>
                        @error('requirements')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="responsibilities" class="block text-sm font-medium text-gray-700 mb-2">Responsibilities *</label>
                        <textarea name="responsibilities" id="responsibilities" rows="4" required
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                  placeholder="Outline the key responsibilities and duties...">{{ old('responsibilities', $job->responsibilities) }}</textarea>
                        @error('responsibilities')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Salary Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Salary Information</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="salary_min" class="block text-sm font-medium text-gray-700 mb-2">Minimum Salary</label>
                        <input type="text" name="salary_min" id="salary_min" value="{{ old('salary_min', $job->salary_min) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="e.g., 5000000">
                        @error('salary_min')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="salary_max" class="block text-sm font-medium text-gray-700 mb-2">Maximum Salary</label>
                        <input type="text" name="salary_max" id="salary_max" value="{{ old('salary_max', $job->salary_max) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="e.g., 8000000">
                        @error('salary_max')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="salary_type" class="block text-sm font-medium text-gray-700 mb-2">Salary Type</label>
                        <select name="salary_type" id="salary_type"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="monthly" {{ old('salary_type', $job->salary_type) == 'monthly' ? 'selected' : '' }}>Monthly</option>
                            <option value="yearly" {{ old('salary_type', $job->salary_type) == 'yearly' ? 'selected' : '' }}>Yearly</option>
                            <option value="hourly" {{ old('salary_type', $job->salary_type) == 'hourly' ? 'selected' : '' }}>Hourly</option>
                            <option value="daily" {{ old('salary_type', $job->salary_type) == 'daily' ? 'selected' : '' }}>Daily</option>
                            <option value="weekly" {{ old('salary_type', $job->salary_type) == 'weekly' ? 'selected' : '' }}>Weekly</option>
                        </select>
                        @error('salary_type')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Skills and Benefits -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Skills and Benefits</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="skills_required" class="block text-sm font-medium text-gray-700 mb-2">Skills Required</label>
                        <textarea name="skills_required" id="skills_required" rows="4"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                  placeholder="Enter skills separated by commas (e.g., PHP, Laravel, MySQL)">{{ old('skills_required', implode(', ', $job->skills_required_array ?? [])) }}</textarea>
                        <p class="text-xs text-gray-500 mt-1">Separate skills with commas</p>
                        @error('skills_required')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="benefits" class="block text-sm font-medium text-gray-700 mb-2">Benefits</label>
                        <textarea name="benefits" id="benefits" rows="4"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                  placeholder="Enter benefits separated by commas (e.g., Health Insurance, Flexible Hours)">{{ old('benefits', implode(', ', $job->benefits_array ?? [])) }}</textarea>
                        <p class="text-xs text-gray-500 mt-1">Separate benefits with commas</p>
                        @error('benefits')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Disability Friendly Features -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Disability Friendly Features</h2>
                
                <div class="space-y-4">
                    <p class="text-sm text-gray-600">Select features that make your workplace accessible to people with disabilities:</p>
                    
                    @php
                        $currentFeatures = $job->disability_friendly_features_array ?? [];
                    @endphp
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <label class="flex items-center">
                            <input type="checkbox" name="disability_features[]" value="wheelchair_accessible" 
                                   {{ in_array('wheelchair_accessible', old('disability_features', $currentFeatures)) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700">Wheelchair Accessible</span>
                        </label>
                        
                        <label class="flex items-center">
                            <input type="checkbox" name="disability_features[]" value="sign_language_interpreter" 
                                   {{ in_array('sign_language_interpreter', old('disability_features', $currentFeatures)) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700">Sign Language Interpreter</span>
                        </label>
                        
                        <label class="flex items-center">
                            <input type="checkbox" name="disability_features[]" value="assistive_technology" 
                                   {{ in_array('assistive_technology', old('disability_features', $currentFeatures)) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700">Assistive Technology</span>
                        </label>
                        
                        <label class="flex items-center">
                            <input type="checkbox" name="disability_features[]" value="flexible_schedule" 
                                   {{ in_array('flexible_schedule', old('disability_features', $currentFeatures)) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700">Flexible Schedule</span>
                        </label>
                        
                        <label class="flex items-center">
                            <input type="checkbox" name="disability_features[]" value="remote_work" 
                                   {{ in_array('remote_work', old('disability_features', $currentFeatures)) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700">Remote Work Option</span>
                        </label>
                        
                        <label class="flex items-center">
                            <input type="checkbox" name="disability_features[]" value="accessible_restroom" 
                                   {{ in_array('accessible_restroom', old('disability_features', $currentFeatures)) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700">Accessible Restroom</span>
                        </label>
                    </div>
                    
                    <div>
                        <label for="custom_disability_features" class="block text-sm font-medium text-gray-700 mb-2">Custom Features</label>
                        <textarea name="custom_disability_features" id="custom_disability_features" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                  placeholder="Add any other accessibility features...">{{ old('custom_disability_features') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Additional Information</h2>
                
                <div class="space-y-6">
                    <div>
                        <label for="deadline" class="block text-sm font-medium text-gray-700 mb-2">Application Deadline</label>
                        <input type="datetime-local" name="deadline" id="deadline" 
                               value="{{ old('deadline', $job->deadline ? $job->deadline->format('Y-m-d\TH:i') : '') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('deadline')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Job Status</label>
                        <select name="status" id="status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="active" {{ old('status', $job->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $job->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="closed" {{ old('status', $job->status) == 'closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                        @error('status')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex justify-end space-x-4">
                <a href="{{ route('jobs.show', $job->id) }}" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <i class="fas fa-save mr-2"></i>Update Job
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Convert disability features checkboxes to JSON format
document.querySelector('form').addEventListener('submit', function(e) {
    const checkboxes = document.querySelectorAll('input[name="disability_features[]"]:checked');
    const customFeatures = document.getElementById('custom_disability_features').value;
    
    let features = Array.from(checkboxes).map(cb => cb.value);
    
    if (customFeatures.trim()) {
        features.push(customFeatures.trim());
    }
    
    // Create hidden input for JSON format
    const hiddenInput = document.createElement('input');
    hiddenInput.type = 'hidden';
    hiddenInput.name = 'disability_friendly_features';
    hiddenInput.value = JSON.stringify(features);
    this.appendChild(hiddenInput);
});
</script>
@endsection 