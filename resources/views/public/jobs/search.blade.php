<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Lowongan Kerja - Karirku</title>
    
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
                    <a href="{{ route('welcome') }}" class="text-gray-600 hover:text-blue-600 transition-colors font-medium">Beranda</a>
                    <a href="{{ route('public.jobs.search') }}" class="text-blue-600 font-medium">Cari Lowongan</a>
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
    <section class="py-12 bg-gradient-to-r from-blue-50 to-indigo-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-gray-800 mb-4">Cari Lowongan Kerja</h1>
                <p class="text-xl text-gray-600">Temukan pekerjaan impianmu dari ribuan lowongan yang tersedia</p>
            </div>

            <!-- Search Form -->
            <div class="max-w-4xl mx-auto">
                <form method="GET" action="{{ route('public.jobs.search') }}" class="bg-white rounded-2xl shadow-lg p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Posisi</label>
                            <div class="relative">
                                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input type="text" name="search" value="{{ request('search') }}" 
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                    placeholder="Cari posisi...">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Lokasi</label>
                            <div class="relative">
                                <i class="fas fa-map-marker-alt absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input type="text" name="location" value="{{ request('location') }}" 
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                    placeholder="Kota, Provinsi">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Jenis Pekerjaan</label>
                            <div class="relative">
                                <i class="fas fa-briefcase absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <select name="type" class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all appearance-none">
                                    <option value="">Semua Jenis</option>
                                    <option value="fulltime" {{ request('type') == 'fulltime' ? 'selected' : '' }}>Full Time</option>
                                    <option value="parttime" {{ request('type') == 'parttime' ? 'selected' : '' }}>Part Time</option>
                                </select>
                                <i class="fas fa-chevron-down absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Pengalaman</label>
                            <div class="relative">
                                <i class="fas fa-user-tie absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <select name="experience" class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all appearance-none">
                                    <option value="">Semua Level</option>
                                    <option value="entry" {{ request('experience') == 'entry' ? 'selected' : '' }}>Entry Level</option>
                                    <option value="junior" {{ request('experience') == 'junior' ? 'selected' : '' }}>Junior</option>
                                    <option value="mid" {{ request('experience') == 'mid' ? 'selected' : '' }}>Mid Level</option>
                                    <option value="senior" {{ request('experience') == 'senior' ? 'selected' : '' }}>Senior</option>
                                    <option value="expert" {{ request('experience') == 'expert' ? 'selected' : '' }}>Expert</option>
                                </select>
                                <i class="fas fa-chevron-down absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Hidden input untuk mempertahankan parameter sort -->
                    <input type="hidden" name="sort" value="{{ request('sort', 'latest') }}">
                    
                    <div class="flex items-center justify-end mt-8">
                        <button type="submit" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-8 py-3 rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                            <i class="fas fa-search mr-2"></i>
                            Cari Lowongan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Results Section -->
    <section class="py-12 bg-white">
        <div class="container mx-auto px-4">
            <!-- Results Header -->
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Lowongan Tersedia</h2>
                    <p class="text-gray-600 text-lg">{{ $jobs->total() }} lowongan ditemukan</p>
                </div>
                
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700 font-medium">Urutkan:</span>
                    <select name="sort" id="sortSelect" class="border border-gray-300 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white" onchange="updateSort()">
                        <option value="latest" {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="salary_high" {{ request('sort') == 'salary_high' ? 'selected' : '' }}>Gaji Tertinggi</option>
                        <option value="salary_low" {{ request('sort') == 'salary_low' ? 'selected' : '' }}>Gaji Terendah</option>
                        <option value="deadline" {{ request('sort') == 'deadline' ? 'selected' : '' }}>Deadline Terdekat</option>
                    </select>
                </div>
            </div>

            <!-- Job Listings -->
            @if($jobs->count() > 0)
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    @foreach($jobs as $job)
                    <div class="group bg-white rounded-2xl shadow-lg border border-gray-200 hover:shadow-2xl hover:scale-105 transition-all duration-300 overflow-hidden">
                        <div class="p-8">
                            <!-- Job Header -->
                            <div class="flex items-start justify-between mb-6">
                                <div class="flex-1">
                                    <div class="flex items-center mb-3">
                                        @if($job->mitra->company_logo)
                                            <img src="{{ asset('storage/' . $job->mitra->company_logo) }}" alt="{{ $job->mitra->company_name }}" class="w-14 h-14 rounded-2xl object-cover mr-4 shadow-lg border-2 border-gray-100">
                                        @else
                                            <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center text-white font-bold text-lg mr-4 shadow-lg">
                                                {{ substr($job->mitra->company_name, 0, 1) }}
                                            </div>
                                        @endif
                                        <div>
                                            <h3 class="text-xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors">{{ $job->title }}</h3>
                                            <p class="text-gray-600 font-medium">{{ $job->mitra->company_name }}</p>
                                        </div>
                                    </div>
                                    
                                    <!-- Job Meta -->
                                    <div class="grid grid-cols-2 gap-4 mb-6">
                                        <div class="flex items-center text-sm text-gray-600">
                                            <i class="fas fa-map-marker-alt text-blue-500 mr-2"></i>
                                            {{ $job->location }}
                                        </div>
                                        <div class="flex items-center text-sm text-gray-600">
                                            <i class="fas fa-clock text-green-500 mr-2"></i>
                                            {{ ucfirst($job->type) }}
                                        </div>
                                        <div class="flex items-center text-sm text-gray-600">
                                            <i class="fas fa-user-tie text-purple-500 mr-2"></i>
                                            {{ ucfirst($job->experience_level) }}
                                        </div>
                                        <div class="flex items-center text-sm text-gray-600">
                                            <i class="fas fa-money-bill-wave text-yellow-500 mr-2"></i>
                                            Rp {{ number_format($job->salary_min) }} - {{ number_format($job->salary_max) }}
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="flex flex-col items-end space-y-2">
                                    @if($job->disability_friendly_features)
                                        <span class="bg-green-100 text-green-800 text-xs px-3 py-1 rounded-full font-medium">
                                            <i class="fas fa-heart mr-1"></i>Ramah Disabilitas
                                        </span>
                                    @endif
                                    <span class="bg-blue-100 text-blue-800 text-xs px-3 py-1 rounded-full font-medium">
                                        {{ ucfirst($job->type) }}
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Job Description -->
                            <div class="mb-6">
                                <p class="text-gray-700 leading-relaxed">{{ Str::limit($job->description, 150) }}</p>
                            </div>
                            
                            <!-- Skills -->
                            @if($job->skills_required)
                            <div class="mb-6">
                                <h4 class="text-sm font-semibold text-gray-700 mb-3">Skills yang Dibutuhkan:</h4>
                                <div class="flex flex-wrap gap-2">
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
                                    @foreach(array_slice($skills, 0, 4) as $skill)
                                    <span class="bg-gray-100 text-gray-700 text-xs px-3 py-1 rounded-full">{{ trim($skill) }}</span>
                                    @endforeach
                                    @if(count($skills) > 4)
                                        <span class="bg-gray-100 text-gray-700 text-xs px-3 py-1 rounded-full">+{{ count($skills) - 4 }} lagi</span>
                                    @endif
                                </div>
                            </div>
                            @endif
                            
                            <!-- Action Buttons -->
                            <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                                <div class="flex items-center space-x-3">
                                    <a href="{{ route('jobs.show', $job->id) }}" 
                                       class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-2 rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 font-medium">
                                        Lihat Detail
                                    </a>
                                </div>
                                
                                <div class="text-right">
                                    <div class="text-sm text-gray-500">Deadline</div>
                                    <div class="text-sm font-medium text-gray-700">{{ $job->deadline->format('d M Y') }}</div>
                                </div>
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
                <div class="text-center py-16">
                    <div class="bg-white rounded-2xl shadow-lg p-12 max-w-md mx-auto">
                        <div class="text-gray-400 mb-6">
                            <i class="fas fa-search text-6xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Tidak Ada Lowongan</h3>
                        <p class="text-gray-600 mb-8">Coba ubah filter pencarian Anda untuk menemukan lowongan yang sesuai</p>
                        <a href="{{ route('public.jobs.search') }}" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-8 py-3 rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 font-medium">
                            <i class="fas fa-refresh mr-2"></i>
                            Reset Filter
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

        function updateSort() {
            const sortSelect = document.getElementById('sortSelect');
            const sortValue = sortSelect.value;
            const currentUrl = new URL(window.location.href);
            
            // Mempertahankan semua parameter pencarian yang ada
            const searchParams = new URLSearchParams(window.location.search);
            searchParams.set('sort', sortValue);
            
            // Redirect ke URL dengan parameter yang diperbarui
            window.location.href = window.location.pathname + '?' + searchParams.toString();
        }
    </script>
</body>
</html> 