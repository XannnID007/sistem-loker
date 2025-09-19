@extends('layouts.mitra')

@section('title', 'Kelola Lowongan - Karirku')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                @if(auth()->user()->company_logo)
                    <div class="flex-shrink-0">
                        <img src="{{ asset('storage/' . auth()->user()->company_logo) }}" 
                             alt="{{ auth()->user()->company_name }} Logo" 
                             class="w-12 h-12 object-contain border border-gray-200 rounded-lg">
                    </div>
                @else
                    <div class="w-12 h-12 bg-gray-200 rounded-lg flex items-center justify-center border border-gray-200">
                        <i class="fas fa-building text-gray-400"></i>
                    </div>
                @endif
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Kelola Lowongan</h1>
                    <p class="text-gray-600">Kelola dan pantau lowongan yang Anda posting</p>
                </div>
            </div>
            <a href="{{ route('mitra.jobs.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors flex items-center">
                <i class="fas fa-plus mr-2"></i>
                Posting Lowongan Baru
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-briefcase text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Lowongan</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $jobs->total() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Aktif</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $jobs->where('status', 'active')->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-clock text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Pending</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $jobs->where('status', 'pending')->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-users text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Pelamar</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $jobs->sum('applications_count') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <div class="flex flex-wrap items-center gap-4">
            <div class="flex-1 min-w-64">
                <input type="text" placeholder="Cari lowongan..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <select class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="">Semua Status</option>
                <option value="active">Aktif</option>
                <option value="pending">Pending</option>
                <option value="closed">Ditutup</option>
            </select>
            <select class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="">Semua Tipe</option>
                <option value="fulltime">Full Time</option>
                <option value="parttime">Part Time</option>
            </select>
            <button class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                <i class="fas fa-filter mr-2"></i>
                Filter
            </button>
        </div>
    </div>

    <!-- Jobs List -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-900">Daftar Lowongan</h2>
        </div>

        @if($jobs->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($jobs as $job)
                <div class="p-6 hover:bg-gray-50 transition-colors">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center space-x-3 mb-2">
                                <h3 class="text-lg font-semibold text-gray-900">{{ $job->title }}</h3>
                                <span class="px-2 py-1 text-xs font-medium rounded-full 
                                    {{ $job->status === 'active' ? 'bg-green-100 text-green-800' : 
                                       ($job->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                                    {{ ucfirst($job->status) }}
                                </span>
                                <span class="px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">
                                    {{ ucfirst($job->type) }}
                                </span>
                            </div>
                            
                            <div class="flex items-center space-x-6 text-sm text-gray-600 mb-3">
                                <span class="flex items-center">
                                    <i class="fas fa-map-marker-alt mr-1"></i>
                                    {{ $job->location }}
                                </span>
                                <span class="flex items-center">
                                    <i class="fas fa-money-bill-wave mr-1"></i>
                                    {{ $job->salary_min ? 'Rp ' . number_format($job->salary_min) : 'Gaji Dirahasiakan' }}
                                    @if($job->salary_max && $job->salary_min)
                                        - Rp {{ number_format($job->salary_max) }}
                                    @endif
                                </span>
                                <span class="flex items-center">
                                    <i class="fas fa-users mr-1"></i>
                                    {{ $job->applications_count }} pelamar
                                </span>
                            </div>

                            <p class="text-gray-600 text-sm line-clamp-2">{{ Str::limit($job->description, 150) }}</p>
                            
                            <div class="flex items-center space-x-4 mt-4">
                                <span class="text-xs text-gray-500">
                                    <i class="fas fa-calendar mr-1"></i>
                                    Diposting {{ $job->created_at->diffForHumans() }}
                                </span>
                                @if($job->deadline)
                                <span class="text-xs text-gray-500">
                                    <i class="fas fa-clock mr-1"></i>
                                    Deadline {{ $job->deadline->format('d M Y') }}
                                </span>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center space-x-2 ml-4">
                            <a href="{{ route('mitra.jobs.edit', $job) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="{{ route('mitra.applications.index') }}?job={{ $job->id }}" class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors" title="Lihat Pelamar">
                                <i class="fas fa-users"></i>
                            </a>
                            <button onclick="deleteJob({{ $job->id }})" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $jobs->links() }}
            </div>
        @else
            <div class="p-12 text-center">
                <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-briefcase text-gray-400 text-3xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada lowongan</h3>
                <p class="text-gray-600 mb-6">Mulai posting lowongan pertama Anda untuk menarik pelamar berkualitas</p>
                <a href="{{ route('mitra.jobs.create') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-plus mr-2"></i>
                    Posting Lowongan Pertama
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
            <div class="p-6">
                <div class="flex items-center mb-4">
                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                        <i class="fas fa-exclamation-triangle text-red-600"></i>
                    </div>
                </div>
                <div class="text-center">
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Hapus Lowongan</h3>
                    <p class="text-sm text-gray-600 mb-6">
                        Apakah Anda yakin ingin menghapus lowongan ini? Tindakan ini tidak dapat dibatalkan.
                    </p>
                    <div class="flex space-x-3">
                        <button onclick="closeDeleteModal()" class="flex-1 px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-colors">
                            Batal
                        </button>
                        <form id="deleteForm" method="POST" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function deleteJob(jobId) {
    const modal = document.getElementById('deleteModal');
    const form = document.getElementById('deleteForm');
    
    form.action = `/mitra/jobs/${jobId}`;
    modal.classList.remove('hidden');
}

function closeDeleteModal() {
    const modal = document.getElementById('deleteModal');
    modal.classList.add('hidden');
}

// Close modal when clicking outside
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteModal();
    }
});
</script>
@endsection 