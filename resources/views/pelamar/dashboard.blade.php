@extends('layouts.pelamar')

@section('title', 'Dashboard Pelamar - Karirku')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100">
    <!-- Enhanced Hero Section -->
    <div class="relative bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 shadow-xl">
        <div class="absolute inset-0 bg-black opacity-10"></div>
        <div class="relative container mx-auto px-4 py-12">
            <div class="flex items-center justify-between">
                <div class="text-white">
                    <h1 class="text-4xl font-bold mb-3">Selamat Datang, {{ auth()->user()->name }}! 👋</h1>
                    <p class="text-blue-100 text-lg">Kelola lamaran dan profil Anda</p>
                    <div class="flex items-center mt-4 space-x-4">
                        <div class="flex items-center bg-white bg-opacity-20 rounded-full px-4 py-2">
                            <div class="w-2 h-2 bg-green-400 rounded-full mr-2"></div>
                            <span class="text-sm">Status: Aktif</span>
                        </div>
                        <div class="text-blue-100 text-sm">
                            <i class="fas fa-calendar-alt mr-1"></i>
                            {{ now()->format('d M Y') }}
                        </div>
                    </div>
                </div>
                <div class="hidden lg:block">
                    <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-2xl p-6 border border-white border-opacity-30">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-white mb-2">{{ $stats['total_applications'] }}</div>
                            <div class="text-blue-100 text-sm">Total Lamaran</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-8">
        <!-- Enhanced Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="group bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl hover:scale-105 transition-all duration-300">
                <div class="flex items-center">
                    <div class="p-4 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 text-white shadow-lg">
                        <i class="fas fa-file-alt text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Lamaran</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $stats['total_applications'] }}</p>
                    </div>
                </div>
            </div>

            <div class="group bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl hover:scale-105 transition-all duration-300">
                <div class="flex items-center">
                    <div class="p-4 rounded-2xl bg-gradient-to-br from-yellow-500 to-orange-500 text-white shadow-lg">
                        <i class="fas fa-clock text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Menunggu Review</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $stats['pending_applications'] }}</p>
                    </div>
                </div>
            </div>

            <div class="group bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl hover:scale-105 transition-all duration-300">
                <div class="flex items-center">
                    <div class="p-4 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-500 text-white shadow-lg">
                        <i class="fas fa-check-circle text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Diterima</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $stats['accepted_applications'] }}</p>
                    </div>
                </div>
            </div>

            <div class="group bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl hover:scale-105 transition-all duration-300">
                <div class="flex items-center">
                    <div class="p-4 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-500 text-white shadow-lg">
                        <i class="fas fa-calendar-check text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Interview Dijadwalkan</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $scheduled_interviews->count() }}</p>
                    </div>
                </div>
            </div>
        </div>


        <!-- Interview Schedule -->
        @if($scheduled_interviews->count() > 0)
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 mb-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-calendar-check text-green-600 mr-3"></i>
                    Jadwal Interview
                </h2>
                <div class="text-sm text-gray-600">
                    <i class="fas fa-info-circle mr-1"></i>
                    {{ $scheduled_interviews->count() }} interview dijadwalkan
                </div>
            </div>
            
            <div class="space-y-4">
                @foreach($scheduled_interviews as $application)
                <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl p-6 hover:shadow-md transition-shadow border border-green-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center text-white font-bold text-lg mr-4">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">{{ $application->job->title }}</h3>
                                <p class="text-gray-600">{{ $application->job->mitra->company_name }}</p>
                                <div class="flex items-center mt-2 space-x-4">
                                    <span class="text-sm text-gray-600">
                                        <i class="fas fa-calendar mr-1"></i>
                                        {{ \Carbon\Carbon::parse($application->interview_date)->format('d M Y') }}
                                    </span>
                                    <span class="text-sm text-gray-600">
                                        <i class="fas fa-clock mr-1"></i>
                                        {{ \Carbon\Carbon::parse($application->interview_time)->format('H:i') }}
                                    </span>
                                    <span class="text-sm text-gray-600">
                                        <i class="fas fa-stopwatch mr-1"></i>
                                        {{ $application->interview_duration }} menit
                                    </span>
                                </div>
                                <div class="flex items-center mt-2">
                                    <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-800 mr-2">
                                        {{ ucfirst($application->interview_type) }}
                                    </span>
                                    <span class="text-xs text-gray-600">
                                        <i class="fas fa-map-marker-alt mr-1"></i>
                                        {{ $application->interview_location }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm text-gray-600 mb-2">Interviewer: {{ $application->interviewer_name }}</div>
                            <div class="flex space-x-2">
                                <span class="text-xs px-2 py-1 rounded-full 
                                    @if($application->interview_status === 'scheduled') bg-blue-100 text-blue-800
                                    @elseif($application->interview_status === 'confirmed') bg-green-100 text-green-800
                                    @else bg-purple-100 text-purple-800 @endif">
                                    @switch($application->interview_status)
                                        @case('scheduled') Dijadwalkan @break
                                        @case('confirmed') Dikonfirmasi @break
                                        @case('completed') Selesai @break
                                    @endswitch
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    @if($application->interview_instructions)
                    <div class="mt-4 p-4 bg-blue-50 rounded-lg border border-blue-200">
                        <h4 class="font-medium text-gray-900 mb-2 flex items-center">
                            <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                            Instruksi Interview
                        </h4>
                        <p class="text-sm text-gray-700 leading-relaxed">{{ $application->interview_instructions }}</p>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Recent Applications -->
        @if($recent_applications->count() > 0)
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 mb-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-history text-blue-600 mr-3"></i>
                    Lamaran Terbaru
                </h2>
                <a href="{{ route('pelamar.applications.index') }}" class="text-blue-600 hover:text-blue-700 font-medium">
                    Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            <div class="space-y-4">
                @foreach($recent_applications as $application)
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-lg mr-4">
                                {{ substr($application->job->title, 0, 1) }}
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">{{ $application->job->title }}</h3>
                                <p class="text-gray-600">{{ $application->job->mitra->company_name }}</p>
                                <div class="flex items-center mt-1">
                                    <span class="text-xs text-gray-500">
                                        <i class="fas fa-calendar mr-1"></i>
                                        {{ $application->created_at->format('d M Y') }}
                                    </span>
                                    <span class="mx-2 text-gray-300">•</span>
                                    <span class="text-xs px-2 py-1 rounded-full {{ $application->status_badge_class }}">
                                        {{ $application->status_text }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm text-gray-600">Lamaran #{{ $application->id }}</div>
                            <a href="{{ route('pelamar.applications.show', $application->id) }}" 
                               class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Professional Job Recommendations -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 mb-6">
            <!-- Clean Header -->
            <div class="flex items-center justify-between mb-5">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-robot text-white text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Rekomendasi Pekerjaan AI</h3>
                        <p class="text-gray-500 text-sm">Content-Based Filtering Algorithm</p>
                        <div class="flex items-center mt-1">
                            <div class="flex items-center bg-blue-50 rounded-lg px-2 py-1 mr-2">
                                <i class="fas fa-brain text-blue-600 mr-1 text-xs"></i>
                                <span class="text-xs font-medium text-blue-700">5 Faktor Analisis</span>
                            </div>
                            <div class="flex items-center bg-green-50 rounded-lg px-2 py-1">
                                <i class="fas fa-chart-line text-green-600 mr-1 text-xs"></i>
                                <span class="text-xs font-medium text-green-700">Real-time Scoring</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <button onclick="refreshRecommendations()" class="px-3 py-2 bg-blue-50 text-blue-600 text-sm rounded-md hover:bg-blue-100 transition-colors border border-blue-200">
                        <i class="fas fa-sync-alt mr-1"></i>Refresh
                    </button>
                    <button onclick="forceRegenerate()" class="px-3 py-2 bg-orange-50 text-orange-600 text-sm rounded-md hover:bg-orange-100 transition-colors border border-orange-200">
                        <i class="fas fa-magic mr-1"></i>Regenerate
                    </button>
                    <a href="{{ route('pelamar.recommendations.index') }}" class="px-3 py-2 text-blue-600 hover:text-blue-700 text-sm font-medium">
                        Lihat Semua →
                    </a>
                </div>
            </div>

            <!-- Enhanced AI-Powered Recommendations -->
            @if(isset($recommendations) && count($recommendations) > 0)
                <div class="space-y-6">
                    @foreach(array_slice($recommendations, 0, 3) as $index => $recommendation)
                                    @php
                                        $score = $recommendation['similarity_score'] ?? 0;
                                        $breakdown = $recommendation['similarity_breakdown'] ?? [];
                            $reasons = $recommendation['matching_reasons'] ?? [];
                                        
                                        if ($score >= 0.8) {
                                            $scoreColor = 'text-green-600';
                                $scoreBg = 'bg-green-50';
                                $scoreBorder = 'border-green-200';
                                            $scoreText = 'Sangat Cocok';
                                $badgeColor = 'bg-green-100 text-green-800';
                                        } elseif ($score >= 0.6) {
                                            $scoreColor = 'text-blue-600';
                                $scoreBg = 'bg-blue-50';
                                $scoreBorder = 'border-blue-200';
                                            $scoreText = 'Cocok';
                                $badgeColor = 'bg-blue-100 text-blue-800';
                                        } elseif ($score >= 0.4) {
                                            $scoreColor = 'text-yellow-600';
                                $scoreBg = 'bg-yellow-50';
                                $scoreBorder = 'border-yellow-200';
                                            $scoreText = 'Cukup Cocok';
                                $badgeColor = 'bg-yellow-100 text-yellow-800';
                                        } else {
                                            $scoreColor = 'text-gray-600';
                                $scoreBg = 'bg-gray-50';
                                $scoreBorder = 'border-gray-200';
                                            $scoreText = 'Kurang Cocok';
                                $badgeColor = 'bg-gray-100 text-gray-800';
                                        }
                                    @endphp
                                    
                        <div class="group bg-white rounded-2xl shadow-lg border border-gray-200 hover:shadow-xl hover:border-blue-300 transition-all duration-300 overflow-hidden">
                            <!-- Header with AI Badge -->
                            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-gray-100">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <div class="flex items-center space-x-2">
                                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center">
                                                <i class="fas fa-robot text-white text-sm"></i>
                                            </div>
                                            <div>
                                                <h4 class="text-lg font-bold text-gray-900 group-hover:text-blue-600 transition-colors">
                                                    {{ $recommendation['job']->title }}
                                                </h4>
                                                <p class="text-sm text-gray-600">{{ $recommendation['job']->mitra->company_name ?? 'Perusahaan' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <span class="px-3 py-1 {{ $badgeColor }} text-xs font-semibold rounded-full">
                                            {{ ucfirst($recommendation['job']->type) }}
                                        </span>
                                        <div class="text-right">
                                            <div class="text-xs text-gray-500 mb-1">AI Score</div>
                                            <div class="text-2xl font-bold {{ $scoreColor }}">{{ number_format($score * 100, 0) }}%</div>
                                            <div class="text-xs {{ $scoreColor }} font-medium">{{ $scoreText }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Content -->
                            <div class="p-6">
                                <!-- Job Details -->
                                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                                    <!-- Left Column: Job Info -->
                                    <div class="lg:col-span-2 space-y-4">
                                        <!-- Location & Salary -->
                                        <div class="flex items-center space-x-6 text-sm">
                                            <div class="flex items-center text-gray-600">
                                                <i class="fas fa-map-marker-alt mr-2 text-red-500"></i>
                                                <span class="font-medium">{{ $recommendation['job']->location }}</span>
                                            </div>
                                            @if($recommendation['job']->salary_min && $recommendation['job']->salary_max)
                                                <div class="flex items-center text-gray-600">
                                                    <i class="fas fa-money-bill-wave mr-2 text-green-500"></i>
                                                    <span class="font-medium text-green-700">
                                                        Rp {{ number_format($recommendation['job']->salary_min) }} - {{ number_format($recommendation['job']->salary_max) }}
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                        
                                        <!-- AI Algorithm Explanation -->
                                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-4 border border-blue-100">
                                            <div class="flex items-center mb-3">
                                                <i class="fas fa-brain text-blue-600 mr-2"></i>
                                                <h5 class="font-semibold text-gray-900">Algoritma Content-Based Filtering</h5>
                                            </div>
                                            <p class="text-sm text-gray-700 mb-3">
                                                AI menganalisis profil Anda dan mencocokkannya dengan lowongan ini berdasarkan 5 faktor utama:
                                            </p>
                                            
                                            <!-- Algorithm Breakdown -->
                                            <div class="grid grid-cols-2 gap-3">
                                                <div class="flex items-center justify-between p-2 bg-white rounded-lg">
                                                    <div class="flex items-center">
                                                        <i class="fas fa-code text-blue-500 mr-2"></i>
                                                        <span class="text-xs font-medium text-gray-700">Skills (35%)</span>
                                                    </div>
                                                    <div class="flex items-center">
                                                        <div class="w-16 h-2 bg-gray-200 rounded-full mr-2">
                                                            <div class="h-2 bg-blue-500 rounded-full" style="width: {{ $breakdown['skills'] * 100 }}%"></div>
                                                        </div>
                                                        <span class="text-xs font-bold text-blue-600">{{ number_format($breakdown['skills'] * 100, 0) }}%</span>
                                                    </div>
                                                </div>
                                                
                                                <div class="flex items-center justify-between p-2 bg-white rounded-lg">
                                                    <div class="flex items-center">
                                                        <i class="fas fa-graduation-cap text-purple-500 mr-2"></i>
                                                        <span class="text-xs font-medium text-gray-700">Education (25%)</span>
                                                    </div>
                                                    <div class="flex items-center">
                                                        <div class="w-16 h-2 bg-gray-200 rounded-full mr-2">
                                                            <div class="h-2 bg-purple-500 rounded-full" style="width: {{ $breakdown['education'] * 100 }}%"></div>
                                                        </div>
                                                        <span class="text-xs font-bold text-purple-600">{{ number_format($breakdown['education'] * 100, 0) }}%</span>
                                                    </div>
                                                </div>
                                                
                                                <div class="flex items-center justify-between p-2 bg-white rounded-lg">
                                                    <div class="flex items-center">
                                                        <i class="fas fa-chart-line text-green-500 mr-2"></i>
                                                        <span class="text-xs font-medium text-gray-700">TF-IDF (25%)</span>
                                                    </div>
                                                    <div class="flex items-center">
                                                        <div class="w-16 h-2 bg-gray-200 rounded-full mr-2">
                                                            <div class="h-2 bg-green-500 rounded-full" style="width: {{ $breakdown['tfidf'] * 100 }}%"></div>
                                                        </div>
                                                        <span class="text-xs font-bold text-green-600">{{ number_format($breakdown['tfidf'] * 100, 0) }}%</span>
                                                    </div>
                                                </div>
                                                
                                                <div class="flex items-center justify-between p-2 bg-white rounded-lg">
                                                    <div class="flex items-center">
                                                        <i class="fas fa-briefcase text-orange-500 mr-2"></i>
                                                        <span class="text-xs font-medium text-gray-700">Experience (10%)</span>
                                                    </div>
                                                    <div class="flex items-center">
                                                        <div class="w-16 h-2 bg-gray-200 rounded-full mr-2">
                                                            <div class="h-2 bg-orange-500 rounded-full" style="width: {{ $breakdown['experience'] * 100 }}%"></div>
                                                        </div>
                                                        <span class="text-xs font-bold text-orange-600">{{ number_format($breakdown['experience'] * 100, 0) }}%</span>
                                                    </div>
                                                </div>
                                                
                                                <div class="flex items-center justify-between p-2 bg-white rounded-lg col-span-2">
                                                    <div class="flex items-center">
                                                        <i class="fas fa-map-marker-alt text-red-500 mr-2"></i>
                                                        <span class="text-xs font-medium text-gray-700">Location (5%)</span>
                                                    </div>
                                                    <div class="flex items-center">
                                                        <div class="w-16 h-2 bg-gray-200 rounded-full mr-2">
                                                            <div class="h-2 bg-red-500 rounded-full" style="width: {{ $breakdown['location'] * 100 }}%"></div>
                                                        </div>
                                                        <span class="text-xs font-bold text-red-600">{{ number_format($breakdown['location'] * 100, 0) }}%</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Matching Reasons -->
                                        @if(count($reasons) > 0)
                                            <div class="bg-gray-50 rounded-xl p-4">
                                                <div class="flex items-center mb-3">
                                                    <i class="fas fa-lightbulb text-yellow-500 mr-2"></i>
                                                    <h5 class="font-semibold text-gray-900">Mengapa Direkomendasikan?</h5>
                                                </div>
                                                <div class="space-y-2">
                                                    @foreach(array_slice($reasons, 0, 4) as $reason)
                                                        <div class="flex items-start">
                                                            <i class="fas fa-check-circle text-green-500 mr-2 mt-0.5 text-xs"></i>
                                                            <span class="text-sm text-gray-700">{{ $reason }}</span>
                                                        </div>
                                                    @endforeach
                                            </div>
                                        </div>
                                    @endif
                                    </div>
                                    
                                    <!-- Right Column: Visual Score & Actions -->
                                    <div class="space-y-4">
                                        <!-- Score Visualization -->
                                        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-4 border border-blue-100">
                                            <div class="text-center">
                                                <div class="text-xs text-gray-500 mb-2">Total Kecocokan</div>
                                                <div class="relative w-24 h-24 mx-auto mb-3">
                                                    <svg class="w-24 h-24 transform -rotate-90" viewBox="0 0 100 100">
                                                        <circle cx="50" cy="50" r="40" stroke="#e5e7eb" stroke-width="8" fill="none"/>
                                                        <circle cx="50" cy="50" r="40" stroke="url(#gradient{{ $index }})" stroke-width="8" fill="none" 
                                                                stroke-dasharray="{{ 2 * pi() * 40 }}" 
                                                                stroke-dashoffset="{{ 2 * pi() * 40 * (1 - $score) }}" 
                                                                stroke-linecap="round" class="transition-all duration-1000"/>
                                                    </svg>
                                                    <div class="absolute inset-0 flex items-center justify-center">
                                                        <div class="text-center">
                                                            <div class="text-2xl font-bold {{ $scoreColor }}">{{ number_format($score * 100, 0) }}%</div>
                                                            <div class="text-xs {{ $scoreColor }} font-medium">{{ $scoreText }}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="text-xs text-gray-600">
                                                    Berdasarkan analisis AI terhadap profil Anda
                                                </div>
                                </div>
                            </div>
                            
                                        <!-- Special Features -->
                                    @if($recommendation['job']->disability_friendly_features)
                                            <div class="bg-purple-50 rounded-xl p-3 border border-purple-100">
                                                <div class="flex items-center">
                                                    <i class="fas fa-universal-access text-purple-600 mr-2"></i>
                                                    <span class="text-sm font-medium text-purple-800">Ramah Disabilitas</span>
                                                </div>
                                            </div>
                                    @endif
                                        
                                        <!-- Action Buttons -->
                                        <div class="space-y-2">
                                            <a href="{{ route('jobs.show', $recommendation['job']->id) }}" 
                                               class="w-full px-4 py-3 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition-colors flex items-center justify-center">
                                                <i class="fas fa-eye mr-2"></i>
                                                Lihat Detail
                                            </a>
                                            <a href="{{ route('jobs.apply', $recommendation['job']->id) }}" 
                                               class="w-full px-4 py-3 bg-green-600 text-white text-sm font-semibold rounded-lg hover:bg-green-700 transition-colors flex items-center justify-center">
                                                <i class="fas fa-paper-plane mr-2"></i>
                                                Lamar Sekarang
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- Professional Empty State -->
                <div class="text-center py-8">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-search text-gray-400 text-xl"></i>
                    </div>
                    <h3 class="text-base font-medium text-gray-900 mb-2">Belum ada rekomendasi</h3>
                    <p class="text-gray-500 text-sm mb-4">Kami akan memberikan rekomendasi berdasarkan skill Anda</p>
                    <button onclick="refreshRecommendations()" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700 transition-colors">
                        Refresh Rekomendasi
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- SVG Gradients for Circular Progress -->
<svg style="position: absolute; width: 0; height: 0;" aria-hidden="true">
    <defs>
        <linearGradient id="gradient0" x1="0%" y1="0%" x2="100%" y2="0%">
            <stop offset="0%" style="stop-color:#3B82F6;stop-opacity:1" />
            <stop offset="100%" style="stop-color:#6366F1;stop-opacity:1" />
        </linearGradient>
        <linearGradient id="gradient1" x1="0%" y1="0%" x2="100%" y2="0%">
            <stop offset="0%" style="stop-color:#10B981;stop-opacity:1" />
            <stop offset="100%" style="stop-color:#059669;stop-opacity:1" />
        </linearGradient>
        <linearGradient id="gradient2" x1="0%" y1="0%" x2="100%" y2="0%">
            <stop offset="0%" style="stop-color:#F59E0B;stop-opacity:1" />
            <stop offset="100%" style="stop-color:#D97706;stop-opacity:1" />
        </linearGradient>
    </defs>
</svg>

<script>
function refreshRecommendations() {
    // Show loading state
    const button = event.target.closest('button');
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Loading...';
    button.disabled = true;
    
    // Simulate API call
    setTimeout(() => {
        location.reload();
    }, 1000);
}

function forceRegenerate() {
    if (confirm('Apakah Anda yakin ingin memaksa regenerasi rekomendasi? Ini akan menghapus cache dan menghitung ulang semua rekomendasi.')) {
        // Show loading state
        const button = event.target.closest('button');
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Regenerating...';
        button.disabled = true;
        
        // Simulate API call
        setTimeout(() => {
            location.reload();
        }, 2000);
    }
}

// Animate progress bars on scroll
document.addEventListener('DOMContentLoaded', function() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const progressBars = entry.target.querySelectorAll('.rounded-full > div');
                progressBars.forEach(bar => {
                    const width = bar.style.width;
                    bar.style.width = '0%';
                    setTimeout(() => {
                        bar.style.transition = 'width 1s ease-in-out';
                        bar.style.width = width;
                    }, 100);
                });
            }
        });
    }, observerOptions);
    
    // Observe all recommendation cards
    document.querySelectorAll('.group.bg-white.rounded-2xl').forEach(card => {
        observer.observe(card);
    });
});
</script>
@endsection 