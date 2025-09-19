@extends('layouts.mitra')

@section('title', 'Profil Perusahaan - Karirku')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100">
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
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">Profil Perusahaan</h1>
                        <p class="text-gray-600">Kelola informasi dan pengaturan perusahaan</p>
                    </div>
                </div>
                <a href="{{ route('mitra.dashboard') }}" class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition-colors flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali ke Dashboard
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('mitra.profile.update') }}" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- Basic Information -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">Informasi Dasar</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Perusahaan</label>
                        <input type="email" name="email" id="email" value="{{ old('email', auth()->user()->email) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="email@company.com">
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="company_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Perusahaan</label>
                        <input type="text" name="company_name" id="company_name" value="{{ old('company_name', auth()->user()->company_name) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Nama perusahaan">
                        @error('company_name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Company Information -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">Informasi Perusahaan</h2>
                
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="npwp" class="block text-sm font-medium text-gray-700 mb-2">NPWP</label>
                            <input type="text" name="npwp" id="npwp" value="{{ old('npwp', auth()->user()->npwp) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   placeholder="12.345.678.9-123.456">
                            @error('npwp')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="business_field" class="block text-sm font-medium text-gray-700 mb-2">Bidang Usaha</label>
                            <select name="business_field" id="business_field" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Pilih Bidang Usaha</option>
                                <option value="Teknologi Informasi" {{ old('business_field', auth()->user()->business_field) == 'Teknologi Informasi' ? 'selected' : '' }}>Teknologi Informasi</option>
                                <option value="Keuangan & Perbankan" {{ old('business_field', auth()->user()->business_field) == 'Keuangan & Perbankan' ? 'selected' : '' }}>Keuangan & Perbankan</option>
                                <option value="Manufaktur" {{ old('business_field', auth()->user()->business_field) == 'Manufaktur' ? 'selected' : '' }}>Manufaktur</option>
                                <option value="Ritel & E-commerce" {{ old('business_field', auth()->user()->business_field) == 'Ritel & E-commerce' ? 'selected' : '' }}>Ritel & E-commerce</option>
                                <option value="Kesehatan" {{ old('business_field', auth()->user()->business_field) == 'Kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                                <option value="Pendidikan" {{ old('business_field', auth()->user()->business_field) == 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                                <option value="Media & Hiburan" {{ old('business_field', auth()->user()->business_field) == 'Media & Hiburan' ? 'selected' : '' }}>Media & Hiburan</option>
                                <option value="Transportasi & Logistik" {{ old('business_field', auth()->user()->business_field) == 'Transportasi & Logistik' ? 'selected' : '' }}>Transportasi & Logistik</option>
                                <option value="Properti & Real Estate" {{ old('business_field', auth()->user()->business_field) == 'Properti & Real Estate' ? 'selected' : '' }}>Properti & Real Estate</option>
                                <option value="Energi & Pertambangan" {{ old('business_field', auth()->user()->business_field) == 'Energi & Pertambangan' ? 'selected' : '' }}>Energi & Pertambangan</option>
                                <option value="Lainnya" {{ old('business_field', auth()->user()->business_field) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('business_field')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div>
                        <label for="company_address" class="block text-sm font-medium text-gray-700 mb-2">Alamat Perusahaan</label>
                        <textarea name="company_address" id="company_address" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                  placeholder="Alamat lengkap perusahaan...">{{ old('company_address', auth()->user()->company_address) }}</textarea>
                        @error('company_address')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="contact_phone" class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon Perusahaan</label>
                        <input type="tel" name="contact_phone" id="contact_phone" value="{{ old('contact_phone', auth()->user()->contact_phone) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="+62 812-3456-7890">
                        @error('contact_phone')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="company_description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Perusahaan (Opsional)</label>
                        <textarea name="company_description" id="company_description" rows="4"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                  placeholder="Deskripsikan perusahaan Anda...">{{ old('company_description', auth()->user()->company_description) }}</textarea>
                        @error('company_description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="company_website" class="block text-sm font-medium text-gray-700 mb-2">Website Perusahaan (Opsional)</label>
                        <input type="url" name="company_website" id="company_website" value="{{ old('company_website', auth()->user()->company_website) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="https://www.company.com">
                        @error('company_website')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Company Logo -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">Logo Perusahaan</h2>
                
                <div class="flex items-center space-x-6">
                    <div class="flex-shrink-0">
                        @if(auth()->user()->company_logo)
                            <img src="{{ asset('storage/' . auth()->user()->company_logo) }}" 
                                 alt="Company Logo" class="w-32 h-32 object-contain border border-gray-200 rounded-lg">
                        @else
                            <div class="w-32 h-32 bg-gray-200 rounded-lg flex items-center justify-center border border-gray-200">
                                <i class="fas fa-building text-gray-400 text-3xl"></i>
                            </div>
                        @endif
                    </div>
                    
                    <div class="flex-1">
                        <label for="company_logo" class="block text-sm font-medium text-gray-700 mb-2">Upload Logo Perusahaan</label>
                        <input type="file" name="company_logo" id="company_logo" accept="image/*"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="text-xs text-gray-500 mt-1">Format yang diterima: JPG, PNG, GIF (Maksimal 2MB). Ukuran yang disarankan: 300x300px</p>
                        @error('company_logo')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex justify-end space-x-4">
                <a href="{{ route('mitra.dashboard') }}" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <i class="fas fa-save mr-2"></i>Update Profile
                </button>
            </div>
        </form>
    </div>
</div>
@endsection 