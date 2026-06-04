@extends('layouts.guru')
@section('title', 'Absensi Digital')
@section('header_title', 'Absensi Digital')
@section('header_subtitle', 'Kelola daftar hadir dan presensi siswa')

@section('content')
<div x-data="{ showConfirmModal: false }" class="px-8 mt-6 mb-12 w-full relative z-10">
    
    <!-- Top Filter Card -->
    <div class="bg-white rounded-[16px] shadow-[0_2px_12px_rgba(0,0,0,0.06)] border border-gray-200 p-5 mb-5">
        <div class="flex flex-col lg:flex-row items-stretch lg:items-end gap-3.5">
            
            <!-- Pilih Kelas -->
            <div class="flex flex-col gap-1.5 flex-1 w-full min-w-[130px]">
                <label class="text-[12px] text-gray-600 font-medium">Pilih Kelas</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <img src="{{ asset('img/member.svg') }}" class="w-[18px] h-[18px] object-contain">
                    </div>
                    <select class="w-full appearance-none border border-gray-300 rounded-[8px] pl-9 pr-8 py-[9px] text-[13px] text-[#1C3A6E] font-semibold bg-white focus:outline-none focus:border-[#1C3A6E] cursor-pointer text-ellipsis overflow-hidden">
                        <option>XI IPA 1</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-2.5 pointer-events-none text-gray-400">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
            </div>

            <!-- Mata Pelajaran -->
            <div class="flex flex-col gap-1.5 flex-1 w-full min-w-[130px]">
                <label class="text-[12px] text-gray-600 font-medium">Mata Pelajaran</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <img src="{{ asset('img/bookk.svg') }}" class="w-[17px] h-[17px] object-contain">
                    </div>
                    <select class="w-full appearance-none border border-gray-300 rounded-[8px] pl-9 pr-8 py-[9px] text-[13px] text-[#1C3A6E] font-semibold bg-white focus:outline-none focus:border-[#1C3A6E] cursor-pointer text-ellipsis overflow-hidden">
                        <option>Matematika</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-2.5 pointer-events-none text-gray-400">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
            </div>

            <!-- Jam Pelajaran -->
            <div class="flex flex-col gap-1.5 flex-[1.2] w-full min-w-[140px]">
                <label class="text-[12px] text-gray-600 font-medium">Jam Pelajaran</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <img src="{{ asset('img/clok.svg') }}" class="w-[17px] h-[17px] object-contain">
                    </div>
                    <select class="w-full appearance-none border border-gray-300 rounded-[8px] pl-9 pr-8 py-[9px] text-[13px] text-[#1C3A6E] font-semibold bg-white focus:outline-none focus:border-[#1C3A6E] cursor-pointer text-ellipsis overflow-hidden">
                        <option>2 (08:30 - 09:30)</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-2.5 pointer-events-none text-gray-400">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
            </div>

            <!-- Tanggal Absensi -->
            <div class="flex flex-col gap-1.5 flex-[1.2] w-full min-w-[140px]">
                <label class="text-[12px] text-gray-600 font-medium">Tanggal Absensi</label>
                <div class="relative">
                    <input type="text" value="Selasa, 20 Mei 2025" class="w-full border border-gray-300 rounded-[8px] pl-3.5 pr-9 py-[9px] text-[13px] text-[#1C3A6E] font-semibold bg-white focus:outline-none focus:border-[#1C3A6E] cursor-pointer text-ellipsis overflow-hidden">
                    <div class="absolute inset-y-0 right-0 flex items-center pr-2.5 pointer-events-none text-gray-400">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path></svg>
                    </div>
                </div>
            </div>

            <!-- Simpan Absensi Button -->
            <div class="w-full lg:w-auto flex-shrink-0 mt-2 lg:mt-0">
                <button type="button" @click="showConfirmModal = true" class="w-full bg-[#1C3A6E] text-white rounded-[8px] py-[9px] px-4 lg:px-5 text-[13px] font-bold hover:bg-[#152e5a] transition-colors flex items-center justify-center gap-2 shadow-sm whitespace-nowrap">
                    <img src="{{ asset('img/save.svg') }}" class="w-4 h-4 object-contain">
                    Simpan Absensi
                </button>
            </div>
            
        </div>
    </div>

    <!-- Stats Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        
        <!-- Card 1: Jumlah Siswa -->
        <div class="bg-[#B4C6E4] rounded-[16px] p-4 flex items-center gap-3.5 shadow-sm" style="min-height:100px;">
            <div class="w-[50px] h-[50px] rounded-[14px] bg-[#9BAEC8] flex items-center justify-center shrink-0">
                <img src="{{ asset('img/memberr.svg') }}" class="w-[24px] h-[24px] object-contain">
            </div>
            <div class="flex flex-col min-w-0">
                <span class="text-[#0D409A] text-[12px] font-semibold leading-tight">Jumlah Siswa</span>
                <span class="text-[#152C5B] text-[28px] font-extrabold leading-tight tracking-tight mt-0.5">32</span>
                <span class="text-gray-800 text-[11px] font-semibold leading-tight mt-1">Siswa Terdaftar</span>
            </div>
        </div>

        <!-- Card 2: Hadir -->
        <div class="bg-[#B4C6E4] rounded-[16px] p-4 flex items-center gap-3.5 shadow-sm" style="min-height:100px;">
            <div class="w-[50px] h-[50px] rounded-[14px] bg-[#9BAEC8] flex items-center justify-center shrink-0">
                <img src="{{ asset('img/cek.svg') }}" class="w-[24px] h-[24px] object-contain">
            </div>
            <div class="flex flex-col min-w-0">
                <span class="text-[#0D409A] text-[12px] font-semibold leading-tight">Hadir</span>
                <span class="text-[#152C5B] text-[28px] font-extrabold leading-tight tracking-tight mt-0.5">25</span>
                <span class="text-gray-800 text-[11px] font-semibold leading-tight mt-1">78.11%</span>
            </div>
        </div>

        <!-- Card 3: Izin -->
        <div class="bg-[#B4C6E4] rounded-[16px] p-4 flex items-center gap-3.5 shadow-sm" style="min-height:100px;">
            <div class="w-[50px] h-[50px] rounded-[14px] bg-[#9BAEC8] flex items-center justify-center shrink-0">
                <img src="{{ asset('img/member.svg') }}" class="w-[24px] h-[24px] object-contain">
            </div>
            <div class="flex flex-col min-w-0">
                <span class="text-[#0D409A] text-[12px] font-semibold leading-tight">Izin</span>
                <span class="text-[#152C5B] text-[28px] font-extrabold leading-tight tracking-tight mt-0.5">3</span>
                <span class="text-gray-800 text-[11px] font-semibold leading-tight mt-1">9.38%</span>
            </div>
        </div>

        <!-- Card 4: Sakit -->
        <div class="bg-[#B4C6E4] rounded-[16px] p-4 flex items-center gap-3.5 shadow-sm" style="min-height:100px;">
            <div class="w-[50px] h-[50px] rounded-[14px] bg-[#9BAEC8] flex items-center justify-center shrink-0">
                <img src="{{ asset('img/kit.svg') }}" class="w-[24px] h-[24px] object-contain">
            </div>
            <div class="flex flex-col min-w-0">
                <span class="text-[#0D409A] text-[12px] font-semibold leading-tight">Sakit</span>
                <span class="text-[#152C5B] text-[28px] font-extrabold leading-tight tracking-tight mt-0.5">2</span>
                <span class="text-gray-800 text-[11px] font-semibold leading-tight mt-1">6.25%</span>
            </div>
        </div>

        <!-- Card 5: Jumlah Siswa -->
        <div class="bg-[#B4C6E4] rounded-[16px] p-4 flex items-center gap-3.5 shadow-sm" style="min-height:100px;">
            <div class="w-[50px] h-[50px] rounded-[14px] bg-[#9BAEC8] flex items-center justify-center shrink-0">
                <img src="{{ asset('img/siswi.svg') }}" class="w-[24px] h-[24px] object-contain">
            </div>
            <div class="flex flex-col min-w-0">
                <span class="text-[#0D409A] text-[12px] font-semibold leading-tight">Jumlah Siswa</span>
                <span class="text-[#152C5B] text-[28px] font-extrabold leading-tight tracking-tight mt-0.5">32</span>
                <span class="text-gray-800 text-[11px] font-semibold leading-tight mt-1">6.25%</span>
            </div>
        </div>

        <!-- Card 6: Presentase Kehadiran -->
        <div class="bg-[#B4C6E4] rounded-[16px] p-4 flex items-center gap-3.5 shadow-sm" style="min-height:100px;">
            <div class="w-[50px] h-[50px] rounded-[14px] bg-[#9BAEC8] flex items-center justify-center shrink-0">
                <img src="{{ asset('img/chart.svg') }}" class="w-[24px] h-[24px] object-contain">
            </div>
            <div class="flex flex-col min-w-0">
                <span class="text-[#0D409A] text-[11px] font-semibold leading-tight">Presentase<br>Kehadiran</span>
                <span class="text-[#152C5B] text-[24px] font-extrabold leading-tight tracking-tight mt-0.5">78.13%</span>
                <span class="text-gray-800 text-[11px] font-semibold leading-tight mt-0.5">Baik</span>
            </div>
        </div>

    </div>

    <!-- Daftar Siswa Layout Wrapper -->
    <div class="grid grid-cols-1 lg:grid-cols-6 gap-4">
        <!-- Spans exactly up to the 4th card (Sakit) -->
        <div class="lg:col-span-4">
            
            <!-- Daftar Siswa Table -->
            <div class="bg-white rounded-[12px] shadow-[0_2px_12px_rgba(0,0,0,0.06)] border border-gray-200 mt-5 overflow-hidden">
                
                <!-- Header -->
                <div class="px-6 py-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <h2 class="text-[22px] text-[#111827] font-light tracking-tight">Daftar Siswa</h2>
                    
                    <div class="flex items-center gap-3">
                        <!-- Pilih Cepat -->
                        <div class="relative hidden sm:block">
                            <select class="appearance-none border border-gray-300 rounded-[8px] pl-3.5 pr-9 py-[7px] text-[13px] text-[#1C3A6E] font-medium bg-white focus:outline-none focus:border-[#1C3A6E] cursor-pointer">
                                <option>Pilih Cepat</option>
                                <option>Hadir Semua</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-2.5 pointer-events-none text-[#1C3A6E]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>

                        <!-- Search -->
                        <div class="relative w-full sm:w-auto">
                            <input type="text" placeholder="Cari nama atau NIS..." class="w-full sm:w-[190px] border border-gray-300 rounded-[8px] pl-3.5 pr-8 py-[7px] text-[13px] text-gray-700 font-normal bg-white focus:outline-none focus:border-[#1C3A6E] placeholder-gray-500">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-2.5 pointer-events-none text-gray-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[700px] text-left border-collapse">
                        <thead>
                            <tr class="bg-[#EEF2F6] text-[#3A5272] text-[14px] font-normal border-y border-black">
                                <th class="py-3 px-5 font-normal w-[50px]">No.</th>
                                <th class="py-3 px-5 font-normal w-[110px]">NIS</th>
                                <th class="py-3 px-5 font-normal min-w-[160px]">Nama Siswa</th>
                                <th class="py-3 px-5 font-normal min-w-[340px]">Status Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody class="text-[14px] text-gray-800 font-normal">
                            
                            @php
                                // TODO: Backend Team - Ganti array $students ini dengan variabel dari Controller
                                $students = [
                                    ['no' => 1, 'nis' => '11230001', 'nama' => 'Aditya Ramadhan', 'status' => 'hadir'],
                                    ['no' => 2, 'nis' => '11230002', 'nama' => 'Alisa Putri', 'status' => 'hadir'],
                                    ['no' => 3, 'nis' => '11230003', 'nama' => 'Bintang Pratama', 'status' => 'hadir'],
                                    ['no' => 4, 'nis' => '11230004', 'nama' => 'Citra Lestari', 'status' => 'izin'],
                                    ['no' => 5, 'nis' => '11230005', 'nama' => 'Daffa Alfarizi', 'status' => 'hadir'],
                                    ['no' => 6, 'nis' => '11230006', 'nama' => 'Eka Nur Aini', 'status' => 'sakit'],
                                    ['no' => 7, 'nis' => '11230007', 'nama' => 'Fahri Maulana', 'status' => 'alpha'],
                                    ['no' => 8, 'nis' => '11230008', 'nama' => 'Ghina Nurul', 'status' => 'hadir'],
                                ];
                                
                                $statuses = [
                                    'hadir' => 'Hadir',
                                    'izin' => 'Izin',
                                    'sakit' => 'Sakit',
                                    'alpha' => 'Alpha'
                                ];
                            @endphp

                            @foreach($students as $siswa)
                            <tr class="border-b border-black hover:bg-gray-50/80 transition-colors">
                                <td class="py-[16px] px-5 text-[15px] font-normal text-black">{{ $siswa['no'] }}</td>
                                <td class="py-[16px] px-5 text-[15px] font-normal text-black">{{ $siswa['nis'] }}</td>
                                <td class="py-[16px] px-5 text-[15px] font-normal text-black">{{ $siswa['nama'] }}</td>
                                <td class="py-[16px] px-5">
                                    <div class="flex items-center gap-2">
                                        @foreach($statuses as $key => $label)
                                        <label class="cursor-pointer group flex">
                                            <input type="radio" name="status_{{ $siswa['no'] }}" value="{{ $key }}" class="hidden" {{ $siswa['status'] == $key ? 'checked' : '' }}>
                                            <div class="flex items-center gap-1.5 px-4 py-1.5 rounded-[8px] border border-gray-300 bg-white text-gray-500 group-has-[:checked]:bg-[#BDD3FF] group-has-[:checked]:border-[#8FABE8] group-has-[:checked]:text-[#112F6B] transition-all">
                                                <svg class="w-[14px] h-[14px] group-has-[:checked]:hidden text-gray-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"></circle></svg>
                                                <svg class="w-[14px] h-[14px] hidden group-has-[:checked]:block text-[#112F6B] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="5" fill="currentColor"></circle></svg>
                                                <span class="text-[13.5px] font-normal">{{ $label }}</span>
                                            </div>
                                        </label>
                                        @endforeach
                                    </div>
                                </td>
                            </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>

                <!-- Info Alert -->
                <div class="mx-6 mb-6 mt-4 px-4 py-3.5 bg-[#EEF2F6] rounded-[8px] flex items-center gap-3 border border-transparent">
                    <div class="w-[20px] h-[20px] rounded-full border-[1.5px] border-[#1C3A6E] flex items-center justify-center shrink-0">
                        <span class="text-[#1C3A6E] font-bold text-[12px] italic">i</span>
                    </div>
                    <span class="text-[#111827] text-[14.5px] font-light tracking-tight leading-snug">Pastikan status kehadiran sudah benar sebelum menyimpan</span>
                </div>

            </div>
        </div>

        <!-- Right Column Cards -->
        <div class="lg:col-span-2 flex flex-col gap-5 mt-5">
            <!-- Ringkasan Kehadiran Card -->
            <div class="bg-white rounded-[24px] border border-gray-100 shadow-[0_2px_12px_rgba(0,0,0,0.04)] p-6 overflow-hidden">
                <h2 class="text-[22px] font-light text-black tracking-tight mb-8">Ringkasan Kehadiran</h2>
                
                <div class="flex items-center gap-6">
                    <!-- Donut Chart -->
                    <div class="relative w-[140px] h-[140px] shrink-0 rounded-full" style="background: conic-gradient(from 0deg, #263f69 0%, #263f69 77.13%, white 77.13%, white 78.13%, #063190 78.13%, #063190 86.51%, white 86.51%, white 87.51%, #799ef4 87.51%, #799ef4 92.76%, white 92.76%, white 93.76%, #acc3e4 93.76%, #acc3e4 99.01%, white 99.01%, white 100%);">
                        <div class="absolute inset-0 m-auto w-[92px] h-[92px] bg-white rounded-full"></div>
                    </div>
                    
                    <!-- Legend -->
                    <div class="flex flex-col gap-4 flex-grow">
                        <!-- Item 1 -->
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-[14px] h-[14px] rounded-full bg-[#263f69]"></div>
                                <span class="text-[15px] text-gray-800 font-light">Hadir</span>
                            </div>
                            <span class="text-[15px] text-gray-800 font-light">28 (78.13%)</span>
                        </div>
                        <!-- Item 2 -->
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-[14px] h-[14px] rounded-full bg-[#063190]"></div>
                                <span class="text-[15px] text-gray-800 font-light">Izin</span>
                            </div>
                            <span class="text-[15px] text-gray-800 font-light">3 (9.38%)</span>
                        </div>
                        <!-- Item 3 -->
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-[14px] h-[14px] rounded-full bg-[#799ef4]"></div>
                                <span class="text-[15px] text-gray-800 font-light">Sakit</span>
                            </div>
                            <span class="text-[15px] text-gray-800 font-light">2 (6.25%)</span>
                        </div>
                        <!-- Item 4 -->
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-[14px] h-[14px] rounded-full bg-[#acc3e4]"></div>
                                <span class="text-[15px] text-gray-800 font-light">Alpha</span>
                            </div>
                            <span class="text-[15px] text-gray-800 font-light">2 (6.25%)</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Riwayat Absensi Card -->
            <div class="bg-white rounded-[24px] border border-gray-100 shadow-[0_2px_12px_rgba(0,0,0,0.04)] p-6 overflow-hidden">
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-[22px] font-light text-black tracking-tight">Riwayat Absensi</h2>
                    <button class="px-4 py-2 bg-white border border-gray-300 rounded-[8px] text-[14px] text-[#243C6B] font-normal hover:bg-gray-50 transition-colors">
                        Lihat Semua
                    </button>
                </div>
                
                <div class="flex flex-col gap-5">
                    @php
                        // TODO: Backend Team - Ganti array $riwayat ini dengan variabel dari Controller
                        $riwayat = [
                            ['hari' => 'Senin', 'tanggal' => '19 Mei 2025', 'mapel' => 'Matematika', 'jam_ke' => '1', 'waktu' => '07:30 - 08:30', 'persen' => '80.65%'],
                            ['hari' => 'Jumat', 'tanggal' => '16 Mei 2025', 'mapel' => 'Matematika', 'jam_ke' => '3', 'waktu' => '09:45 - 10:45', 'persen' => '74.19%'],
                            ['hari' => 'Kamis', 'tanggal' => '15 Mei 2025', 'mapel' => 'Matematika', 'jam_ke' => '2', 'waktu' => '08:30 - 09:30', 'persen' => '90.32%'],
                            ['hari' => 'Rabu', 'tanggal' => '14 Mei 2025', 'mapel' => 'Matematika', 'jam_ke' => '1', 'waktu' => '07:30 - 08:30', 'persen' => '83.87%'],
                            ['hari' => 'Selasa', 'tanggal' => '13 Mei 2025', 'mapel' => 'Matematika', 'jam_ke' => '2', 'waktu' => '08:30 - 09:30', 'persen' => '67.74%'],
                        ];
                    @endphp

                    @foreach($riwayat as $item)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <!-- Icon -->
                            <div class="w-[52px] h-[52px] rounded-[12px] bg-[#8BA3D1] flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <!-- Text -->
                            <div class="flex flex-col">
                                <span class="text-[17px] text-[#1A1A1A] font-normal leading-snug">{{ $item['hari'] }} {{ $item['tanggal'] }}</span>
                                <span class="text-[13px] text-[#7A7A7A] font-normal mt-0.5">{{ $item['mapel'] }} - Jam {{ $item['jam_ke'] }} ({{ $item['waktu'] }})</span>
                            </div>
                        </div>
                        <!-- Badge -->
                        <div class="bg-[#243C6B] text-white px-3 py-1.5 rounded-[8px] text-[14px] font-normal tracking-wide">
                            {{ $item['persen'] }}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>

    </div>

    <!-- Simpan Confirmation Modal -->
    <div x-show="showConfirmModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="showConfirmModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-blur-sm transition-opacity" @click="showConfirmModal = false" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="showConfirmModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white rounded-[20px] text-left overflow-hidden shadow-[0_10px_40px_rgba(0,0,0,0.1)] transform transition-all sm:my-8 sm:align-middle sm:max-w-md w-full border border-gray-100">
                <div class="bg-white px-8 pt-8 pb-6">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Simpan Data Absensi</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">Apakah Anda yakin ingin menyimpan data absensi ini? Pastikan semua status kehadiran siswa sudah benar.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-8 py-4 sm:flex sm:flex-row-reverse border-t border-gray-100">
                    <button type="button" @click="showConfirmModal = false" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-[#1C3A6E] text-base font-medium text-white hover:bg-[#152e5a] focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">Simpan Data</button>
                    <button type="button" @click="showConfirmModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
