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
        <!-- Recommendations Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            @foreach($recommendations as $recommendation)
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 hover:shadow-2xl hover:scale-105 transition-all duration-300 overflow-hidden">
                    <div class="p-8">
                        <!-- Job Header -->
                        <div class="flex items-start justify-between mb-6">
                            <div class="flex-1">
                                <div class="flex items-center mb-4">
                                    @if($recommendation['job']->mitra->company_logo)
                                        <img src="{{ asset('storage/' . $recommendation['job']->mitra->company_logo) }}" alt="{{ $recommendation['job']->mitra->company_name }}" class="w-14 h-14 rounded-2xl object-cover mr-4 shadow-lg border-2 border-gray-100">
                                    @else
                                        <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center text-white font-bold text-lg mr-4 shadow-lg">
                                            {{ substr($recommendation['job']->mitra->company_name, 0, 1) }}
                                        </div>
                                    @endif
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors">
                                            {{ $recommendation['job']->title }}
                                        </h3>
                                        <p class="text-gray-600 font-medium">{{ $recommendation['job']->mitra->company_name }}</p>
                                    </div>
                                </div>
                                
                                <!-- Similarity Score -->
                                <div class="mb-4">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-medium text-gray-600">Kecocokan:</span>
                                        <div class="flex items-center">
                                            <div class="w-24 bg-gray-200 rounded-full h-2 mr-2">
                                                <div class="bg-gradient-to-r from-green-400 to-blue-500 h-2 rounded-full" 
                                                     style="width: {{ $recommendation['similarity_score'] * 100 }}%"></div>
                                            </div>
                                                                                           @php
                                                   $score = $recommendation['similarity_score'];
                                                   if ($score >= 0.8) {
                                                       $text = 'Sangat Cocok';
                                                       $textColor = 'text-green-600';
                                                   } elseif ($score >= 0.6) {
                                                       $text = 'Cocok';
                                                       $textColor = 'text-blue-600';
                                                   } elseif ($score >= 0.4) {
                                                       $text = 'Cukup Cocok';
                                                       $textColor = 'text-yellow-600';
                                                   } else {
                                                       $text = 'Kurang Cocok';
                                                       $textColor = 'text-gray-600';
                                                   }
                                               @endphp
                                               <span class="text-sm font-bold {{ $textColor }}">
                                                   {{ $text }}
                                               </span>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Job Meta -->
                                <div class="grid grid-cols-2 gap-4 mb-6">
                                    <div class="flex items-center text-sm text-gray-600">
                                        <i class="fas fa-map-marker-alt text-blue-500 mr-2"></i>
                                        {{ $recommendation['job']->location }}
                                    </div>
                                    <div class="flex items-center text-sm text-gray-600">
                                        <i class="fas fa-clock text-green-500 mr-2"></i>
                                        {{ ucfirst($recommendation['job']->type) }}
                                    </div>
                                    <div class="flex items-center text-sm text-gray-600">
                                        <i class="fas fa-user-tie text-purple-500 mr-2"></i>
                                        {{ ucfirst($recommendation['job']->experience_level) }}
                                    </div>
                                    <div class="flex items-center text-sm text-gray-600">
                                        <i class="fas fa-money-bill-wave text-yellow-500 mr-2"></i>
                                        Rp {{ number_format($recommendation['job']->salary_min) }} - {{ number_format($recommendation['job']->salary_max) }}
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex flex-col items-end space-y-2">
                                @if($recommendation['job']->disability_friendly_features)
                                    <span class="bg-green-100 text-green-800 text-xs px-3 py-1 rounded-full font-medium">
                                        <i class="fas fa-heart mr-1"></i>Ramah Disabilitas
                                    </span>
                                @endif
                                <span class="bg-blue-100 text-blue-800 text-xs px-3 py-1 rounded-full font-medium">
                                    {{ ucfirst($recommendation['job']->type) }}
                                </span>
                            </div>
                        </div>
                        
                        <!-- Job Description -->
                        <div class="mb-6">
                            <p class="text-gray-700 leading-relaxed">{{ Str::limit($recommendation['job']->description, 150) }}</p>
                        </div>
                        
                        <!-- Matching Reasons -->
                        @if(!empty($recommendation['matching_reasons']))
                        <div class="mb-6">
                            <h4 class="text-sm font-semibold text-gray-700 mb-3">Mengapa Cocok:</h4>
                            <div class="space-y-2">
                                @foreach($recommendation['matching_reasons'] as $reason)
                                    <div class="flex items-center text-sm text-gray-600">
                                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                        {{ $reason }}
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                        
                            <!-- Skills -->
                            @if($recommendation['job']->skills_required)
                            <div class="mb-4">
                                <h4 class="text-xs font-semibold text-gray-700 mb-2">Skills:</h4>
                                <div class="flex flex-wrap gap-1">
                                    @php
                                        $skills = [];
                                        if (is_array($recommendation['job']->skills_required)) {
                                            $skills = $recommendation['job']->skills_required;
                                        } elseif (is_string($recommendation['job']->skills_required)) {
                                            // Try to decode as JSON first
                                            $decoded = json_decode($recommendation['job']->skills_required, true);
                                            if (is_array($decoded)) {
                                                $skills = $decoded;
                                            } else {
                                                // If not JSON, split by comma
                                                $skills = array_map('trim', explode(',', $recommendation['job']->skills_required));
                                            }
                                        }
                                    @endphp
                                    @foreach(array_slice($skills, 0, 3) as $skill)
                                        @if(trim($skill))
                                            <span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full">{{ trim($skill) }}</span>
                                        @endif
                                    @endforeach
                                    @if(count($skills) > 3)
                                        <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">+{{ count($skills) - 3 }}</span>
                                    @endif
                                </div>
                            </div>
                            @endif
                        
                        <!-- Action Buttons -->
                        <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                            <div class="flex items-center space-x-3">
                                @php
                                    $hasApplied = auth()->user()->applications()->where('job_id', $recommendation['job']->id)->exists();
                                @endphp
                                
                                @if($hasApplied)
                                    <!-- Already Applied Indicator -->
                                    <div class="flex items-center bg-green-100 text-green-800 px-4 py-2 rounded-xl">
                                        <i class="fas fa-check-circle mr-2"></i>
                                        <span class="text-sm font-medium">Sudah Dilamar</span>
                                    </div>
                                    <a href="{{ route('jobs.show', $recommendation['job']->id) }}" 
                                       class="bg-gray-500 text-white px-4 py-2 rounded-xl hover:bg-gray-600 transition-all duration-300 font-medium">
                                        <i class="fas fa-eye mr-2"></i>
                                        Lihat Detail
                                    </a>
                                @else
                                    <!-- Apply Button -->
                                    <a href="{{ route('jobs.apply', $recommendation['job']->id) }}" 
                                       class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-2 rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 font-medium">
                                        <i class="fas fa-paper-plane mr-2"></i>
                                        Lamar Sekarang
                                    </a>
                                @endif
                            </div>
                            
                            <div class="text-right">
                                <div class="text-sm text-gray-500">Deadline</div>
                                <div class="text-sm font-medium text-gray-700">{{ $recommendation['job']->deadline->format('d M Y') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Refresh Recommendations -->
        <div class="text-center mt-8">
            <form method="POST" action="{{ route('pelamar.refresh-recommendations') }}" class="inline">
                @csrf
                <button type="submit" class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-8 py-3 rounded-xl hover:from-purple-700 hover:to-pink-700 transition-all duration-300 font-medium">
                    <i class="fas fa-sync-alt mr-2"></i>
                    Refresh Rekomendasi
                </button>
            </form>
        </div>
    @else
        <!-- Empty State -->
        <div class="text-center py-16">
            <div class="bg-white rounded-2xl shadow-lg p-12 max-w-md mx-auto">
                <div class="text-gray-400 mb-6">
                    <i class="fas fa-search text-6xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Tidak Ada Rekomendasi</h3>
                <p class="text-gray-600 mb-8">Belum ada lowongan yang cocok dengan profil Anda. Coba update skills atau preferensi Anda.</p>
                <div class="space-y-3">
                    <a href="{{ route('pelamar.profile') }}" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-8 py-3 rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 font-medium block">
                        <i class="fas fa-user-edit mr-2"></i>
                        Update Profil
                    </a>
                    <a href="{{ route('public.jobs.search') }}" class="bg-gray-500 text-white px-8 py-3 rounded-xl hover:bg-gray-600 transition-all duration-300 font-medium block">
                        <i class="fas fa-search mr-2"></i>
                        Cari Lowongan
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection 