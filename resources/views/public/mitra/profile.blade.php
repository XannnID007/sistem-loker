<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $mitra->company_name }} - Karirku</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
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
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        .animate-pulse-slow {
            animation: pulse 2s ease-in-out infinite;
        }
        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-hover:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50 min-h-screen">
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

    <!-- Company Profile Section -->
    <section class="py-16 bg-gradient-to-br from-purple-600 via-blue-600 to-indigo-700 relative overflow-hidden">
        <!-- Background Decorations -->
        <div class="absolute inset-0">
            <div class="absolute top-10 left-10 w-20 h-20 bg-white/10 rounded-full animate-float"></div>
            <div class="absolute top-20 right-20 w-16 h-16 bg-white/10 rounded-full animate-float" style="animation-delay: 1s;"></div>
            <div class="absolute bottom-10 left-1/4 w-12 h-12 bg-white/10 rounded-full animate-float" style="animation-delay: 2s;"></div>
            <div class="absolute bottom-20 right-1/3 w-24 h-24 bg-white/10 rounded-full animate-float" style="animation-delay: 0.5s;"></div>
        </div>
        
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-6xl mx-auto">
                <!-- Company Header -->
                <div class="bg-white/10 backdrop-blur-md rounded-3xl p-10 border border-white/20 shadow-2xl animate-fade-in-up">
                    <div class="flex items-start justify-between mb-8">
                        <div class="flex items-center">
                            @if($mitra->company_logo)
                                <img src="{{ asset('storage/' . $mitra->company_logo) }}" alt="{{ $mitra->company_name }}" class="w-24 h-24 rounded-3xl object-cover mr-8 shadow-2xl border-2 border-gray-100">
                            @else
                                <div class="w-24 h-24 bg-gradient-to-br from-blue-500 to-blue-600 rounded-3xl flex items-center justify-center text-white font-bold text-3xl mr-8 shadow-2xl">
                                    {{ substr($mitra->company_name, 0, 1) }}
                                </div>
                            @endif
                            <div>
                                <h1 class="text-4xl md:text-5xl font-bold text-white mb-3 leading-tight">{{ $mitra->company_name }}</h1>
                                <p class="text-white/90 text-xl mb-4">{{ $mitra->business_field }}</p>
                                <div class="flex items-center space-x-4">
                                    <span class="bg-gradient-to-r from-green-400 to-emerald-500 text-white px-4 py-2 rounded-full font-medium shadow-lg">
                                        <i class="fas fa-check-circle mr-2"></i>
                                        {{ ucfirst($mitra->status) }}
                                    </span>
                                    <span class="text-white/80 text-sm">
                                        <i class="fas fa-calendar-alt mr-1"></i>
                                        Bergabung {{ $mitra->created_at->diffForHumans() }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-4">
                            @if($mitra->email)
                            <a href="mailto:{{ $mitra->email }}" 
                               class="bg-gradient-to-r from-yellow-400 to-orange-500 text-white px-8 py-4 rounded-2xl hover:from-yellow-500 hover:to-orange-600 transition-all duration-300 font-bold shadow-2xl hover:shadow-3xl transform hover:scale-105">
                                <i class="fas fa-envelope mr-3"></i>
                                Hubungi
                            </a>
                            @endif
                            @if($mitra->company_website)
                            <a href="{{ $mitra->company_website }}" target="_blank"
                               class="bg-white/20 text-white px-8 py-4 rounded-2xl hover:bg-white/30 transition-all duration-300 font-bold backdrop-blur-sm">
                                <i class="fas fa-external-link-alt mr-3"></i>
                                Website
                            </a>
                            @endif
                        </div>
                    </div>

                    <!-- Company Meta -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                        <div class="flex items-center text-white/90 text-lg">
                            <i class="fas fa-map-marker-alt text-purple-300 mr-4 text-2xl"></i>
                            <div>
                                <div class="font-bold text-white">Lokasi</div>
                                @if($mitra->company_address)
                                    <div>{{ $mitra->company_address }}</div>
                                @else
                                    <div class="text-gray-300">Lokasi tidak tersedia</div>
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center text-white/90 text-lg">
                            <i class="fas fa-phone text-blue-300 mr-4 text-2xl"></i>
                            <div>
                                <div class="font-bold text-white">Telepon</div>
                                @if($mitra->contact_phone)
                                    <div>{{ $mitra->contact_phone }}</div>
                                @else
                                    <div class="text-gray-300">Kontak tidak tersedia</div>
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center text-white/90 text-lg">
                            <i class="fas fa-envelope text-green-300 mr-4 text-2xl"></i>
                            <div>
                                <div class="font-bold text-white">Email</div>
                                @if($mitra->email)
                                    <a href="mailto:{{ $mitra->email }}" class="text-blue-200 hover:text-blue-100 underline">
                                        {{ $mitra->email }}
                                    </a>
                                @else
                                    <div class="text-gray-300">Email tidak tersedia</div>
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center text-white/90 text-lg">
                            <i class="fas fa-globe text-orange-300 mr-4 text-2xl"></i>
                            <div>
                                <div class="font-bold text-white">Website</div>
                                @if($mitra->company_website)
                                    <a href="{{ $mitra->company_website }}" target="_blank" class="text-blue-200 hover:text-blue-100 underline">
                                        {{ $mitra->company_website }}
                                    </a>
                                @else
                                    <div class="text-gray-300">Website tidak tersedia</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Company Description -->
                    @if($mitra->company_description)
                    <div class="border-t border-white/20 pt-8">
                        <h3 class="text-2xl font-bold text-white mb-4">Tentang Perusahaan</h3>
                        <p class="text-white/90 leading-relaxed text-lg">{{ $mitra->company_description }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Job Listings Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="bg-white rounded-3xl shadow-2xl p-10 animate-fade-in-up">
                    <div class="flex items-center justify-between mb-10">
                        <div>
                            <h2 class="text-4xl font-bold text-gray-900 mb-4">Lowongan dari {{ $mitra->company_name }}</h2>
                            <p class="text-gray-600 text-xl">{{ $jobs->total() }} lowongan tersedia</p>
                            <div class="w-24 h-1 bg-gradient-to-r from-blue-500 to-purple-600 mt-4 rounded-full"></div>
                        </div>
                        
                        <div class="text-right">
                            <div class="text-3xl font-bold text-purple-600">{{ $jobs->total() }}</div>
                            <div class="text-gray-600">Lowongan Aktif</div>
                        </div>
                    </div>

                    @if($jobs->count() > 0)
                        <div class="space-y-8">
                            @foreach($jobs as $job)
                            <div class="border border-gray-200 rounded-3xl p-8 hover:shadow-2xl transition-all duration-300 card-hover">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center mb-4">
                                            <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl flex items-center justify-center text-white font-bold text-2xl mr-6 shadow-lg">
                                                <i class="fas fa-briefcase"></i>
                                            </div>
                                            <div>
                                                <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $job->title }}</h3>
                                                <div class="flex items-center space-x-6 text-sm text-gray-600 mb-3">
                                                    <span class="flex items-center">
                                                        <i class="fas fa-map-marker-alt mr-2 text-purple-500"></i>
                                                        {{ $job->location }}
                                                    </span>
                                                    <span class="flex items-center">
                                                        <i class="fas fa-clock mr-2 text-blue-500"></i>
                                                        {{ $job->type }}
                                                    </span>
                                                    <span class="flex items-center">
                                                        <i class="fas fa-money-bill-wave mr-2 text-green-500"></i>
                                                        {{ $job->salary_min ? 'Rp ' . number_format($job->salary_min) : 'Gaji Dirahasiakan' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        @if($job->disability_friendly_features)
                                        <div class="mb-4">
                                            <span class="bg-gradient-to-r from-green-400 to-emerald-500 text-white text-sm px-4 py-2 rounded-full font-medium shadow-lg">
                                                <i class="fas fa-heart mr-2"></i>
                                                Ramah Disabilitas
                                            </span>
                                        </div>
                                        @endif

                                        <p class="text-gray-700 mb-6 text-lg leading-relaxed">{{ Str::limit($job->description, 200) }}</p>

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
                                    </div>
                                    
                                    <div class="ml-8">
                                        <a href="{{ route('jobs.show', $job) }}" 
                                           class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-8 py-4 rounded-2xl hover:from-purple-700 hover:to-pink-700 transition-all duration-300 font-bold shadow-lg hover:shadow-xl transform hover:scale-105">
                                            <i class="fas fa-eye mr-3"></i>
                                            Lihat Detail
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        @if($jobs->hasPages())
                        <div class="mt-12">
                            {{ $jobs->links() }}
                        </div>
                        @endif
                    @else
                        <!-- Empty State -->
                        <div class="text-center py-20">
                            <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-3xl p-16 max-w-md mx-auto animate-fade-in-up">
                                <div class="text-gray-400 mb-8 animate-float">
                                    <i class="fas fa-briefcase text-8xl"></i>
                                </div>
                                <h3 class="text-3xl font-bold text-gray-900 mb-6">Belum Ada Lowongan</h3>
                                <p class="text-gray-600 mb-10 text-lg">Perusahaan ini belum memposting lowongan kerja</p>
                                <a href="{{ route('public.companies.search') }}" class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-10 py-4 rounded-2xl hover:from-purple-700 hover:to-pink-700 transition-all duration-300 font-bold text-lg shadow-lg hover:shadow-xl transform hover:scale-105">
                                    <i class="fas fa-arrow-left mr-3"></i>
                                    Kembali ke Cari Mitra
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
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