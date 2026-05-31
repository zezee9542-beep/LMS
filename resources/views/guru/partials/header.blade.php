<header class="w-full bg-[#E9F2FF] px-10 pt-12 pb-6 flex justify-between items-start transition-all duration-300">
    <div class="flex items-start gap-5">
        <button id="sidebarToggle" class="mt-0.5 text-[#173A6B] hover:bg-[#D1E4FF] p-1.5 rounded-lg transition-colors cursor-pointer shrink-0">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>
        <div>
            <h2 class="text-[26px] font-medium text-[#173A6B] tracking-tight leading-none">@yield('header_title', 'Dashboard Utama')</h2>
            <p class="text-[14px] text-gray-700 font-light mt-2">@yield('header_subtitle', 'Selamat Pagi, Pak Andi')</p>
        </div>
    </div>
    
    <div class="flex items-center gap-7 mt-0.5">
        <!-- Notification -->
        <div class="relative cursor-pointer flex items-center justify-center">
            <img src="{{ asset('img/notif.svg') }}" alt="Notifikasi" class="w-[22px] h-[22px] object-contain">
            <div class="absolute -top-1.5 -right-1.5 w-4 h-4 bg-[#2563EB] rounded-full flex items-center justify-center border-[1.5px] border-[#E9F2FF]">
                <span class="text-[8px] text-white font-bold">3</span>
            </div>
        </div>
        
        <!-- User Profile -->
        <div class="flex items-center gap-3 cursor-pointer">
            <div class="w-[38px] h-[38px] bg-[#1F2937] rounded-full flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
            </div>
            <div class="flex flex-col">
                <span class="text-[15px] font-medium text-[#173A6B] leading-tight">Pak Andi</span>
                <span class="text-[12px] text-gray-600 font-light leading-tight">Guru</span>
            </div>
        </div>
    </div>
</header>
