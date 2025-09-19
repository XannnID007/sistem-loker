@extends('layouts.mitra')

@section('title', 'Mitra Dashboard - Karirku')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center space-x-4 mb-4">
            @if(auth()->user()->company_logo)
                <div class="flex-shrink-0">
                    <img src="{{ asset('storage/' . auth()->user()->company_logo) }}" 
                         alt="{{ auth()->user()->company_name }} Logo" 
                         class="w-16 h-16 object-contain border border-gray-200 rounded-lg">
                </div>
            @else
                <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center border border-gray-200">
                    <i class="fas fa-building text-gray-400 text-2xl"></i>
                </div>
            @endif
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ auth()->user()->company_name }}</h1>
                <p class="text-gray-600">Mitra Dashboard - Kelola lowongan dan lamaran dari pelamar</p>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-briefcase text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Lowongan Aktif</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['active_jobs'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-clipboard-list text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Lamaran</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_applications'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-clock text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Menunggu Review</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['pending_applications'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-eye text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Lowongan</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_jobs'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Aksi Cepat</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('mitra.jobs.create') }}" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                <i class="fas fa-plus text-blue-600 mr-3"></i>
                <span class="text-blue-900 font-medium">Buat Lowongan</span>
            </a>
            <a href="{{ route('mitra.jobs.index') }}" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                <i class="fas fa-briefcase text-green-600 mr-3"></i>
                <span class="text-green-900 font-medium">Kelola Lowongan</span>
            </a>
            <a href="{{ route('mitra.applications.index') }}" class="flex items-center p-4 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition-colors">
                <i class="fas fa-file-alt text-yellow-600 mr-3"></i>
                <span class="text-yellow-900 font-medium">Lihat Lamaran</span>
            </a>
            <a href="{{ route('mitra.profile') }}" class="flex items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                <i class="fas fa-user text-purple-600 mr-3"></i>
                <span class="text-purple-900 font-medium">Profil Perusahaan</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Applications -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-gray-900">Lamaran Terbaru</h2>
                <a href="{{ route('mitra.applications.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Lihat Semua</a>
            </div>
            
            @if($recent_applications->count() > 0)
                <div class="space-y-4">
                    @foreach($recent_applications as $application)
                    <div class="border-l-4 border-blue-500 pl-4 py-2">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-medium text-gray-900">{{ $application->pelamar->name }}</p>
                                <p class="text-sm text-gray-600">{{ $application->job->title }}</p>
                                <p class="text-xs text-gray-500">{{ $application->created_at->diffForHumans() }}</p>
                            </div>
                            <span class="px-2 py-1 text-xs font-medium rounded-full {{ $application->status_badge_class }}">
                                {{ $application->status_text }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-4">Belum ada lamaran</p>
            @endif
        </div>

        <!-- Active Jobs -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-gray-900">Lowongan Aktif</h2>
                <a href="{{ route('mitra.jobs.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Lihat Semua</a>
            </div>
            
            @if($active_jobs->count() > 0)
                <div class="space-y-4">
                    @foreach($active_jobs as $job)
                    <div class="border-l-4 border-green-500 pl-4 py-2">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-medium text-gray-900">{{ $job->title }}</p>
                                <p class="text-sm text-gray-600">{{ $job->location }} • {{ ucfirst($job->type) }}</p>
                                <p class="text-xs text-gray-500">{{ $job->applications_count }} lamaran</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-medium text-gray-900">Rp {{ number_format($job->salary_min) }} - {{ number_format($job->salary_max) }}</p>
                                <p class="text-xs text-gray-500">{{ $job->deadline->format('d M Y') }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-4">Belum ada lowongan aktif</p>
            @endif
        </div>
    </div>

    <!-- Company Statistics -->
    <div class="bg-white rounded-lg shadow-md p-6 mt-8">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Statistik Perusahaan</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="text-3xl font-bold text-blue-600">{{ $stats['total_jobs'] }}</div>
                <div class="text-sm text-gray-600">Total Lowongan</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-green-600">{{ $stats['total_applications'] }}</div>
                <div class="text-sm text-gray-600">Total Lamaran</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-yellow-600">{{ $stats['pending_applications'] }}</div>
                <div class="text-sm text-gray-600">Menunggu Review</div>
            </div>
        </div>
    </div>
</div>
@endsection 