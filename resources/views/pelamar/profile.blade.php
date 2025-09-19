@extends('layouts.pelamar')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Profil Saya</h1>
        <p class="text-gray-600 mt-2">Kelola informasi profil dan preferensi Anda</p>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-green-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Profile Information -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-semibold text-gray-900">Informasi Profil</h2>
                    <button type="button" onclick="document.getElementById('profileForm').submit()" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-save mr-2"></i>
                        Simpan Perubahan
                    </button>
                </div>

                <form id="profileForm" action="{{ route('pelamar.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Basic Information -->
                        <div class="space-y-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       required>
                                @error('name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       required>
                                @error('email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nomor Telepon
                                </label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                @error('phone')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                                    Alamat
                                </label>
                                <textarea id="address" name="address" rows="3" 
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none">{{ old('address', $user->address) }}</textarea>
                                @error('address')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Disability Information -->
                        <div class="space-y-4">
                                                         <div>
                                 <label for="disability_type" class="block text-sm font-medium text-gray-700 mb-2">
                                     Jenis Disabilitas
                                 </label>
                                                                 <select id="disability_type" name="disability_type" 
                                         class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                     <option value="">Pilih jenis disabilitas</option>
                                     <option value="Tunanetra" {{ old('disability_type', $user->disability_type) == 'Tunanetra' ? 'selected' : '' }}>Tunanetra</option>
                                     <option value="Tunarungu" {{ old('disability_type', $user->disability_type) == 'Tunarungu' ? 'selected' : '' }}>Tunarungu</option>
                                     <option value="Tunawicara" {{ old('disability_type', $user->disability_type) == 'Tunawicara' ? 'selected' : '' }}>Tunawicara</option>
                                     <option value="Tunadaksa" {{ old('disability_type', $user->disability_type) == 'Tunadaksa' ? 'selected' : '' }}>Tunadaksa</option>
                                     <option value="Tunagrahita" {{ old('disability_type', $user->disability_type) == 'Tunagrahita' ? 'selected' : '' }}>Tunagrahita</option>
                                     <option value="Tunalaras" {{ old('disability_type', $user->disability_type) == 'Tunalaras' ? 'selected' : '' }}>Tunalaras</option>
                                     <option value="Tunaganda" {{ old('disability_type', $user->disability_type) == 'Tunaganda' ? 'selected' : '' }}>Tunaganda</option>
                                     <option value="Lainnya" {{ old('disability_type', $user->disability_type) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                 </select>
                                @error('disability_type')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                                                         <div>
                                 <label for="disability_description" class="block text-sm font-medium text-gray-700 mb-2">
                                     Deskripsi Disabilitas (Opsional)
                                 </label>
                                 <textarea id="disability_description" name="disability_description" rows="3" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                                           placeholder="Jelaskan lebih detail tentang disabilitas Anda...">{{ old('disability_description', $user->disability_description) }}</textarea>
                                 @error('disability_description')
                                     <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                 @enderror
                             </div>
                        </div>
                    </div>

                                         <!-- Skills and Experience -->
                     <div class="mt-8 space-y-6">
                         <h3 class="text-lg font-semibold text-gray-900 mb-4">Skills dan Pengalaman</h3>
                         
                         <div>
                             <label for="skills" class="block text-sm font-medium text-gray-700 mb-2">
                                 Skills/Kemampuan
                             </label>
                             <div class="space-y-2">
                                 <div class="flex flex-wrap gap-2" id="skillsContainer">
                                                             @if($user->skills_array && is_array($user->skills_array))
                            @foreach($user->skills_array as $skill)
                                             <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800">
                                                 {{ $skill }}
                                                 <button type="button" onclick="removeSkill(this)" class="ml-2 text-blue-600 hover:text-blue-800">
                                                     <i class="fas fa-times"></i>
                                                 </button>
                                                 <input type="hidden" name="skills[]" value="{{ $skill }}">
                                             </span>
                                         @endforeach
                                     @endif
                                 </div>
                                 <div class="flex gap-2">
                                     <input type="text" id="skillInput" 
                                            class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                            placeholder="Tambah skill baru...">
                                     <button type="button" onclick="addSkill()" 
                                             class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                         <i class="fas fa-plus"></i>
                                     </button>
                                 </div>
                             </div>
                             @error('skills')
                                 <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                             @enderror
                         </div>

                         <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                             <div>
                                 <label for="experience" class="block text-sm font-medium text-gray-700 mb-2">
                                     Pengalaman Kerja
                                 </label>
                                 <textarea id="experience" name="experience" rows="3" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                                           placeholder="Jelaskan pengalaman kerja Anda...">{{ old('experience', $user->experience) }}</textarea>
                                 @error('experience')
                                     <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                 @enderror
                             </div>

                             <div>
                                 <label for="education" class="block text-sm font-medium text-gray-700 mb-2">
                                     Pendidikan <span class="text-red-500">*</span>
                                 </label>
                                 <div class="space-y-3">
                                     <div>
                                         <label for="education_level" class="block text-sm font-medium text-gray-600 mb-1">
                                             Tingkat Pendidikan
                                         </label>
                                         <select id="education_level" name="education_level" 
                                                 class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                 required>
                                             <option value="">Pilih tingkat pendidikan</option>
                                             <option value="SMA/SMK" {{ old('education_level', $user->education_level) == 'SMA/SMK' ? 'selected' : '' }}>SMA/SMK</option>
                                             <option value="D1" {{ old('education_level', $user->education_level) == 'D1' ? 'selected' : '' }}>D1</option>
                                             <option value="D2" {{ old('education_level', $user->education_level) == 'D2' ? 'selected' : '' }}>D2</option>
                                             <option value="D3" {{ old('education_level', $user->education_level) == 'D3' ? 'selected' : '' }}>D3</option>
                                             <option value="D4" {{ old('education_level', $user->education_level) == 'D4' ? 'selected' : '' }}>D4</option>
                                             <option value="S1" {{ old('education_level', $user->education_level) == 'S1' ? 'selected' : '' }}>S1</option>
                                             <option value="S2" {{ old('education_level', $user->education_level) == 'S2' ? 'selected' : '' }}>S2</option>
                                             <option value="S3" {{ old('education_level', $user->education_level) == 'S3' ? 'selected' : '' }}>S3</option>
                                         </select>
                                     </div>
                                     <div>
                                         <label for="education_field" class="block text-sm font-medium text-gray-600 mb-1">
                                             Jurusan/Bidang Studi
                                         </label>
                                         <input type="text" id="education_field" name="education_field" 
                                                value="{{ old('education_field', $user->education_field) }}"
                                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                placeholder="Contoh: Teknik Informatika, Ekonomi, dll">
                                     </div>
                                     <div>
                                         <label for="education_institution" class="block text-sm font-medium text-gray-600 mb-1">
                                             Nama Institusi
                                         </label>
                                         <input type="text" id="education_institution" name="education_institution" 
                                                value="{{ old('education_institution', $user->education_institution) }}"
                                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                placeholder="Contoh: Universitas Indonesia, Politeknik Negeri, dll">
                                     </div>
                                 </div>
                                 @error('education')
                                     <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                 @enderror
                             </div>
                         </div>
                     </div>
                </form>
            </div>
        </div>
        
        <!-- JavaScript for Skills Management -->
        <script>
            function addSkill() {
                const input = document.getElementById('skillInput');
                const skill = input.value.trim();
                
                if (skill) {
                    const container = document.getElementById('skillsContainer');
                    const skillSpan = document.createElement('span');
                    skillSpan.className = 'inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800';
                    skillSpan.innerHTML = `
                        ${skill}
                        <button type="button" onclick="removeSkill(this)" class="ml-2 text-blue-600 hover:text-blue-800">
                            <i class="fas fa-times"></i>
                        </button>
                        <input type="hidden" name="skills[]" value="${skill}">
                    `;
                    container.appendChild(skillSpan);
                    input.value = '';
                }
            }
            
            function removeSkill(button) {
                button.parentElement.remove();
            }
            
            // Allow Enter key to add skill
            document.getElementById('skillInput').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    addSkill();
                }
            });
        </script>

        <!-- Profile Summary -->
        <div class="space-y-6">
            <!-- Profile Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                 <div class="text-center mb-4">
                     <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                         <i class="fas fa-user text-blue-600 text-2xl"></i>
                     </div>
                     <h3 class="text-lg font-semibold text-gray-900">{{ $user->name }}</h3>
                     <p class="text-gray-600">{{ $user->email }}</p>
                 </div>

                <div class="space-y-3">
                    @if($user->phone)
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-phone mr-3 text-blue-600"></i>
                            <span>{{ $user->phone }}</span>
                        </div>
                    @endif

                    @if($user->disability_type)
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-universal-access mr-3 text-blue-600"></i>
                            <span>{{ ucfirst($user->disability_type) }}</span>
                        </div>
                    @endif

                    @if($user->address)
                        <div class="flex items-start text-sm text-gray-600">
                            <i class="fas fa-map-marker-alt mr-3 mt-1 text-blue-600"></i>
                            <span>{{ $user->address }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Statistik</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Lamaran Dikirim</span>
                        <span class="text-lg font-semibold text-blue-600">{{ $user->applications()->count() }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Lowongan Tersimpan</span>
                        <span class="text-lg font-semibold text-green-600">{{ $user->savedJobs()->count() }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Rekomendasi</span>
                        <span class="text-lg font-semibold text-purple-600">{{ $user->recommendations()->count() }}</span>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Aksi Cepat</h3>
                <div class="space-y-3">
                    <a href="{{ route('pelamar.dashboard') }}" class="flex items-center w-full px-4 py-3 text-sm font-medium text-gray-700 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                        <i class="fas fa-tachometer-alt mr-3 text-blue-600"></i>
                        Dashboard
                    </a>
                                         <a href="{{ route('pelamar.applications.index') }}" class="flex items-center w-full px-4 py-3 text-sm font-medium text-gray-700 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                         <i class="fas fa-file-alt mr-3 text-green-600"></i>
                         Lamaran Saya
                     </a>
                                         <a href="{{ route('pelamar.recommendations.index') }}" class="flex items-center w-full px-4 py-3 text-sm font-medium text-gray-700 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                         <i class="fas fa-lightbulb mr-3 text-yellow-600"></i>
                         Rekomendasi
                     </a>
                                         <a href="{{ route('pelamar.saved-jobs.index') }}" class="flex items-center w-full px-4 py-3 text-sm font-medium text-gray-700 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                         <i class="fas fa-heart mr-3 text-red-600"></i>
                         Lowongan Tersimpan
                     </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 