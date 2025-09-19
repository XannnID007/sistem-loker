<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karirku - Platform Lowongan Kerja untuk Penyandang Disabilitas</title>
    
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
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            background-color: white;
            min-width: 200px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            z-index: 1000;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        .dropdown-content.show {
            display: block;
        }

        .dropdown-item {
            color: #374151;
            padding: 12px 16px;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: background-color 0.2s;
        }

        .dropdown-item:hover {
            background-color: #f9fafb;
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .badge-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .badge-success {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: white;
        }

        .badge-warning {
            background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%);
            color: white;
        }

        .badge-info {
            background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%);
            color: white;
        }

        .badge-purple {
            background: linear-gradient(135deg, #9f7aea 0%, #805ad5 100%);
            color: white;
        }

        .badge-pink {
            background: linear-gradient(135deg, #f687b3 0%, #ed64a6 100%);
            color: white;
        }

        .badge-gray {
            background: linear-gradient(135deg, #a0aec0 0%, #718096 100%);
            color: white;
        }

        .badge-red {
            background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
            color: white;
        }

        .badge-green {
            background: linear-gradient(135deg, #68d391 0%, #48bb78 100%);
            color: white;
        }

        .badge-yellow {
            background: linear-gradient(135deg, #f6e05e 0%, #ecc94b 100%);
            color: #744210;
        }

        .badge-indigo {
            background: linear-gradient(135deg, #818cf8 0%, #6366f1 100%);
            color: white;
        }

        .badge-teal {
            background: linear-gradient(135deg, #4fd1c7 0%, #38b2ac 100%);
            color: white;
        }

        .badge-orange {
            background: linear-gradient(135deg, #fb923c 0%, #f97316 100%);
            color: white;
        }

        .badge-cyan {
            background: linear-gradient(135deg, #22d3ee 0%, #06b6d4 100%);
            color: white;
        }

        .badge-lime {
            background: linear-gradient(135deg, #a3e635 0%, #84cc16 100%);
            color: #365314;
        }

        .badge-emerald {
            background: linear-gradient(135deg, #34d399 0%, #10b981 100%);
            color: white;
        }

        .badge-rose {
            background: linear-gradient(135deg, #fb7185 0%, #f43f5e 100%);
            color: white;
        }

        .badge-sky {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            color: white;
        }

        .badge-violet {
            background: linear-gradient(135deg, #a78bfa 0%, #8b5cf6 100%);
            color: white;
        }

        .badge-fuchsia {
            background: linear-gradient(135deg, #d946ef 0%, #c026d3 100%);
            color: white;
        }

        .badge-slate {
            background: linear-gradient(135deg, #94a3b8 0%, #64748b 100%);
            color: white;
        }

        .badge-zinc {
            background: linear-gradient(135deg, #a1a1aa 0%, #71717a 100%);
            color: white;
        }

        .badge-neutral {
            background: linear-gradient(135deg, #a3a3a3 0%, #737373 100%);
            color: white;
        }

        .badge-stone {
            background: linear-gradient(135deg, #d6d3d1 0%, #a8a29e 100%);
            color: #44403c;
        }

        .badge-amber {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: #92400e;
        }

        .badge-lime {
            background: linear-gradient(135deg, #a3e635 0%, #84cc16 100%);
            color: #365314;
        }

        .badge-green {
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
            color: white;
        }

        .badge-emerald {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }

        .badge-teal {
            background: linear-gradient(135deg, #14b8a6 0%, #0d9488 100%);
            color: white;
        }

        .badge-cyan {
            background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
            color: white;
        }

        .badge-sky {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            color: white;
        }

        .badge-blue {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
        }

        .badge-indigo {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: white;
        }

        .badge-violet {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            color: white;
        }

        .badge-purple {
            background: linear-gradient(135deg, #a855f7 0%, #9333ea 100%);
            color: white;
        }

        .badge-fuchsia {
            background: linear-gradient(135deg, #d946ef 0%, #c026d3 100%);
            color: white;
        }

        .badge-pink {
            background: linear-gradient(135deg, #ec4899 0%, #db2777 100%);
            color: white;
        }

        .badge-rose {
            background: linear-gradient(135deg, #f43f5e 0%, #e11d48 100%);
            color: white;
        }
    </style>
</head>
<body class="bg-gray-50">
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
                    <a href="{{ route('welcome') }}" class="text-blue-600 font-medium">Beranda</a>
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

    <!-- Hero Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div class="space-y-8">
                    <!-- Headline -->
                    <div class="space-y-4">
                        <h1 class="text-5xl font-bold text-gray-800 leading-tight">
                            Raih Karir Impianmu
                            <span class="block text-blue-500">Bersama Karirku</span>
                        </h1>
                        <p class="text-xl text-gray-600 leading-relaxed">
                            Temukan lowongan terbaik, jangkau perusahaan terkemuka, dan mulai perjalanan suksesmu hari ini.
                        </p>
                    </div>

                    <!-- Search Bar -->
                    <form method="GET" action="{{ route('public.jobs.search') }}" class="flex items-center space-x-4">
                        <div class="flex-1 relative">
                            <input type="text" 
                                   name="search"
                                   placeholder="Cari pekerjaan impianmu" 
                                   class="w-full px-6 py-4 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-lg">
                        </div>
                        <button type="submit" class="px-8 py-4 bg-blue-500 text-white rounded-xl hover:bg-blue-600 transition-colors font-medium text-lg">
                            Cari
                        </button>
                    </form>

                    <!-- Filter Buttons -->
                    <div class="flex items-center space-x-4">
                        <span class="px-4 py-2 bg-blue-100 text-blue-600 rounded-full text-sm font-medium">
                            Tersedia untuk semua Penyandang Disabilitas
                        </span>

                    </div>
                </div>

                <!-- Right Content - Inclusive Logo Design -->
                <div class="relative">
                    <!-- Main Logo Container -->
                    <div class="relative w-96 h-96 mx-auto">
                        <!-- Background Inclusive Circle -->
                        <div class="absolute inset-0 bg-gradient-to-br from-emerald-400 via-teal-500 to-cyan-600 rounded-full opacity-15"></div>
                        
                        <!-- Main Logo - Hands in Unity -->
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="relative">
                                <!-- Central Logo - Interconnected Hands -->
                                <div class="w-36 h-36 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-full flex items-center justify-center shadow-2xl transform hover:scale-105 transition-transform duration-500">
                                    <div class="relative">
                                        <!-- Hands in Unity Symbol -->
                                        <div class="flex items-center justify-center space-x-1">
                                            <!-- Left Hand -->
                                            <div class="w-8 h-12 bg-white rounded-lg transform -rotate-12 shadow-lg flex items-center justify-center">
                                                <div class="w-6 h-8 bg-gradient-to-b from-emerald-400 to-teal-500 rounded-md flex items-center justify-center">
                                                    <i class="fas fa-hand-paper text-white text-xs"></i>
                                                </div>
                                            </div>
                                            <!-- Connection Heart -->
                                            <div class="w-6 h-6 bg-white rounded-full flex items-center justify-center shadow-lg">
                                                <i class="fas fa-heart text-emerald-500 text-sm"></i>
                                            </div>
                                            <!-- Right Hand -->
                                            <div class="w-8 h-12 bg-white rounded-lg transform rotate-12 shadow-lg flex items-center justify-center">
                                                <div class="w-6 h-8 bg-gradient-to-b from-teal-400 to-cyan-500 rounded-md flex items-center justify-center">
                                                    <i class="fas fa-hand-paper text-white text-xs transform scale-x-[-1]"></i>
                                    </div>
                                    </div>
                                    </div>
                                    </div>
                                </div>
                                
                                <!-- Accessibility & Inclusion Icons -->
                                <div class="absolute -top-6 -right-6 w-10 h-10 bg-emerald-400 rounded-full flex items-center justify-center shadow-lg animate-pulse">
                                    <i class="fas fa-universal-access text-white text-sm"></i>
                                </div>
                                <div class="absolute -bottom-6 -left-6 w-10 h-10 bg-teal-400 rounded-full flex items-center justify-center shadow-lg animate-pulse" style="animation-delay: 0.5s;">
                                    <i class="fas fa-wheelchair text-white text-sm"></i>
                                </div>
                                <div class="absolute top-6 -left-10 w-8 h-8 bg-cyan-400 rounded-full flex items-center justify-center shadow-lg animate-pulse" style="animation-delay: 1s;">
                                    <i class="fas fa-eye text-white text-xs"></i>
                                </div>
                                <div class="absolute -top-10 left-6 w-8 h-8 bg-green-400 rounded-full flex items-center justify-center shadow-lg animate-pulse" style="animation-delay: 1.5s;">
                                    <i class="fas fa-ear-deaf text-white text-xs"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Tagline -->
                        <div class="absolute -bottom-16 left-1/2 transform -translate-x-1/2 text-center">
                            <div class="bg-white px-6 py-3 rounded-xl shadow-lg border border-gray-100">
                                <span class="text-sm font-semibold text-gray-700">Kebebasan Berkarya untuk Semua</span>
                            </div>
                        </div>

                        <!-- Inclusion Features -->
                        <div class="absolute -top-16 left-1/2 transform -translate-x-1/2 flex items-center space-x-3">
                            <div class="bg-white px-3 py-2 rounded-lg shadow-md border border-gray-100">
                                <i class="fas fa-users text-emerald-500 text-sm"></i>
                            </div>
                            <div class="bg-white px-3 py-2 rounded-lg shadow-md border border-gray-100">
                                <i class="fas fa-balance-scale text-teal-500 text-sm"></i>
                            </div>
                            <div class="bg-white px-3 py-2 rounded-lg shadow-md border border-gray-100">
                                <i class="fas fa-rocket text-cyan-500 text-sm"></i>
                            </div>
                        </div>

                        <!-- Stats -->
                        <div class="absolute -right-8 top-1/2 transform -translate-y-1/2">
                            <div class="bg-white px-4 py-3 rounded-xl shadow-lg border border-gray-100">
                                <div class="text-center">
                                    <div class="text-lg font-bold text-emerald-600">{{ $totalMitra ?? 0 }}</div>
                                    <div class="text-xs text-gray-600">Total Mitra</div>
                                </div>
                            </div>
                        </div>

                        <div class="absolute -left-8 top-1/2 transform -translate-y-1/2">
                            <div class="bg-white px-4 py-3 rounded-xl shadow-lg border border-gray-100">
                                <div class="text-center">
                                    <div class="text-lg font-bold text-teal-600">{{ $totalLowongan ?? 0 }}</div>
                                    <div class="text-xs text-gray-600">Total Lowongan</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center space-y-8">
                <h2 class="text-4xl font-bold text-gray-800">Mengapa Harus Karirku</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Empat alasan utama yang membuat Karirku menjadi pilihan terbaik untuk membangun karirmu, khususnya untuk teman-teman disabilitas.
                </p>
            </div>

            <!-- Feature Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mt-12">
                <!-- Card 1 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-users text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Komunitas Inklusif</h3>
                    <p class="text-gray-600">Bergabung dengan komunitas yang memahami dan mendukung penyandang disabilitas</p>
                </div>

                <!-- Card 2 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-brain text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Rekomendasi Cerdas</h3>
                    <p class="text-gray-600">Sistem rekomendasi yang mempertimbangkan skills, disabilitas, dan preferensi kerja</p>
                </div>

                <!-- Card 3 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-handshake text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Mitra Terpercaya</h3>
                    <p class="text-gray-600">Perusahaan yang telah diverifikasi dan berkomitmen untuk inklusivitas</p>
                </div>

                <!-- Card 4 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow">
                    <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-chart-line text-orange-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Peluang Karir</h3>
                    <p class="text-gray-600">Akses ke ribuan lowongan dari perusahaan terkemuka di Indonesia</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Job Listings Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                    <h2 class="text-4xl font-bold text-gray-800 mb-4">Lowongan Pekerjaan Terbaru</h2>
                    <p class="text-xl text-gray-600">Temukan peluang karir terbaik dari perusahaan terkemuka</p>
                <div class="w-24 h-1 bg-gradient-to-r from-blue-500 to-purple-600 mx-auto mt-4 rounded-full"></div>
            </div>

            @if(isset($recentJobs) && $recentJobs->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($recentJobs as $job)
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 card-hover overflow-hidden animate-fade-in-up" style="animation-delay: {{ $loop->index * 0.1 }}s;">
                        <div class="p-6">
                            <!-- Job Header -->
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $job->title }}</h3>
                                    <p class="text-gray-600 text-sm mb-3">{{ $job->mitra->company_name ?? 'Perusahaan' }}</p>
                                    <div class="flex items-center space-x-4 text-xs text-gray-500 mb-3">
                                        <span class="flex items-center">
                                            <i class="fas fa-map-marker-alt mr-1"></i>
                                            {{ $job->location }}
                                        </span>
                                        <span class="flex items-center">
                                            <i class="fas fa-clock mr-1"></i>
                                            {{ $job->type }}
                                        </span>
                                    </div>
                                </div>
                                
                                @if($job->disability_friendly_features)
                                <div class="ml-2">
                                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-medium">
                                        <i class="fas fa-heart mr-1"></i>
                                        Ramah
                                    </span>
                                </div>
                                @endif
                            </div>
                            
                            <!-- Job Description -->
                            <p class="text-gray-700 text-sm mb-4 leading-relaxed">{{ Str::limit($job->description, 100) }}</p>

                            <!-- Skills -->
                            @if($job->skills_required)
                            <div class="mb-4">
                                <h4 class="text-xs font-semibold text-gray-700 mb-2">Skills:</h4>
                                <div class="flex flex-wrap gap-1">
                                    @php
                                        $skills = [];
                                        if (is_string($job->skills_required)) {
                                            // Try to decode JSON first
                                            $decoded = json_decode($job->skills_required, true);
                                            if (is_array($decoded)) {
                                                $skills = $decoded;
                                            } else {
                                                // If not JSON, split by comma and clean up
                                                $skills = array_filter(array_map('trim', explode(',', $job->skills_required)));
                                                // Clean up skills by removing common prefixes
                                                $skills = array_map(function($skill) {
                                                    $skill = trim($skill);
                                                    // Remove common prefixes
                                                    $skill = preg_replace('/^(skill yang dibutuhkan\s*=\s*|bisa menggunakan\s*|serta\s*)/i', '', $skill);
                                                    // Additional cleaning for remaining prefixes
                                                    $skill = preg_replace('/^(bisa menggunakan\s*)/i', '', $skill);
                                                    // Final trim
                                                    $skill = trim($skill);
                                                    return $skill;
                                                }, $skills);
                                            }
                                        } elseif (is_array($job->skills_required)) {
                                            $skills = $job->skills_required;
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
                            
                            <!-- Action Button -->
                            <div class="pt-4 border-t border-gray-100">
                                <a href="{{ route('jobs.show', $job) }}" 
                                   class="w-full bg-gradient-to-r from-blue-500 to-purple-600 text-white px-4 py-2 rounded-xl hover:from-blue-600 hover:to-purple-700 transition-all duration-300 font-medium text-sm text-center block">
                                    <i class="fas fa-eye mr-2"></i>
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div class="text-center mt-8">
                    <a href="{{ route('public.jobs.search') }}" class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-8 py-3 rounded-xl hover:from-blue-600 hover:to-purple-700 transition-all duration-300 font-medium">
                        Lihat Semua Lowongan
                    </a>
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-16">
                    <div class="bg-white rounded-2xl shadow-lg p-12 max-w-md mx-auto">
                        <div class="text-gray-400 mb-6">
                            <i class="fas fa-briefcase text-6xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Belum Ada Lowongan</h3>
                        <p class="text-gray-600 mb-8">Saat ini belum ada lowongan yang tersedia</p>
                        <a href="{{ route('public.jobs.search') }}" class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-8 py-3 rounded-xl hover:from-blue-600 hover:to-purple-700 transition-all duration-300 font-medium">
                            <i class="fas fa-search mr-2"></i>
                            Cari Lowongan
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>



    <!-- Footer -->
    <footer class="bg-gradient-to-r from-gray-800 to-gray-900 text-white py-16">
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

    <!-- Accessibility Icon -->
    <div class="fixed bottom-6 left-6">
        <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center shadow-lg cursor-pointer hover:bg-blue-600 transition-colors">
            <i class="fas fa-universal-access text-white"></i>
        </div>
    </div>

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
