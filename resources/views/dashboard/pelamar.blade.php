@extends('layouts.app')

@section('title', 'Dashboard Pelamar - Karirku')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Welcome Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg shadow-lg p-6 mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">
                    Selamat datang, {{ auth()->user()->name }}!
                </h1>
                <p class="text-blue-100">
                    Temukan pekerjaan yang sesuai dengan skills dan kebutuhan Anda
                </p>
            </div>
            <div class="text-right">
                <div class="text-2xl font-bold text-white">{{ $stats['total_recommendations'] }}</div>
                <div class="text-blue-100">Rekomendasi Tersedia</div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-file-alt text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Lamaran</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_applications'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-clock text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Menunggu Review</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['pending_applications'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Diterima</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['accepted_applications'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-star text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Belum Dilihat</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['unviewed_recommendations'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <a href="{{ route('jobs.recommendations') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-star text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Lihat Rekomendasi</h3>
                    <p class="text-gray-600">Lowongan yang sesuai dengan profil Anda</p>
                </div>
            </div>
        </a>

        <a href="{{ route('jobs.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-search text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Cari Lowongan</h3>
                    <p class="text-gray-600">Jelajahi semua lowongan tersedia</p>
                </div>
            </div>
        </a>

        <a href="{{ route('profile.pelamar') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-user-edit text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Update Profil</h3>
                    <p class="text-gray-600">Perbarui skills dan preferensi</p>
                </div>
            </div>
        </a>
    </div>

    <!-- Recent Applications -->
    <div class="bg-white rounded-lg shadow mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Lamaran Terbaru</h2>
        </div>
        <div class="p-6">
            @if($recent_applications->count() > 0)
                <div class="space-y-4">
                    @foreach($recent_applications as $application)
                        <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold text-gray-900">{{ $application->job->title }}</h3>
                                <p class="text-gray-600">{{ $application->job->mitra->company_name }}</p>
                                <p class="text-sm text-gray-500">{{ $application->created_at->format('d M Y') }}</p>
                            </div>
                            <div class="flex items-center space-x-4">
                                <span class="px-3 py-1 rounded-full text-sm font-medium {{ $application->status_badge_class }}">
                                    {{ $application->status_text }}
                                </span>
                                <a href="{{ route('applications.show', $application) }}" class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4 text-center">
                    <a href="{{ route('applications.my') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                        Lihat Semua Lamaran
                    </a>
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-file-alt text-4xl text-gray-400 mb-4"></i>
                    <p class="text-gray-600">Belum ada lamaran yang diajukan</p>
                    <a href="{{ route('jobs.index') }}" class="mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        Cari Lowongan
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Job Recommendations -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-900">Rekomendasi Pekerjaan</h2>
            <form method="POST" action="{{ route('dashboard.generate-recommendations') }}" class="inline">
                @csrf
                <button type="submit" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    <i class="fas fa-sync-alt mr-1"></i>
                    Refresh Rekomendasi
                </button>
            </form>
        </div>
        <div class="p-6">
            @if($recommendations->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($recommendations as $recommendation)
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                            <div class="flex justify-between items-start mb-3">
                                <h3 class="text-lg font-semibold text-gray-900">{{ $recommendation->job->title }}</h3>
                                <span class="px-2 py-1 rounded-full text-xs font-medium {{ $recommendation->similarity_badge_class }}">
                                    {{ $recommendation->similarity_percentage }}% Cocok
                                </span>
                            </div>
                            <p class="text-gray-600 text-sm mb-2">{{ $recommendation->job->mitra->company_name }}</p>
                            <p class="text-gray-500 text-sm mb-3">{{ $recommendation->job->location }}</p>
                            
                            @if($recommendation->matching_reasons)
                                <div class="mb-3">
                                    @foreach($recommendation->matching_reasons as $reason)
                                        <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded mr-1 mb-1">
                                            {{ $reason }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                            
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-500">
                                    <i class="fas fa-money-bill-wave mr-1"></i>
                                    {{ $recommendation->job->salary_min ? 'Rp ' . number_format($recommendation->job->salary_min) : 'Gaji Dirahasiakan' }}
                                </span>
                                <a href="{{ route('jobs.show', $recommendation->job) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-6 text-center">
                    <a href="{{ route('jobs.recommendations') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                        Lihat Semua Rekomendasi
                    </a>
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-star text-4xl text-gray-400 mb-4"></i>
                    <p class="text-gray-600">Belum ada rekomendasi pekerjaan</p>
                    <p class="text-gray-500 text-sm mb-4">Lengkapi profil Anda untuk mendapatkan rekomendasi yang lebih akurat</p>
                    <a href="{{ route('profile.pelamar') }}" class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        Update Profil
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection 