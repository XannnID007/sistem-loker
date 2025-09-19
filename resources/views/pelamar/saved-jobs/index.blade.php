@extends('layouts.pelamar')

@section('title', 'Lowongan Tersimpan - Karirku')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Lowongan Tersimpan</h1>
                <p class="text-gray-600">Lowongan yang telah Anda simpan untuk dilihat nanti</p>
            </div>
            <a href="{{ route('pelamar.jobs.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                <i class="fas fa-search mr-2"></i>
                Cari Lowongan
            </a>
        </div>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-bookmark text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Tersimpan</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $savedJobs->total() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-briefcase text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Masih Aktif</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $savedJobs->where('status', 'active')->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-clock text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Deadline Terdekat</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $savedJobs->where('deadline', '>', now())->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Saved Jobs List -->
    @if($savedJobs->count() > 0)
        <div class="bg-white rounded-lg shadow-md">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Lowongan Tersimpan ({{ $savedJobs->total() }})</h2>
            </div>
            
            <div class="divide-y divide-gray-200">
                @foreach($savedJobs as $job)
                <div class="p-6 hover:bg-gray-50">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center mb-4">
                                    @if($job->mitra->company_logo)
                                        <img src="{{ asset('storage/' . $job->mitra->company_logo) }}" alt="{{ $job->mitra->company_name }}" class="w-14 h-14 rounded-2xl object-cover mr-4 shadow-lg border-2 border-gray-100">
                                    @else
                                        <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center text-white font-bold text-lg mr-4 shadow-lg">
                                            {{ substr($job->mitra->company_name, 0, 1) }}
                                        </div>
                                    @endif
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-900">
                                        <a href="{{ route('pelamar.jobs.show', $job) }}" class="hover:text-blue-600">
                                            {{ $job->title }}
                                        </a>
                                    </h3>
                                    @if($job->status === 'active')
                                        <span class="ml-2 px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="ml-2 px-2 py-1 text-xs font-medium bg-gray-100 text-gray-800 rounded-full">
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="flex items-center text-sm text-gray-600 mb-2">
                                <i class="fas fa-building mr-2"></i>
                                <span>{{ $job->mitra->company_name }}</span>
                                <span class="mx-2">•</span>
                                <i class="fas fa-map-marker-alt mr-2"></i>
                                <span>{{ $job->location }}</span>
                                <span class="mx-2">•</span>
                                <i class="fas fa-clock mr-2"></i>
                                <span>{{ ucfirst($job->type) }}</span>
                            </div>
                            
                            <div class="flex items-center text-sm text-gray-600 mb-3">
                                <i class="fas fa-money-bill-wave mr-2"></i>
                                <span>Rp {{ number_format($job->salary_min) }} - {{ number_format($job->salary_max) }}</span>
                                <span class="mx-2">•</span>
                                <i class="fas fa-calendar mr-2"></i>
                                <span>Deadline: {{ $job->deadline->format('d M Y') }}</span>
                            </div>
                            
                            <p class="text-gray-700 mb-3 line-clamp-2">
                                {{ Str::limit($job->description, 200) }}
                            </p>
                            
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
                            
                            @if($job->disability_friendly_features)
                            <div class="mb-3">
                                <span class="text-sm font-medium text-gray-700">Fitur Ramah Disabilitas:</span>
                                <div class="flex flex-wrap gap-1 mt-1">
                                    @php
                                        // Handle both array and string formats
                                        $features = [];
                                        if (is_string($job->disability_friendly_features)) {
                                            // Try to decode JSON first
                                            $decoded = json_decode($job->disability_friendly_features, true);
                                            if (is_array($decoded)) {
                                                $features = $decoded;
                                            } else {
                                                // If not JSON, split by comma
                                                $features = array_map('trim', explode(',', $job->disability_friendly_features));
                                            }
                                        } elseif (is_array($job->disability_friendly_features)) {
                                            $features = $job->disability_friendly_features;
                                        }
                                    @endphp
                                    
                                    @foreach($features as $feature)
                                        @if(trim($feature))
                                            <span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded">{{ trim($feature) }}</span>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                            @endif
                        </div>
                        
                        <div class="ml-6 flex flex-col items-end space-y-2">
                            <div class="text-sm text-gray-500">
                                Disimpan {{ $job->pivot->created_at->diffForHumans() }}
                            </div>
                            
                            <div class="flex space-x-2">
                                <a href="{{ route('pelamar.jobs.show', $job) }}" 
                                   class="px-3 py-1 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">
                                    <i class="fas fa-eye mr-1"></i>
                                    Lihat Detail
                                </a>
                                
                                <form method="POST" action="{{ route('pelamar.jobs.unsave', $job) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="px-3 py-1 text-sm bg-red-600 text-white rounded hover:bg-red-700"
                                            onclick="return confirm('Hapus dari simpanan?')">
                                        <i class="fas fa-trash mr-1"></i>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            @if($savedJobs->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $savedJobs->links() }}
            </div>
            @endif
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <div class="mb-4">
                <i class="fas fa-bookmark text-gray-400 text-4xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada lowongan tersimpan</h3>
            <p class="text-gray-600 mb-6">
                Simpan lowongan yang menarik untuk dilihat nanti. Lowongan tersimpan akan muncul di sini.
            </p>
            <a href="{{ route('pelamar.jobs.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                <i class="fas fa-search mr-2"></i>
                Cari Lowongan
            </a>
        </div>
    @endif
</div>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection 