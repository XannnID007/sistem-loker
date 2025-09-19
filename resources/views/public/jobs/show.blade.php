<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $job->title }} - Karirku</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom Styles -->
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
        }
        
        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .card-hover:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        
        .animate-fade-in-up {
            animation: fadeInUp 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .animate-slide-in-left {
            animation: slideInLeft 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .animate-slide-in-right {
            animation: slideInRight 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .animate-bounce-in {
            animation: bounceIn 1s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-40px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(40px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3);
            }
            50% {
                opacity: 1;
                transform: scale(1.05);
            }
            70% {
                transform: scale(0.9);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .text-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 500;
            text-transform: capitalize;
        }
        
        .badge-primary {
            background-color: #dbeafe;
            color: #1d4ed8;
        }
        
        .badge-success {
            background-color: #dcfce7;
            color: #166534;
        }
        
        .badge-warning {
            background-color: #fef3c7;
            color: #92400e;
        }
        
        .badge-info {
            background-color: #e0f2fe;
            color: #0c4a6e;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center mr-4">
                        <span class="text-white font-bold text-xl">K</span>
                    </div>
                    <span class="text-2xl font-bold text-gray-900">Karirku</span>
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('welcome') }}" class="text-gray-600 hover:text-blue-600 transition-colors font-medium">Beranda</a>
                    <a href="{{ route('public.jobs.search') }}" class="text-gray-600 hover:text-blue-600 transition-colors font-medium">Cari Lowongan</a>
                    <a href="{{ route('public.companies.search') }}" class="text-gray-600 hover:text-blue-600 transition-colors font-medium">Cari Mitra</a>
                    
                    
                    @auth
                        @if(auth()->user()->role === 'pelamar' || auth()->user()->role === 'admin')
                            <div class="relative">
                                <button onclick="toggleDropdown()" class="flex items-center text-gray-700 hover:text-blue-600 transition-colors">
                                    <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=667eea&color=fff" 
                                         alt="{{ auth()->user()->name }}" 
                                         class="w-8 h-8 rounded-full mr-2">
                                    <span class="font-medium">{{ auth()->user()->name }}</span>
                                    <i class="fas fa-chevron-down ml-2 text-sm"></i>
                                </button>
                                
                                <div id="userDropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-2 hidden z-50">
                                    @if(auth()->user()->role === 'admin')
                                        <a href="{{ route('admin.users') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Kelola Pengguna</a>
                                        <a href="{{ route('admin.statistics') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Statistik</a>
                                    @elseif(auth()->user()->role === 'pelamar')
                                        <a href="{{ route('pelamar.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                                        </a>
                                    @else
                                        <a href="{{ route('profile.general') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            <i class="fas fa-cog mr-2"></i>Pengaturan
                                        </a>
                                    @endif
                                    <hr class="my-2">
                                    <form method="POST" action="{{ route('logout') }}" class="block">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                            <i class="fas fa-sign-out-alt mr-2"></i>Keluar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @elseif(auth()->user()->role === 'mitra')
                            <div class="flex items-center space-x-4">
                                <span class="text-gray-600 text-sm">Dashboard Mitra</span>
                                <a href="{{ route('mitra.dashboard') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors font-medium text-sm">
                                    <i class="fas fa-building mr-2"></i>Dashboard
                                </a>
                                <form method="POST" action="{{ route('logout') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-red-600 hover:text-red-700 font-medium text-sm">
                                        <i class="fas fa-sign-out-alt mr-1"></i>Keluar
                                    </button>
                                </form>
                            </div>
                        @endif
                    @else
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600 transition-colors font-medium">Masuk</a>
                            <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors font-medium">Daftar</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column - Job Details -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Job Header -->
                <div class="bg-white rounded-3xl shadow-2xl border-0 p-8 card-hover animate-fade-in-up">
                    <div class="flex items-start justify-between mb-6">
                        <div class="flex-1">
                            <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $job->title }}</h1>
                            <div class="flex items-center text-gray-600 mb-4">
                                <i class="fas fa-building text-blue-600 mr-2"></i>
                                <span class="font-medium">{{ $job->mitra->company_name }}</span>
                                <span class="mx-2">•</span>
                                <i class="fas fa-map-marker-alt text-green-600 mr-2"></i>
                                <span>{{ $job->location }}</span>
                            </div>
                            
                            @if($job->salary_min && $job->salary_max)
                                <div class="text-2xl font-bold text-green-600 mb-4">
                                    Rp {{ number_format($job->salary_min) }} - {{ number_format($job->salary_max) }} per bulan
                                </div>
                            @endif
                        </div>
                        
                        @if($job->mitra->company_logo)
                            <div class="ml-6">
                                <img src="{{ asset('storage/' . $job->mitra->company_logo) }}" 
                                     alt="{{ $job->mitra->company_name }}" 
                                     class="w-20 h-20 object-cover rounded-2xl border-2 border-gray-100 shadow-lg">
                            </div>
                        @else
                            <div class="ml-6">
                                <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center text-white font-bold text-2xl shadow-lg">
                                    {{ substr($job->mitra->company_name, 0, 1) }}
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Job Tags -->
                    <div class="flex flex-wrap gap-3 mb-6">
                        <span class="badge badge-primary">
                            <i class="fas fa-clock mr-2"></i>
                            {{ ucfirst($job->type) }}
                        </span>
                        @if($job->education_level)
                            <span class="badge badge-success">
                                <i class="fas fa-graduation-cap mr-2"></i>
                                {{ strtoupper($job->education_level) }}
                            </span>
                        @endif
                        @if($job->experience_level)
                            <span class="badge badge-warning">
                                <i class="fas fa-briefcase mr-2"></i>
                                {{ ucfirst($job->experience_level) }}
                            </span>
                        @endif
                        @if($job->max_applicants)
                            <span class="badge badge-info">
                                <i class="fas fa-users mr-2"></i>
                                Maks {{ $job->max_applicants }} pelamar
                            </span>
                        @endif
                    </div>
                    
                    <!-- Apply Section -->
                    <div class="border-t border-gray-200 pt-6">
                        @auth
                            @if(auth()->user()->role === 'pelamar')
                                @if($job->canAcceptApplications())
                                    <div class="text-center">
                                        <a href="{{ route('jobs.apply', $job->id) }}" 
                                           class="inline-flex items-center px-8 py-4 text-lg font-bold text-white bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl shadow-2xl hover:from-blue-700 hover:to-purple-700 transition-all duration-300 transform hover:scale-105">
                                            <i class="fas fa-paper-plane mr-3"></i>
                                            Lamar Sekarang
                                        </a>
                                        <p class="text-sm text-gray-500 mt-4">
                                            <i class="fas fa-clock mr-1"></i>
                                            Deadline: {{ \Carbon\Carbon::parse($job->deadline)->format('d M Y') }}
                                        </p>
                                    </div>
                                @else
                                    <div class="bg-red-50 border border-red-200 rounded-2xl p-6 text-center">
                                        <i class="fas fa-times-circle text-red-600 text-3xl mb-4"></i>
                                        <h3 class="text-lg font-bold text-red-800 mb-2">Lowongan Sudah Penuh</h3>
                                        <p class="text-red-700">Lowongan ini sudah tidak menerima lamaran baru.</p>
                                    </div>
                                @endif
                            @else
                                <div class="text-center bg-yellow-50 border border-yellow-200 rounded-2xl p-6">
                                    <i class="fas fa-exclamation-triangle text-yellow-600 text-3xl mb-4"></i>
                                    <h3 class="text-lg font-bold text-yellow-800 mb-2">Hanya untuk Pelamar</h3>
                                    <p class="text-yellow-700 mb-4">Fitur lamaran hanya tersedia untuk akun pelamar.</p>
                                    <a href="{{ route('login.pelamar') }}" class="inline-flex items-center px-6 py-3 bg-yellow-600 text-white rounded-xl hover:bg-yellow-700 transition-all duration-300">
                                        <i class="fas fa-sign-in-alt mr-2"></i>
                                        Login sebagai Pelamar
                                    </a>
                                </div>
                            @endif
                        @else
                            <div class="text-center bg-blue-50 border border-blue-200 rounded-2xl p-6">
                                <i class="fas fa-user-plus text-blue-600 text-3xl mb-4"></i>
                                <h3 class="text-lg font-bold text-blue-800 mb-2">Login untuk Melamar</h3>
                                <p class="text-blue-700 mb-4">Silakan login atau daftar untuk dapat melamar pekerjaan ini.</p>
                                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                                    <a href="{{ route('login.pelamar') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-all duration-300">
                                        <i class="fas fa-sign-in-alt mr-2"></i>
                                        Login
                                    </a>
                                    <a href="{{ route('register.pelamar') }}" class="inline-flex items-center px-6 py-3 bg-green-600 text-white rounded-xl hover:bg-green-700 transition-all duration-300">
                                        <i class="fas fa-user-plus mr-2"></i>
                                        Daftar
                                    </a>
                                </div>
                            </div>
                        @endauth
                    </div>
                </div>
                
                <!-- Job Description -->
                <div class="bg-white rounded-3xl shadow-2xl border-0 p-8 card-hover animate-slide-in-left">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-file-alt text-blue-600 mr-4 text-2xl"></i>
                        Deskripsi Pekerjaan
                    </h2>
                    <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                        {!! nl2br(e($job->description)) !!}
                    </div>
                </div>
                
                <!-- Job Requirements -->
                <div class="bg-white rounded-3xl shadow-2xl border-0 p-8 card-hover animate-slide-in-left">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-list-check text-green-600 mr-4 text-2xl"></i>
                        Persyaratan
                    </h2>
                    <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                        {!! nl2br(e($job->requirements)) !!}
                    </div>
                </div>
                
                <!-- Job Responsibilities -->
                @if($job->responsibilities)
                <div class="bg-white rounded-3xl shadow-2xl border-0 p-8 card-hover animate-slide-in-left">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-tasks text-purple-600 mr-4 text-2xl"></i>
                        Tanggung Jawab
                    </h2>
                    <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                        {!! nl2br(e($job->responsibilities)) !!}
                    </div>
                </div>
                @endif
                
                <!-- Skills Required -->
                @if($job->skills_required)
                <div class="bg-white rounded-3xl shadow-2xl border-0 p-8 card-hover animate-slide-in-left">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-code text-indigo-600 mr-4 text-2xl"></i>
                        Keahlian yang Dibutuhkan
                    </h2>
                    <div class="space-y-3">
                        @php
                            // Handle both array and string formats
                            $skills = [];
                            if (is_string($job->skills_required)) {
                                // Try to decode JSON first
                                $decoded = json_decode($job->skills_required, true);
                                if (is_array($decoded)) {
                                    $skills = $decoded;
                                } else {
                                    // If not JSON, split by comma
                                    $skills = array_map('trim', explode(',', $job->skills_required));
                                }
                            } elseif (is_array($job->skills_required)) {
                                $skills = $job->skills_required;
                            }
                        @endphp
                        
                        @if(!empty($skills))
                            @foreach($skills as $skill)
                                @if(trim($skill))
                                    <div class="flex items-center">
                                        <i class="fas fa-check-circle text-green-600 mr-3"></i>
                                        <span class="text-gray-700 font-medium">{{ trim($skill) }}</span>
                                    </div>
                                @endif
                            @endforeach
                        @else
                            <p class="text-gray-500 italic">Tidak ada keahlian spesifik yang dibutuhkan</p>
                        @endif
                    </div>
                </div>
                @endif
                
                <!-- Company Information -->
                <div class="bg-white rounded-3xl shadow-2xl border-0 p-8 card-hover animate-slide-in-left">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-building text-purple-600 mr-4 text-2xl"></i>
                        Tentang Perusahaan
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="font-bold text-gray-900 mb-2">{{ $job->mitra->company_name }}</h3>
                            <p class="text-gray-600 mb-4">{{ $job->mitra->company_description }}</p>
                            <div class="space-y-2">
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-map-marker-alt mr-3 text-green-600"></i>
                                    <span>{{ $job->mitra->company_address }}</span>
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-phone mr-3 text-blue-600"></i>
                                    <span>{{ $job->mitra->contact_phone }}</span>
                                </div>
                                @if($job->mitra->company_website)
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-globe mr-3 text-purple-600"></i>
                                    <a href="{{ $job->mitra->company_website }}" target="_blank" class="text-blue-600 hover:underline">
                                        {{ $job->mitra->company_website }}
                                    </a>
                                </div>
                                @endif
                            </div>
                        </div>
                        <div class="flex justify-center">
                            @if($job->mitra->company_logo)
                                <img src="{{ asset('storage/' . $job->mitra->company_logo) }}" 
                                     alt="{{ $job->mitra->company_name }}" 
                                     class="w-32 h-32 object-contain rounded-2xl border border-gray-200">
                            @else
                                <div class="w-32 h-32 bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center">
                                    <span class="text-white font-bold text-4xl">{{ substr($job->mitra->company_name, 0, 1) }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Column - Additional Info -->
            <div class="space-y-6">
                <!-- Benefits & Facilities -->
                @if($job->benefits)
                <div class="bg-white rounded-3xl shadow-2xl border-0 p-6 card-hover animate-slide-in-right">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-pink-500 to-red-500 rounded-2xl flex items-center justify-center mr-4">
                            <i class="fas fa-gift text-white text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Benefit & Fasilitas</h3>
                    </div>
                    <div class="space-y-3">
                        @php
                            // Handle both array and string formats
                            $benefits = [];
                            if (is_string($job->benefits)) {
                                // Try to decode JSON first
                                $decoded = json_decode($job->benefits, true);
                                if (is_array($decoded)) {
                                    $benefits = $decoded;
                                } else {
                                    // If not JSON, split by newline or comma
                                    $benefits = array_filter(array_map('trim', explode("\n", $job->benefits)));
                                    if (empty($benefits)) {
                                        $benefits = array_filter(array_map('trim', explode(',', $job->benefits)));
                                    }
                                }
                            } elseif (is_array($job->benefits)) {
                                $benefits = $job->benefits;
                            }
                        @endphp
                        
                        @if(!empty($benefits))
                            @foreach($benefits as $benefit)
                                @if(trim($benefit))
                                    <div class="flex items-center">
                                        <i class="fas fa-check-circle text-green-600 mr-3"></i>
                                        <span class="text-gray-700">{{ trim($benefit) }}</span>
                                    </div>
                                @endif
                            @endforeach
                        @else
                            <p class="text-gray-500 italic">Tidak ada benefit spesifik yang disebutkan</p>
                        @endif
                    </div>
                </div>
                @endif
                
                <!-- Disability-Friendly Features -->
                @if($job->disability_friendly_features)
                <div class="bg-white rounded-3xl shadow-2xl border-0 p-6 card-hover animate-slide-in-right">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-500 rounded-2xl flex items-center justify-center mr-4">
                            <i class="fas fa-heart text-white text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Fitur Ramah Disabilitas</h3>
                    </div>
                    <div class="space-y-3">
                        @php
                            // Handle both array and string formats
                            $features = [];
                            if (is_string($job->disability_friendly_features)) {
                                // Try to decode JSON first
                                $decoded = json_decode($job->disability_friendly_features, true);
                                if (is_array($decoded)) {
                                    $features = $decoded;
                                } else {
                                    // If not JSON, split by newline or comma
                                    $features = array_filter(array_map('trim', explode("\n", $job->disability_friendly_features)));
                                    if (empty($features)) {
                                        $features = array_filter(array_map('trim', explode(',', $job->disability_friendly_features)));
                                    }
                                }
                            } elseif (is_array($job->disability_friendly_features)) {
                                $features = $job->disability_friendly_features;
                            }
                        @endphp
                        
                        @if(!empty($features))
                            @foreach($features as $feature)
                                @if(trim($feature))
                                    <div class="flex items-center">
                                        <i class="fas fa-check-circle text-green-600 mr-3"></i>
                                        <span class="text-gray-700">{{ trim($feature) }}</span>
                                    </div>
                                @endif
                            @endforeach
                        @else
                            <p class="text-gray-500 italic">Tidak ada fitur ramah disabilitas yang disebutkan</p>
                        @endif
                    </div>
                </div>
                @endif
                
                <!-- Job Summary -->
                <div class="bg-white rounded-3xl shadow-2xl border-0 p-6 card-hover animate-slide-in-right">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Ringkasan Lowongan</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Jenis Pekerjaan</span>
                            <span class="font-medium text-gray-900">{{ ucfirst($job->type) }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Lokasi</span>
                            <span class="font-medium text-gray-900">{{ $job->location }}</span>
                        </div>
                        @if($job->experience_level)
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Pengalaman</span>
                            <span class="font-medium text-gray-900">{{ ucfirst($job->experience_level) }}</span>
                        </div>
                        @endif
                        @if($job->education_level)
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Pendidikan</span>
                            <span class="font-medium text-gray-900">{{ strtoupper($job->education_level) }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Maksimal Pelamar</span>
                            <span class="font-medium text-gray-900">{{ $job->max_applicants }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Deadline</span>
                            <span class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($job->deadline)->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Share Job -->
                <div class="bg-white rounded-3xl shadow-2xl border-0 p-6 card-hover animate-slide-in-right">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Bagikan Lowongan</h3>
                    <div class="flex space-x-3">
                        <a href="#" class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center hover:bg-blue-700 transition-all duration-300 hover:scale-110">
                            <i class="fab fa-facebook-f text-white"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-blue-400 rounded-xl flex items-center justify-center hover:bg-blue-500 transition-all duration-300 hover:scale-110">
                            <i class="fab fa-twitter text-white"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-green-600 rounded-xl flex items-center justify-center hover:bg-green-700 transition-all duration-300 hover:scale-110">
                            <i class="fab fa-whatsapp text-white"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-blue-700 rounded-xl flex items-center justify-center hover:bg-blue-800 transition-all duration-300 hover:scale-110">
                            <i class="fab fa-linkedin-in text-white"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-gray-800 to-gray-900 text-white py-16 mt-16">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center mr-4">
                            <span class="text-white font-bold text-xl">K</span>
                        </div>
                        <span class="text-2xl font-bold">Karirku</span>
                    </div>
                    <p class="text-gray-300 leading-relaxed">Portal lowongan kerja inklusif untuk penyandang disabilitas dengan fokus pada kesempatan yang sama.</p>
                </div>

                <div>
                    <h3 class="font-bold mb-6 text-lg">Layanan</h3>
                    <ul class="space-y-3 text-gray-300">
                        <li><a href="{{ route('public.jobs.search') }}" class="hover:text-white transition-all duration-300 hover:translate-x-1 inline-block">Cari Lowongan</a></li>
                        <li><a href="{{ route('public.companies.search') }}" class="hover:text-white transition-all duration-300 hover:translate-x-1 inline-block">Cari Mitra</a></li>

                    </ul>
                </div>

                <div>
                    <h3 class="font-bold mb-6 text-lg">Perusahaan</h3>
                    <ul class="space-y-3 text-gray-300">
                        <li><a href="#" class="hover:text-white transition-all duration-300 hover:translate-x-1 inline-block">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-white transition-all duration-300 hover:translate-x-1 inline-block">Karir</a></li>
                        <li><a href="#" class="hover:text-white transition-all duration-300 hover:translate-x-1 inline-block">Kontak</a></li>
                        <li><a href="#" class="hover:text-white transition-all duration-300 hover:translate-x-1 inline-block">Blog</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-bold mb-6 text-lg">Ikuti Kami</h3>
                    <div class="flex space-x-4">
                        <a href="#" class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center hover:bg-blue-700 transition-all duration-300 hover:scale-110">
                            <i class="fab fa-facebook-f text-xl"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-blue-400 rounded-xl flex items-center justify-center hover:bg-blue-500 transition-all duration-300 hover:scale-110">
                            <i class="fab fa-twitter text-xl"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-pink-600 rounded-xl flex items-center justify-center hover:bg-pink-700 transition-all duration-300 hover:scale-110">
                            <i class="fab fa-instagram text-xl"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-blue-700 rounded-xl flex items-center justify-center hover:bg-blue-800 transition-all duration-300 hover:scale-110">
                            <i class="fab fa-linkedin-in text-xl"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-12 pt-8 text-center text-gray-300">
                <p>&copy; {{ date('Y') }} Karirku. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>

    <script>
        function toggleDropdown() {
            const dropdown = document.getElementById('userDropdown');
            dropdown.classList.toggle('hidden');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('userDropdown');
            const button = event.target.closest('button');
            
            if (!button && !dropdown.contains(event.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
</body>
</html> 