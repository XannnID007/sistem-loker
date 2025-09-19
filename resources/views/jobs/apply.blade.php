<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lamar Pekerjaan - {{ $job->title }} - Karirku</title>
    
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
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        .form-input {
            transition: all 0.2s ease;
        }
        
        .form-input:focus {
            transform: scale(1.01);
        }
        
        .file-upload-area {
            border: 2px dashed #e5e7eb;
            transition: all 0.2s ease;
        }
        
        .file-upload-area:hover {
            border-color: #3b82f6;
            background-color: #f8fafc;
        }
        
        .file-upload-area.dragover {
            border-color: #3b82f6;
            background-color: #eff6ff;
        }
        
        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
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

    <!-- Main Content -->
    <div class="max-w-4xl mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <div class="mb-6">
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('home') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                            <i class="fas fa-home mr-2"></i>
                            Beranda
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <a href="{{ route('jobs.show', $job->id) }}" class="text-sm font-medium text-gray-700 hover:text-blue-600">
                                Detail Lowongan
                            </a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <span class="text-sm font-medium text-blue-600">Form Lamaran</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>

        <!-- Header -->
        <div class="text-center mb-8 animate-fade-in">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Lamar Pekerjaan</h1>
            <p class="text-gray-600">Lengkapi form di bawah untuk melamar posisi ini</p>
        </div>

        <!-- Job Summary -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8 animate-fade-in">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="fas fa-briefcase text-blue-600 text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900">{{ $job->title }}</h2>
                        <p class="text-gray-600">{{ $job->mitra->company_name }} • {{ $job->location }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-lg font-semibold text-green-600">Rp {{ number_format($job->salary_min) }} - {{ number_format($job->salary_max) }}</div>
                    <div class="text-sm text-gray-500">per bulan</div>
                </div>
            </div>
        </div>
        
        <!-- Application Form -->
        <form action="{{ route('jobs.submit-application', $job->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <!-- Cover Letter -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 animate-fade-in">
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-1">Penjelasan Kecocokan</h3>
                    <p class="text-sm text-gray-600">Jelaskan mengapa Anda memilih lowongan ini dan mengapa Anda cocok untuk posisi ini</p>
                </div>
                
                <div>
                    <label for="cover_letter" class="block text-sm font-medium text-gray-700 mb-2">
                        Penjelasan Kecocokan <span class="text-red-500">*</span>
                    </label>
                    <textarea 
                        id="cover_letter" 
                        name="cover_letter" 
                        rows="6" 
                        class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                        placeholder="Jelaskan mengapa Anda tertarik dengan lowongan ini, pengalaman yang relevan, dan mengapa Anda cocok untuk posisi ini..."
                        required
                    >{{ old('cover_letter') }}</textarea>
                    <div class="flex justify-between items-center mt-2">
                        <p class="text-xs text-gray-500">Minimal 100 karakter. Jelaskan motivasi, pengalaman, dan kecocokan Anda.</p>
                        <span id="char-count" class="text-xs text-gray-500">0/100</span>
                    </div>
                    @error('cover_letter')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <!-- Resume Upload -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 animate-fade-in">
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-1">Upload CV/Resume</h3>
                    <p class="text-sm text-gray-600">Upload CV atau resume Anda dalam format PDF, DOC, atau DOCX</p>
                </div>
                
                <div class="file-upload-area rounded-lg p-6 text-center" id="fileUploadArea">
                    <input type="file" id="resume_file" name="resume_file" class="hidden" accept=".pdf,.doc,.docx">
                    <div class="space-y-3">
                        <i class="fas fa-cloud-upload-alt text-3xl text-gray-400"></i>
                        <div>
                            <p class="text-sm font-medium text-gray-900">Upload CV/Resume</p>
                            <p class="text-xs text-gray-500">Drag and drop atau klik untuk memilih</p>
                        </div>
                        <button type="button" onclick="document.getElementById('resume_file').click()" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm">
                            <i class="fas fa-folder-open mr-2"></i>
                            Pilih File
                        </button>
                        <p class="text-xs text-gray-500">Maksimal 2MB • PDF, DOC, DOCX</p>
                    </div>
                </div>
                @error('resume_file')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Additional Information -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 animate-fade-in">
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-1">Informasi Tambahan</h3>
                    <p class="text-sm text-gray-600">Berikan informasi tambahan yang relevan</p>
                </div>
                
                <div>
                    <label for="additional_info" class="block text-sm font-medium text-gray-700 mb-2">
                        Informasi Tambahan
                    </label>
                    <textarea 
                        id="additional_info" 
                        name="additional_info" 
                        rows="4" 
                        class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                        placeholder="Informasi tambahan yang ingin Anda sampaikan..."
                    >{{ old('additional_info') }}</textarea>
                </div>
            </div>

            <!-- Accessibility Information -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 animate-fade-in">
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-1">Informasi Aksesibilitas</h3>
                    <p class="text-sm text-gray-600">Informasi disabilitas dari profil Anda</p>
                </div>
                
                <div class="space-y-4">
                    @if(auth()->check() && auth()->user()->isPelamar())
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex items-start">
                                <i class="fas fa-info-circle text-blue-600 mt-1 mr-3"></i>
                                <div class="flex-1">
                                    <h4 class="font-medium text-gray-900 mb-2">Profil Disabilitas Anda</h4>
                                    @if(auth()->user()->disability_type)
                                        <div class="space-y-2">
                                            <div>
                                                <span class="text-sm font-medium text-gray-700">Jenis Disabilitas:</span>
                                                <span class="text-sm text-gray-900 ml-2">
                                                    @switch(auth()->user()->disability_type)
                                                        @case('visual') Tunanetra @break
                                                        @case('hearing') Tunarungu @break
                                                        @case('physical') Tunadaksa @break


                                                        @case('multiple') Disabilitas Ganda @break
                                                        @case('other') Lainnya @break
                                                        @default {{ auth()->user()->disability_type }}
                                                    @endswitch
                                                </span>
                                            </div>
                                            @if(auth()->user()->disability_description)
                                                <div>
                                                    <span class="text-sm font-medium text-gray-700">Deskripsi:</span>
                                                    <p class="text-sm text-gray-900 mt-1">{{ auth()->user()->disability_description }}</p>
                                                </div>
                                            @endif
                                        </div>
                                    @else
                                        <p class="text-sm text-gray-600">Belum ada informasi disabilitas di profil Anda.</p>
                                    @endif
                                    <div class="mt-3">
                                        <a href="{{ route('pelamar.profile') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                                            <i class="fas fa-edit mr-1"></i>Update Profil
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <div>
                        <label for="accessibility_needs" class="block text-sm font-medium text-gray-700 mb-2">
                            Kebutuhan Aksesibilitas Tambahan (Opsional)
                        </label>
                        <textarea 
                            id="accessibility_needs" 
                            name="accessibility_needs" 
                            rows="3" 
                            class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                            placeholder="Jelaskan kebutuhan aksesibilitas tambahan untuk posisi ini..."
                        >{{ old('accessibility_needs') }}</textarea>
                        <p class="text-xs text-gray-500 mt-1">Jika ada kebutuhan khusus untuk posisi ini, silakan jelaskan di sini.</p>
                    </div>
                </div>
            </div>
                
            <!-- Submit Section -->
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl shadow-lg p-6 animate-fade-in">
                <div class="text-center space-y-4">
                    <div>
                        <i class="fas fa-paper-plane text-2xl text-white mb-2"></i>
                        <h3 class="text-xl font-bold text-white mb-1">Siap Mengirim Lamaran?</h3>
                        <p class="text-blue-100 text-sm">Pastikan semua informasi sudah benar dan lengkap</p>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                        <button type="submit" class="inline-flex items-center justify-center px-6 py-3 text-base font-semibold text-blue-600 bg-white rounded-lg hover:bg-gray-50 transition-all duration-200">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Kirim Lamaran
                        </button>
                        <a href="{{ route('jobs.show', $job->id) }}" class="inline-flex items-center justify-center px-6 py-3 text-base font-semibold text-white border border-white rounded-lg hover:bg-white hover:text-blue-600 transition-all duration-200">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Kembali
                        </a>
                    </div>
                    
                    <p class="text-blue-100 text-xs">
                        <i class="fas fa-shield-alt mr-1"></i>
                        Data Anda akan dijaga kerahasiaannya
                    </p>
                </div>
            </div>
        </form>
    </div>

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

        // File upload functionality
        const fileInput = document.getElementById('resume_file');
        const fileUploadArea = document.getElementById('fileUploadArea');
        
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                updateFileUploadArea(file.name);
            }
        });
        
        fileUploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('dragover');
        });
        
        fileUploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
        });
        
        fileUploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                fileInput.files = files;
                updateFileUploadArea(files[0].name);
            }
        });
        
        function updateFileUploadArea(fileName) {
            fileUploadArea.innerHTML = `
                <div class="space-y-3">
                    <i class="fas fa-check-circle text-3xl text-green-500"></i>
                    <div>
                        <p class="text-sm font-medium text-gray-900">File Terpilih</p>
                        <p class="text-xs text-gray-600">${fileName}</p>
                    </div>
                    <button type="button" onclick="document.getElementById('resume_file').click()" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors text-sm">
                        <i class="fas fa-edit mr-2"></i>
                        Ganti File
                    </button>
                </div>
            `;
        }
        
        // Character counter for cover letter
        const coverLetterTextarea = document.getElementById('cover_letter');
        const charCountElement = document.getElementById('char-count');
        
        coverLetterTextarea.addEventListener('input', function() {
            const charCount = this.value.length;
            const minChars = 100;
            
            charCountElement.textContent = `${charCount}/${minChars}`;
            
            if (charCount < minChars) {
                this.style.borderColor = '#ef4444';
                charCountElement.style.color = '#ef4444';
            } else {
                this.style.borderColor = '#10b981';
                charCountElement.style.color = '#10b981';
            }
        });
    </script>
</body>
</html> 