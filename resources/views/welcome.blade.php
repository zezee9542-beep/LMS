<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nusantara Belajar</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Roboto:wght@300;400;500;700&display=swap"
        rel="stylesheet">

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
        }

        .hero-gradient {
            background: linear-gradient(180deg, #4A81F6 0%, #76A5F7 35%, #D4E2F9 70%, #F4F8FD 100%);
            color: white;
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .glass-button {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 12px;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .text-shadow-hero {
            text-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
        }

        .card {
            background: #FFFFFF;
            border: 2px solid #4070D4;
            border-radius: 11px;
            box-shadow: 0 10px 30px rgba(74, 129, 246, 0.15);
        }

        .large-card {
            border-radius: 11px;
        }

        .progress-track {
            background: #AABBE0;
            border-radius: 999px;
            height: 6px;
            overflow: hidden;
        }

        .progress-fill {
            background: #0058FF;
            border-radius: 999px;
            height: 100%;
        }

        .card-label {
            color: #637A99;
            font-size: 11px;
            font-weight: 600;
        }

        .card-value {
            color: #405776;
            font-size: 36px;
            font-weight: 500;
            line-height: 1;
            letter-spacing: -0.02em;
        }

        /* Feature Cards */
        .feature-card {
            background: #FFFFFF;
            border: 1px solid #8694A8;
            border-radius: 11px;
            padding: 28px;
            width: 378px;
            height: 350px;
            box-shadow: 0 10px 30px rgba(0, 88, 255, 0.03);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .feature-card:hover {
            box-shadow: 0 15px 35px rgba(0, 88, 255, 0.08);
            transform: translateY(-4px);
            border-color: #4070D4;
        }

        .feature-icon-box {
            width: 50px;
            height: 50px;
            background: #4070D4;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            margin-bottom: 20px;
            padding: 12px;
        }

        .feature-badge {
            background: #4070D4;
            color: white;
            padding: 7px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            display: inline-block;
            margin-top: 24px;
        }
    </style>
</head>

<body class="font-sans antialiased text-[#111827]">

    <div class="hero-gradient pb-20">
        <header class="w-full pt-8 pb-4 px-12 flex justify-center">
            <div class="max-w-[1250px] w-full flex justify-between items-center font-roboto">

                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <img src="{{ asset('img/logo.svg') }}" alt="Nusantara Belajar" class="w-10 h-10 object-contain">
                    <span class="font-normal text-[20px] tracking-tight text-white">Nusantara Belajar</span>
                </div>

                <!-- Navbar -->
                <nav
                    class="hidden md:flex w-[410px] h-[50px] bg-white/10 border border-white/40 rounded-[12px] justify-between items-center px-6 backdrop-blur-xl shadow-sm">
                    <a href="#" class="text-white text-[15px] font-normal">Beranda</a>
                    <a href="{{ route('leaderboard') }}" class="text-white text-[15px] font-normal">Leaderboard</a>
                    <a href="#" class="text-white text-[15px] font-normal">Kelas</a>
                    <a href="#" class="text-white text-[15px] font-normal">E-learning</a>
                </nav>

                <!-- Daftar Button -->
                <a href="{{ route('login') }}"
                    class="bg-[#0058FF] text-white px-8 py-2.5 rounded-[12px] font-medium text-[15px] hover:bg-blue-700 transition inline-block text-center">
                    Daftar
                </a>
            </div>
        </header>

        <main
            class="max-w-[1250px] mx-auto px-12 mt-24 flex flex-col lg:flex-row gap-16 justify-between items-center lg:items-start">

            <div class="flex-1 pt-6 max-w-xl">
                <div class="flex items-center justify-center w-[180px] h-[39px] bg-white/10 border border-white/40 backdrop-blur-xl rounded-[12px] mb-8 shadow-sm">
                    <span class="text-white text-[14px] font-light tracking-wide">LMS #1 di Indonesia</span>
                </div>

                <h1 class="text-[64px] leading-[1] font-bold tracking-tighter text-white text-shadow-hero mb-6">
                    Revolusi Cara Belajar<br>Di Era Digital
                </h1>

                <p class="text-[17px] text-white font-light leading-relaxed mb-10">
                    Platform manajemen belajar modern untuk guru,<br>siswa, dan admin sekolah — cerdas, cepat, dan
                    menyenangkan.
                </p>

                <div class="flex items-center gap-4 mb-20">
                    <button
                        class="glass-button text-white px-6 py-2.5 rounded-xl font-normal text-sm hover:bg-white/20 transition">
                        Mulai Sekarang
                    </button>
                    <button
                        class="glass-button text-white px-6 py-2.5 rounded-xl font-normal text-sm hover:bg-white/20 transition flex items-center gap-2">
                        <img src="{{ asset('img/icon-play.svg') }}" alt="Play" class="w-3 h-3 object-contain">
                        Mulai Sekarang
                    </button>
                </div>

                <div class="flex items-center gap-6 text-black">
                    <div>
                        <div class="text-[48px] font-bold leading-none mb-1 tracking-tighter">10k+</div>
                        <div class="text-[#3261A7] font-medium text-[15px]">Siswa Aktif</div>
                    </div>
                    <div class="w-[1px] h-12 bg-[#9FB6E1]"></div>
                    <div>
                        <div class="text-[48px] font-bold leading-none mb-1 tracking-tighter">480+</div>
                        <div class="text-[#3261A7] font-medium text-[15px]">Sekolah</div>
                    </div>
                    <div class="w-[1px] h-12 bg-[#9FB6E1]"></div>
                    <div>
                        <div class="text-[48px] font-bold leading-none mb-1 tracking-tighter">98%</div>
                        <div class="text-[#3261A7] font-medium text-[15px]">Kepuasan Guru</div>
                    </div>
                </div>
            </div>

            <div class="flex gap-4 relative shrink-0">

                <div class="flex flex-col gap-4">

                    <div class="card w-[170px] h-[95px] p-4 flex flex-col justify-between">
                        <div>
                            <div class="card-label mb-1">Pengerjaan Tugas</div>
                            <div class="card-value">76%</div>
                        </div>
                        <div class="progress-track w-full mt-2">
                            <div class="progress-fill" style="width: 76%;"></div>
                        </div>
                    </div>

                    <div class="card w-[170px] h-[95px] p-4 flex items-center justify-between">
                        <div class="flex flex-col">
                            <div class="card-label mb-1">Kelas Aktif</div>
                            <div class="card-value">8</div>
                        </div>
                        <div class="w-11 h-11 rounded-xl bg-[#A5BEEB] flex items-center justify-center overflow-hidden">
                            <img src="{{ asset('img/kelasaktif.svg') }}" alt="Kelas" class="w-6 h-6 object-contain">
                        </div>
                    </div>

                    <div class="card w-[170px] h-[95px] p-4 flex items-center justify-between">
                        <div class="flex flex-col">
                            <div class="card-label mb-1">Materi Terbaru</div>
                            <div class="card-value">5</div>
                        </div>
                        <div class="w-11 h-11 rounded-xl bg-[#A5BEEB] flex items-center justify-center overflow-hidden">
                            <img src="{{ asset('img/materi.svg') }}" alt="Materi" class="w-6 h-6 object-contain">
                        </div>
                    </div>

                </div>

                <div class="card large-card w-[310px] h-[400px] flex flex-col p-6">
                    <h3 class="text-xl font-bold text-black tracking-tight mb-4">Materi Populer</h3>

                    <div
                        class="w-full h-[180px] rounded-xl bg-[#A5BEEB] flex items-center justify-center mb-5 overflow-hidden relative">
                        <img src="{{ asset('img/buku.svg') }}" alt="Materi Populer"
                            class="w-4/5 object-contain scale-110 translate-y-2">
                    </div>

                    <div class="flex flex-col flex-1 justify-between">
                        <div>
                            <h4 class="text-[17px] font-medium text-[#405776] mb-2 tracking-tight">Matematika - Aljabar
                            </h4>
                            <div class="flex items-center gap-3 w-full">
                                <div class="progress-track flex-1">
                                    <div class="progress-fill" style="width: 60%;"></div>
                                </div>
                                <span class="text-[13px] font-medium text-[#405776]">60%</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between mt-4">
                            <div class="flex flex-col gap-2 flex-1 mr-4">
                                <div class="h-2.5 w-full bg-[#A5BEEB] rounded-full"></div>
                                <div class="h-2.5 w-3/4 bg-[#A5BEEB] rounded-full"></div>
                            </div>
                            <button
                                class="bg-[#4070D4] text-white w-[143px] h-[59px] rounded-xl text-[15px] font-medium hover:bg-blue-700 transition flex items-center justify-center shrink-0">
                                Lanjutkan
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- Fitur Unggulan Section -->
    <section class="max-w-[1250px] mx-auto px-12 py-20 text-[#111827]">

        <div class="flex flex-col md:flex-row justify-between items-end mb-14">
            <div>
                <!-- Badge -->
                <div
                    class="inline-flex items-center gap-2 bg-[#4070D4] text-white px-3.5 py-2 rounded-lg text-sm font-medium mb-5">
                    <img src="{{ asset('img/icon-badge.svg') }}" alt="Badge" class="w-4 h-4 object-contain">
                    Fitur Unggulan
                </div>

                <h2 class="text-[44px] font-bold leading-[1.1] tracking-tighter mb-3">
                    Semua Yang Dibutuhkan<br>Ada di Sini
                </h2>
                <p class="text-[#6B7280] text-[17px] font-normal">
                    Ekosistem pendidikan digital terlengkap untuk Indonesia.
                </p>
            </div>

            <button
                class="bg-[#4070D4] text-white px-6 py-2.5 rounded-lg font-medium text-[15px] hover:bg-blue-600 transition shadow-sm mb-3">
                Lihat Semua Fitur
            </button>
        </div>

        <!-- Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-10 justify-items-center">

            <!-- Card 1 -->
            <div class="feature-card">
                <div class="feature-icon-box overflow-hidden">
                    <img src="{{ asset('img/real_time.svg') }}" alt="Real-Time Analytics"
                        class="w-full h-full object-contain">
                </div>
                <h3 class="text-[22px] font-bold tracking-tight mb-2">Real-Time Analytics</h3>
                <p class="text-[#6B7280] text-[15px] leading-relaxed">
                    Pantau progres siswa lewat grafik interaktif yang mudah dipahami.
                </p>
                <div class="mt-auto pt-2">
                    <div class="feature-badge">Untuk Guru</div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="feature-card">
                <div class="feature-icon-box overflow-hidden">
                    <img src="{{ asset('img/gamifikasi.svg') }}" alt="Gamification"
                        class="w-full h-full object-contain">
                </div>
                <h3 class="text-[22px] font-bold tracking-tight mb-2">Gamification</h3>
                <p class="text-[#6B7280] text-[15px] leading-relaxed">
                    Badge, XP, dan leaderboard yang bikin siswa semangat belajar tiap hari.
                </p>
                <div class="mt-auto pt-2">
                    <div class="feature-badge">Untuk Siswa</div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="feature-card">
                <div class="feature-icon-box overflow-hidden">
                    <img src="{{ asset('img/exam.svg') }}" alt="Integrated Exams" class="w-full h-full object-contain">
                </div>
                <h3 class="text-[22px] font-bold tracking-tight mb-2">Integrated Exams</h3>
                <p class="text-[#6B7280] text-[15px] leading-relaxed">
                    Buat dan kelola ujian dengan sistem keamanan modern dan auto-grading.
                </p>
                <div class="mt-auto pt-2">
                    <div class="feature-badge">Anti Kecurangan</div>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="feature-card">
                <div class="feature-icon-box overflow-hidden">
                    <img src="{{ asset('img/calendar.svg') }}" alt="Manajemen Kelas"
                        class="w-full h-full object-contain">
                </div>
                <h3 class="text-[22px] font-bold tracking-tight mb-2">Manajemen Kelas</h3>
                <p class="text-[#6B7280] text-[15px] leading-relaxed">
                    Jadwal otomatis, absensi digital, dan pengumuman kelas dalam satu klik.
                </p>
                <div class="mt-auto pt-2">
                    <div class="feature-badge">Otomatis</div>
                </div>
            </div>

            <!-- Card 5 -->
            <div class="feature-card">
                <div class="feature-icon-box overflow-hidden">
                    <img src="{{ asset('img/vidio.svg') }}" alt="Video Learning" class="w-full h-full object-contain">
                </div>
                <h3 class="text-[22px] font-bold tracking-tight mb-2">Video Learning</h3>
                <p class="text-[#6B7280] text-[15px] leading-relaxed">
                    Streaming materi video HD dengan progress tracking otomatis siswa.
                </p>
                <div class="mt-auto pt-2">
                    <div class="feature-badge">HD Streaming</div>
                </div>
            </div>

            <!-- Card 6 -->
            <div class="feature-card">
                <div class="feature-icon-box overflow-hidden">
                    <img src="{{ asset('img/admin.svg') }}" alt="Admin Dashboard" class="w-full h-full object-contain">
                </div>
                <h3 class="text-[22px] font-bold tracking-tight mb-2">Admin Dashboard</h3>
                <p class="text-[#6B7280] text-[15px] leading-relaxed">
                    Laporan seluruh sekolah dalam satu panel pusat — export mudah.
                </p>
                <div class="mt-auto pt-2">
                    <div class="feature-badge">Untuk Admin</div>
                </div>
            </div>

        </div>

    </section>

</body>

</html>