<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pelamar - Karirku</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div class="text-center">
                <div class="flex justify-center mb-6">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center">
                        <span class="text-white font-bold text-2xl">K</span>
                    </div>
                </div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Daftar sebagai Pelamar</h2>
                <p class="text-gray-600">Bergabung dengan Karirku untuk mencari pekerjaan yang sesuai</p>
            </div>

            <!-- Register Form -->
            <div class="bg-white py-8 px-6 shadow-lg rounded-lg">
                @if($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        {{ session('error') }}
                    </div>
                @endif

                <form class="space-y-6" method="POST" action="{{ route('register.pelamar') }}" id="registerForm">
                    @csrf
                    <input type="hidden" name="role" value="pelamar">
                    
                    <!-- Basic Information -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">
                                Nama Lengkap
                            </label>
                            <div class="mt-1 relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-user text-gray-400"></i>
                                </div>
                                <input id="name" name="name" type="text" required 
                                    class="appearance-none block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Masukkan nama lengkap"
                                    value="{{ old('name') }}">
                            </div>
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">
                                Email
                            </label>
                            <div class="mt-1 relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-envelope text-gray-400"></i>
                                </div>
                                <input id="email" name="email" type="email" required 
                                    class="appearance-none block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Masukkan email"
                                    value="{{ old('email') }}">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">
                                Nomor Telepon
                            </label>
                            <div class="mt-1 relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-phone text-gray-400"></i>
                                </div>
                                <input id="phone" name="phone" type="tel" 
                                    class="appearance-none block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Masukkan nomor telepon"
                                    value="{{ old('phone') }}">
                            </div>
                        </div>

                        <div>
                            <label for="address" class="block text-sm font-medium text-gray-700">
                                Alamat
                            </label>
                            <div class="mt-1 relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-map-marker-alt text-gray-400"></i>
                                </div>
                                <input id="address" name="address" type="text" 
                                    class="appearance-none block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Masukkan alamat"
                                    value="{{ old('address') }}">
                            </div>
                        </div>
                    </div>

                    <!-- Disability Information -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="disability_type" class="block text-sm font-medium text-gray-700">
                                Jenis Disabilitas
                            </label>
                            <div class="mt-1">
                                <select id="disability_type" name="disability_type" 
                                    class="block w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Pilih jenis disabilitas</option>
                                    <option value="Tunanetra" {{ old('disability_type') == 'Tunanetra' ? 'selected' : '' }}>Tunanetra</option>
                                    <option value="Tunarungu" {{ old('disability_type') == 'Tunarungu' ? 'selected' : '' }}>Tunarungu</option>
                                    <option value="Tunawicara" {{ old('disability_type') == 'Tunawicara' ? 'selected' : '' }}>Tunawicara</option>
                                    <option value="Tunadaksa" {{ old('disability_type') == 'Tunadaksa' ? 'selected' : '' }}>Tunadaksa</option>
                                    <option value="Tunagrahita" {{ old('disability_type') == 'Tunagrahita' ? 'selected' : '' }}>Tunagrahita</option>
                                    <option value="Tunalaras" {{ old('disability_type') == 'Tunalaras' ? 'selected' : '' }}>Tunalaras</option>
                                    <option value="Tunaganda" {{ old('disability_type') == 'Tunaganda' ? 'selected' : '' }}>Tunaganda</option>
                                    <option value="Lainnya" {{ old('disability_type') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="disability_description" class="block text-sm font-medium text-gray-700">
                                Deskripsi Disabilitas (Opsional)
                            </label>
                            <div class="mt-1">
                                <textarea id="disability_description" name="disability_description" rows="3"
                                    class="block w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Jelaskan lebih detail tentang disabilitas Anda...">{{ old('disability_description') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Skills and Experience -->
                    <div>
                        <label for="skills" class="block text-sm font-medium text-gray-700">
                            Skills/Kemampuan <span class="text-red-500">*</span>
                        </label>
                        <div class="mt-1 space-y-2">
                            <div class="flex flex-wrap gap-2" id="skillsContainer">
                                <!-- Skills will be added here -->
                            </div>
                            <div class="flex gap-2">
                                <input type="text" id="skillInput" 
                                       class="flex-1 border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="Tambah skill baru...">
                                <button type="button" onclick="addSkill()" 
                                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            <p class="text-xs text-gray-500">Contoh: PHP, Laravel, MySQL, Photoshop, Excel</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="experience" class="block text-sm font-medium text-gray-700">
                                Pengalaman Kerja
                            </label>
                            <div class="mt-1">
                                <textarea id="experience" name="experience" rows="3"
                                    class="block w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Contoh: 2 tahun backend developer di PT ABC, 1 tahun frontend developer freelance">{{ old('experience') }}</textarea>
                                <p class="text-xs text-gray-500 mt-1">Sebutkan durasi, posisi, dan perusahaan untuk hasil terbaik</p>
                            </div>
                        </div>

                        <div>
                            <label for="education" class="block text-sm font-medium text-gray-700">
                                Pendidikan <span class="text-red-500">*</span>
                            </label>
                            <div class="mt-1 space-y-3">
                                <div>
                                    <label for="education_level" class="block text-sm font-medium text-gray-600">
                                        Tingkat Pendidikan
                                    </label>
                                    <select id="education_level" name="education_level" 
                                            class="block w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                            required>
                                        <option value="">Pilih tingkat pendidikan</option>
                                        <option value="SMA/SMK" {{ old('education_level') == 'SMA/SMK' ? 'selected' : '' }}>SMA/SMK</option>
                                        <option value="D1" {{ old('education_level') == 'D1' ? 'selected' : '' }}>D1</option>
                                        <option value="D2" {{ old('education_level') == 'D2' ? 'selected' : '' }}>D2</option>
                                        <option value="D3" {{ old('education_level') == 'D3' ? 'selected' : '' }}>D3</option>
                                        <option value="D4" {{ old('education_level') == 'D4' ? 'selected' : '' }}>D4</option>
                                        <option value="S1" {{ old('education_level') == 'S1' ? 'selected' : '' }}>S1</option>
                                        <option value="S2" {{ old('education_level') == 'S2' ? 'selected' : '' }}>S2</option>
                                        <option value="S3" {{ old('education_level') == 'S3' ? 'selected' : '' }}>S3</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="education_field" class="block text-sm font-medium text-gray-600">
                                        Jurusan/Bidang Studi
                                    </label>
                                    <input type="text" id="education_field" name="education_field" 
                                           class="block w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                           placeholder="Contoh: Teknik Informatika, Ekonomi, dll"
                                           value="{{ old('education_field') }}">
                                </div>
                                <div>
                                    <label for="education_institution" class="block text-sm font-medium text-gray-600">
                                        Nama Institusi
                                    </label>
                                    <input type="text" id="education_institution" name="education_institution" 
                                           class="block w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                           placeholder="Contoh: Universitas Indonesia, Politeknik Negeri, dll"
                                           value="{{ old('education_institution') }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">
                                Password
                            </label>
                            <div class="mt-1 relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-lock text-gray-400"></i>
                                </div>
                                <input id="password" name="password" type="password" required 
                                    class="appearance-none block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Minimal 8 karakter">
                            </div>
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                                Konfirmasi Password
                            </label>
                            <div class="mt-1 relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-lock text-gray-400"></i>
                                </div>
                                <input id="password_confirmation" name="password_confirmation" type="password" required 
                                    class="appearance-none block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Ulangi password">
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <button type="submit" 
                            class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                                <i class="fas fa-user-plus text-blue-500 group-hover:text-blue-400"></i>
                            </span>
                            Daftar sebagai Pelamar
                        </button>
                    </div>
                </form>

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

                <!-- Login Link -->
                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600">
                        Sudah punya akun pelamar? 
                        <a href="{{ route('login.pelamar') }}" class="font-medium text-blue-600 hover:text-blue-500">
                            Masuk di sini
                        </a>
                    </p>
                </div>

                <!-- Switch to Mitra -->
                <div class="mt-4 text-center">
                    <p class="text-sm text-gray-600">
                        Atau 
                        <a href="{{ route('register.mitra') }}" class="font-medium text-green-600 hover:text-green-500">
                            daftar sebagai mitra
                        </a>
                    </p>
                </div>
            </div>

            <!-- Benefits for Pelamar -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white p-4 rounded-lg shadow-sm border text-center">
                    <div class="flex justify-center mb-2">
                        <i class="fas fa-search text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-sm font-medium text-gray-900 mb-1">Cari Pekerjaan</h3>
                    <p class="text-xs text-gray-500">Temukan lowongan yang sesuai dengan kemampuan dan kebutuhan Anda</p>
                </div>

                <div class="bg-white p-4 rounded-lg shadow-sm border text-center">
                    <div class="flex justify-center mb-2">
                        <i class="fas fa-lightbulb text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-sm font-medium text-gray-900 mb-1">Rekomendasi Pintar</h3>
                    <p class="text-xs text-gray-500">Dapatkan rekomendasi pekerjaan berdasarkan profil dan preferensi</p>
                </div>

                <div class="bg-white p-4 rounded-lg shadow-sm border text-center">
                    <div class="flex justify-center mb-2">
                        <i class="fas fa-heart text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-sm font-medium text-gray-900 mb-1">Inklusif</h3>
                    <p class="text-xs text-gray-500">Platform khusus untuk penyandang disabilitas yang ramah dan mendukung</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Form validation
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    console.error('Required field empty:', field.name);
                    isValid = false;
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Mohon lengkapi semua field yang wajib diisi');
                return false;
            }
        });
    </script>
</body>
</html> 