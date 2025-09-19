<!-- Job Recommendations Section -->
<div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-8">
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center">
            <div class="p-3 rounded-xl bg-gradient-to-br from-purple-500 to-pink-500 text-white mr-4">
                <i class="fas fa-star text-xl"></i>
            </div>
            <div>
                <h3 class="text-xl font-bold text-gray-900">Rekomendasi Pekerjaan</h3>
                <p class="text-gray-600 text-sm">Pekerjaan yang cocok dengan skill Anda</p>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <div class="flex items-center bg-blue-50 rounded-lg px-3 py-2">
                <i class="fas fa-robot text-blue-600 mr-2"></i>
                <span class="text-sm font-medium text-blue-700">AI Content-Based Filtering</span>
            </div>
            <a href="{{ route('pelamar.recommendations.index') }}" class="text-blue-600 hover:text-blue-700 font-medium text-sm">
                Lihat Semua →
            </a>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex items-center space-x-3 mb-6">
        <button onclick="refreshRecommendations()" class="flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
            <i class="fas fa-sync-alt mr-2"></i>
            Refresh Rekomendasi
        </button>
        <button onclick="forceRegenerate()" class="flex items-center px-4 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition-colors">
            <i class="fas fa-magic mr-2"></i>
            Force Regenerate
        </button>
    </div>

    <!-- Recommendations Grid -->
    @if(isset($recommendations) && $recommendations->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($recommendations->take(6) as $job)
                <div class="group bg-gradient-to-br from-white to-gray-50 rounded-xl border border-gray-200 p-5 hover:shadow-lg hover:border-blue-300 transition-all duration-300">
                    <!-- Company Logo & Info -->
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center text-white font-bold text-lg mr-3">
                                {{ substr($job->mitra->company_name ?? 'K', 0, 1) }}
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 text-sm">{{ $job->mitra->company_name ?? 'Perusahaan' }}</h4>
                                <p class="text-gray-500 text-xs">{{ $job->location }}</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-1">
                            <span class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded-full font-medium">
                                {{ $job->type }}
                            </span>
                        </div>
                    </div>

                    <!-- Job Title -->
                    <h3 class="font-bold text-gray-900 text-lg mb-2 group-hover:text-blue-600 transition-colors">
                        {{ $job->title }}
                    </h3>

                    <!-- Salary Range -->
                    @if($job->salary_min && $job->salary_max)
                        <div class="flex items-center mb-3">
                            <i class="fas fa-money-bill-wave text-green-600 mr-2"></i>
                            <span class="text-green-700 font-medium">
                                Rp {{ number_format($job->salary_min) }} - {{ number_format($job->salary_max) }}
                            </span>
                        </div>
                    @endif

                    <!-- Skills Match -->
                    @if($job->skills_required)
                        <div class="mb-4">
                            <p class="text-gray-600 text-sm mb-2">Skills yang dibutuhkan:</p>
                            <div class="flex flex-wrap gap-2">
                                @php
                                    $skills = is_string($job->skills_required) ? json_decode($job->skills_required, true) : $job->skills_required;
                                    $skills = is_array($skills) ? $skills : [];
                                @endphp
                                @foreach(array_slice($skills, 0, 3) as $skill)
                                    <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded-full">
                                        {{ $skill }}
                                    </span>
                                @endforeach
                                @if(count($skills) > 3)
                                    <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-full">
                                        +{{ count($skills) - 3 }} more
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Disability Friendly Badge -->
                    @if($job->disability_friendly_features)
                        <div class="flex items-center mb-4">
                            <i class="fas fa-universal-access text-purple-600 mr-2"></i>
                            <span class="text-purple-700 text-sm font-medium">Disability Friendly</span>
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <a href="{{ route('jobs.show', $job->id) }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                            Lihat Detail
                        </a>
                        <a href="{{ route('jobs.apply', $job->id) }}" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition-colors">
                            Lamar Sekarang
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <!-- Empty State -->
        <div class="text-center py-12">
            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-search text-gray-400 text-3xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada rekomendasi</h3>
            <p class="text-gray-500 mb-4">Kami akan memberikan rekomendasi pekerjaan berdasarkan skill Anda</p>
            <button onclick="refreshRecommendations()" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                Refresh Rekomendasi
            </button>
        </div>
    @endif
</div>

<script>
function refreshRecommendations() {
    // Implementation for refresh recommendations
    console.log('Refreshing recommendations...');
}

function forceRegenerate() {
    // Implementation for force regenerate
    console.log('Force regenerating recommendations...');
}
</script>



