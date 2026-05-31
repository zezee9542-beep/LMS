<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Leaderboard - Nusantara Belajar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        roboto: ['Roboto', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #F4F8FD;
            min-height: 100vh;
            color: #111827;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .hero-gradient {
            background: linear-gradient(180deg, #4A81F6 0%, #76A5F7 35%, #D4E2F9 70%, #F4F8FD 100%);
            width: 100%;
        }

        .role-badge {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.4);
            color: white;
            padding: 6px 16px;
            border-radius: 8px; /* di screenshot terlihat kotak melengkung seperti badge di hero */
            font-size: 14px;
            font-weight: 300;
            display: inline-block;
            margin-bottom: 16px;
        }

        .title-text {
            color: white;
            font-size: 64px;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin-bottom: 40px;
            text-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
        }

        /* ukuran card disamakan dengan feature-card landing page (378x350) */
        .feature-card {
            background: #FFFFFF;
            border-radius: 20px;
            padding: 32px;
            width: 378px;
            height: 350px;
            box-shadow: 0 10px 30px rgba(0, 88, 255, 0.1);
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .icon-box {
            width: 56px;
            height: 56px;
            background: #9BB8EA; /* warna biru muda seperti di screenshot */
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
            color: #405776;
        }

        .icon-box svg {
            width: 32px;
            height: 32px;
        }

        .card-title {
            font-size: 24px;
            font-weight: 700;
            color: #000000;
            margin-bottom: 8px;
            font-family: 'Roboto', sans-serif;
        }

        .card-desc {
            font-size: 15px;
            color: #4B5563;
            margin-bottom: 24px;
            line-height: 1.5;
        }

        .check-list {
            list-style: none;
            padding: 0;
            margin: 0;
            width: 100%;
        }

        .check-list li {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
            font-size: 16px;
            color: #374151;
        }

        .check-icon {
            width: 24px;
            height: 24px;
            background: #A5BEEB;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2563EB;
            flex-shrink: 0;
        }
        
        .check-icon svg {
            width: 14px;
            height: 14px;
        }

        .navbar-container {
            width: 100%;
            padding: 2rem 3rem;
            display: flex;
            justify-content: flex-start;
            max-w-[1250px];
            margin: 0 auto;
        }
    </style>
</head>
<body class="font-roboto antialiased w-full">
    <div class="hero-gradient pb-20 w-full flex flex-col items-center">
        <!-- Navbar (Back to Home) -->
        <div class="navbar-container">
        <a href="{{ url('/') }}" class="text-white hover:underline flex items-center gap-2 font-medium">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Beranda
        </a>
    </div>

    <main class="max-w-[1250px] mx-auto px-12 pt-4 pb-20 w-full flex flex-col items-start md:items-start">
        <div class="w-full text-left mb-6">
            <div class="role-badge border border-white/40 bg-white/10 backdrop-blur-md rounded-xl px-4 py-1.5">Role-Base Experience</div>
            <h1 class="title-text font-roboto">Dirancang Untuk Semua</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 justify-items-center w-full">
            <!-- Guru -->
            <div class="feature-card">
                <div class="icon-box">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14v7" />
                    </svg>
                </div>
                <h3 class="card-title">Untuk Guru</h3>
                <p class="card-desc">Kelola kelas tanpa ribet, fokus mengajar.</p>
                <ul class="check-list">
                    <li>
                        <div class="check-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        Absensi otomatis
                    </li>
                    <li>
                        <div class="check-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        Koreksi tugas cepat
                    </li>
                    <li>
                        <div class="check-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        Analitik progres kelas
                    </li>
                </ul>
            </div>

            <!-- Siswa -->
            <div class="feature-card">
                <div class="icon-box">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h3 class="card-title">Untuk Siswa</h3>
                <p class="card-desc">Belajar seru, kapan saja, di mana saja.</p>
                <ul class="check-list">
                    <li>
                        <div class="check-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        Akses materi offline
                    </li>
                    <li>
                        <div class="check-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        Badge dan Leaderboard
                    </li>
                    <li>
                        <div class="check-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        Notifikasi tugas real-time
                    </li>
                </ul>
            </div>

            <!-- Admin -->
            <div class="feature-card">
                <div class="icon-box">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <h3 class="card-title">Untuk Admin</h3>
                <p class="card-desc">Kontrol penuh sekolah dari satu panel.</p>
                <ul class="check-list">
                    <li>
                        <div class="check-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        Laporan sekolah lengkap
                    </li>
                    <li>
                        <div class="check-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        Manajemen pengguna
                    </li>
                    <li>
                        <div class="check-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        Export data Excel / PDF
                    </li>
                </ul>
            </div>
        </div>
    </main>
    </div>

    <!-- White Background Section (Statistik, Testimoni, Leaderboard) -->
    <section class="w-full bg-white flex flex-col items-center">
        <div class="w-full max-w-[1200px] mx-auto px-4 md:px-8 flex flex-col items-center pb-32">

            <!-- NEW SECTION: Statistik EduSmart -->
            <div class="w-full mt-12 flex flex-col items-start font-roboto">
                <!-- Badge -->
                <div class="bg-[#4070D4] text-white px-5 py-2.5 rounded-xl flex items-center gap-2 mb-3 shadow-sm">
                    <img src="{{ asset('img/love.svg') }}" alt="Love" style="filter: brightness(0) invert(1);" class="w-5 h-5 object-contain">
                    <span class="font-normal text-[15px]">Dipercaya Ribuan Sekolah</span>
                </div>

                <!-- Title -->
                <h2 class="text-[44px] font-bold text-black mb-5 tracking-tight">Statistik EduSmart</h2>

                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 w-full mb-5">
                    <!-- Stat Card 1 -->
                    <div class="bg-white rounded-[20px] p-6 flex flex-col items-center justify-center shadow-[0_4px_20px_rgba(0,0,0,0.03)] border border-gray-100">
                        <div class="text-[#4070D4] text-[56px] font-medium leading-none mb-2 tracking-tight">10k+</div>
                        <div class="text-[#000000] text-[18px] font-medium text-center tracking-tighter">Siswa Aktif</div>
                    </div>
                    <!-- Stat Card 2 -->
                    <div class="bg-white rounded-[20px] p-6 flex flex-col items-center justify-center shadow-[0_4px_20px_rgba(0,0,0,0.03)] border border-gray-100">
                        <div class="text-[#4070D4] text-[56px] font-medium leading-none mb-2 tracking-tight">480+</div>
                        <div class="text-[#000000] text-[18px] font-medium text-center tracking-tighter">Sekolah Terdaftar</div>
                    </div>
                    <!-- Stat Card 3 -->
                    <div class="bg-white rounded-[20px] p-6 flex flex-col items-center justify-center shadow-[0_4px_20px_rgba(0,0,0,0.03)] border border-gray-100">
                        <div class="text-[#4070D4] text-[56px] font-medium leading-none mb-2 tracking-tight">98%</div>
                        <div class="text-[#000000] text-[18px] font-medium text-center tracking-tighter">Kepuasan Pengguna</div>
                    </div>
                    <!-- Stat Card 4 -->
                    <div class="bg-white rounded-[20px] p-6 flex flex-col items-center justify-center shadow-[0_4px_20px_rgba(0,0,0,0.03)] border border-gray-100">
                        <div class="text-[#4070D4] text-[56px] font-medium leading-none mb-2 tracking-tight">2.4M+</div>
                        <div class="text-[#000000] text-[18px] font-medium text-center tracking-tighter">Tugas Diselesaikan</div>
                    </div>
                </div>

                <!-- Testimonials Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 w-full">
                    <!-- Testimonial Card 1 -->
                    <div class="bg-white rounded-[20px] p-6 shadow-[0_4px_20px_rgba(0,0,0,0.03)] border border-gray-100 flex flex-col">
                        <div class="flex gap-1 mb-4 text-[#4070D4]">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        </div>
                        <p class="text-[#374151] text-[15px] leading-relaxed mb-6 font-normal">
                            "Awalnya ragu pakai LMS baru, tapi EduSmart mengubah segalanya. Interface-nya ramah banget buat guru senior. Nilai siswa bisa langsung otomatis terekap, hemat waktu berjam-jam!"
                        </p>
                        <div class="flex items-center gap-4 mt-auto">
                            <div class="w-12 h-12 rounded-[14px] bg-[#FEF3C7] text-[#92400E] flex items-center justify-center font-bold text-xl">
                                SR
                            </div>
                            <div>
                                <div class="text-[#111827] font-normal text-[16px]">Siti Rahmawati, S.Pd</div>
                                <div class="text-[#6B7280] text-[14px] font-normal">Guru Matematika - SMAN 1 Jakarta</div>
                            </div>
                        </div>
                    </div>
                    <!-- Testimonial Card 2 -->
                    <div class="bg-white rounded-[20px] p-6 shadow-[0_4px_20px_rgba(0,0,0,0.03)] border border-gray-100 flex flex-col">
                        <div class="flex gap-1 mb-4 text-[#4070D4]">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        </div>
                        <p class="text-[#374151] text-[15px] leading-relaxed mb-6 font-normal">
                            "Siswa saya jauh lebih semangat belajar sejak ada leaderboard. Mereka berlomba naik peringkat, bukan cuma kejar nilai. Luar biasa efektif!"
                        </p>
                        <div class="flex items-center gap-4 mt-auto">
                            <div class="w-12 h-12 rounded-[14px] bg-[#AABBE0] text-[#405776] flex items-center justify-center font-bold text-xl">
                                AP
                            </div>
                            <div>
                                <div class="text-[#111827] font-normal text-[16px]">Ahmad Prasetyo, S.Kom</div>
                                <div class="text-[#6B7280] text-[14px] font-normal">Guru TIK - SMK Negeri 2 Malang</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Leaderboard Section -->
            <div class="w-full bg-white pt-24 flex flex-col font-roboto">
                <!-- Title -->
                <h2 class="text-[48px] md:text-[56px] font-light text-[#1A1A1A] tracking-tighter mb-20 text-left">Leaderboard</h2>

                <div class="w-full flex flex-col items-center">
                    <!-- Podium -->
                    <div class="flex items-end justify-center gap-6 md:gap-12 mb-20">
                        
                        <!-- 2nd Place -->
                        <div class="flex flex-col items-center">
                            <div class="flex flex-col items-center mb-3">
                                <div class="w-16 h-16 rounded-full bg-[#EAEAEA] flex items-center justify-center shadow-sm relative z-10 border border-white">
                                    <div class="w-12 h-12 rounded-full bg-[#7C7C7C] flex items-center justify-center">
                                        <svg viewBox="0 0 24 24" fill="currentColor" class="w-8 h-8 text-[#EAEAEA]"><path fill-rule="evenodd" d="M12 2.25c-2.485 0-4.5 2.015-4.5 4.5s2.015 4.5 4.5 4.5 4.5-2.015 4.5-4.5-2.015-4.5-4.5-4.5zM6 18.75a8.25 8.25 0 0112 0c-1.954 1.83-4.75 3-6 3s-4.046-1.17-6-3z" clip-rule="evenodd" /></svg>
                                    </div>
                                </div>
                                <div class="text-[18px] font-medium text-black mt-2 leading-tight tracking-tight">Joko</div>
                                <div class="text-[13px] text-[#7A7A7A] mt-0.5 tracking-tight">320 XP</div>
                            </div>
                            <!-- 2nd Block -->
                            <div class="w-[120px] md:w-[150px] h-[160px] relative">
                                <div class="absolute top-0 left-0 w-full h-[32px] bg-[#EEEEEE] z-10 shadow-[inset_0_-2px_4px_rgba(0,0,0,0.02),0_2px_4px_rgba(0,0,0,0.05)]"></div>
                                <div class="absolute top-[32px] left-0 w-full h-[calc(100%-32px)] bg-gradient-to-b from-[#E2E2E2] to-white z-0 flex justify-center pt-6">
                                    <span class="text-[36px] text-[#7A7A7A] font-light tracking-tighter">2nd</span>
                                </div>
                            </div>
                        </div>

                        <!-- 1st Place -->
                        <div class="flex flex-col items-center">
                            <!-- Crown -->
                            <svg class="w-10 h-10 text-[#7C7C7C] -mb-1 relative z-20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M5 19h14v2H5v-2zm7-14.5c.8 0 1.5.7 1.5 1.5 0 .5-.2.9-.6 1.2l3.6 3.1 1.4-6.3c-.5-.1-.9-.6-.9-1.2 0-.8.7-1.5 1.5-1.5S20 2 20 2.8c0 .6-.4 1.1-.9 1.2l-2.4 10.5H7.3L4.9 4C4.4 3.9 4 3.4 4 2.8 4 2 4.7 1.3 5.5 1.3S7 2 7 2.8c0 .6-.4 1.1-.9 1.2L7.5 10.3l3.6-3.1c-.4-.3-.6-.7-.6-1.2 0-.8.7-1.5 1.5-1.5z"/>
                            </svg>
                            <div class="flex flex-col items-center mb-3">
                                <div class="w-20 h-20 rounded-full bg-[#EAEAEA] flex items-center justify-center shadow-sm relative z-10 border border-white">
                                    <div class="w-16 h-16 rounded-full bg-[#7C7C7C] flex items-center justify-center">
                                        <svg viewBox="0 0 24 24" fill="currentColor" class="w-10 h-10 text-[#EAEAEA]"><path fill-rule="evenodd" d="M12 2.25c-2.485 0-4.5 2.015-4.5 4.5s2.015 4.5 4.5 4.5 4.5-2.015 4.5-4.5-2.015-4.5-4.5-4.5zM6 18.75a8.25 8.25 0 0112 0c-1.954 1.83-4.75 3-6 3s-4.046-1.17-6-3z" clip-rule="evenodd" /></svg>
                                    </div>
                                </div>
                                <div class="text-[20px] font-medium text-black mt-2 leading-tight tracking-tight">Aries</div>
                                <div class="text-[14px] text-[#7A7A7A] mt-0.5 tracking-tight">340 XP</div>
                            </div>
                            <!-- 1st Block -->
                            <div class="w-[140px] md:w-[170px] h-[220px] relative">
                                <div class="absolute top-0 left-0 w-full h-[32px] bg-[#EEEEEE] z-10 shadow-[inset_0_-2px_4px_rgba(0,0,0,0.02),0_2px_4px_rgba(0,0,0,0.05)]"></div>
                                <div class="absolute top-[32px] left-0 w-full h-[calc(100%-32px)] bg-gradient-to-b from-[#E2E2E2] to-white z-0 flex justify-center pt-8">
                                    <span class="text-[42px] text-[#7A7A7A] font-light tracking-tighter">1st</span>
                                </div>
                            </div>
                        </div>

                        <!-- 3rd Place -->
                        <div class="flex flex-col items-center">
                            <div class="flex flex-col items-center mb-3">
                                <div class="w-16 h-16 rounded-full bg-[#EAEAEA] flex items-center justify-center shadow-sm relative z-10 border border-white">
                                    <div class="w-12 h-12 rounded-full bg-[#7C7C7C] flex items-center justify-center">
                                        <svg viewBox="0 0 24 24" fill="currentColor" class="w-8 h-8 text-[#EAEAEA]"><path fill-rule="evenodd" d="M12 2.25c-2.485 0-4.5 2.015-4.5 4.5s2.015 4.5 4.5 4.5 4.5-2.015 4.5-4.5-2.015-4.5-4.5-4.5zM6 18.75a8.25 8.25 0 0112 0c-1.954 1.83-4.75 3-6 3s-4.046-1.17-6-3z" clip-rule="evenodd" /></svg>
                                    </div>
                                </div>
                                <div class="text-[18px] font-medium text-black mt-2 leading-tight tracking-tight">Nanda</div>
                                <div class="text-[13px] text-[#7A7A7A] mt-0.5 tracking-tight">310 XP</div>
                            </div>
                            <!-- 3rd Block -->
                            <div class="w-[120px] md:w-[150px] h-[150px] relative">
                                <div class="absolute top-0 left-0 w-full h-[32px] bg-[#EEEEEE] z-10 shadow-[inset_0_-2px_4px_rgba(0,0,0,0.02),0_2px_4px_rgba(0,0,0,0.05)]"></div>
                                <div class="absolute top-[32px] left-0 w-full h-[calc(100%-32px)] bg-gradient-to-b from-[#E2E2E2] to-white z-0 flex justify-center pt-6">
                                    <span class="text-[36px] text-[#7A7A7A] font-light tracking-tighter">3rd</span>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Pill List -->
                    <div class="flex flex-col gap-6 w-full max-w-[500px]">
                        <!-- Row 4: Khoirul -->
                        <div class="flex items-center justify-between px-8 py-5 rounded-full bg-gradient-to-b from-[#F4F4F4] to-[#E6E6E6] shadow-[0_8px_15px_rgba(0,0,0,0.05),inset_0_1px_1px_rgba(255,255,255,1)] border border-[#E0E0E0]">
                            <div class="flex items-center gap-5">
                                <div class="w-14 h-14 rounded-full bg-[#EAEAEA] flex items-center justify-center border border-[#D0D0D0] relative">
                                    <div class="w-11 h-11 rounded-full bg-[#7C7C7C] flex items-center justify-center">
                                        <svg viewBox="0 0 24 24" fill="currentColor" class="w-7 h-7 text-[#EAEAEA]"><path fill-rule="evenodd" d="M12 2.25c-2.485 0-4.5 2.015-4.5 4.5s2.015 4.5 4.5 4.5 4.5-2.015 4.5-4.5-2.015-4.5-4.5-4.5zM6 18.75a8.25 8.25 0 0112 0c-1.954 1.83-4.75 3-6 3s-4.046-1.17-6-3z" clip-rule="evenodd" /></svg>
                                    </div>
                                </div>
                                <span class="text-[20px] font-normal text-[#1A1A1A] tracking-tighter">Khoirul</span>
                            </div>
                            <span class="text-[20px] text-[#1A1A1A] font-normal tracking-tighter">300 XP</span>
                        </div>

                        <!-- Row 5: Bambang -->
                        <div class="flex items-center justify-between px-8 py-5 rounded-full bg-gradient-to-b from-[#F4F4F4] to-[#E6E6E6] shadow-[0_8px_15px_rgba(0,0,0,0.05),inset_0_1px_1px_rgba(255,255,255,1)] border border-[#E0E0E0]">
                            <div class="flex items-center gap-5">
                                <div class="w-14 h-14 rounded-full bg-[#EAEAEA] flex items-center justify-center border border-[#D0D0D0] relative">
                                    <div class="w-11 h-11 rounded-full bg-[#7C7C7C] flex items-center justify-center">
                                        <svg viewBox="0 0 24 24" fill="currentColor" class="w-7 h-7 text-[#EAEAEA]"><path fill-rule="evenodd" d="M12 2.25c-2.485 0-4.5 2.015-4.5 4.5s2.015 4.5 4.5 4.5 4.5-2.015 4.5-4.5-2.015-4.5-4.5-4.5zM6 18.75a8.25 8.25 0 0112 0c-1.954 1.83-4.75 3-6 3s-4.046-1.17-6-3z" clip-rule="evenodd" /></svg>
                                    </div>
                                </div>
                                <span class="text-[20px] font-normal text-[#1A1A1A] tracking-tighter">Bambang</span>
                            </div>
                            <span class="text-[20px] text-[#1A1A1A] font-normal tracking-tighter">280 XP</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
    </main>
</body>
</html>
