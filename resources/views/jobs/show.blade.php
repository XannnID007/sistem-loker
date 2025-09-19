@extends('layouts.app')

@section('title', $job->title . ' - Karirku')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100">
    <!-- Enhanced Breadcrumb -->
    <div class="bg-white shadow-sm border-b">
        <div class="container mx-auto px-4 py-4">
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-4">
                    <li>
                        <a href="{{ route('home') }}" class="text-gray-500 hover:text-blue-600 transition-colors">
                            <i class="fas fa-home"></i>
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <a href="{{ route('jobs.public') }}" class="text-gray-500 hover:text-blue-600 transition-colors">Cari Lowongan</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <span class="text-gray-900 font-medium">{{ $job->title }}</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Enhanced Main Content -->
            <div class="lg:col-span-2">
                <!-- Enhanced Job Header -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-8 mb-8">
                    <div class="flex items-start justify-between mb-6">
                        <div class="flex-1">
                            <div class="flex items-center mb-4">
                                <div class="flex items-center mb-6">
                                    @if($job->mitra->company_logo)
                                        <img src="{{ asset('storage/' . $job->mitra->company_logo) }}" alt="{{ $job->mitra->company_name }}" class="w-20 h-20 rounded-3xl object-cover mr-6 shadow-xl border-2 border-gray-100">
                                    @else
                                        <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-blue-600 rounded-3xl flex items-center justify-center text-white font-bold text-2xl mr-6 shadow-xl">
                                            {{ substr($job->mitra->company_name, 0, 1) }}
                                        </div>
                                    @endif
                                <div>
                                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $job->title }}</h1>
                                    <p class="text-xl text-gray-600 font-medium">{{ $job->mitra->company_name }}</p>
                                </div>
                            </div>
                            
                            <!-- Enhanced Job Meta -->
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-6">
                                <div class="flex items-center">
                                    <div class="p-3 rounded-xl bg-blue-100 text-blue-600 mr-3">
                                        <i class="fas fa-map-marker-alt text-lg"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm text-gray-500">Lokasi</div>
                                        <div class="font-medium text-gray-900">{{ $job->location }}</div>
                                    </div>
                                </div>
                                
                                <div class="flex items-center">
                                    <div class="p-3 rounded-xl bg-green-100 text-green-600 mr-3">
                                        <i class="fas fa-clock text-lg"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm text-gray-500">Jenis</div>
                                        <div class="font-medium text-gray-900">{{ ucfirst($job->type) }}</div>
                                    </div>
                                </div>
                                
                                <div class="flex items-center">
                                    <div class="p-3 rounded-xl bg-purple-100 text-purple-600 mr-3">
                                        <i class="fas fa-user-tie text-lg"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm text-gray-500">Pengalaman</div>
                                        <div class="font-medium text-gray-900">{{ $job->experience }}</div>
                                    </div>
                                </div>
                                
                                <div class="flex items-center">
                                    <div class="p-3 rounded-xl bg-yellow-100 text-yellow-600 mr-3">
                                        <i class="fas fa-graduation-cap text-lg"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm text-gray-500">Pendidikan</div>
                                        <div class="font-medium text-gray-900">{{ $job->education }}</div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Enhanced Salary and Status -->
                            <div class="flex items-center justify-between p-6 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl">
                                <div class="flex items-center">
                                    <div class="p-3 rounded-xl bg-yellow-100 text-yellow-600 mr-4">
                                        <i class="fas fa-money-bill-wave text-lg"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm text-gray-500">Gaji</div>
                                        <div class="font-bold text-gray-900 text-lg">Rp {{ number_format($job->salary_min) }} - {{ number_format($job->salary_max) }}</div>
                                    </div>
                                </div>
                                
                                @if($job->disability_friendly_features)
                                <div class="flex items-center">
                                    <div class="p-3 rounded-xl bg-green-100 text-green-600 mr-3">
                                        <i class="fas fa-heart text-lg"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm text-gray-500">Status</div>
                                        <div class="font-medium text-green-600">Ramah Disabilitas</div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Enhanced Job Description -->
                @if($job->description)
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-8 mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-file-alt text-blue-600 mr-3"></i>
                        Deskripsi Pekerjaan
                    </h2>
                    <div class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $job->description }}</div>
                </div>
                @endif
                
                <!-- Enhanced Responsibilities -->
                @if($job->responsibilities)
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-8 mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-tasks text-purple-600 mr-3"></i>
                        Tanggung Jawab
                    </h2>
                    <div class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $job->responsibilities }}</div>
                </div>
                @endif
                
                            <!-- Skills -->
                            @if($job->skills_required)
                            <div class="mb-4">
                                <h4 class="text-xs font-semibold text-gray-700 mb-2">Skills:</h4>
                                <div class="flex flex-wrap gap-1">
                                    @php
                                        $skills = [];
                                        if (is_array($job->skills_required)) {
                                            $skills = $job->skills_required;
                                        } elseif (is_string($job->skills_required)) {
                                            // Try to decode as JSON first
                                            $decoded = json_decode($job->skills_required, true);
                                            if (is_array($decoded)) {
                                                $skills = $decoded;
                                            } else {
                                                // If not JSON, split by comma
                                                $skills = array_map('trim', explode(',', $job->skills_required));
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
                
                <!-- Enhanced Benefits -->
                @if($job->benefits)
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-8 mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-gift text-pink-600 mr-3"></i>
                        Benefit & Fasilitas
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @php
                            $benefits = is_array($job->benefits_array) ? $job->benefits_array : (is_string($job->benefits_array) ? json_decode($job->benefits_array, true) : []);
                            $benefits = $benefits ?: [];
                        @endphp
                        @foreach($benefits as $benefit)
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span class="text-gray-700">{{ $benefit }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
                
                <!-- Enhanced Disability Features -->
                @if($job->disability_friendly_features)
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-8 mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-heart text-red-600 mr-3"></i>
                        Fitur Ramah Disabilitas
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @php
                            $features = is_array($job->disability_friendly_features_array) ? $job->disability_friendly_features_array : (is_string($job->disability_friendly_features_array) ? json_decode($job->disability_friendly_features_array, true) : []);
                            $features = $features ?: [];
                        @endphp
                        @foreach($features as $feature)
                        <div class="flex items-center">
                            <i class="fas fa-star text-yellow-500 mr-3"></i>
                            <span class="text-gray-700">{{ $feature }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            
            <!-- Enhanced Sidebar -->
            <div class="space-y-8">
                <!-- Enhanced Company Info -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-building text-blue-600 mr-3"></i>
                        Tentang Perusahaan
                    </h3>
                    
                    <div class="flex items-center mb-4">
                        @if($job->mitra->company_logo)
                            <img src="{{ asset('storage/' . $job->mitra->company_logo) }}" alt="{{ $job->mitra->company_name }}" class="w-12 h-12 rounded-xl object-cover mr-4">
                        @else
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center text-white font-bold mr-4">
                                {{ substr($job->mitra->company_name, 0, 1) }}
                            </div>
                        @endif
                        <div>
                            <h4 class="font-bold text-gray-900">{{ $job->mitra->company_name }}</h4>
                            <p class="text-sm text-gray-600">{{ $job->mitra->company_description ? Str::limit($job->mitra->company_description, 100) : 'Perusahaan terkemuka' }}</p>
                        </div>
                    </div>
                    
                    <div class="space-y-3">
                        @if($job->mitra->contact_person)
                        <div class="flex items-center text-sm">
                            <i class="fas fa-user text-gray-400 mr-3 w-4"></i>
                            <span class="text-gray-700">{{ $job->mitra->contact_person }}</span>
                        </div>
                        @endif
                        
                        @if($job->mitra->contact_phone)
                        <div class="flex items-center text-sm">
                            <i class="fas fa-phone text-gray-400 mr-3 w-4"></i>
                            <span class="text-gray-700">{{ $job->mitra->contact_phone }}</span>
                        </div>
                        @endif
                        
                        @if($job->mitra->contact_email)
                        <div class="flex items-center text-sm">
                            <i class="fas fa-envelope text-gray-400 mr-3 w-4"></i>
                            <span class="text-gray-700">{{ $job->mitra->contact_email }}</span>
                        </div>
                        @endif
                        
                        @if($job->mitra->company_website)
                        <div class="flex items-center text-sm">
                            <i class="fas fa-globe text-gray-400 mr-3 w-4"></i>
                            <a href="{{ $job->mitra->company_website }}" target="_blank" class="text-blue-600 hover:text-blue-700">{{ $job->mitra->company_website }}</a>
                        </div>
                        @endif
                    </div>
                </div>
                
                <!-- Enhanced Job Summary -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-info-circle text-green-600 mr-3"></i>
                        Ringkasan Lowongan
                    </h3>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Jenis Pekerjaan</span>
                            <span class="font-medium text-gray-900">{{ ucfirst($job->type) }}</span>
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Lokasi</span>
                            <span class="font-medium text-gray-900">{{ $job->location }}</span>
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Pengalaman</span>
                            <span class="font-medium text-gray-900">{{ $job->experience }}</span>
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Pendidikan</span>
                            <span class="font-medium text-gray-900">{{ $job->education }}</span>
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Gaji</span>
                            <span class="font-medium text-gray-900">Rp {{ number_format($job->salary_min) }} - {{ number_format($job->salary_max) }}</span>
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Deadline</span>
                            <span class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($job->deadline)->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Enhanced Apply Button -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-paper-plane text-blue-600 mr-3"></i>
                        Lamar Sekarang
                    </h3>
                    
                    <p class="text-gray-600 mb-6">Jangan lewatkan kesempatan ini! Lamar sekarang untuk posisi {{ $job->title }} di {{ $job->mitra->company_name }}.</p>
                    
                    @auth
                        @if(auth()->user()->role === 'pelamar')
                            @if($job->canAcceptApplications())
                                <a href="{{ route('jobs.apply', $job->id) }}" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-4 px-6 rounded-xl font-bold text-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105 flex items-center justify-center">
                                    <i class="fas fa-paper-plane mr-3"></i>
                                    Lamar Pekerjaan
                                </a>
                            @else
                                <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-times-circle text-red-600 mr-3"></i>
                                        <div>
                                            <div class="font-medium text-red-800">Lowongan Sudah Penuh</div>
                                            <div class="text-sm text-red-700">Lowongan ini sudah tidak menerima lamaran baru karena telah mencapai batas maksimal pelamar.</div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @else
                            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4">
                                <div class="flex items-center">
                                    <i class="fas fa-exclamation-triangle text-yellow-600 mr-3"></i>
                                    <div>
                                        <div class="font-medium text-yellow-800">Hanya untuk Pelamar</div>
                                        <div class="text-sm text-yellow-700">Silakan login sebagai pelamar untuk melamar pekerjaan ini.</div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="space-y-4">
                            <a href="{{ route('login.pelamar') }}" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-3 px-6 rounded-xl font-bold hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105 flex items-center justify-center">
                                <i class="fas fa-sign-in-alt mr-3"></i>
                                Login untuk Melamar
                            </a>
                            <a href="{{ route('register.pelamar') }}" class="w-full bg-gradient-to-r from-green-600 to-emerald-600 text-white py-3 px-6 rounded-xl font-bold hover:from-green-700 hover:to-emerald-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105 flex items-center justify-center">
                                <i class="fas fa-user-plus mr-3"></i>
                                Daftar sebagai Pelamar
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 