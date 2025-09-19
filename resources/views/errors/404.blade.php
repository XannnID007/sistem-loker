@extends('layouts.app')

@section('title', 'Page Not Found')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto text-center">
        <!-- Error Icon -->
        <div class="mb-8">
            <div class="w-32 h-32 bg-red-100 rounded-full flex items-center justify-center mx-auto">
                <i class="fas fa-exclamation-triangle text-red-600 text-4xl"></i>
            </div>
        </div>

        <!-- Error Message -->
        <div class="mb-8">
            <h1 class="text-6xl font-bold text-gray-900 mb-4">404</h1>
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Page Not Found</h2>
            <p class="text-gray-600 text-lg mb-6">
                Sorry, the page you're looking for doesn't exist or has been moved.
            </p>
        </div>

        <!-- Helpful Links -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-8">
            <h3 class="text-lg font-bold text-gray-900 mb-6">What would you like to do?</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="{{ route('jobs.index') }}" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                    <i class="fas fa-search text-blue-600 mr-3 text-xl"></i>
                    <div class="text-left">
                        <p class="font-medium text-blue-900">Browse Jobs</p>
                        <p class="text-sm text-blue-700">Find job opportunities</p>
                    </div>
                </a>
                
                <a href="{{ auth()->check() ? (auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isMitra() ? route('mitra.dashboard') : route('pelamar.dashboard'))) : route('home') }}" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                    <i class="fas fa-home text-green-600 mr-3 text-xl"></i>
                    <div class="text-left">
                        <p class="font-medium text-green-900">Go to Dashboard</p>
                        <p class="text-sm text-green-700">Return to your dashboard</p>
                    </div>
                </a>
                
                <a href="{{ route('welcome') }}" class="flex items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                    <i class="fas fa-info-circle text-purple-600 mr-3 text-xl"></i>
                    <div class="text-left">
                        <p class="font-medium text-purple-900">About Us</p>
                        <p class="text-sm text-purple-700">Learn more about our platform</p>
                    </div>
                </a>
                
                <a href="{{ route('jobs.recommendations') }}" class="flex items-center p-4 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition-colors">
                    <i class="fas fa-star text-yellow-600 mr-3 text-xl"></i>
                    <div class="text-left">
                        <p class="font-medium text-yellow-900">Job Recommendations</p>
                        <p class="text-sm text-yellow-700">Get personalized job suggestions</p>
                    </div>
                </a>
            </div>
        </div>

        <!-- Search Box -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Search for Jobs</h3>
            <form action="{{ route('jobs.index') }}" method="GET" class="flex">
                <input type="text" name="search" placeholder="Search for jobs, companies, or keywords..." 
                       class="flex-1 px-4 py-2 border border-gray-300 rounded-l-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-r-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>

        <!-- Contact Support -->
        <div class="bg-gray-50 rounded-lg p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Need Help?</h3>
            <p class="text-gray-600 mb-4">
                If you believe this is an error or need assistance, please contact our support team.
            </p>
            <div class="flex justify-center space-x-4">
                <a href="mailto:support@jembatankarir.com" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    <i class="fas fa-envelope mr-2"></i>Contact Support
                </a>
                <a href="{{ route('welcome') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
                    <i class="fas fa-home mr-2"></i>Go Home
                </a>
            </div>
        </div>
    </div>
</div>
@endsection 