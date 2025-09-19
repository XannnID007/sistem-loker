@extends('layouts.app')

@section('title', 'Profile - Job Seeker')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Profile Settings</h1>
        <p class="text-gray-600">Update your personal information and preferences</p>
    </div>

    <div class="max-w-4xl mx-auto">
        <form action="{{ route('profile.pelamar.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')
            
            <!-- Basic Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Basic Information</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                        <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name) }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                        <input type="email" name="email" id="email" value="{{ old('email', auth()->user()->email) }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                        <input type="tel" name="phone" id="phone" value="{{ old('phone', auth()->user()->phone) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="+62 812-3456-7890">
                        @error('phone')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                        <textarea name="address" id="address" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                  placeholder="Your complete address">{{ old('address', auth()->user()->address) }}</textarea>
                        @error('address')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Disability Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Informasi Disabilitas</h2>
                
                <div class="space-y-6">
                    <div>
                        <label for="disability_type" class="block text-sm font-medium text-gray-700 mb-2">Jenis Disabilitas</label>
                        <select name="disability_type" id="disability_type"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih jenis disabilitas</option>
                            <option value="Tunanetra" {{ old('disability_type', auth()->user()->disability_type) == 'Tunanetra' ? 'selected' : '' }}>Tunanetra</option>
                            <option value="Tunarungu" {{ old('disability_type', auth()->user()->disability_type) == 'Tunarungu' ? 'selected' : '' }}>Tunarungu</option>
                            <option value="Tunawicara" {{ old('disability_type', auth()->user()->disability_type) == 'Tunawicara' ? 'selected' : '' }}>Tunawicara</option>
                            <option value="Tunadaksa" {{ old('disability_type', auth()->user()->disability_type) == 'Tunadaksa' ? 'selected' : '' }}>Tunadaksa</option>
                            <option value="Tunagrahita" {{ old('disability_type', auth()->user()->disability_type) == 'Tunagrahita' ? 'selected' : '' }}>Tunagrahita</option>
                            <option value="Tunalaras" {{ old('disability_type', auth()->user()->disability_type) == 'Tunalaras' ? 'selected' : '' }}>Tunalaras</option>
                            <option value="Tunaganda" {{ old('disability_type', auth()->user()->disability_type) == 'Tunaganda' ? 'selected' : '' }}>Tunaganda</option>
                            <option value="Lainnya" {{ old('disability_type', auth()->user()->disability_type) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('disability_type')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="disability_description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Disabilitas</label>
                        <textarea name="disability_description" id="disability_description" rows="4"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                  placeholder="Jelaskan lebih detail tentang disabilitas Anda...">{{ old('disability_description', auth()->user()->disability_description) }}</textarea>
                        <p class="text-xs text-gray-500 mt-1">Informasi ini membantu kami memberikan rekomendasi pekerjaan dan akomodasi yang lebih baik.</p>
                        @error('disability_description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Skills and Experience -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Skills and Experience</h2>
                
                <div class="space-y-6">
                    <div>
                        <label for="skills" class="block text-sm font-medium text-gray-700 mb-2">Skills</label>
                        <textarea name="skills" id="skills" rows="4"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                  placeholder="Enter your skills separated by commas (e.g., PHP, Laravel, MySQL, Communication, Problem Solving)">{{ old('skills', auth()->user()->skills) }}</textarea>
                        <p class="text-xs text-gray-500 mt-1">Separate skills with commas. This helps us match you with relevant job opportunities.</p>
                        @error('skills')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="experience" class="block text-sm font-medium text-gray-700 mb-2">Work Experience</label>
                        <textarea name="experience" id="experience" rows="4"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                  placeholder="Describe your work experience, including previous jobs, responsibilities, and achievements...">{{ old('experience', auth()->user()->experience) }}</textarea>
                        @error('experience')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="education" class="block text-sm font-medium text-gray-700 mb-2">Education</label>
                        <textarea name="education" id="education" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                  placeholder="List your educational background, including degrees, certifications, and training...">{{ old('education', auth()->user()->education) }}</textarea>
                        @error('education')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="certificates" class="block text-sm font-medium text-gray-700 mb-2">Certificates and Training</label>
                        <textarea name="certificates" id="certificates" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                  placeholder="List any certificates, training programs, or professional development courses...">{{ old('certificates', auth()->user()->certificates) }}</textarea>
                        <p class="text-xs text-gray-500 mt-1">Separate certificates with commas</p>
                        @error('certificates')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Job Preferences -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Job Preferences</h2>
                
                <div class="space-y-6">
                    <div>
                        <label for="preferred_job_types" class="block text-sm font-medium text-gray-700 mb-2">Preferred Job Types</label>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <label class="flex items-center">
                                <input type="checkbox" name="preferred_job_types[]" value="fulltime" 
                                       {{ in_array('fulltime', old('preferred_job_types', auth()->user()->preferences_array['preferred_job_types'] ?? [])) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-sm text-gray-700">Full Time</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="preferred_job_types[]" value="parttime" 
                                       {{ in_array('parttime', old('preferred_job_types', auth()->user()->preferences_array['preferred_job_types'] ?? [])) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-sm text-gray-700">Part Time</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="preferred_job_types[]" value="freelance" 
                                       {{ in_array('freelance', old('preferred_job_types', auth()->user()->preferences_array['preferred_job_types'] ?? [])) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-sm text-gray-700">Freelance</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="preferred_job_types[]" value="internship" 
                                       {{ in_array('internship', old('preferred_job_types', auth()->user()->preferences_array['preferred_job_types'] ?? [])) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-sm text-gray-700">Internship</span>
                            </label>
                        </div>
                    </div>
                    
                    <div>
                        <label for="preferred_locations" class="block text-sm font-medium text-gray-700 mb-2">Preferred Locations</label>
                        <textarea name="preferred_locations" id="preferred_locations" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                  placeholder="Enter preferred cities or regions separated by commas (e.g., Jakarta, Bandung, Surabaya)">{{ old('preferred_locations', implode(', ', auth()->user()->preferences_array['preferred_locations'] ?? [])) }}</textarea>
                        <p class="text-xs text-gray-500 mt-1">Separate locations with commas</p>
                    </div>
                    
                    <div>
                        <label for="salary_expectation" class="block text-sm font-medium text-gray-700 mb-2">Salary Expectation (Monthly)</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="salary_min" class="block text-xs text-gray-600 mb-1">Minimum</label>
                                <input type="number" name="salary_min" id="salary_min" 
                                       value="{{ old('salary_min', auth()->user()->preferences_array['salary_min'] ?? '') }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="5000000">
                            </div>
                            <div>
                                <label for="salary_max" class="block text-xs text-gray-600 mb-1">Maximum</label>
                                <input type="number" name="salary_max" id="salary_max" 
                                       value="{{ old('salary_max', auth()->user()->preferences_array['salary_max'] ?? '') }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="8000000">
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label for="remote_preference" class="block text-sm font-medium text-gray-700 mb-2">Remote Work Preference</label>
                        <select name="remote_preference" id="remote_preference"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Preference</option>
                            <option value="onsite" {{ old('remote_preference', auth()->user()->preferences_array['remote_preference'] ?? '') == 'onsite' ? 'selected' : '' }}>On-site Only</option>
                            <option value="hybrid" {{ old('remote_preference', auth()->user()->preferences_array['remote_preference'] ?? '') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                            <option value="remote" {{ old('remote_preference', auth()->user()->preferences_array['remote_preference'] ?? '') == 'remote' ? 'selected' : '' }}>Remote Only</option>
                            <option value="flexible" {{ old('remote_preference', auth()->user()->preferences_array['remote_preference'] ?? '') == 'flexible' ? 'selected' : '' }}>Flexible</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Profile Picture -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Profile Picture</h2>
                
                <div class="flex items-center space-x-6">
                    <div class="flex-shrink-0">
                        @if(auth()->user()->profile_picture)
                            <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" 
                                 alt="Profile Picture" class="w-24 h-24 rounded-full object-cover">
                        @else
                            <div class="w-24 h-24 bg-gray-200 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-gray-400 text-2xl"></i>
                            </div>
                        @endif
                    </div>
                    
                    <div class="flex-1">
                        <label for="profile_picture" class="block text-sm font-medium text-gray-700 mb-2">Upload New Picture</label>
                        <input type="file" name="profile_picture" id="profile_picture" accept="image/*"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="text-xs text-gray-500 mt-1">Accepted formats: JPG, PNG, GIF (Max 2MB)</p>
                        @error('profile_picture')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex justify-end space-x-4">
                <a href="{{ route('pelamar.dashboard') }}" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <i class="fas fa-save mr-2"></i>Update Profile
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Convert preferences to JSON format
document.querySelector('form').addEventListener('submit', function(e) {
    const preferredJobTypes = Array.from(document.querySelectorAll('input[name="preferred_job_types[]"]:checked')).map(cb => cb.value);
    const preferredLocations = document.getElementById('preferred_locations').value.split(',').map(loc => loc.trim()).filter(loc => loc);
    const salaryMin = document.getElementById('salary_min').value;
    const salaryMax = document.getElementById('salary_max').value;
    const remotePreference = document.getElementById('remote_preference').value;
    
    const preferences = {
        preferred_job_types: preferredJobTypes,
        preferred_locations: preferredLocations,
        salary_min: salaryMin,
        salary_max: salaryMax,
        remote_preference: remotePreference
    };
    
    // Create hidden input for JSON format
    const hiddenInput = document.createElement('input');
    hiddenInput.type = 'hidden';
    hiddenInput.name = 'preferences';
    hiddenInput.value = JSON.stringify(preferences);
    this.appendChild(hiddenInput);
});
</script>
@endsection 