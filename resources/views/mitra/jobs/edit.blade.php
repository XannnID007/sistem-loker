@extends('layouts.mitra')

@section('title', 'Edit Lowongan - Karirku')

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
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Edit Lowongan</h1>
                    <p class="text-gray-600">Perbarui informasi lowongan Anda</p>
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

        <form method="POST" action="{{ route('mitra.jobs.update', $job->id) }}" class="p-6 space-y-8">
            @csrf
            @method('PUT')

            <!-- Basic Information -->
            <div class="space-y-6">
                <h3 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">Informasi Dasar</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Judul Lowongan *</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $job->title) }}" required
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
                            <option value="fulltime" {{ old('type', $job->type) == 'fulltime' ? 'selected' : '' }}>Full Time</option>
                            <option value="parttime" {{ old('type', $job->type) == 'parttime' ? 'selected' : '' }}>Part Time</option>
                        </select>
                        @error('type')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Lokasi *</label>
                        <input type="text" id="location" name="location" value="{{ old('location', $job->location) }}" required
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
                            <option value="entry" {{ old('experience_level', $job->experience_level) == 'entry' ? 'selected' : '' }}>Entry Level</option>
                            <option value="junior" {{ old('experience_level', $job->experience_level) == 'junior' ? 'selected' : '' }}>Junior</option>
                            <option value="mid" {{ old('experience_level', $job->experience_level) == 'mid' ? 'selected' : '' }}>Mid Level</option>
                            <option value="senior" {{ old('experience_level', $job->experience_level) == 'senior' ? 'selected' : '' }}>Senior</option>
                            <option value="expert" {{ old('experience_level', $job->experience_level) == 'expert' ? 'selected' : '' }}>Expert</option>
                        </select>
                        @error('experience_level')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="max_applicants" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Maksimal Pelamar *</label>
                        <input type="number" id="max_applicants" name="max_applicants" value="{{ old('max_applicants', $job->max_applicants) }}" required min="1"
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
                        <label for="education_level" class="block text-sm font-medium text-gray-700 mb-2">Pendidikan Minimum</label>
                        <select id="education_level" name="education_level"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Pilih pendidikan</option>
                            <option value="sd" {{ old('education_level', $job->education_level) == 'sd' ? 'selected' : '' }}>SD</option>
                            <option value="smp" {{ old('education_level', $job->education_level) == 'smp' ? 'selected' : '' }}>SMP</option>
                            <option value="sma" {{ old('education_level', $job->education_level) == 'sma' ? 'selected' : '' }}>SMA/SMK</option>
                            <option value="d3" {{ old('education_level', $job->education_level) == 'd3' ? 'selected' : '' }}>D3</option>
                            <option value="s1" {{ old('education_level', $job->education_level) == 's1' ? 'selected' : '' }}>S1</option>
                            <option value="s2" {{ old('education_level', $job->education_level) == 's2' ? 'selected' : '' }}>S2</option>
                            <option value="s3" {{ old('education_level', $job->education_level) == 's3' ? 'selected' : '' }}>S3</option>
                        </select>
                        @error('education_level')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="deadline" class="block text-sm font-medium text-gray-700 mb-2">Deadline Lowongan</label>
                        <input type="date" id="deadline" name="deadline" value="{{ old('deadline', $job->deadline ? $job->deadline->format('Y-m-d') : '') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @error('deadline')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Salary Information -->
            <div class="space-y-6">
                <h3 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">Informasi Gaji</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="salary_min" class="block text-sm font-medium text-gray-700 mb-2">Gaji Minimum</label>
                        <input type="number" id="salary_min" name="salary_min" value="{{ old('salary_min', $job->salary_min) }}" min="0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: 5000000">
                        @error('salary_min')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="salary_max" class="block text-sm font-medium text-gray-700 mb-2">Gaji Maksimum</label>
                        <input type="number" id="salary_max" name="salary_max" value="{{ old('salary_max', $job->salary_max) }}" min="0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: 8000000">
                        @error('salary_max')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Job Details -->
            <div class="space-y-6">
                <h3 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">Detail Pekerjaan</h3>
                
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Pekerjaan *</label>
                    <textarea id="description" name="description" rows="6" required
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Jelaskan deskripsi pekerjaan secara detail...">{{ old('description', $job->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="requirements" class="block text-sm font-medium text-gray-700 mb-2">Persyaratan *</label>
                    <textarea id="requirements" name="requirements" rows="6" required
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Jelaskan persyaratan yang dibutuhkan...">{{ old('requirements', $job->requirements) }}</textarea>
                    @error('requirements')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="responsibilities" class="block text-sm font-medium text-gray-700 mb-2">Tanggung Jawab *</label>
                    <textarea id="responsibilities" name="responsibilities" rows="6" required
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Jelaskan tanggung jawab pekerjaan...">{{ old('responsibilities', $job->responsibilities) }}</textarea>
                    @error('responsibilities')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Additional Information -->
            <div class="space-y-6">
                <h3 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">Informasi Tambahan</h3>
                
                <div>
                    <label for="skills_required" class="block text-sm font-medium text-gray-700 mb-2">Skills yang Dibutuhkan</label>
                    <textarea id="skills_required" name="skills_required" rows="4"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Contoh: JavaScript, React, Node.js, MySQL, Git, Docker">{{ old('skills_required', $job->skills_required) }}</textarea>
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
                    <label for="benefits" class="block text-sm font-medium text-gray-700 mb-2">Benefit</label>
                    <textarea id="benefits" name="benefits" rows="4"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Contoh: BPJS Kesehatan, THR, Bonus Tahunan, Asuransi Jiwa, Tunjangan Transport">{{ old('benefits', $job->benefits) }}</textarea>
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
                              placeholder="Contoh: Akses kursi roda, Penerjemah bahasa isyarat, Software pembaca layar, Toilet ramah disabilitas">{{ old('disability_friendly_features', $job->disability_friendly_features) }}</textarea>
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

            <!-- Status -->
            <div class="space-y-6">
                <h3 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">Status Lowongan</h3>
                
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                    <select id="status" name="status" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="active" {{ old('status', $job->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ old('status', $job->status) == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                <a href="{{ route('mitra.jobs.index') }}" 
                   class="px-6 py-3 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-colors">
                    Batal
                </a>
                <button type="submit" 
                        class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-save mr-2"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection 