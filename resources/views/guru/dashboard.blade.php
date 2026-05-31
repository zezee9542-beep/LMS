@extends('layouts.guru')

@section('title', 'Dashboard Utama')

@section('content')
<div class="px-10 mt-2 mb-10 w-full max-w-[1200px]">
    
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
                <a href="#" class="flex items-center justify-between border border-gray-200 rounded-[12px] px-5 py-2.5 hover:bg-gray-50 transition-colors">
                    <div class="flex items-center gap-4">
                        <img src="{{ asset('img/upload.svg') }}" alt="Upload Materi" class="w-6 h-6 object-contain">
                        <span class="text-[15px] font-normal text-black">Upload Materi</span>
                    </div>
                    <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"></path></svg>
                </a>

                <a href="#" class="flex items-center justify-between border border-gray-200 rounded-[12px] px-5 py-2.5 hover:bg-gray-50 transition-colors">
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

    </div>

</div>
@endsection
