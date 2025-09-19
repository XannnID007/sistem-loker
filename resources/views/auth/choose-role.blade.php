<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Role - Karirku</title>
    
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
        <div class="max-w-4xl w-full space-y-8">
            <!-- Header -->
            <div class="text-center">
                <div class="flex justify-center mb-6">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center">
                        <span class="text-white font-bold text-2xl">K</span>
                    </div>
                </div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Selamat Datang di Karirku</h2>
                <p class="mt-2 text-lg text-gray-600">
                    Platform inklusif untuk penyandang disabilitas
                </p>
            </div>

            <!-- Role Selection -->
            <div class="grid grid-cols-1 gap-8">
                <!-- Pelamar Card -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:scale-105 max-w-md mx-auto">
                    <div class="bg-gradient-to-br from-blue-500 to-indigo-600 p-8 text-white text-center">
                        <div class="flex justify-center mb-4">
                            <i class="fas fa-user-graduate text-6xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-2">Pelamar</h3>
                        <p class="text-blue-100">Saya mencari pekerjaan</p>
                    </div>
                    
                    <div class="p-8">
                        <div class="space-y-4 mb-8">
                            <div class="flex items-center">
                                <i class="fas fa-search text-blue-600 mr-3"></i>
                                <span class="text-gray-700">Cari lowongan yang sesuai</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-lightbulb text-blue-600 mr-3"></i>
                                <span class="text-gray-700">Dapatkan rekomendasi pintar</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-heart text-blue-600 mr-3"></i>
                                <span class="text-gray-700">Platform ramah disabilitas</span>
                            </div>
                        </div>
                        
                        <div class="space-y-3">
                            <a href="{{ route('login.pelamar') }}" 
                               class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 transition-colors font-medium block text-center">
                                <i class="fas fa-sign-in-alt mr-2"></i>
                                Login sebagai Pelamar
                            </a>
                            <a href="{{ route('register.pelamar') }}" 
                               class="w-full bg-blue-100 text-blue-700 py-3 px-4 rounded-lg hover:bg-blue-200 transition-colors font-medium block text-center">
                                <i class="fas fa-user-plus mr-2"></i>
                                Daftar sebagai Pelamar
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Features -->
            <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-lg text-center">
                    <div class="flex justify-center mb-4">
                        <i class="fas fa-universal-access text-4xl text-purple-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Inklusif</h3>
                    <p class="text-gray-600 text-sm">Platform khusus untuk penyandang disabilitas dengan fitur aksesibilitas lengkap</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-lg text-center">
                    <div class="flex justify-center mb-4">
                        <i class="fas fa-robot text-4xl text-blue-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">AI Powered</h3>
                    <p class="text-gray-600 text-sm">Rekomendasi pekerjaan pintar berdasarkan skill dan preferensi</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-lg text-center">
                    <div class="flex justify-center mb-4">
                        <i class="fas fa-shield-alt text-4xl text-green-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Aman & Terpercaya</h3>
                    <p class="text-gray-600 text-sm">Data pribadi terlindungi dan verifikasi mitra yang ketat</p>
                </div>
            </div>

            <!-- Back to Home -->
            <div class="text-center">
                <a href="{{ route('home') }}" class="text-gray-500 hover:text-gray-700 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</body>
</html> 