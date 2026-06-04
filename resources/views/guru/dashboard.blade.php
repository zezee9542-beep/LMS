@extends('layouts.guru')

@section('title', 'Dashboard Utama')
@section('header_title', 'Dashboard Utama')
@section('header_subtitle', 'Selamat Pagi, Pak Andi')

@section('content')
<div x-data="{ showUploadModal: false }" class="px-8 mt-6 mb-12 w-full relative z-10">
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- Card 1 -->
        <div class="relative pt-2 w-full">
            <div class="absolute top-0 left-[2px] right-[2px] h-[30px] bg-[#1C3A6E] rounded-t-[18px] z-0"></div>
            <div class="relative bg-white rounded-[16px] shadow-[0_4px_20px_rgba(0,0,0,0.05)] px-6 py-5 z-10 overflow-hidden h-[120px] flex flex-col justify-center border border-gray-100">
                <h3 class="text-[12px] font-normal tracking-wide text-gray-800 mb-1 z-10 uppercase">TOTAL KELAS</h3>
                <span class="text-[34px] font-light text-black leading-none z-10 tracking-tight">8</span>
                <img src="{{ asset('img/Total.svg') }}" alt="Total Kelas" class="absolute -bottom-3 -right-3 w-[100px] h-[100px] object-contain">
            </div>
        </div>

        <!-- Card 2 -->
        <div class="relative pt-2 w-full">
            <div class="absolute top-0 left-[2px] right-[2px] h-[30px] bg-[#1C3A6E] rounded-t-[18px] z-0"></div>
            <div class="relative bg-white rounded-[16px] shadow-[0_4px_20px_rgba(0,0,0,0.05)] px-6 py-5 z-10 overflow-hidden h-[120px] flex flex-col justify-center border border-gray-100">
                <h3 class="text-[12px] font-normal tracking-wide text-gray-800 mb-1 z-10 uppercase">SISWA AKTIF</h3>
                <span class="text-[34px] font-light text-black leading-none z-10 tracking-tight">240</span>
                <img src="{{ asset('img/siswa.svg') }}" alt="Siswa Aktif" class="absolute -bottom-3 -right-3 w-[100px] h-[100px] object-contain">
            </div>
        </div>

        <!-- Card 3 -->
        <div class="relative pt-2 w-full">
            <div class="absolute top-0 left-[2px] right-[2px] h-[30px] bg-[#1C3A6E] rounded-t-[18px] z-0"></div>
            <div class="relative bg-white rounded-[16px] shadow-[0_4px_20px_rgba(0,0,0,0.05)] px-6 py-5 z-10 overflow-hidden h-[120px] flex flex-col justify-center border border-gray-100">
                <h3 class="text-[12px] font-normal tracking-wide text-gray-800 mb-1 z-10 uppercase">MATERI UPLOAD</h3>
                <span class="text-[34px] font-light text-black leading-none z-10 tracking-tight">45</span>
                <img src="{{ asset('img/materi copy.svg') }}" alt="Materi Upload" class="absolute -bottom-3 -right-3 w-[100px] h-[100px] object-contain">
            </div>
        </div>
                             
        <!-- Card 4 -->
        <div class="relative pt-2 w-full">
            <div class="absolute top-0 left-[2px] right-[2px] h-[30px] bg-[#1C3A6E] rounded-t-[18px] z-0"></div>
            <div class="relative bg-white rounded-[16px] shadow-[0_4px_20px_rgba(0,0,0,0.05)] px-6 py-5 z-10 overflow-hidden h-[120px] flex flex-col justify-center border border-gray-100">
                <h3 class="text-[12px] font-normal tracking-wide text-gray-800 mb-1 z-10 uppercase">KEHADIRAN SISWA</h3>
                <span class="text-[34px] font-light text-black leading-none z-10 tracking-tight">92%</span>
                <img src="{{ asset('img/kehadiran.svg') }}" alt="Kehadiran Siswa" class="absolute -bottom-3 -right-3 w-[100px] h-[100px] object-contain">
            </div>
        </div>

    </div>
    
    <!-- Jadwal & Akses Cepat Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8 items-start">
        
        <!-- Left Column (Jadwal & Stats) -->
        <div class="lg:col-span-2 flex flex-col gap-6">
            
            <!-- Jadwal Mengajar Hari Ini -->
            <div class="bg-white rounded-[16px] shadow-[0_4px_20px_rgba(0,0,0,0.05)] border border-gray-100 overflow-hidden">
                <!-- Header -->
            <div class="px-7 py-5 flex justify-between items-center">
                <h3 class="text-[21px] font-normal text-black tracking-tighter">Jadwal Mengajar Hari Ini</h3>
                <div class="bg-[#8FAED3] text-[#173A6B] text-[13px] px-5 py-1.5 rounded-full font-semibold">
                    Senin, 24 Mei
                </div>
            </div>
            
            <!-- Table Header -->
            <div class="grid grid-cols-4 px-7 py-3 bg-[#EAF0F7] border-y-[2px] border-gray-300">
                <div class="text-[14px] text-[#173A6B] font-semibold">Waktu</div>
                <div class="text-[14px] text-[#173A6B] font-semibold">Kelas</div>
                <div class="text-[14px] text-[#173A6B] font-semibold leading-tight">Mata<br>Pelajaran</div>
                <div class="text-[14px] text-[#173A6B] font-semibold">Status</div>
            </div>

            <!-- Table Rows -->
            <div class="flex flex-col">
                <!-- Row 1 -->
                <div class="grid grid-cols-4 px-7 py-5 border-b-[2px] border-gray-300 items-center">
                    <div class="text-[15px] text-black font-normal leading-tight">08:00-<br>09:30</div>
                    <div class="text-[15px] text-black font-normal leading-tight">Kelas XII-<br>A</div>
                    <div class="text-[15px] text-black font-normal leading-tight">Matematika</div>
                    <div>
                        <div class="inline-flex items-center gap-2 bg-[#8FAED3] text-[#173A6B] text-[13px] px-3.5 py-1 rounded-full font-medium">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#173A6B]"></span> Selesai
                        </div>
                    </div>
                </div>
                <!-- Row 2 -->
                <div class="grid grid-cols-4 px-7 py-5 border-b-[2px] border-gray-300 items-center">
                    <div class="text-[15px] text-black font-normal leading-tight">10:00-<br>11:30</div>
                    <div class="text-[15px] text-black font-normal leading-tight">Kelas XI-<br>B</div>
                    <div class="text-[15px] text-black font-normal leading-tight">Fisika</div>
                    <div>
                        <div class="inline-flex items-center gap-2 bg-[#8FAED3] text-[#173A6B] text-[13px] px-3.5 py-1 rounded-full font-medium">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#173A6B]"></span> Berlangsung
                        </div>
                    </div>
                </div>
                <!-- Row 3 -->
                <div class="grid grid-cols-4 px-7 py-5 items-center">
                    <div class="text-[15px] text-black font-normal leading-tight">13:00-<br>14:30</div>
                    <div class="text-[15px] text-black font-normal leading-tight">Kelas X-<br>C</div>
                    <div class="text-[15px] text-black font-normal leading-tight">Matematika</div>
                    <div>
                        <div class="inline-flex items-center gap-2 bg-[#8FAED3] text-[#173A6B] text-[13px] px-3.5 py-1 rounded-full font-medium">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#173A6B]"></span> Akan datang
                        </div>
                    </div>
                </div>
            </div>
            </div>
            
            <!-- Peningkatan & Tugas Selesai -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Peningkatan Card -->
                <div class="bg-white rounded-[16px] shadow-[0_4px_20px_rgba(0,0,0,0.05)] border border-gray-100 p-5 flex items-center gap-5">
                    <div class="w-[60px] h-[80px] rounded-[40px] bg-[#8FAED3] flex items-center justify-center shrink-0">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-[20px] font-semibold text-black mb-1 tracking-tight">Peningkatan</h4>
                        <p class="text-[14px] text-gray-500 font-normal leading-tight">Rata - rata nilai naik 12%<br>bulan ini.</p>
                    </div>
                </div>
                
                <!-- Tugas Selesai Card -->
                <div class="bg-white rounded-[16px] shadow-[0_4px_20px_rgba(0,0,0,0.05)] border border-gray-100 p-5 flex items-center gap-5">
                    <div class="w-[60px] h-[80px] rounded-[40px] bg-[#8FAED3] flex items-center justify-center shrink-0">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-[20px] font-semibold text-black mb-1 tracking-tight">Tugas Selesai</h4>
                        <p class="text-[14px] text-gray-500 font-normal leading-tight">85% Siswa tepat waktu<br>mengumpulkan.</p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Column (Akses Cepat & Aktivitas Terbaru) -->
        <div class="lg:col-span-1 flex flex-col gap-6">
            
            <!-- Akses Cepat -->
            <div class="bg-white rounded-[16px] shadow-[0_4px_20px_rgba(0,0,0,0.05)] border border-gray-100 px-6 py-5">
            <h3 class="text-[24px] font-normal text-black tracking-tighter mb-4">Akses Cepat</h3>
            
            <div class="flex flex-col gap-3">
                <a href="#" @click.prevent="showUploadModal = true" class="flex items-center justify-between border border-gray-200 rounded-[12px] px-5 py-2.5 hover:bg-gray-50 transition-colors">
                    <div class="flex items-center gap-4">
                        <img src="{{ asset('img/upload.svg') }}" alt="Upload Materi" class="w-6 h-6 object-contain">
                        <span class="text-[15px] font-normal text-black">Upload Materi</span>
                    </div>
                    <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"></path></svg>
                </a>

                <a href="#" @click.prevent="showUploadModal = true" class="flex items-center justify-between border border-gray-200 rounded-[12px] px-5 py-2.5 hover:bg-gray-50 transition-colors">
                    <div class="flex items-center gap-4">
                        <img src="{{ asset('img/input.svg') }}" alt="Input Materi" class="w-6 h-6 object-contain">
                        <span class="text-[15px] font-normal text-black">Input Materi</span>
                    </div>
                    <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"></path></svg>
                </a>

                <a href="#" class="flex items-center justify-between border border-gray-200 rounded-[12px] px-5 py-2.5 hover:bg-gray-50 transition-colors">
                    <div class="flex items-center gap-4">
                        <img src="{{ asset('img/kelola.svg') }}" alt="Kelola Tugas" class="w-6 h-6 object-contain">
                        <span class="text-[15px] font-normal text-black">Kelola Tugas</span>
                    </div>
                    <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"></path></svg>
                </a>

                <a href="#" class="flex items-center justify-between border border-gray-200 rounded-[12px] px-5 py-2.5 hover:bg-gray-50 transition-colors">
                    <div class="flex items-center gap-4">
                        <img src="{{ asset('img/jadwal.svg') }}" alt="Jadwal Lengkap" class="w-6 h-6 object-contain">
                        <span class="text-[15px] font-normal text-black">Jadwal Lengkap</span>
                    </div>
                    <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
        </div>

        <!-- Aktivitas Terbaru -->
        <div class="bg-white rounded-[16px] shadow-[0_4px_20px_rgba(0,0,0,0.05)] border border-gray-100 p-6">
            <h3 class="text-[24px] font-normal text-black tracking-tighter mb-6">Aktivitas Terbaru</h3>
            
            <div class="flex flex-col gap-6">
                <!-- Item 1 -->
                <div class="flex gap-4 items-center">
                    <div class="w-[46px] h-[46px] rounded-full bg-[#8FAED3] flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                    </div>
                    <div class="flex flex-col leading-tight">
                        <span class="text-[15px] font-normal text-black">Siswa Andi (XII-A)</span>
                        <span class="text-[13px] text-gray-500 mt-0.5">menggumpulkan Tugas Aljabar</span>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="flex gap-4 items-center">
                    <div class="w-[46px] h-[46px] rounded-full bg-[#8FAED3] flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <div class="flex flex-col leading-tight">
                        <span class="text-[15px] font-normal text-black">Materi Termodinamika</span>
                        <span class="text-[13px] text-gray-500 mt-0.5">Berhasil diupload<br>1 jam yang lalu</span>
                    </div>
                </div>

                <!-- Item 3 -->
                <div class="flex gap-4 items-center">
                    <div class="w-[46px] h-[46px] rounded-full bg-[#8FAED3] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2" ry="2" stroke-width="2"></rect><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15h18"></path></svg>
                    </div>
                    <div class="flex flex-col leading-tight">
                        <span class="text-[15px] font-normal text-black">Absensi Kelas XI - B</span>
                        <span class="text-[13px] text-gray-500 mt-0.5">Telah Selesai<br>Barusan</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bantuan Guru -->
        <div class="bg-[#8FAED3] rounded-[16px] shadow-[0_4px_20px_rgba(0,0,0,0.05)] p-6 relative overflow-hidden flex flex-col justify-center min-h-[200px]">
            <h3 class="text-[34px] font-normal text-white tracking-tight leading-none mb-2 relative z-10">Bantuan Guru</h3>
            <p class="text-[16px] text-white font-normal leading-snug relative z-10">Ada masalah teknis dengan portal?<br>Tim IT kami siap membantu Anda</p>
            <div class="mt-5 relative z-10">
                <a href="#" class="bg-[#1C3A6E] text-white px-6 py-2.5 rounded-[8px] text-[16px] font-normal inline-block hover:bg-[#152e5a] transition-colors">Hubungi Support</a>
            </div>
            
            <!-- Background Icon -->
            <img src="{{ asset('img/services.svg') }}" alt="Services" class="absolute -right-12 -bottom-10 w-[260px] h-[260px] object-contain z-0 pointer-events-none">
        </div>

    </div>

    </div>

    <!-- Upload Materi Modal -->
    <div x-show="showUploadModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="showUploadModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-blur-sm transition-opacity" @click="showUploadModal = false" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="showUploadModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white rounded-[20px] text-left overflow-hidden shadow-[0_10px_40px_rgba(0,0,0,0.1)] transform transition-all sm:my-8 sm:align-middle sm:max-w-xl w-full border border-gray-100">
                <div class="bg-white px-8 py-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-[20px] leading-6 font-semibold text-gray-900" id="modal-title">Upload Materi Cepat</h3>
                        <button @click="showUploadModal = false" class="text-gray-400 hover:text-gray-500 transition-colors">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    <div class="mt-2 flex flex-col gap-4">
                        <div>
                            <label class="block text-[13px] font-medium text-gray-700 mb-1">Judul Materi</label>
                            <input type="text" class="w-full border border-gray-300 rounded-[8px] px-3.5 py-2.5 text-[14px] focus:outline-none focus:border-[#1C3A6E] focus:ring-1 focus:ring-[#1C3A6E]" placeholder="Ketik judul materi...">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[13px] font-medium text-gray-700 mb-1">Pilih Kelas</label>
                                <select class="w-full border border-gray-300 rounded-[8px] px-3.5 py-2.5 text-[14px] focus:outline-none focus:border-[#1C3A6E] focus:ring-1 focus:ring-[#1C3A6E]">
                                    <option>Pilih Kelas</option>
                                    <option>X IPA 1</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[13px] font-medium text-gray-700 mb-1">Pilih Mapel</label>
                                <select class="w-full border border-gray-300 rounded-[8px] px-3.5 py-2.5 text-[14px] focus:outline-none focus:border-[#1C3A6E] focus:ring-1 focus:ring-[#1C3A6E]">
                                    <option>Pilih Mapel</option>
                                    <option>Matematika</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[13px] font-medium text-gray-700 mb-1">Upload File</label>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-[#1C3A6E] transition-colors cursor-pointer bg-gray-50">
                                <div class="space-y-1 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <div class="flex text-sm text-gray-600 justify-center">
                                        <label class="relative cursor-pointer bg-white rounded-md font-medium text-[#1C3A6E] hover:text-[#152e5a] focus-within:outline-none">
                                            <span>Pilih file</span>
                                            <input id="file-upload" name="file-upload" type="file" class="sr-only">
                                        </label>
                                    </div>
                                    <p class="text-xs text-gray-500">Maks 10MB</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-8 py-4 sm:flex sm:flex-row-reverse border-t border-gray-100">
                    <button type="button" @click="showUploadModal = false" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-[#1C3A6E] text-base font-medium text-white hover:bg-[#152e5a] focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">Upload Sekarang</button>
                    <button type="button" @click="showUploadModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
