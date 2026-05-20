<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Nusantara Belajar</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</head>
<body class="antialiased bg-[#0A1A3A] min-h-screen">
    <div class="min-h-screen flex w-full overflow-hidden">
        
        <!-- Left Side: Form Section -->
        <div class="w-full md:w-5/12 lg:w-[45%] bg-[#0A1A3A] flex flex-col justify-center items-center px-6 py-12 sm:px-10 lg:px-16 z-10 shadow-2xl relative">
            <div class="w-full max-w-[419px] animate-fade-in-up">
                
                <!-- Back Link -->
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-[13px] text-[#A0B0D0] hover:text-white mb-8 transition-colors group">
                    <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Beranda
                </a>

                <!-- Headers -->
                <h2 class="text-[13px] text-gray-300 mb-1 tracking-wide">Masuk ke Akun</h2>
                <h1 class="text-[32px] font-semibold text-white mb-1 tracking-tight leading-tight">Login ke Nusantara Belajar</h1>
                <p class="text-[13px] text-gray-400 mb-8">Pilih peran Anda untuk melanjutkan</p>

                <!-- Validation Errors Alert -->
                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-950/40 border border-red-500/50 rounded-[11px] text-red-200 text-[13px] flex items-start gap-3">
                        <svg class="w-5 h-5 text-red-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        <div>
                            <span class="font-semibold block mb-0.5">Terjadi kesalahan:</span>
                            <ul class="list-disc list-inside space-y-0.5 opacity-90">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <!-- Role Selection -->
                <div class="flex gap-3 w-full mb-7">
                    <!-- Siswa (Active) -->
                    <button type="button" id="role-siswa" class="flex-1 h-[110px] flex flex-col items-center justify-center rounded-[11px] bg-[#0F53DF] border border-[#2563EB] hover:bg-[#1D4ED8] transition-all group cursor-pointer text-white">
                        <svg class="w-6 h-6 text-white mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                        <span class="text-[13px] font-medium transition-colors">Siswa</span>
                        <span class="text-[11px] text-blue-200 mt-0.5 transition-colors">Pelajar</span>
                    </button>
                    <!-- Guru -->
                    <button type="button" id="role-guru" class="flex-1 h-[110px] flex flex-col items-center justify-center rounded-[11px] bg-[#1C3A6E] border border-transparent hover:bg-[#254685] transition-all group text-gray-300 cursor-pointer">
                        <svg class="w-6 h-6 text-[#A0B0D0] group-hover:text-gray-300 mb-2 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14v7"></path>
                        </svg>
                        <span class="text-[13px] font-medium transition-colors">Guru</span>
                        <span class="text-[11px] text-[#A0B0D0] mt-0.5 transition-colors">Pengajar</span>
                    </button>
                    <!-- Admin -->
                    <button type="button" id="role-admin" class="flex-1 h-[110px] flex flex-col items-center justify-center rounded-[11px] bg-[#1C3A6E] border border-transparent hover:bg-[#254685] transition-all group text-gray-300 cursor-pointer">
                        <svg class="w-6 h-6 text-[#A0B0D0] group-hover:text-gray-300 mb-2 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span class="text-[13px] font-medium transition-colors">Admin</span>
                        <span class="text-[11px] text-[#A0B0D0] mt-0.5 transition-colors">Sekolah</span>
                    </button>
                </div>

                <!-- Form -->
                <form action="#" method="POST" class="w-full">
                    @csrf
                    <input type="hidden" name="role" id="role-input" value="siswa">

                    <div class="mb-4 w-full">
                        <label id="login-label" class="block text-[11px] text-[#A0B0D0] mb-1.5 font-medium tracking-wide">Email / NIS / NIP</label>
                        <div class="relative w-full">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-[#A0B0D0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <input type="text" id="login-input" name="login" required class="w-full h-[57px] bg-[#1C3A6E] border border-transparent rounded-[11px] pl-10 pr-4 text-[13px] text-white placeholder-[#8A9CBE] focus:outline-none focus:border-[#0F53DF] focus:ring-1 focus:ring-[#0F53DF] transition-all" placeholder="Masukkan NIS atau email siswa">
                        </div>
                    </div>

                    <div class="mb-3 w-full">
                        <label class="block text-[11px] text-[#A0B0D0] mb-1.5 font-medium tracking-wide">Password</label>
                        <div class="relative w-full">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-[#A0B0D0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </div>
                            <input type="password" id="password-input" name="password" required class="w-full h-[57px] bg-[#1C3A6E] border border-transparent rounded-[11px] pl-10 pr-10 text-[13px] text-white placeholder-[#8A9CBE] focus:outline-none focus:border-[#0F53DF] focus:ring-1 focus:ring-[#0F53DF] transition-all" placeholder="Masukkan Password">
                            <button type="button" id="toggle-password" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#A0B0D0] hover:text-white transition-colors cursor-pointer">
                                <svg id="eye-icon" class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path class="eye-open" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path class="eye-open" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    <path class="eye-closed hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858-.908a3 3 0 114.243 4.243M9.878 9.878l4.244 4.244M3 3l18 18"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex justify-end mb-6 w-full">
                        <a href="#" class="text-[12px] text-gray-300 hover:text-white transition-colors">Lupa password?</a>
                    </div>

                    <button type="submit" class="w-full h-[57px] bg-[#0F53DF] hover:bg-[#1D4ED8] border border-transparent text-white rounded-[11px] flex justify-center items-center gap-2 text-[14px] transition-all font-semibold mb-6 shadow-md cursor-pointer hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-[#0F53DF] focus:ring-offset-2 focus:ring-offset-[#0A1A3A]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                        </svg>
                        Masuk ke Dashboard
                    </button>

                    <!-- Divider -->
                    <div class="relative flex items-center mb-6 w-full">
                        <div class="flex-grow border-t border-[#1E2E4E]"></div>
                        <span class="flex-shrink-0 mx-4 text-[11px] text-[#60739F]">atau masuk dengan</span>
                        <div class="flex-grow border-t border-[#1E2E4E]"></div>
                    </div>

                    <!-- Social Logins -->
                    <div class="flex gap-4 w-full mb-8">
                        <button type="button" class="flex-1 h-[57px] flex items-center justify-center gap-2 bg-[#1C3A6E] hover:bg-[#254685] border border-transparent rounded-[11px] text-[14px] font-medium transition-all text-white cursor-pointer">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                            </svg>
                            Google
                        </button>
                        <button type="button" class="flex-1 h-[57px] flex items-center justify-center gap-2 bg-[#1C3A6E] hover:bg-[#254685] border border-transparent rounded-[11px] text-[14px] font-medium transition-all text-white cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            SSO
                        </button>
                    </div>

                    <div class="text-center text-[11px] text-[#60739F] w-full">
                        Belum punya akun? <a href="#" class="text-gray-300 hover:text-white transition-colors">Hubungi Admin Sekolah</a>
                    </div>
                </form>
            </div>
        </div>
 
        <!-- Right Side: Illustration & Hero Text -->
        <div class="hidden md:flex w-7/12 lg:w-[55%] bg-gradient-to-br from-[#F4F9FB] via-[#D5E5F3] to-[#92B1D3] flex-col items-center justify-center p-12 relative overflow-hidden">
            
            <!-- Decorative Background Blobs -->
            <div class="absolute w-[350px] h-[350px] bg-blue-300/30 rounded-full blur-3xl -top-12 -right-12"></div>
            <div class="absolute w-[300px] h-[300px] bg-indigo-300/20 rounded-full blur-3xl -bottom-12 -left-12"></div>

            <div class="flex flex-col items-start max-w-lg w-full relative z-10 animate-fade-in-up">
                <div class="mb-4">
                    <h2 class="text-[36px] lg:text-[42px] font-bold text-[#0A162B] leading-[1.1] tracking-[-0.03em]">Welcome to</h2>
                    <h1 class="text-[36px] lg:text-[42px] font-normal text-[#0A162B] leading-[1.1] tracking-[-0.03em] mb-4">Nusantara Belajar</h1>
                    <p class="text-[#415C7E] text-[15px] lg:text-[16px] leading-relaxed tracking-tight">
                        Ekosistem belajar digital untuk guru, siswa, dan admin sekolah — cerdas, cepat, dan menyenangkan.
                    </p>
                </div>
 
                <div class="flex justify-center items-center w-full mt-6 animate-float">
                    <img src="{{ asset('img/login.svg') }}" alt="Login Illustration" class="w-full max-w-[450px] lg:max-w-[550px] h-auto object-contain drop-shadow-[0_20px_40px_rgba(0,0,0,0.12)]">
                </div>
            </div>
            
        </div>

    </div>

    <!-- Javascript Actions -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const roleInput = document.getElementById('role-input');
            const loginInput = document.getElementById('login-input');
            const loginLabel = document.getElementById('login-label');
            const passwordInput = document.getElementById('password-input');
            const togglePasswordBtn = document.getElementById('toggle-password');
            
            const eyeOpenPaths = document.querySelectorAll('.eye-open');
            const eyeClosedPath = document.querySelector('.eye-closed');

            // Role Buttons
            const roleSiswa = document.getElementById('role-siswa');
            const roleGuru = document.getElementById('role-guru');
            const roleAdmin = document.getElementById('role-admin');

            const roles = {
                siswa: {
                    button: roleSiswa,
                    label: 'Email / NIS / NIP',
                    placeholder: 'Masukkan NIS atau email siswa'
                },
                guru: {
                    button: roleGuru,
                    label: 'Email / NIP / Username',
                    placeholder: 'Masukkan NIP atau email guru'
                },
                admin: {
                    button: roleAdmin,
                    label: 'Username / Email Admin',
                    placeholder: 'Masukkan username atau email admin'
                }
            };

            function setActiveRole(roleKey) {
                roleInput.value = roleKey;
                
                // Update placeholders and labels
                loginLabel.textContent = roles[roleKey].label;
                loginInput.placeholder = roles[roleKey].placeholder;

                // Reset all buttons to inactive state
                Object.keys(roles).forEach(key => {
                    const btn = roles[key].button;
                    if (key === roleKey) {
                        // Active classes
                        btn.classList.add('bg-[#0F53DF]', 'border-[#2563EB]', 'text-white');
                        btn.classList.remove('bg-[#1C3A6E]', 'border-transparent', 'text-gray-300');
                        
                        // Icon active colors
                        const svg = btn.querySelector('svg');
                        if (svg) {
                            svg.classList.add('text-white');
                            svg.classList.remove('text-[#A0B0D0]', 'group-hover:text-gray-300');
                        }
                        
                        const spans = btn.querySelectorAll('span');
                        if (spans.length >= 2) {
                            spans[0].classList.add('text-white');
                            spans[0].classList.remove('text-[#A0B0D0]', 'group-hover:text-gray-300');
                            spans[1].classList.add('text-blue-200');
                            spans[1].classList.remove('text-[#A0B0D0]');
                        }
                    } else {
                        // Inactive classes
                        btn.classList.remove('bg-[#0F53DF]', 'border-[#2563EB]', 'text-white');
                        btn.classList.add('bg-[#1C3A6E]', 'border-transparent', 'text-gray-300');
                        
                        // Icon inactive colors
                        const svg = btn.querySelector('svg');
                        if (svg) {
                            svg.classList.remove('text-white');
                            svg.classList.add('text-[#A0B0D0]');
                        }
                        
                        const spans = btn.querySelectorAll('span');
                        if (spans.length >= 2) {
                            spans[0].classList.remove('text-white');
                            spans[0].classList.add('text-[#A0B0D0]');
                            spans[1].classList.remove('text-blue-200');
                            spans[1].classList.add('text-[#A0B0D0]');
                        }
                    }
                });
            }

            // Attach click events
            roleSiswa.addEventListener('click', () => setActiveRole('siswa'));
            roleGuru.addEventListener('click', () => setActiveRole('guru'));
            roleAdmin.addEventListener('click', () => setActiveRole('admin'));

            // Toggle Password Visibility
            togglePasswordBtn.addEventListener('click', function () {
                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                
                if (isPassword) {
                    eyeOpenPaths.forEach(p => p.classList.add('hidden'));
                    eyeClosedPath.classList.remove('hidden');
                } else {
                    eyeOpenPaths.forEach(p => p.classList.remove('hidden'));
                    eyeClosedPath.classList.add('hidden');
                }
            });
        });
    </script>
</body>
</html>