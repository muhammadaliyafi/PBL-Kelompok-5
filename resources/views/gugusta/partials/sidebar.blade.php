<!-- BACKDROP GELAP MOBILE -->
<div id="gugusSidebarBackdrop" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-40 md:hidden"></div>

<!-- SIDEBAR GUGUS TA (DRAWER DI HP, STICKY DI DESKTOP) -->
<aside id="gugusSidebar"
    class="fixed inset-y-0 left-0 -translate-x-full md:translate-x-0 md:static w-[250px] md:w-[245px] min-w-[245px] bg-[#0f172a] text-white flex flex-col justify-between border-r border-slate-800/50 shrink-0 z-50 transition-transform duration-200 ease-in-out overflow-y-auto">
    <div>
        <!-- Logo & Brand (Sama dengan Koorprodi) -->
        <div
            class="min-h-[85px] md:min-h-[100px] px-[22px] py-[18px] flex items-center justify-between gap-[10px] border-b border-white/[0.08] mb-3">
            <div class="flex items-center gap-[10px]">
                <svg class="w-[36px] h-[36px] shrink-0 text-white" fill="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2L1 7.5L12 13L21 8.5V15H23V7.5L12 2Z" />
                    <path d="M4 11.2V16C4 17.8 7.6 20.2 12 20.2C16.4 20.2 20 17.8 20 16V11.2L12 15.5L4 11.2Z" />
                </svg>
                <div class="flex flex-col">
                    <h1 class="m-0 text-[20px] leading-[1.2] font-extrabold tracking-[0.3px] text-white">SIPETA</h1>
                    <p class="mt-[3px] mb-0 text-[11px] font-medium text-[#cbd5e1] whitespace-nowrap">Tugas Akhir
                        Politala</p>
                </div>
            </div>

            <!-- Tombol Close (X) khusus HP -->
            <button type="button" id="closeGugusSidebar"
                class="md:hidden w-8 h-8 rounded-lg bg-slate-800/80 text-slate-300 hover:text-white flex items-center justify-center text-xl leading-none cursor-pointer">
                &times;
            </button>
        </div>

        @php
            $activeClass = 'bg-blue-600 text-white font-bold shadow-lg shadow-blue-600/30';
            $normalClass = 'text-slate-200 font-semibold hover:bg-slate-800/60';
        @endphp

        <!-- Navigation Menu -->
        <nav class="space-y-1.5 px-3">
            <!-- Dashboard -->
            <a href="{{ route('gugusta.dashboard') }}"
                class="flex items-center gap-3 px-4 py-3 text-sm rounded-2xl transition-all {{ request()->routeIs('gugusta.dashboard') ? $activeClass : $normalClass }}">
                <svg class="w-5 h-5 stroke-[2.2] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>Dashboard</span>
            </a>

            <!-- Verifikasi Proposal -->
            <a href="{{ route('gugusta.verifikasi') }}"
                class="flex items-center gap-3 px-4 py-3 text-sm rounded-2xl transition-all {{ request()->routeIs('gugusta.verifikasi*') ? $activeClass : $normalClass }}">
                <svg class="w-5 h-5 stroke-[2] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Verifikasi Proposal</span>
            </a>

            <!-- Kelola Bank Topik -->
            <a href="{{ route('topik.index') }}"
                class="flex items-center gap-3 px-4 py-3 text-sm rounded-2xl transition-all {{ request()->routeIs('topik.*') ? $activeClass : $normalClass }}">
                <svg class="w-5 h-5 stroke-[2] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Kelola Bank Topik</span>
            </a>

            <!-- Bobot Kriteria (AHP) -->
            <a href="{{ route('gugus.ahp.index') }}"
                class="flex items-center gap-3 px-4 py-3 text-sm rounded-2xl transition-all {{ request()->routeIs('gugus.ahp.*') ? $activeClass : $normalClass }}">
                <svg class="w-5 h-5 stroke-[2] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <span>Bobot Kriteria (AHP)</span>
            </a>

            <!-- Data Mahasiswa -->
            <a href="{{ url('/gugus-ta/mahasiswa') }}"
                class="flex items-center gap-3 px-4 py-3 text-sm rounded-2xl transition-all {{ request()->is('gugus-ta/mahasiswa*') ? $activeClass : $normalClass }}">
                <svg class="w-5 h-5 stroke-[2] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <span>Data Mahasiswa</span>
            </a>

            <!-- Data Dosen -->
            <a href="{{ url('/gugus-ta/dosen') }}"
                class="flex items-center gap-3 px-4 py-3 text-sm rounded-2xl transition-all {{ request()->is('gugus-ta/dosen*') ? $activeClass : $normalClass }}">
                <svg class="w-5 h-5 stroke-[2] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <span>Data Dosen</span>
            </a>

            <!-- Ploting Dospem -->
            <a href="/gugus-ta/ploting"
                class="flex items-center gap-3 px-4 py-3 text-sm rounded-2xl transition-all {{ request()->is('gugus-ta/ploting*') ? $activeClass : $normalClass }}">
                <svg class="w-5 h-5 stroke-[2] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                <span>Ploting Dospem</span>
            </a>

            <!-- Arsip Judul -->
            <a href="{{ route('arsip.index') }}"
                class="flex items-center gap-3 px-4 py-3 text-sm rounded-2xl transition-all {{ request()->routeIs('arsip.*') ? $activeClass : $normalClass }}">
                <svg class="w-5 h-5 stroke-[2] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M5 8h14M5 8a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v1a2 2 0 01-2 2M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                </svg>
                <span>Arsip Judul</span>
            </a>
        </nav>
    </div>

    <div class="p-3 mt-4 text-xs text-slate-400 border-t border-slate-800/60 text-center font-mono">
        Gugus TA POV &copy; 2026
    </div>
</aside>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const gugusSidebar = document.getElementById('gugusSidebar');
        const gugusBackdrop = document.getElementById('gugusSidebarBackdrop');
        const openBtn = document.getElementById('openGugusSidebar');
        const closeBtn = document.getElementById('closeGugusSidebar');

        function openGugusDrawer() {
            if (gugusSidebar) gugusSidebar.classList.remove('-translate-x-full');
            if (gugusBackdrop) gugusBackdrop.classList.remove('hidden');
        }

        function closeGugusDrawer() {
            if (gugusSidebar) gugusSidebar.classList.add('-translate-x-full');
            if (gugusBackdrop) gugusBackdrop.classList.add('hidden');
        }

        if (openBtn) openBtn.addEventListener('click', openGugusDrawer);
        if (closeBtn) closeBtn.addEventListener('click', closeGugusDrawer);
        if (gugusBackdrop) gugusBackdrop.addEventListener('click', closeGugusDrawer);
    });
</script>
