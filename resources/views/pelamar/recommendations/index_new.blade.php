@extends('layouts.pelamar')

@section('title', 'Rekomendasi Pekerjaan - Karirku')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Enhanced Header with AI Algorithm Info -->
    <div class="text-center mb-8">
        <div class="flex items-center justify-center mb-4">
            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center mr-4">
                <i class="fas fa-robot text-white text-xl"></i>
            </div>
            <h1 class="text-4xl font-bold text-gray-900">Rekomendasi Pekerjaan AI</h1>
        </div>
        <p class="text-xl text-gray-600 mb-4">Content-Based Filtering Algorithm</p>
        <div class="flex items-center justify-center space-x-4">
            <div class="flex items-center bg-blue-50 rounded-lg px-3 py-2">
                <i class="fas fa-brain text-blue-600 mr-2"></i>
                <span class="text-sm font-medium text-blue-700">5 Faktor Analisis</span>
            </div>
            <div class="flex items-center bg-green-50 rounded-lg px-3 py-2">
                <i class="fas fa-chart-line text-green-600 mr-2"></i>
                <span class="text-sm font-medium text-green-700">Real-time Scoring</span>
            </div>
            <div class="flex items-center bg-purple-50 rounded-lg px-3 py-2">
                <i class="fas fa-cogs text-purple-600 mr-2"></i>
                <span class="text-sm font-medium text-purple-700">AI Matching</span>
            </div>
        </div>
    </div>

    @if(count($recommendations) > 0)
        <!-- Enhanced AI-Powered Recommendations -->
        <div class="space-y-8">
            @foreach($recommendations as $index => $recommendation)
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
        <!-- Empty State -->
        <div class="text-center py-12">
            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-search text-gray-400 text-3xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum ada rekomendasi</h3>
            <p class="text-gray-600 mb-6">Kami akan memberikan rekomendasi berdasarkan profil dan skills Anda</p>
            <form method="POST" action="{{ route('pelamar.refresh-recommendations') }}" class="inline">
                @csrf
                <button type="submit" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-3 rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 font-medium">
                    <i class="fas fa-sync-alt mr-2"></i>
                    Generate Rekomendasi
                </button>
            </form>
        </div>
    @endif

    <!-- Refresh Recommendations -->
    @if(count($recommendations) > 0)
        <div class="text-center mt-8">
            <form method="POST" action="{{ route('pelamar.refresh-recommendations') }}" class="inline">
                @csrf
                <button type="submit" class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-8 py-3 rounded-xl hover:from-purple-700 hover:to-pink-700 transition-all duration-300 font-medium">
                    <i class="fas fa-sync-alt mr-2"></i>
                    Refresh Rekomendasi
                </button>
            </form>
        </div>
    @endif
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
