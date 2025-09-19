@extends('layouts.pelamar')

@section('title', 'Cari Lowongan - Karirku')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100">
    <!-- Enhanced Hero Section -->
    <div class="relative bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 shadow-xl">
        <div class="absolute inset-0 bg-black opacity-10"></div>
        <div class="relative container mx-auto px-4 py-12">
            <div class="text-center">
                <h1 class="text-4xl font-bold text-white mb-4">Cari Lowongan Pekerjaan</h1>
                <p class="text-blue-100 text-lg mb-8">Temukan pekerjaan yang sesuai dengan kemampuan dan kebutuhan Anda</p>
                
                <!-- Enhanced Search Form -->
                <div class="max-w-5xl mx-auto">
                    <form method="GET" action="{{ route('pelamar.jobs.index') }}" class="bg-white bg-opacity-95 backdrop-blur-sm rounded-2xl shadow-2xl p-8 border border-white border-opacity-30">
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
                                        <option value="internship" {{ request('type') == 'internship' ? 'selected' : '' }}>Internship</option>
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
                                        <option value="Fresh Graduate" {{ request('experience') == 'Fresh Graduate' ? 'selected' : '' }}>Fresh Graduate</option>
                                        <option value="1-3 tahun" {{ request('experience') == '1-3 tahun' ? 'selected' : '' }}>1-3 tahun</option>
                                        <option value="3-5 tahun" {{ request('experience') == '3-5 tahun' ? 'selected' : '' }}>3-5 tahun</option>
                                        <option value="5+ tahun" {{ request('experience') == '5+ tahun' ? 'selected' : '' }}>5+ tahun</option>
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between mt-8">
                            <div class="flex items-center space-x-6">
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox" name="disability_friendly" value="1" {{ request('disability_friendly') ? 'checked' : '' }}
                                        class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    <span class="ml-3 text-gray-700 font-medium">Ramah Disabilitas</span>
                                </label>
                            </div>
                            
                            <button type="submit" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-8 py-3 rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                                <i class="fas fa-search mr-2"></i>
                                Cari Lowongan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-8">
        <!-- Enhanced Results Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Lowongan Tersedia</h2>
                <p class="text-gray-600 text-lg">{{ $jobs->total() }} lowongan ditemukan</p>
            </div>
            
            <div class="flex items-center space-x-4">
                <span class="text-gray-700 font-medium">Urutkan:</span>
                <select class="border border-gray-300 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                    <option value="latest">Terbaru</option>
                    <option value="salary_high">Gaji Tertinggi</option>
                    <option value="salary_low">Gaji Terendah</option>
                    <option value="deadline">Deadline Terdekat</option>
                </select>
            </div>
        </div>

        <!-- Enhanced Job Listings -->
        @if($jobs->count() > 0)
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                @foreach($jobs as $job)
                <div class="group bg-white rounded-2xl shadow-lg border border-gray-200 hover:shadow-2xl hover:scale-105 transition-all duration-300 overflow-hidden">
                    <div class="p-8">
                        <!-- Enhanced Job Header -->
                        <div class="flex items-start justify-between mb-6">
                            <div class="flex-1">
                                <div class="flex items-center mb-4">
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
                                
                                <!-- Enhanced Job Meta -->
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
                                        {{ $job->experience }}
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
                        
                        <!-- Enhanced Job Description -->
                        <div class="mb-6">
                            <p class="text-gray-700 leading-relaxed">{{ Str::limit($job->description, 150) }}</p>
                        </div>
                        
                        <!-- Enhanced Skills -->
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
                        
                        <!-- Enhanced Action Buttons -->
                        <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                            <div class="flex items-center space-x-3">
                                <a href="{{ route('pelamar.jobs.show', $job->id) }}" 
                                   class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-2 rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 font-medium">
                                    Lihat Detail
                                </a>
                                @if(auth()->user()->savedJobs->contains($job->id))
                                    <button onclick="unsaveJob({{ $job->id }})" class="text-red-600 hover:text-red-700 transition-colors">
                                        <i class="fas fa-heart text-lg"></i>
                                    </button>
                                @else
                                    <button onclick="saveJob({{ $job->id }})" class="text-gray-400 hover:text-red-500 transition-colors">
                                        <i class="far fa-heart text-lg"></i>
                                    </button>
                                @endif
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
            
            <!-- Enhanced Pagination -->
            @if($jobs->hasPages())
            <div class="mt-12">
                {{ $jobs->links() }}
            </div>
            @endif
        @else
            <!-- Enhanced Empty State -->
            <div class="text-center py-16">
                <div class="bg-white rounded-2xl shadow-lg p-12 max-w-md mx-auto">
                    <div class="text-gray-400 mb-6">
                        <i class="fas fa-search text-6xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Tidak Ada Lowongan</h3>
                    <p class="text-gray-600 mb-8">Coba ubah filter pencarian Anda untuk menemukan lowongan yang sesuai</p>
                    <a href="{{ route('pelamar.jobs.index') }}" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-8 py-3 rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 font-medium">
                        <i class="fas fa-refresh mr-2"></i>
                        Reset Filter
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
function saveJob(jobId) {
    fetch(`/pelamar/saved-jobs/${jobId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

function unsaveJob(jobId) {
    fetch(`/pelamar/saved-jobs/${jobId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}
</script>
@endsection 