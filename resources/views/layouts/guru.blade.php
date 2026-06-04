<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Guru Dashboard') - EduClass</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #F4F6F9;
            margin: 0;
            padding: 0;
        }

        .sidebar-bg {
            background: linear-gradient(90deg, #264D87 0%, #426DA8 45%, #769BCE 100%);
        }

        .active-menu {
            background-color: #1A365D; /* Warna biru gelap untuk item aktif */
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        }
        
        .menu-item {
            transition: all 0.2s ease;
        }
        
        .menu-item:hover:not(.active-menu) {
            background-color: rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="font-sans antialiased text-white flex min-h-screen">

    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar-bg w-[260px] min-h-screen flex flex-col py-12 px-6 transition-all duration-300 relative">
        
        <!-- Logo Area -->
        <div id="logoArea" class="mb-14 px-2 flex justify-between items-start">
            <div class="flex-1">
                <h1 class="text-[36px] font-medium leading-none tracking-tight mb-2 flex items-center gap-2">
                    <span id="logoE" class="hidden text-[32px] font-bold">E</span>
                    <span class="sidebar-text">EduClass</span>
                </h1>
                <h2 class="sidebar-text text-[22px] font-light leading-none tracking-tight">Guru Dashboard</h2>
            </div>

            <button id="sidebarToggle" class="text-white hover:bg-white/20 p-1.5 rounded-lg transition-colors cursor-pointer shrink-0 mt-1">
                <!-- Left Chevron by default (Open state) -->
                <svg id="toggleIcon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
            </button>
        </div>

        <!-- Menu Navigation -->
        <nav class="flex flex-col gap-2">
            
            <a href="{{ route('guru.dashboard') }}" class="{{ request()->routeIs('guru.dashboard') ? 'active-menu' : 'menu-item' }} flex items-center gap-4 px-4 py-3 rounded-xl text-[17px] font-light text-white transition-all">
                <img src="{{ asset('img/dash.svg') }}" alt="Dashboard" class="w-6 h-6 object-contain shrink-0">
                <span class="sidebar-text">Dashboard</span>
            </a>

            <a href="{{ route('guru.materi') }}" class="{{ request()->routeIs('guru.materi') ? 'active-menu' : 'menu-item' }} flex items-center gap-4 px-4 py-3 rounded-xl text-[17px] font-light text-white transition-all">
                <img src="{{ asset('img/mater.svg') }}" alt="Materi Pembelajaran" class="w-6 h-6 object-contain shrink-0">
                <span class="sidebar-text">Materi Pembelajaran</span>
            </a>

            <a href="{{ route('guru.absensi') }}" class="{{ request()->routeIs('guru.absensi') ? 'active-menu' : 'menu-item' }} flex items-center gap-4 px-4 py-3 rounded-xl text-[17px] font-light text-white transition-all">
                <img src="{{ asset('img/absen.svg') }}" alt="Absensi Digital" class="w-6 h-6 object-contain shrink-0">
                <span class="sidebar-text">Absensi Digital</span>
            </a>

            <a href="#" class="{{ request()->routeIs('guru.jadwal') ? 'active-menu' : 'menu-item' }} flex items-center gap-4 px-4 py-3 rounded-xl text-[17px] font-light text-white transition-all">
                <img src="{{ asset('img/jadwal.svg') }}" alt="Jadwal Mengajar" class="w-6 h-6 object-contain shrink-0">
                <span class="sidebar-text">Jadwal Mengajar</span>
            </a>

            <a href="#" class="{{ request()->routeIs('guru.tugas') ? 'active-menu' : 'menu-item' }} flex items-center gap-4 px-4 py-3 rounded-xl text-[17px] font-light text-white transition-all">
                <img src="{{ asset('img/tugas.svg') }}" alt="Tugas & Penilaian" class="w-6 h-6 object-contain shrink-0">
                <span class="sidebar-text whitespace-nowrap">Tugas & Penilaian</span>
            </a>

            <a href="#" class="{{ request()->routeIs('guru.kelas') ? 'active-menu' : 'menu-item' }} flex items-center gap-4 px-4 py-3 rounded-xl text-[17px] font-light text-white transition-all">
                <img src="{{ asset('img/kelas.svg') }}" alt="Kelas Saya" class="w-6 h-6 object-contain shrink-0">
                <span class="sidebar-text">Kelas Saya</span>
            </a>

            <a href="#" class="{{ request()->routeIs('guru.pesan') ? 'active-menu' : 'menu-item' }} flex items-center gap-4 px-4 py-3 rounded-xl text-[17px] font-light text-white transition-all">
                <img src="{{ asset('img/pesan.svg') }}" alt="Pesan" class="w-6 h-6 object-contain shrink-0">
                <span class="sidebar-text">Pesan</span>
            </a>
            
        </nav>

        <!-- Lainnya Section -->
        <div class="mt-10 mb-3 px-4">
            <span class="sidebar-text text-[14px] font-normal tracking-wider text-white/90">LAINNYA</span>
        </div>

        <nav class="flex flex-col gap-2">
            <a href="#" class="{{ request()->routeIs('guru.pengaturan') ? 'active-menu' : 'menu-item' }} flex items-center gap-4 px-4 py-3 rounded-xl text-[17px] font-light text-white transition-all">
                <img src="{{ asset('img/pengaturan.svg') }}" alt="Pengaturan" class="w-6 h-6 object-contain shrink-0">
                <span class="sidebar-text">Pengaturan</span>
            </a>

            <a href="#" class="{{ request()->routeIs('guru.bantuan') ? 'active-menu' : 'menu-item' }} flex items-center gap-4 px-4 py-3 rounded-xl text-[17px] font-light text-white transition-all">
                <img src="{{ asset('img/bantuan.svg') }}" alt="Bantuan" class="w-6 h-6 object-contain shrink-0">
                <span class="sidebar-text">Bantuan</span>
            </a>
        </nav>

    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 bg-[#E9F2FF] text-[#111827] flex flex-col min-h-screen w-full overflow-x-hidden">
        
        <!-- Header dipanggil dari file partials agar rapi -->
        @include('guru.partials.header')

        <!-- Dynamic Content -->
        <div class="flex-1 overflow-y-auto">
            @yield('content')
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');
            const sidebarTexts = document.querySelectorAll('.sidebar-text');
            const logoE = document.getElementById('logoE');

            if(sidebarToggle && sidebar) {
                sidebarToggle.addEventListener('click', () => {
                    // Toggle width of sidebar
                    sidebar.classList.toggle('w-[260px]');
                    sidebar.classList.toggle('w-[90px]');
                    
                    // Toggle padding
                    sidebar.classList.toggle('px-6');
                    sidebar.classList.toggle('px-3');
                    
                    // Show or hide text labels
                    sidebarTexts.forEach(text => {
                        text.classList.toggle('hidden');
                    });
                    
                    // Show or hide the initial 'E' for the logo when collapsed
                    logoE.classList.toggle('hidden');
                    
                    // Center the icons when collapsed
                    document.querySelectorAll('.menu-item, .active-menu').forEach(item => {
                        item.classList.toggle('px-4');
                        item.classList.toggle('justify-center');
                    });

                    // Update toggle icon
                    const toggleIconPath = document.querySelector('#toggleIcon path');
                    if (sidebar.classList.contains('w-[90px]')) {
                        // is closed (points right)
                        toggleIconPath.setAttribute('d', 'M9 5l7 7-7 7');
                        // Center the button in closed state
                        document.getElementById('logoArea').classList.replace('px-2', 'px-0');
                        document.getElementById('logoArea').classList.replace('justify-between', 'justify-center');
                    } else {
                        // is open (points left)
                        toggleIconPath.setAttribute('d', 'M15 19l-7-7 7-7');
                        document.getElementById('logoArea').classList.replace('px-0', 'px-2');
                        document.getElementById('logoArea').classList.replace('justify-center', 'justify-between');
                    }
                });
            }
        });
    </script>
</body>
</html>
