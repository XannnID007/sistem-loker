@extends('layouts.mitra')

@section('title', 'Buat Lowongan - Karirku')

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
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Posting Lowongan Baru</h1>
                    <p class="text-gray-600">Buat lowongan yang menarik untuk menarik pelamar berkualitas</p>
                </div>
            </div>
            <a href="{{ route('mitra.jobs.index') }}" class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition-colors flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke Daftar
            </a>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-900">Informasi Lowongan</h2>
        </div>

        <form method="POST" action="{{ route('mitra.jobs.store') }}" class="p-6 space-y-8">
            @csrf

            <!-- Basic Information -->
            <div class="space-y-6">
                <h3 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">Informasi Dasar</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Judul Lowongan *</label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: Software Engineer">
                        @error('title')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Tipe Pekerjaan *</label>
                        <select id="type" name="type" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Pilih tipe pekerjaan</option>
                            <option value="fulltime" {{ old('type') == 'fulltime' ? 'selected' : '' }}>Full Time</option>
                            <option value="parttime" {{ old('type') == 'parttime' ? 'selected' : '' }}>Part Time</option>
                        </select>
                        @error('type')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Lokasi *</label>
                        <input type="text" id="location" name="location" value="{{ old('location') }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: Jakarta Selatan">
                        @error('location')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="experience_level" class="block text-sm font-medium text-gray-700 mb-2">Level Pengalaman *</label>
                        <select id="experience_level" name="experience_level" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Pilih level</option>
                            <option value="entry" {{ old('experience_level') == 'entry' ? 'selected' : '' }}>Entry Level</option>
                            <option value="junior" {{ old('experience_level') == 'junior' ? 'selected' : '' }}>Junior</option>
                            <option value="mid" {{ old('experience_level') == 'mid' ? 'selected' : '' }}>Mid Level</option>
                            <option value="senior" {{ old('experience_level') == 'senior' ? 'selected' : '' }}>Senior</option>
                            <option value="expert" {{ old('experience_level') == 'expert' ? 'selected' : '' }}>Expert</option>
                        </select>
                        @error('experience_level')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="max_applicants" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Maksimal Pelamar *</label>
                        <input type="number" id="max_applicants" name="max_applicants" value="{{ old('max_applicants', 10) }}" min="1" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: 10">
                        <p class="text-xs text-gray-500 mt-1">Lowongan akan otomatis nonaktif saat jumlah pelamar mencapai batas maksimal</p>
                        @error('max_applicants')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="salary_min" class="block text-sm font-medium text-gray-700 mb-2">Gaji Minimum</label>
                        <input type="number" id="salary_min" name="salary_min" value="{{ old('salary_min') }}" min="0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: 5000000">
                        @error('salary_min')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="salary_max" class="block text-sm font-medium text-gray-700 mb-2">Gaji Maksimum</label>
                        <input type="number" id="salary_max" name="salary_max" value="{{ old('salary_max') }}" min="0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: 10000000">
                        @error('salary_max')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="deadline" class="block text-sm font-medium text-gray-700 mb-2">Deadline Lowongan</label>
                    <input type="date" id="deadline" name="deadline" value="{{ old('deadline') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('deadline')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Job Details -->
            <div class="space-y-6">
                <h3 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">Detail Pekerjaan</h3>
                
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Pekerjaan *</label>
                    <textarea id="description" name="description" rows="6" required
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Jelaskan detail pekerjaan, tanggung jawab, dan harapan perusahaan...">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="requirements" class="block text-sm font-medium text-gray-700 mb-2">Persyaratan *</label>
                    <textarea id="requirements" name="requirements" rows="4" required
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Sebutkan persyaratan pendidikan, pengalaman, dan skill yang dibutuhkan...">{{ old('requirements') }}</textarea>
                    @error('requirements')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="responsibilities" class="block text-sm font-medium text-gray-700 mb-2">Tanggung Jawab *</label>
                    <textarea id="responsibilities" name="responsibilities" rows="4" required
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Jelaskan tanggung jawab dan tugas yang akan dilakukan...">{{ old('responsibilities') }}</textarea>
                    @error('responsibilities')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Additional Information -->
            <div class="space-y-6">
                <h3 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">Informasi Tambahan</h3>
                
                <div>
                    <label for="skills_required" class="block text-sm font-medium text-gray-700 mb-2">Skill yang Dibutuhkan</label>
                    <textarea id="skills_required" name="skills_required" rows="4"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Contoh: JavaScript, React, Node.js, MySQL, Git, Docker">{{ old('skills_required') }}</textarea>
                    <div class="mt-2 p-3 bg-blue-50 rounded-lg border border-blue-200">
                        <p class="text-xs font-medium text-blue-800 mb-1">📝 Panduan Penulisan Skills:</p>
                        <ul class="text-xs text-blue-700 space-y-1">
                            <li>• Tulis skill yang spesifik dan relevan</li>
                            <li>• Contoh: PHP, Laravel, MySQL, RESTful API, Git, Docker</li>
                            <li>• Sistem akan otomatis mengatur format</li>
                            <li>• Gunakan huruf kapital untuk nama teknologi</li>
                        </ul>
                    </div>
                    @error('skills_required')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="benefits" class="block text-sm font-medium text-gray-700 mb-2">Benefit & Fasilitas</label>
                    <textarea id="benefits" name="benefits" rows="4"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Contoh: BPJS Kesehatan, THR, Bonus Tahunan, Asuransi Jiwa, Tunjangan Transport">{{ old('benefits') }}</textarea>
                    <div class="mt-2 p-3 bg-green-50 rounded-lg border border-green-200">
                        <p class="text-xs font-medium text-green-800 mb-1">🎁 Panduan Penulisan Benefits:</p>
                        <ul class="text-xs text-green-700 space-y-1">
                            <li>• Tulis benefit yang jelas dan spesifik</li>
                            <li>• Contoh: BPJS Kesehatan & Ketenagakerjaan, Tunjangan Transportasi & Makan</li>
                            <li>• Sistem akan otomatis mengatur format</li>
                            <li>• Gunakan bahasa formal dan lengkap</li>
                        </ul>
                    </div>
                    @error('benefits')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="disability_friendly_features" class="block text-sm font-medium text-gray-700 mb-2">Fitur Ramah Disabilitas</label>
                    <textarea id="disability_friendly_features" name="disability_friendly_features" rows="4"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Contoh: Akses kursi roda, Penerjemah bahasa isyarat, Software pembaca layar, Toilet ramah disabilitas">{{ old('disability_friendly_features') }}</textarea>
                    <div class="mt-2 p-3 bg-purple-50 rounded-lg border border-purple-200">
                        <p class="text-xs font-medium text-purple-800 mb-1">♿ Panduan Penulisan Fitur Ramah Disabilitas:</p>
                        <ul class="text-xs text-purple-700 space-y-1">
                            <li>• Tulis fitur yang spesifik dan bermanfaat</li>
                            <li>• Contoh: Aksesibilitas Lengkap, Dukungan Khusus, Tim Inklusif</li>
                            <li>• Sistem akan otomatis mengatur format</li>
                            <li>• Gunakan bahasa yang inklusif dan jelas</li>
                        </ul>
                    </div>
                    @error('disability_friendly_features')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                <a href="{{ route('mitra.jobs.index') }}" class="px-6 py-3 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center">
                    <i class="fas fa-save mr-2"></i>
                    Posting Lowongan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Auto-convert textarea inputs to arrays for skills, benefits, and disability features
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    
    form.addEventListener('submit', function(e) {
        // Convert skills_required to array format
        const skillsInput = document.getElementById('skills_required');
        if (skillsInput.value) {
            const skills = skillsInput.value.split(',').map(skill => skill.trim()).filter(skill => skill);
            skillsInput.value = JSON.stringify(skills);
        }
        
        // Convert benefits to array format
        const benefitsInput = document.getElementById('benefits');
        if (benefitsInput.value) {
            const benefits = benefitsInput.value.split(',').map(benefit => benefit.trim()).filter(benefit => benefit);
            benefitsInput.value = JSON.stringify(benefits);
        }
        
        // Convert disability_friendly_features to array format
        const disabilityInput = document.getElementById('disability_friendly_features');
        if (disabilityInput.value) {
            const features = disabilityInput.value.split(',').map(feature => feature.trim()).filter(feature => feature);
            disabilityInput.value = JSON.stringify(features);
        }
    });
});
</script>
@endsection 