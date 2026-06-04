@extends('layouts.guru')

@section('title', 'Materi Pembelajaran')
@section('header_title', 'Materi Pembelajaran')
@section('header_subtitle', 'Kelola semua modul dan materi pelajaran Anda')

@section('content')
<div x-data="{ showUploadModal: false, showViewModal: false, showEditModal: false, showDeleteModal: false }" class="px-8 mt-6 mb-12 w-full relative z-10">
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 relative z-10">
        
        <!-- Card 1: Total Materi -->
        <div class="relative pt-2 w-full">
            <div class="absolute top-0 left-[2px] right-[2px] h-[30px] bg-[#1C3A6E] rounded-t-[18px] z-0"></div>
            <div class="relative bg-white rounded-[16px] shadow-[0_4px_20px_rgba(0,0,0,0.05)] px-6 py-5 z-10 overflow-hidden h-[120px] flex flex-col justify-center border border-gray-100">
                <h3 class="text-[12px] font-normal tracking-wide text-gray-800 mb-1 z-10 uppercase">TOTAL MATERI</h3>
                <span class="text-[34px] font-light text-black leading-none z-10 tracking-tight">24</span>
                <img src="{{ asset('img/materi copy.svg') }}" alt="Total Materi" class="absolute -bottom-4 -right-4 w-[130px] h-[130px] object-contain">
            </div>
        </div>

        <!-- Card 2: Materi Dibagikan -->
        <div class="relative pt-2 w-full">
            <div class="absolute top-0 left-[2px] right-[2px] h-[30px] bg-[#1C3A6E] rounded-t-[18px] z-0"></div>
            <div class="relative bg-white rounded-[16px] shadow-[0_4px_20px_rgba(0,0,0,0.05)] px-6 py-5 z-10 overflow-hidden h-[120px] flex flex-col justify-center border border-gray-100">
                <h3 class="text-[12px] font-normal tracking-wide text-gray-800 mb-1 z-10 uppercase">MATERI DIBAGIKAN</h3>
                <span class="text-[34px] font-light text-black leading-none z-10 tracking-tight">22</span>
                <img src="{{ asset('img/siswa.svg') }}" alt="Materi Dibagikan" class="absolute -bottom-4 -right-4 w-[130px] h-[130px] object-contain">
            </div>
        </div>
        
        <!-- Card 3: Total Diakses -->
        <div class="relative pt-2 w-full">
            <div class="absolute top-0 left-[2px] right-[2px] h-[30px] bg-[#1C3A6E] rounded-t-[18px] z-0"></div>
            <div class="relative bg-white rounded-[16px] shadow-[0_4px_20px_rgba(0,0,0,0.05)] px-6 py-5 z-10 overflow-hidden h-[120px] flex flex-col justify-center border border-gray-100">
                <h3 class="text-[12px] font-normal tracking-wide text-gray-800 mb-1 z-10 uppercase">TOTAL DIAKSES</h3>
                <span class="text-[34px] font-light text-black leading-none z-10 tracking-tight">1.248</span>
                <img src="{{ asset('img/eys.svg') }}" alt="Total Diakses" class="absolute -bottom-4 -right-4 w-[130px] h-[130px] object-contain">
            </div>
        </div>
                             
        <!-- Card 4: Total Unduhan -->
        <div class="relative pt-2 w-full">
            <div class="absolute top-0 left-[2px] right-[2px] h-[30px] bg-[#1C3A6E] rounded-t-[18px] z-0"></div>
            <div class="relative bg-white rounded-[16px] shadow-[0_4px_20px_rgba(0,0,0,0.05)] px-6 py-5 z-10 overflow-hidden h-[120px] flex flex-col justify-center border border-gray-100">
                <h3 class="text-[12px] font-normal tracking-wide text-gray-800 mb-1 z-10 uppercase">TOTAL UNDUHAN</h3>
                <span class="text-[34px] font-light text-black leading-none z-10 tracking-tight">532</span>
                <img src="{{ asset('img/down.svg') }}" alt="Total Unduhan" class="absolute -bottom-4 -right-4 w-[130px] h-[130px] object-contain">
            </div>
        </div>

    </div>

    <!-- Main Content Area: Filter and Table -->
    <div class="grid grid-cols-1 lg:grid-cols-10 gap-6 mt-8 items-start">
        
        <!-- Filter Card -->
        <div class="lg:col-span-3 bg-white rounded-[16px] shadow-[0_4px_20px_rgba(0,0,0,0.05)] border border-gray-100 p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-[18px] font-normal text-black tracking-tight">Filter Materi</h3>
                <img src="{{ asset('img/filt.svg') }}" alt="Filter" class="w-5 h-5 object-contain">
            </div>

            <div class="flex flex-col gap-5">
                <!-- Mata Pelajaran -->
                <div class="flex flex-col gap-2">
                    <label class="text-[13px] font-normal text-black">Mata Pelajaran</label>
                    <div class="relative">
                        <select class="w-full appearance-none border border-gray-200 rounded-[8px] px-3.5 py-2.5 text-[13px] text-gray-500 bg-white focus:outline-none focus:border-[#1C3A6E] cursor-pointer">
                            <option>Pilih Materi Pembelajaran</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Kelas -->
                <div class="flex flex-col gap-2">
                    <label class="text-[13px] font-normal text-black">Kelas</label>
                    <div class="relative">
                        <select class="w-full appearance-none border border-gray-200 rounded-[8px] px-3.5 py-2.5 text-[13px] text-gray-500 bg-white focus:outline-none focus:border-[#1C3A6E] cursor-pointer">
                            <option>Pilih Kelas</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Jenis Materi -->
                <div class="flex flex-col gap-2">
                    <label class="text-[13px] font-normal text-black">Jenis Materi</label>
                    <div class="relative">
                        <select class="w-full appearance-none border border-gray-200 rounded-[8px] px-3.5 py-2.5 text-[13px] text-gray-500 bg-white focus:outline-none focus:border-[#1C3A6E] cursor-pointer">
                            <option>Semua Jenis</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Status -->
                <div class="flex flex-col gap-2">
                    <label class="text-[13px] font-normal text-black">Status</label>
                    <div class="relative">
                        <select class="w-full appearance-none border border-gray-200 rounded-[8px] px-3.5 py-2.5 text-[13px] text-gray-500 bg-white focus:outline-none focus:border-[#1C3A6E] cursor-pointer">
                            <option>Semua Status</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Tanggal Upload -->
                <div class="flex flex-col gap-2">
                    <label class="text-[13px] font-normal text-black">Tanggal Upload</label>
                    <div class="relative">
                        <input type="text" placeholder="Pilih Tanggal" class="w-full border border-gray-200 rounded-[8px] px-3.5 py-2.5 text-[13px] text-gray-500 bg-white focus:outline-none focus:border-[#1C3A6E] cursor-pointer">
                        <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-500">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex items-center gap-3 mt-1">
                    <button type="button" class="flex-1 bg-white border border-gray-300 text-gray-600 rounded-[8px] py-2.5 text-[13px] font-normal hover:bg-gray-50 transition-colors">Reset</button>
                    <button type="button" class="flex-1 bg-[#1C3A6E] border border-[#1C3A6E] text-white rounded-[8px] py-2.5 text-[13px] font-normal hover:bg-[#152e5a] transition-colors">Terapkan</button>
                </div>
            </div>
        </div>

        <!-- Right Column (For Material List Table) -->
        <div class="lg:col-span-7">
            <div class="bg-white rounded-[16px] shadow-[0_4px_20px_rgba(0,0,0,0.05)] border border-gray-300 overflow-hidden flex flex-col">
                
                <!-- Header Controls -->
                <div class="p-6 flex justify-between items-center border-b border-gray-300 bg-white">
                    <!-- Search -->
                    <div class="relative w-[340px]">
                        <input type="text" placeholder="Cari materi berdasarkan judul..." class="w-full border border-gray-400 rounded-[12px] pl-4 pr-10 py-2 text-[14px] text-gray-800 font-medium focus:outline-none focus:border-[#1C3A6E] placeholder-gray-500 bg-white h-[42px]">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-gray-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                    </div>

                    <!-- Right Controls -->
                    <div class="flex items-center gap-3">
                        <div class="relative">
                            <select class="appearance-none border border-gray-400 rounded-[12px] pl-4 pr-10 py-2 text-[14px] text-gray-800 font-medium bg-white focus:outline-none focus:border-[#1C3A6E] cursor-pointer h-[42px] shadow-sm">
                                <option>Terbaru</option>
                                <option>Terlama</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <button class="w-[42px] h-[42px] bg-[#1C3A6E] text-white rounded-[12px] flex items-center justify-center cursor-pointer hover:bg-[#152e5a] transition-colors shadow-sm">
                                <img src="{{ asset('img/filter.svg') }}" alt="List View" class="w-5 h-5 object-contain" style="filter: brightness(0) invert(1);">
                            </button>
                            <button class="w-[42px] h-[42px] bg-white border border-gray-400 text-gray-600 rounded-[12px] flex items-center justify-center cursor-pointer hover:bg-gray-100 transition-colors shadow-sm">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="w-full overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[800px]">
                        <thead>
                            <tr class="bg-[#EEF2F6] border-b border-gray-500">
                                <th class="py-4 px-6 text-[15px] font-semibold text-[#152C5B] w-[32%]">Materi</th>
                                <th class="py-4 px-3 text-[15px] font-semibold text-[#152C5B]">Mata<br>Pelajaran</th>
                                <th class="py-4 px-3 text-[15px] font-semibold text-[#152C5B]">Kelas</th>
                                <th class="py-4 px-3 text-[15px] font-semibold text-[#152C5B]">Tanggal<br>Upload</th>
                                <th class="py-4 px-3 text-[15px] font-semibold text-[#152C5B]">Diakses</th>
                                <th class="py-4 px-3 text-[15px] font-semibold text-[#152C5B]">Unduhan</th>
                                <th class="py-4 px-6 text-[15px] font-semibold text-[#152C5B] text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                // TODO: Backend Team - Ganti array $materis ini dengan variabel dari Controller
                                $materis = [
                                    [
                                        'judul' => 'Persamaan Kuadrat',
                                        'deskripsi' => 'Materi pembahasan lengkap tentang persama...',
                                        'mata_pelajaran' => 'Matematika',
                                        'kelas' => 'X IPA 1',
                                        'tanggal' => '20 Mei 2025',
                                        'waktu' => '10:30',
                                        'dilihat' => '145',
                                        'diunduh' => '67',
                                    ],
                                    [
                                        'judul' => 'Video Pembelajaran Trigonometri',
                                        'deskripsi' => 'Video penjelasan konsep dasar trigonometri...',
                                        'mata_pelajaran' => 'Matematika',
                                        'kelas' => 'X IPA 2',
                                        'tanggal' => '18 Mei 2025',
                                        'waktu' => '14:15',
                                        'dilihat' => '213',
                                        'diunduh' => '98',
                                    ],
                                    [
                                        'judul' => 'Presentasi Limit Fungsi',
                                        'deskripsi' => 'Slide presentasi materi limit fungsi dan contoh...',
                                        'mata_pelajaran' => 'Matematika',
                                        'kelas' => 'XI IPA 1',
                                        'tanggal' => '15 Mei 2025',
                                        'waktu' => '08:45',
                                        'dilihat' => '178',
                                        'diunduh' => '76',
                                    ],
                                    [
                                        'judul' => 'Latihan Soal Integral',
                                        'deskripsi' => 'Kumpulan soal integral beserta pembahasan...',
                                        'mata_pelajaran' => 'Matematika',
                                        'kelas' => 'XI IPA 2',
                                        'tanggal' => '12 Mei 2025',
                                        'waktu' => '09:20',
                                        'dilihat' => '132',
                                        'diunduh' => '45',
                                    ],
                                    [
                                        'judul' => 'Turunan Fungsi Aljabar',
                                        'deskripsi' => 'Materi turunan fungsi aljabar dan aplikasinya...',
                                        'mata_pelajaran' => 'Matematika',
                                        'kelas' => 'XII IPA 1',
                                        'tanggal' => '10 Mei 2025',
                                        'waktu' => '11:10',
                                        'dilihat' => '98',
                                        'diunduh' => '32',
                                    ],
                                ];
                            @endphp

                            @foreach($materis as $materi)
                            <tr class="border-b border-gray-400 hover:bg-gray-50/50 transition-colors bg-white">
                                <td class="py-5 px-6">
                                    <div class="flex items-center gap-4">
                                        <div class="shrink-0 w-[46px] h-[46px]">
                                            <img src="{{ asset('img/buku copy.svg') }}" alt="doc" class="w-full h-full object-contain">
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-[15px] font-semibold text-[#111827] tracking-tight">{{ $materi['judul'] }}</span>
                                            <span class="text-[12px] text-gray-600 font-medium mt-0.5 tracking-tight">{{ $materi['deskripsi'] }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-5 px-3 text-[14px] text-gray-800 font-medium tracking-tight">{{ $materi['mata_pelajaran'] }}</td>
                                <td class="py-5 px-3 text-[14px] text-gray-800 font-medium tracking-tight">{{ $materi['kelas'] }}</td>
                                <td class="py-5 px-3">
                                    <div class="flex flex-col">
                                        <span class="text-[14px] text-gray-800 font-medium tracking-tight">{{ $materi['tanggal'] }}</span>
                                        <span class="text-[12px] text-gray-600 font-medium mt-0.5">{{ $materi['waktu'] }}</span>
                                    </div>
                                </td>
                                <td class="py-5 px-3 text-[15px] font-semibold text-[#152C5B]">{{ $materi['dilihat'] }}</td>
                                <td class="py-5 px-3 text-[15px] font-semibold text-[#152C5B]">{{ $materi['diunduh'] }}</td>
                                <td class="py-5 px-6">
                                    <div class="flex items-center justify-center gap-2">
                                        <button @click="showViewModal = true" class="w-[32px] h-[32px] rounded-lg bg-blue-50 hover:bg-blue-100 border border-blue-200/60 flex items-center justify-center transition-all cursor-pointer shadow-sm" title="Lihat Materi">
                                            <img src="{{ asset('img/eyess.svg') }}" alt="view" class="w-[16px] h-[16px] object-contain">
                                        </button>
                                        <button @click="showEditModal = true" class="w-[32px] h-[32px] rounded-lg bg-amber-50 hover:bg-amber-100 border border-amber-200/60 flex items-center justify-center transition-all cursor-pointer shadow-sm" title="Edit Materi">
                                            <img src="{{ asset('img/pen.svg') }}" alt="edit" class="w-[16px] h-[16px] object-contain">
                                        </button>
                                        <button @click="showDeleteModal = true" class="w-[32px] h-[32px] rounded-lg bg-red-50 hover:bg-red-100 border border-red-200/60 flex items-center justify-center transition-all cursor-pointer shadow-sm" title="Hapus Materi">
                                            <img src="{{ asset('img/fail.svg') }}" alt="delete" class="w-[16px] h-[16px] object-contain">
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                            
                        </tbody>
                    </table>
                </div>

                <!-- Footer / Pagination -->
                <div class="p-6 flex justify-between items-center bg-white border-t border-gray-400">
                    <span class="text-[14px] text-gray-700 font-semibold">Menampilkan 1 - 5 dari 24 materi</span>
                    
                    <div class="flex items-center gap-1.5">
                        <button class="w-[34px] h-[34px] flex items-center justify-center rounded-[6px] border border-gray-400 text-gray-700 hover:bg-gray-50 transition-colors cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                        </button>
                        <button class="w-[34px] h-[34px] flex items-center justify-center rounded-[6px] bg-[#1C3A6E] text-white font-semibold text-[14px] hover:bg-[#152e5a] transition-colors cursor-pointer">
                            1
                        </button>
                        <button class="w-[34px] h-[34px] flex items-center justify-center rounded-[6px] border border-gray-400 text-gray-800 bg-white hover:bg-gray-50 transition-colors cursor-pointer text-[14px] font-medium">
                            2
                        </button>
                        <button class="w-[34px] h-[34px] flex items-center justify-center rounded-[6px] border border-gray-400 text-gray-800 bg-white hover:bg-gray-50 transition-colors cursor-pointer text-[14px] font-medium">
                            3
                        </button>
                        <button class="w-[34px] h-[34px] flex items-center justify-center rounded-[6px] border border-gray-300 text-gray-500 bg-white cursor-default text-[14px] font-medium">
                            ...
                        </button>
                        <button class="w-[34px] h-[34px] flex items-center justify-center rounded-[6px] border border-gray-400 text-gray-800 bg-white hover:bg-gray-50 transition-colors cursor-pointer text-[14px] font-medium">
                            5
                        </button>
                        
                        <div class="relative ml-2">
                            <select class="appearance-none border border-gray-400 rounded-[6px] pl-3 pr-8 py-1.5 text-[14px] text-gray-800 font-medium bg-white focus:outline-none focus:border-[#1C3A6E] cursor-pointer h-[34px]">
                                <option>5 / halaman</option>
                                <option>10 / halaman</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none text-gray-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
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
                        <h3 class="text-[20px] leading-6 font-semibold text-gray-900" id="modal-title">Upload Materi Baru</h3>
                        <button @click="showUploadModal = false" class="text-gray-400 hover:text-gray-500 transition-colors">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    <div class="mt-2 flex flex-col gap-4">
                        <div>
                            <label class="block text-[13px] font-medium text-gray-700 mb-1">Judul Materi</label>
                            <input type="text" class="w-full border border-gray-300 rounded-[8px] px-3.5 py-2.5 text-[14px] focus:outline-none focus:border-[#1C3A6E] focus:ring-1 focus:ring-[#1C3A6E]" placeholder="Contoh: Persamaan Kuadrat">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[13px] font-medium text-gray-700 mb-1">Mata Pelajaran</label>
                                <select class="w-full border border-gray-300 rounded-[8px] px-3.5 py-2.5 text-[14px] focus:outline-none focus:border-[#1C3A6E] focus:ring-1 focus:ring-[#1C3A6E]">
                                    <option>Matematika</option>
                                    <option>Fisika</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[13px] font-medium text-gray-700 mb-1">Kelas</label>
                                <select class="w-full border border-gray-300 rounded-[8px] px-3.5 py-2.5 text-[14px] focus:outline-none focus:border-[#1C3A6E] focus:ring-1 focus:ring-[#1C3A6E]">
                                    <option>X IPA 1</option>
                                    <option>X IPA 2</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[13px] font-medium text-gray-700 mb-1">File Materi</label>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-[#1C3A6E] transition-colors cursor-pointer bg-gray-50">
                                <div class="space-y-1 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <div class="flex text-sm text-gray-600 justify-center">
                                        <label class="relative cursor-pointer bg-white rounded-md font-medium text-[#1C3A6E] hover:text-[#152e5a] focus-within:outline-none">
                                            <span>Upload a file</span>
                                            <input id="file-upload" name="file-upload" type="file" class="sr-only">
                                        </label>
                                        <p class="pl-1">or drag and drop</p>
                                    </div>
                                    <p class="text-xs text-gray-500">PDF, PPTX, DOCX up to 10MB</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-8 py-4 sm:flex sm:flex-row-reverse border-t border-gray-100">
                    <button type="button" @click="showUploadModal = false" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-[#1C3A6E] text-base font-medium text-white hover:bg-[#152e5a] focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">Simpan</button>
                    <button type="button" @click="showUploadModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                </div>
            </div>
        </div>
    </div>

    <!-- View Modal -->
    <div x-show="showViewModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="showViewModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-blur-sm transition-opacity" @click="showViewModal = false" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="showViewModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white rounded-[20px] text-left overflow-hidden shadow-[0_10px_40px_rgba(0,0,0,0.1)] transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full border border-gray-100">
                <div class="bg-white px-8 py-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-[20px] leading-6 font-semibold text-gray-900" id="modal-title">Detail Materi</h3>
                        <button @click="showViewModal = false" class="text-gray-400 hover:text-gray-500 transition-colors">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    <div class="mt-4 flex flex-col gap-4">
                        <div class="bg-[#EEF2F6] rounded-[12px] p-5 flex items-center gap-4">
                            <div class="w-12 h-12 shrink-0">
                                <img src="{{ asset('img/buku copy.svg') }}" class="w-full h-full object-contain">
                            </div>
                            <div>
                                <h4 class="text-[16px] font-semibold text-[#111827]">Persamaan Kuadrat.pdf</h4>
                                <p class="text-[13px] text-gray-500">2.4 MB • Diupload pada 20 Mei 2025</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4 mt-2">
                            <div>
                                <span class="block text-[12px] text-gray-500 font-medium mb-1">Mata Pelajaran</span>
                                <span class="block text-[14px] text-gray-900 font-semibold">Matematika</span>
                            </div>
                            <div>
                                <span class="block text-[12px] text-gray-500 font-medium mb-1">Kelas</span>
                                <span class="block text-[14px] text-gray-900 font-semibold">X IPA 1</span>
                            </div>
                            <div>
                                <span class="block text-[12px] text-gray-500 font-medium mb-1">Total Diakses</span>
                                <span class="block text-[14px] text-gray-900 font-semibold">145 Kali</span>
                            </div>
                            <div>
                                <span class="block text-[12px] text-gray-500 font-medium mb-1">Total Unduhan</span>
                                <span class="block text-[14px] text-gray-900 font-semibold">67 Kali</span>
                            </div>
                        </div>
                        <div class="mt-2">
                            <span class="block text-[12px] text-gray-500 font-medium mb-1">Deskripsi</span>
                            <p class="text-[14px] text-gray-700 leading-relaxed">Materi pembahasan lengkap tentang persamaan kuadrat beserta contoh soal dan penyelesaiannya untuk persiapan ujian semester.</p>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-8 py-4 sm:flex sm:flex-row-reverse border-t border-gray-100">
                    <button type="button" class="w-full inline-flex justify-center items-center gap-2 rounded-md border border-transparent shadow-sm px-4 py-2 bg-[#1C3A6E] text-base font-medium text-white hover:bg-[#152e5a] focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Download File
                    </button>
                    <button type="button" @click="showViewModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div x-show="showDeleteModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="showDeleteModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-blur-sm transition-opacity" @click="showDeleteModal = false" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="showDeleteModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white rounded-[20px] text-left overflow-hidden shadow-[0_10px_40px_rgba(0,0,0,0.1)] transform transition-all sm:my-8 sm:align-middle sm:max-w-md w-full border border-gray-100">
                <div class="bg-white px-8 pt-8 pb-6">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Hapus Materi</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">Apakah Anda yakin ingin menghapus materi ini? Semua data terkait materi ini akan dihapus secara permanen dan tidak dapat dikembalikan.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-8 py-4 sm:flex sm:flex-row-reverse border-t border-gray-100">
                    <button type="button" @click="showDeleteModal = false" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">Hapus</button>
                    <button type="button" @click="showDeleteModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
