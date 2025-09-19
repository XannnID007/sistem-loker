@extends('layouts.mitra')

@section('title', 'Detail Lamaran - Karirku')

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
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">Detail Lamaran</h1>
                        <p class="text-gray-600">Informasi lengkap lamaran dari pelamar</p>
                    </div>
                </div>
                <a href="{{ route('mitra.applications.index') }}" class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition-colors flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali ke Daftar
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Application Header -->
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center space-x-4">
                            @if($application->pelamar->profile_picture)
                                <img src="{{ asset('storage/' . $application->pelamar->profile_picture) }}" 
                                     alt="{{ $application->pelamar->name }}" 
                                     class="w-16 h-16 rounded-full object-cover">
                            @else
                                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white font-bold text-2xl">
                                    {{ substr($application->pelamar->name, 0, 1) }}
                                </div>
                            @endif
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">{{ $application->pelamar->name }}</h2>
                                <p class="text-gray-600">{{ $application->pelamar->email }}</p>
                                <p class="text-sm text-gray-500">Melamar untuk: {{ $application->job->title }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full {{ $application->status_badge_class }}">
                                {{ $application->status_text }}
                            </span>
                            <p class="text-sm text-gray-500 mt-1">Dilamar: {{ $application->created_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>

                    <!-- Application Timeline -->
                    <div class="border-t border-gray-200 pt-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Timeline Lamaran</h3>
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-paper-plane text-blue-600 text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900">Lamaran Dikirim</p>
                                    <p class="text-sm text-gray-500">{{ $application->created_at->format('d M Y H:i') }}</p>
                                </div>
                            </div>
                            @if($application->status != 'pending')
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-4">
                                        <i class="fas fa-eye text-green-600 text-sm"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-medium text-gray-900">Lamaran Direview</p>
                                        <p class="text-sm text-gray-500">{{ $application->updated_at->format('d M Y H:i') }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Cover Letter -->
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <h3 class="text-xl font-semibold text-gray-900 mb-6">Cover Letter</h3>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="text-gray-700 leading-relaxed break-words overflow-hidden">
                            <p class="whitespace-pre-wrap word-wrap-anywhere">{{ $application->cover_letter }}</p>
                        </div>
                    </div>
                </div>

                <!-- Additional Information -->
                @if($application->additional_info)
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <h3 class="text-xl font-semibold text-gray-900 mb-6">Informasi Tambahan</h3>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="text-gray-700 leading-relaxed break-words overflow-hidden">
                            <p class="whitespace-pre-wrap word-wrap-anywhere">{{ $application->additional_info }}</p>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Interview Information -->
                @if($application->interview_status)
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <h3 class="text-xl font-semibold text-gray-900 mb-6">Informasi Interview</h3>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-3">Detail Interview</h4>
                                <div class="space-y-2">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Status:</span>
                                        <span class="font-medium text-gray-900">
                                            @switch($application->interview_status)
                                                @case('scheduled')
                                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Dijadwalkan</span>
                                                    @break
                                                @case('confirmed')
                                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Dikonfirmasi</span>
                                                    @break
                                                @case('completed')
                                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">Selesai</span>
                                                    @break
                                                @case('cancelled')
                                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Dibatalkan</span>
                                                    @break
                                            @endswitch
                                        </span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Jenis:</span>
                                        <span class="font-medium text-gray-900">{{ ucfirst($application->interview_type) }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Tanggal:</span>
                                        <span class="font-medium text-gray-900">{{ $application->interview_date ? \Carbon\Carbon::parse($application->interview_date)->format('d M Y') : '-' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Waktu:</span>
                                        <span class="font-medium text-gray-900">{{ $application->interview_time ? \Carbon\Carbon::parse($application->interview_time)->format('H:i') : '-' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Durasi:</span>
                                        <span class="font-medium text-gray-900">{{ $application->interview_duration ? $application->interview_duration . ' menit' : '-' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Lokasi/Platform:</span>
                                        <span class="font-medium text-gray-900">{{ $application->interview_location ?: '-' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Interviewer:</span>
                                        <span class="font-medium text-gray-900">{{ $application->interviewer_name ?: '-' }}</span>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-3">Instruksi untuk Pelamar</h4>
                                <div class="bg-white rounded-lg p-4 border">
                                    <div class="text-gray-700 text-sm leading-relaxed break-words overflow-hidden">
                                        <p class="whitespace-pre-wrap word-wrap-anywhere">{{ $application->interview_instructions ?: 'Tidak ada instruksi khusus.' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Resume/CV -->
                @if($application->resume_file)
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <h3 class="text-xl font-semibold text-gray-900 mb-6">Resume/CV</h3>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fas fa-file-pdf text-red-500 text-2xl mr-3"></i>
                                <div>
                                    <p class="font-medium text-gray-900">Resume Pelamar</p>
                                    <p class="text-sm text-gray-500">{{ basename($application->resume_file) }}</p>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <a href="{{ route('mitra.applications.view-resume', $application->id) }}" 
                                   target="_blank"
                                   class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                                    <i class="fas fa-eye mr-2"></i>Lihat
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="space-y-8">
                <!-- Applicant Information -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pelamar</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                            <p class="text-gray-900 font-medium">{{ $application->pelamar->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <p class="text-gray-900">{{ $application->pelamar->email }}</p>
                        </div>
                        @if($application->pelamar->phone)
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Telepon</label>
                            <p class="text-gray-900">{{ $application->pelamar->phone }}</p>
                        </div>
                        @endif
                        @if($application->pelamar->address)
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Alamat</label>
                            <p class="text-gray-900">{{ $application->pelamar->address }}</p>
                        </div>
                        @endif
                        @if($application->pelamar->disability_type)
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jenis Disabilitas</label>
                            <p class="text-gray-900">
                                @switch($application->pelamar->disability_type)
                                    @case('visual') Tunanetra @break
                                    @case('hearing') Tunarungu @break
                                    @case('physical') Tunadaksa @break


                                    @case('multiple') Disabilitas Ganda @break
                                    @case('other') Lainnya @break
                                    @default {{ $application->pelamar->disability_type }}
                                @endswitch
                            </p>
                        </div>
                        @endif
                        @if($application->pelamar->skills)
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Skills</label>
                            <p class="text-gray-900">{{ $application->pelamar->skills }}</p>
                        </div>
                        @endif
                        @if($application->pelamar->experience)
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Pengalaman</label>
                            <p class="text-gray-900">{{ $application->pelamar->experience }}</p>
                        </div>
                        @endif
                        @if($application->pelamar->education)
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Pendidikan</label>
                            <p class="text-gray-900">{{ $application->pelamar->education }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Job Information -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Lowongan</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Posisi</label>
                            <p class="text-gray-900 font-medium">{{ $application->job->title }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Lokasi</label>
                            <p class="text-gray-900">{{ $application->job->location }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jenis Pekerjaan</label>
                            <p class="text-gray-900">
                                @switch($application->job->type)
                                    @case('fulltime') Full Time @break
                                    @case('parttime') Part Time @break
                                    @default {{ ucfirst($application->job->type) }}
                                @endswitch
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Gaji</label>
                            <p class="text-gray-900">Rp {{ number_format($application->job->salary_min) }} - {{ number_format($application->job->salary_max) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Deadline</label>
                            <p class="text-gray-900">{{ $application->job->deadline ? $application->job->deadline->format('d M Y') : 'Tidak ada deadline' }}</p>
                        </div>
                    </div>
                </div>

                                 <!-- Action Buttons -->
                 <div class="bg-white rounded-xl shadow-lg p-6">
                     <h3 class="text-lg font-semibold text-gray-900 mb-4">Aksi</h3>
                     <div class="space-y-3">
                         @if($application->interview_status && $application->interview_status !== 'cancelled')
                            <!-- Interview Already Scheduled -->
                            <div class="w-full bg-gray-100 text-gray-700 px-4 py-3 rounded-lg border border-gray-300">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <i class="fas fa-calendar-check mr-2 text-green-600"></i>
                                        <span class="font-medium">Interview Dijadwalkan</span>
                                    </div>
                                    <span class="text-sm">
                                        @switch($application->interview_status)
                                            @case('scheduled')
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Dijadwalkan</span>
                                                @break
                                            @case('confirmed')
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Dikonfirmasi</span>
                                                @break
                                            @case('completed')
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">Selesai</span>
                                                @break
                                        @endswitch
                                    </span>
                                </div>
                                @if($application->interview_date)
                                    <p class="text-sm text-gray-500 mt-1">
                                        {{ \Carbon\Carbon::parse($application->interview_date)->format('d M Y') }} 
                                        {{ $application->interview_time ? 'pukul ' . \Carbon\Carbon::parse($application->interview_time)->format('H:i') : '' }}
                                    </p>
                                @endif
                            </div>
                            
                            @if($application->interview_status === 'scheduled' || $application->interview_status === 'confirmed')
                                <!-- Complete Interview Button -->
                                <button onclick="completeInterview({{ $application->id }})" 
                                        class="w-full bg-purple-600 text-white px-4 py-3 rounded-lg hover:bg-purple-700 transition-colors">
                                    <i class="fas fa-check-circle mr-2"></i>Selesaikan Interview
                                </button>
                            @endif
                        @else
                            <!-- Schedule Interview Button -->
                            <button onclick="scheduleInterview({{ $application->id }})" 
                                    class="w-full bg-green-600 text-white px-4 py-3 rounded-lg hover:bg-green-700 transition-colors">
                                <i class="fas fa-calendar mr-2"></i>Jadwalkan Interview
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<!-- Complete Interview Modal -->
<div id="completeInterviewModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-lg shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-900">Selesaikan Interview</h3>
                <button onclick="closeCompleteInterviewModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="completeInterviewForm" method="POST">
                @csrf
                
                <!-- Interview Result -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-3">Hasil Interview</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <label class="flex items-center p-3 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                            <input type="radio" name="interview_result" value="accepted" class="mr-3" required>
                            <div>
                                <div class="font-medium text-gray-900">Diterima</div>
                                <div class="text-sm text-gray-500">Pelamar diterima</div>
                            </div>
                        </label>
                        <label class="flex items-center p-3 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                            <input type="radio" name="interview_result" value="rejected" class="mr-3" required>
                            <div>
                                <div class="font-medium text-gray-900">Ditolak</div>
                                <div class="text-sm text-gray-500">Pelamar ditolak</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Interview Feedback -->
                <div class="mb-4">
                    <label for="interview_feedback" class="block text-sm font-medium text-gray-700 mb-2">Feedback Interview (Opsional)</label>
                    <textarea name="interview_feedback" id="interview_feedback" rows="4" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                              placeholder="Berikan feedback tentang performa pelamar selama interview..."></textarea>
                </div>

                <!-- Final Notes -->
                <div class="mb-6">
                    <label for="final_notes" class="block text-sm font-medium text-gray-700 mb-2">Catatan Akhir (Opsional)</label>
                    <textarea name="final_notes" id="final_notes" rows="3" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                              placeholder="Catatan internal untuk tim HR..."></textarea>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                    <button type="button" onclick="closeCompleteInterviewModal()" 
                            class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-colors">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                        <i class="fas fa-check-circle mr-2"></i>Selesaikan Interview
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Interview Schedule Modal -->
<div id="interviewModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-10 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-900">Jadwalkan Interview</h3>
                <button onclick="closeInterviewModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="interviewForm" method="POST">
                @csrf
                @method('POST')
                
                <!-- Display Validation Errors -->
                @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                
                <!-- Interview Type Selection -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-3">Jenis Interview</label>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <label class="flex items-center p-3 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                            <input type="radio" name="interview_type" value="online" class="mr-3" {{ old('interview_type', 'online') == 'online' ? 'checked' : '' }}>
                            <div>
                                <div class="font-medium text-gray-900">Online</div>
                                <div class="text-sm text-gray-500">Video call/Meeting</div>
                            </div>
                        </label>
                        <label class="flex items-center p-3 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                            <input type="radio" name="interview_type" value="offline" class="mr-3" {{ old('interview_type') == 'offline' ? 'checked' : '' }}>
                            <div>
                                <div class="font-medium text-gray-900">Offline</div>
                                <div class="text-sm text-gray-500">Bertemu langsung</div>
                            </div>
                        </label>
                        <label class="flex items-center p-3 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                            <input type="radio" name="interview_type" value="phone" class="mr-3" {{ old('interview_type') == 'phone' ? 'checked' : '' }}>
                            <div>
                                <div class="font-medium text-gray-900">Telepon</div>
                                <div class="text-sm text-gray-500">Panggilan telepon</div>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Date and Time -->
                    <div class="mb-4">
                        <label for="interview_date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Interview</label>
                        <input type="date" name="interview_date" id="interview_date" required 
                               min="{{ date('Y-m-d') }}"
                               value="{{ old('interview_date') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="mb-4">
                        <label for="interview_time" class="block text-sm font-medium text-gray-700 mb-2">Waktu Interview</label>
                        <input type="time" name="interview_time" id="interview_time" required 
                               value="{{ old('interview_time') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <!-- Duration -->
                <div class="mb-4">
                    <label for="interview_duration" class="block text-sm font-medium text-gray-700 mb-2">Durasi Interview</label>
                    <select name="interview_duration" id="interview_duration" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="30" {{ old('interview_duration', '60') == '30' ? 'selected' : '' }}>30 menit</option>
                        <option value="45" {{ old('interview_duration', '60') == '45' ? 'selected' : '' }}>45 menit</option>
                        <option value="60" {{ old('interview_duration', '60') == '60' ? 'selected' : '' }}>1 jam</option>
                        <option value="90" {{ old('interview_duration', '60') == '90' ? 'selected' : '' }}>1.5 jam</option>
                        <option value="120" {{ old('interview_duration', '60') == '120' ? 'selected' : '' }}>2 jam</option>
                    </select>
                </div>

                <!-- Location/Platform -->
                <div class="mb-4">
                    <label for="interview_location" class="block text-sm font-medium text-gray-700 mb-2">Lokasi/Platform Interview</label>
                    <input type="text" name="interview_location" id="interview_location" required 
                           value="{{ old('interview_location') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                           placeholder="Contoh: Zoom, Google Meet, Alamat kantor, dll">
                </div>

                <!-- Interviewer -->
                <div class="mb-4">
                    <label for="interviewer_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Interviewer</label>
                    <input type="text" name="interviewer_name" id="interviewer_name" required 
                           value="{{ old('interviewer_name') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                           placeholder="Nama orang yang akan menginterview">
                </div>

                <!-- Instructions for Candidate -->
                <div class="mb-4">
                    <label for="interview_instructions" class="block text-sm font-medium text-gray-700 mb-2">Instruksi untuk Pelamar</label>
                    <textarea name="interview_instructions" id="interview_instructions" rows="4" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                              placeholder="Contoh: Siapkan CV, portfolio, atau dokumen pendukung lainnya. Untuk interview online, pastikan koneksi internet stabil...">{{ old('interview_instructions') }}</textarea>
                </div>

                <!-- Additional Notes -->
                <div class="mb-6">
                    <label for="interview_notes" class="block text-sm font-medium text-gray-700 mb-2">Catatan Tambahan (Opsional)</label>
                    <textarea name="interview_notes" id="interview_notes" rows="3" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                              placeholder="Catatan internal untuk tim HR...">{{ old('interview_notes') }}</textarea>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                    <button type="button" onclick="closeInterviewModal()" 
                            class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-colors">
                        Batal
                    </button>
                    <button type="submit" onclick="console.log('Submit button clicked')"
                            class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                        <i class="fas fa-calendar-check mr-2"></i>Jadwalkan Interview
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function scheduleInterview(applicationId) {
    console.log('Schedule Interview called with ID:', applicationId);
    const modal = document.getElementById('interviewModal');
    const form = document.getElementById('interviewForm');
    const action = `{{ route('mitra.applications.schedule-interview', ':id') }}`.replace(':id', applicationId);
    console.log('Form action will be:', action);
    form.action = action;
    
    // Clear previous form data
    form.reset();
    
    // Set default values
    document.querySelector('input[name="interview_type"][value="online"]').checked = true;
    document.getElementById('interview_duration').value = '60';
    
    modal.classList.remove('hidden');
    
    // Remove previous event listeners to prevent duplicates
    const newForm = form.cloneNode(true);
    form.parentNode.replaceChild(newForm, form);
    
    // Add form submit listener for debugging and validation
    newForm.addEventListener('submit', function(e) {
        console.log('Form submitted with data:', new FormData(newForm));
        
        // Basic client-side validation
        const requiredFields = ['interview_type', 'interview_date', 'interview_time', 'interview_duration', 'interview_location', 'interviewer_name'];
        let isValid = true;
        
        requiredFields.forEach(fieldName => {
            const field = newForm.querySelector(`[name="${fieldName}"]`);
            if (!field || !field.value.trim()) {
                isValid = false;
                console.error(`Field ${fieldName} is required but empty`);
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Mohon lengkapi semua field yang wajib diisi.');
            return false;
        }
        
        // Show loading state
        const submitBtn = newForm.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';
        submitBtn.disabled = true;
        
        // Re-enable button after 10 seconds as fallback
        setTimeout(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }, 10000);
    });
}

function completeInterview(applicationId) {
    const modal = document.getElementById('completeInterviewModal');
    const form = document.getElementById('completeInterviewForm');
    form.action = `{{ route('mitra.applications.complete-interview', ':id') }}`.replace(':id', applicationId);
    modal.classList.remove('hidden');
}

function closeInterviewModal() {
    const modal = document.getElementById('interviewModal');
    modal.classList.add('hidden');
}

function closeCompleteInterviewModal() {
    const modal = document.getElementById('completeInterviewModal');
    modal.classList.add('hidden');
}

// Close modals when clicking outside
document.getElementById('interviewModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeInterviewModal();
    }
});

document.getElementById('completeInterviewModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeCompleteInterviewModal();
    }
});

// Auto-hide flash messages after 5 seconds
setTimeout(function() {
    const flashMessages = document.querySelectorAll('.fixed.top-4.right-4');
    flashMessages.forEach(function(message) {
        message.style.opacity = '0';
        message.style.transform = 'translateY(-100%)';
        setTimeout(function() {
            message.remove();
        }, 300);
    });
}, 5000);

// Auto-open interview modal if there are validation errors
@if ($errors->any())
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('interviewModal');
    if (modal) {
        modal.classList.remove('hidden');
    }
});
@endif
</script>

<!-- Flash Messages -->
@if(session('success'))
<div class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-all duration-300">
    <div class="flex items-center">
        <i class="fas fa-check-circle mr-2"></i>
        {{ session('success') }}
    </div>
</div>
@endif

@if(session('error'))
<div class="fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-all duration-300">
    <div class="flex items-center">
        <i class="fas fa-exclamation-circle mr-2"></i>
        {{ session('error') }}
    </div>
</div>
@endif

@endsection 