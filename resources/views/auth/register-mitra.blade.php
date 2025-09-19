<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mitra - Karirku</title>
    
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
<body class="bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50 min-h-screen">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div class="text-center">
                <div class="flex justify-center mb-6">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center">
                        <span class="text-white font-bold text-2xl">K</span>
                    </div>
                </div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Bergabung sebagai Mitra</h2>
                <p class="text-sm text-gray-600">
                    Daftar akun mitra untuk mulai posting lowongan pekerjaan
                </p>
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

                <form class="space-y-6" method="POST" action="{{ route('register.mitra') }}">
                    @csrf
                    
                    <!-- Hidden role field for mitra -->
                    <input type="hidden" name="role" value="mitra">
                    
                    <!-- Basic Information -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="company_name" class="block text-sm font-medium text-gray-700">
                                Nama Perusahaan
                            </label>
                            <div class="mt-1 relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-building text-gray-400"></i>
                                </div>
                                <input id="company_name" name="company_name" type="text" required 
                                    class="appearance-none block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-green-500 focus:border-green-500"
                                    placeholder="Masukkan nama perusahaan"
                                    value="{{ old('company_name') }}">
                            </div>
                        </div>

                        <div>
                            <label for="contact_email" class="block text-sm font-medium text-gray-700">
                                Email
                            </label>
                            <div class="mt-1 relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-envelope text-gray-400"></i>
                                </div>
                                <input id="contact_email" name="contact_email" type="email" required 
                                    class="appearance-none block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-green-500 focus:border-green-500"
                                    placeholder="Masukkan email"
                                    value="{{ old('contact_email') }}">
                            </div>
                        </div>
                    </div>

                    <!-- Company Information -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="contact_person" class="block text-sm font-medium text-gray-700">
                                Contact Person
                            </label>
                            <div class="mt-1 relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-user-tie text-gray-400"></i>
                                </div>
                                <input id="contact_person" name="contact_person" type="text" required 
                                    class="appearance-none block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-green-500 focus:border-green-500"
                                    placeholder="Masukkan contact person"
                                    value="{{ old('contact_person') }}">
                            </div>
                        </div>

                        <div>
                            <label for="contact_phone" class="block text-sm font-medium text-gray-700">
                                Nomor Telepon
                            </label>
                            <div class="mt-1 relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-phone text-gray-400"></i>
                                </div>
                                <input id="contact_phone" name="contact_phone" type="tel" required 
                                    class="appearance-none block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-green-500 focus:border-green-500"
                                    placeholder="Masukkan nomor telepon"
                                    value="{{ old('contact_phone') }}">
                            </div>
                        </div>
                    </div>

                    <!-- Company Details -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="npwp" class="block text-sm font-medium text-gray-700">
                                NPWP
                            </label>
                            <div class="mt-1 relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-id-card text-gray-400"></i>
                                </div>
                                <input id="npwp" name="npwp" type="text" required 
                                    class="appearance-none block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-green-500 focus:border-green-500"
                                    placeholder="XX.XXX.XXX.X-XXX.XXX"
                                    value="{{ old('npwp') }}">
                            </div>
                        </div>

                        <div>
                            <label for="business_field" class="block text-sm font-medium text-gray-700">
                                Bidang Usaha
                            </label>
                            <div class="mt-1 relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-industry text-gray-400"></i>
                                </div>
                                <select id="business_field" name="business_field" required 
                                    class="appearance-none block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-green-500 focus:border-green-500">
                                    <option value="">Pilih bidang usaha</option>
                                    <option value="Teknologi Informasi" {{ old('business_field') == 'Teknologi Informasi' ? 'selected' : '' }}>Teknologi Informasi</option>
                                    <option value="Manufaktur" {{ old('business_field') == 'Manufaktur' ? 'selected' : '' }}>Manufaktur</option>
                                    <option value="Perdagangan" {{ old('business_field') == 'Perdagangan' ? 'selected' : '' }}>Perdagangan</option>
                                    <option value="Jasa Keuangan" {{ old('business_field') == 'Jasa Keuangan' ? 'selected' : '' }}>Jasa Keuangan</option>
                                    <option value="Kesehatan" {{ old('business_field') == 'Kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                                    <option value="Pendidikan" {{ old('business_field') == 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                                    <option value="Konstruksi" {{ old('business_field') == 'Konstruksi' ? 'selected' : '' }}>Konstruksi</option>
                                    <option value="Transportasi" {{ old('business_field') == 'Transportasi' ? 'selected' : '' }}>Transportasi</option>
                                    <option value="Makanan & Minuman" {{ old('business_field') == 'Makanan & Minuman' ? 'selected' : '' }}>Makanan & Minuman</option>
                                    <option value="Media & Hiburan" {{ old('business_field') == 'Media & Hiburan' ? 'selected' : '' }}>Media & Hiburan</option>
                                    <option value="Lainnya" {{ old('business_field') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="company_address" class="block text-sm font-medium text-gray-700">
                            Alamat Perusahaan
                        </label>
                        <div class="mt-1">
                            <textarea id="company_address" name="company_address" rows="3" required 
                                class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-green-500 focus:border-green-500"
                                placeholder="Masukkan alamat lengkap perusahaan">{{ old('company_address') }}</textarea>
                        </div>
                    </div>

                    <div>
                        <label for="company_website" class="block text-sm font-medium text-gray-700">
                            Website Perusahaan (Opsional)
                        </label>
                        <div class="mt-1 relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-globe text-gray-400"></i>
                            </div>
                            <input id="company_website" name="company_website" type="url" 
                                class="appearance-none block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-green-500 focus:border-green-500"
                                placeholder="https://www.example.com"
                                value="{{ old('company_website') }}">
                        </div>
                    </div>

                    <div>
                        <label for="company_description" class="block text-sm font-medium text-gray-700">
                            Deskripsi Perusahaan (Opsional)
                        </label>
                        <div class="mt-1">
                            <textarea id="company_description" name="company_description" rows="3" 
                                class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-green-500 focus:border-green-500"
                                placeholder="Jelaskan tentang perusahaan Anda...">{{ old('company_description') }}</textarea>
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
                                    class="appearance-none block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-green-500 focus:border-green-500"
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
                                    class="appearance-none block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-green-500 focus:border-green-500"
                                    placeholder="Ulangi password">
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <button type="submit" 
                            class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-all duration-200">
                            <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                                <i class="fas fa-building text-green-500 group-hover:text-green-400"></i>
                            </span>
                            Daftar sebagai Mitra
                        </button>
                    </div>
                </form>

                <!-- Login Link -->
                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600">
                        Sudah punya akun? 
                        <a href="{{ route('login') }}" class="font-medium text-green-600 hover:text-green-500">
                            Masuk di sini
                        </a>
                    </p>
                </div>

                <!-- Pelamar Registration Link -->
                <div class="mt-4 text-center">
                    <p class="text-sm text-gray-600">
                        Ingin mendaftar sebagai pelamar? 
                        <a href="{{ route('register.pelamar') }}" class="font-medium text-blue-600 hover:text-blue-500">
                            Daftar sebagai Pelamar
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 