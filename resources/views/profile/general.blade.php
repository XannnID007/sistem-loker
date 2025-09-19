@extends('layouts.app')

@section('title', 'Profile Settings')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Profile Settings</h1>
        <p class="text-gray-600">Update your basic account information</p>
    </div>

    <div class="max-w-2xl mx-auto">
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')
            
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

            <!-- Account Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Account Information</h2>
                
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <p class="text-sm font-medium text-gray-700">Account Type</p>
                            <p class="text-sm text-gray-600">{{ ucfirst(auth()->user()->role) }}</p>
                        </div>
                        <span class="px-3 py-1 text-xs font-medium rounded-full 
                                   {{ auth()->user()->role == 'admin' ? 'bg-red-100 text-red-800' : 
                                      (auth()->user()->role == 'mitra' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') }}">
                            {{ ucfirst(auth()->user()->role) }}
                        </span>
                    </div>
                    
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <p class="text-sm font-medium text-gray-700">Member Since</p>
                            <p class="text-sm text-gray-600">{{ auth()->user()->created_at->format('M d, Y') }}</p>
                        </div>
                        <i class="fas fa-calendar text-gray-400"></i>
                    </div>
                    
                    @if(auth()->user()->email_verified_at)
                    <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg">
                        <div>
                            <p class="text-sm font-medium text-green-700">Email Verified</p>
                            <p class="text-sm text-green-600">{{ auth()->user()->email_verified_at->format('M d, Y H:i') }}</p>
                        </div>
                        <i class="fas fa-check-circle text-green-500"></i>
                    </div>
                    @else
                    <div class="flex items-center justify-between p-4 bg-yellow-50 rounded-lg">
                        <div>
                            <p class="text-sm font-medium text-yellow-700">Email Not Verified</p>
                            <p class="text-sm text-yellow-600">Please verify your email address</p>
                        </div>
                        <i class="fas fa-exclamation-triangle text-yellow-500"></i>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Security Settings -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Security Settings</h2>
                
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <p class="text-sm font-medium text-gray-700">Password</p>
                            <p class="text-sm text-gray-600">Last changed: {{ auth()->user()->updated_at->diffForHumans() }}</p>
                        </div>
                        <a href="{{ route('profile.change-password') }}" class="px-3 py-1 bg-blue-100 text-blue-800 text-xs rounded-full hover:bg-blue-200">
                            Change Password
                        </a>
                    </div>
                    
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <p class="text-sm font-medium text-gray-700">Two-Factor Authentication</p>
                            <p class="text-sm text-gray-600">Add an extra layer of security</p>
                        </div>
                        <span class="px-3 py-1 bg-gray-100 text-gray-600 text-xs rounded-full">
                            Coming Soon
                        </span>
                    </div>
                </div>
            </div>

            <!-- Role-Specific Actions -->
            @if(auth()->user()->isPelamar())
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Job Seeker Settings</h2>
                
                <div class="space-y-4">
                    <a href="{{ route('profile.pelamar') }}" class="flex items-center justify-between p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                        <div>
                            <p class="text-sm font-medium text-blue-700">Complete Profile</p>
                            <p class="text-sm text-blue-600">Update skills, experience, and preferences</p>
                        </div>
                        <i class="fas fa-chevron-right text-blue-500"></i>
                    </a>
                    
                    <a href="{{ route('jobs.recommendations') }}" class="flex items-center justify-between p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                        <div>
                            <p class="text-sm font-medium text-green-700">Job Recommendations</p>
                            <p class="text-sm text-green-600">View personalized job suggestions</p>
                        </div>
                        <i class="fas fa-chevron-right text-green-500"></i>
                    </a>
                    
                    <a href="{{ route('applications.my-applications') }}" class="flex items-center justify-between p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                        <div>
                            <p class="text-sm font-medium text-purple-700">My Applications</p>
                            <p class="text-sm text-purple-600">Track your job applications</p>
                        </div>
                        <i class="fas fa-chevron-right text-purple-500"></i>
                    </a>
                </div>
            </div>
            @endif

            @if(auth()->user()->isMitra())
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Company Settings</h2>
                
                <div class="space-y-4">
                    <a href="{{ route('profile.mitra') }}" class="flex items-center justify-between p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                        <div>
                            <p class="text-sm font-medium text-blue-700">Company Profile</p>
                            <p class="text-sm text-blue-600">Update company information and contact details</p>
                        </div>
                        <i class="fas fa-chevron-right text-blue-500"></i>
                    </a>
                    
                    <a href="{{ route('jobs.create') }}" class="flex items-center justify-between p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                        <div>
                            <p class="text-sm font-medium text-green-700">Post New Job</p>
                            <p class="text-sm text-green-600">Create a new job listing</p>
                        </div>
                        <i class="fas fa-chevron-right text-green-500"></i>
                    </a>
                    
                    <a href="{{ route('applications.index') }}" class="flex items-center justify-between p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                        <div>
                            <p class="text-sm font-medium text-purple-700">Review Applications</p>
                            <p class="text-sm text-purple-600">Manage job applications</p>
                        </div>
                        <i class="fas fa-chevron-right text-purple-500"></i>
                    </a>
                </div>
            </div>
            @endif

            <!-- Submit Buttons -->
            <div class="flex justify-end space-x-4">
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isMitra() ? route('mitra.dashboard') : route('pelamar.dashboard')) }}" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <i class="fas fa-save mr-2"></i>Update Profile
                </button>
            </div>
        </form>
    </div>
</div>
@endsection 