@extends('layouts.app')

@section('title', 'Server Error')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto text-center">
        <!-- Error Icon -->
        <div class="mb-8">
            <div class="w-32 h-32 bg-red-100 rounded-full flex items-center justify-center mx-auto">
                <i class="fas fa-server text-red-600 text-4xl"></i>
            </div>
        </div>

        <!-- Error Message -->
        <div class="mb-8">
            <h1 class="text-6xl font-bold text-gray-900 mb-4">500</h1>
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Server Error</h2>
            <p class="text-gray-600 text-lg mb-6">
                Something went wrong on our end. We're working to fix this issue.
            </p>
        </div>

        <!-- What You Can Do -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-8">
            <h3 class="text-lg font-bold text-gray-900 mb-6">What you can do:</h3>
            
            <div class="space-y-4">
                <div class="flex items-start p-4 bg-blue-50 rounded-lg">
                    <i class="fas fa-refresh text-blue-600 mr-3 mt-1"></i>
                    <div class="text-left">
                        <p class="font-medium text-blue-900">Refresh the page</p>
                        <p class="text-sm text-blue-700">Try refreshing your browser</p>
                    </div>
                </div>
                
                <div class="flex items-start p-4 bg-green-50 rounded-lg">
                    <i class="fas fa-clock text-green-600 mr-3 mt-1"></i>
                    <div class="text-left">
                        <p class="font-medium text-green-900">Wait a moment</p>
                        <p class="text-sm text-green-700">The issue might resolve itself</p>
                    </div>
                </div>
                
                <div class="flex items-start p-4 bg-yellow-50 rounded-lg">
                    <i class="fas fa-home text-yellow-600 mr-3 mt-1"></i>
                    <div class="text-left">
                        <p class="font-medium text-yellow-900">Go to homepage</p>
                        <p class="text-sm text-yellow-700">Start from the main page</p>
                    </div>
                </div>
                
                <div class="flex items-start p-4 bg-purple-50 rounded-lg">
                    <i class="fas fa-envelope text-purple-600 mr-3 mt-1"></i>
                    <div class="text-left">
                        <p class="font-medium text-purple-900">Contact support</p>
                        <p class="text-sm text-purple-700">If the problem persists</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="{{ route('welcome') }}" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                    <i class="fas fa-home text-blue-600 mr-3"></i>
                    <div class="text-left">
                        <p class="font-medium text-blue-900">Go Home</p>
                        <p class="text-sm text-blue-700">Return to homepage</p>
                    </div>
                </a>
                
                <a href="{{ route('jobs.index') }}" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                    <i class="fas fa-search text-green-600 mr-3"></i>
                    <div class="text-left">
                        <p class="font-medium text-green-900">Browse Jobs</p>
                        <p class="text-sm text-green-700">Find opportunities</p>
                    </div>
                </a>
                
                <a href="{{ route('login') }}" class="flex items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                    <i class="fas fa-sign-in-alt text-purple-600 mr-3"></i>
                    <div class="text-left">
                        <p class="font-medium text-purple-900">Login</p>
                        <p class="text-sm text-purple-700">Access your account</p>
                    </div>
                </a>
                
                <a href="{{ route('register') }}" class="flex items-center p-4 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition-colors">
                    <i class="fas fa-user-plus text-yellow-600 mr-3"></i>
                    <div class="text-left">
                        <p class="font-medium text-yellow-900">Register</p>
                        <p class="text-sm text-yellow-700">Create new account</p>
                    </div>
                </a>
            </div>
        </div>

        <!-- Contact Support -->
        <div class="bg-gray-50 rounded-lg p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Still having issues?</h3>
            <p class="text-gray-600 mb-4">
                If this error persists, please contact our technical support team with details about what you were trying to do.
            </p>
            <div class="flex justify-center space-x-4">
                <a href="mailto:tech-support@jembatankarir.com" class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                    <i class="fas fa-envelope mr-2"></i>Report Issue
                </a>
                <button onclick="location.reload()" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    <i class="fas fa-refresh mr-2"></i>Try Again
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-refresh after 30 seconds
setTimeout(function() {
    if (confirm('Would you like to try loading the page again?')) {
        location.reload();
    }
}, 30000);
</script>
@endsection 