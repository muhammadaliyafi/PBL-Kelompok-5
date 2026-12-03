<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Koorprodi - SIPETA')</title>

    <!-- CDN Tailwind CSS & Chart.js -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: #ffffff !important;
            }
        }
    </style>
</head>

<body class="bg-slate-50/50 text-slate-800 antialiased">

    @php
        $userKoor = Auth::user();
        $namaKoorHeader = $userKoor->nama ?? ($userKoor->name ?? 'Koordinator Prodi');
        $emailKoorHeader = $userKoor->email ?? 'koorprodi@politala.ac.id';
        $parts = preg_split('/\s+/', trim($namaKoorHeader));
        $inisialKoor = strtoupper(substr($parts[0] ?? 'KP', 0, 1) . substr($parts[1] ?? '', 0, 1));
        if (strlen($inisialKoor) < 2) {
            $inisialKoor = strtoupper(substr($namaKoorHeader, 0, 2));
        }
    @endphp

    <div class="flex h-screen overflow-hidden">

        <!-- SIDEBAR -->
        <aside
            class="no-print w-64 bg-[#0b132b] text-white flex flex-col justify-between p-4 border-r border-slate-800/50 shrink-0">
            <div>
                <!-- Logo & Brand -->
                <div class="flex items-center gap-3 px-3 py-4 mb-4 border-b border-slate-800/80">
                    <div class="text-white">
                        <svg class="w-9 h-9" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-black tracking-wide text-white leading-none">SIPETA</h1>
                        <p class="text-xs text-slate-400 mt-1 font-medium">Tugas Akhir Politala</p>
                    </div>
                </div>

                <!-- Menu Navigasi -->
                <nav class="space-y-1.5 mt-4">
                    <a href="{{ route('koorprodi.dashboard') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('koorprodi.dashboard') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/20' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Dashboard Eksekutif</span>
                    </a>

                    <a href="{{ route('koorprodi.rekapitulasi') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('koorprodi.rekapitulasi*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/20' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Rekapitulasi &amp; Laporan</span>
                    </a>

                    <a href="{{ route('koorprodi.arsip') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('koorprodi.arsip') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/20' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                        </svg>
                        <span>Arsip Judul</span>
                    </a>
                </nav>
            </div>

            <!-- Footer Sidebar -->
            <div class="pt-4 border-t border-slate-800/80 text-center">
                <p class="text-xs text-slate-400">Koorprodi POV &copy; 2026</p>
            </div>
        </aside>

        <!-- KONTEN UTAMA -->
        <div class="flex-1 flex flex-col overflow-y-auto">
            <main class="flex-1 p-6 md:p-8 space-y-6 max-w-7xl w-full mx-auto">

                <!-- HEADER CARD -->
                <div
                    class="no-print bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h1 class="text-xl font-bold text-slate-900">Sistem Informasi Proposal dan Tugas Akhir</h1>
                        <p class="text-sm text-slate-500 mt-1">Modul Koordinator Prodi &bull; Politeknik Negeri Tanah
                            Laut</p>
                    </div>

                    <!-- User Profile & Dropdown Container -->
                    <div class="relative self-start sm:self-auto">
                        <button id="profileBtn" type="button"
                            class="flex items-center gap-3 p-1.5 rounded-xl hover:bg-slate-50 transition border border-transparent hover:border-slate-200 cursor-pointer">
                            <span
                                class="hidden lg:inline-block px-3 py-1.5 bg-slate-100 border border-slate-200 rounded-lg text-xs font-semibold text-slate-600">
                                {{ $namaKoorHeader }}
                            </span>
                            <div
                                class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center text-xs font-bold shadow-sm">
                                {{ $inisialKoor }}
                            </div>
                        </button>

                        <!-- Dropdown Menu -->
                        <div id="profileDropdown"
                            class="hidden absolute right-0 mt-2 w-56 bg-white border border-slate-200 rounded-xl shadow-lg py-1.5 z-50">
                            <div class="px-4 py-2.5 border-b border-slate-100">
                                <p class="text-xs font-bold text-slate-800 truncate">{{ $namaKoorHeader }}</p>
                                <p class="text-[11px] text-slate-500 truncate">{{ $emailKoorHeader }}</p>
                            </div>

                            <button type="button" id="btnGantiRole"
                                class="w-full flex items-center gap-2.5 px-4 py-2.5 text-xs font-semibold text-slate-600 hover:bg-blue-50 hover:text-blue-600 transition cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                </svg>
                                Ganti Role
                            </button>

                            <form action="/logout" method="POST" class="m-0">
                                @csrf
                                <button type="submit"
                                    class="w-full flex items-center gap-2.5 px-4 py-2.5 text-xs font-semibold text-red-600 hover:bg-red-50 transition cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    Keluar Sistem
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- ISI HALAMAN KOORPRODI -->
                <div>
                    @yield('content')
                </div>

            </main>
        </div>

    </div>

    <!-- MODAL GANTI ROLE -->
    <div id="modalRole"
        class="no-print hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div id="modalOverlay" class="absolute inset-0"></div>

        <div class="bg-white rounded-2xl w-full max-w-sm p-6 shadow-xl relative z-10">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-slate-900">Pilih Hak Akses</h3>
                <button type="button" id="closeModalRole"
                    class="text-slate-400 hover:text-rose-500 text-2xl leading-none cursor-pointer">&times;</button>
            </div>

            <div class="space-y-2.5">
                <a href="{{ url('/gugus-ta/dashboard') }}"
                    class="flex items-center justify-between p-3 rounded-xl border border-slate-200 hover:border-slate-300 hover:bg-slate-50 transition">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center text-xs font-bold">
                            AG</div>
                        <div>
                            <div class="text-xs font-semibold text-slate-700">Admin Gugus TA</div>
                            <div class="text-[10px] text-slate-400">Pusat Kendali Sistem</div>
                        </div>
                    </div>
                </a>

                <a href="{{ url('/dosen/dashboard') }}"
                    class="flex items-center justify-between p-3 rounded-xl border border-slate-200 hover:border-slate-300 hover:bg-slate-50 transition">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center text-xs font-bold">
                            DP</div>
                        <div>
                            <div class="text-xs font-semibold text-slate-700">Dosen Pembimbing</div>
                            <div class="text-[10px] text-slate-400">Verifikasi &amp; Pengajuan</div>
                        </div>
                    </div>
                </a>

                <div class="flex items-center justify-between p-3 rounded-xl border-2 border-blue-600 bg-blue-50">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center text-xs font-bold">
                            KP</div>
                        <div>
                            <div class="text-xs font-bold text-blue-900">Koordinator Prodi</div>
                            <div class="text-[10px] font-semibold text-blue-600 uppercase">Sedang Aktif</div>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <script>
        const profileBtn = document.getElementById('profileBtn');
        const profileDropdown = document.getElementById('profileDropdown');

        if (profileBtn) {
            profileBtn.addEventListener('click', (event) => {
                event.stopPropagation();
                profileDropdown.classList.toggle('hidden');
            });
        }

        document.addEventListener('click', (event) => {
            if (profileDropdown && !profileDropdown.contains(event.target) && !profileDropdown.classList.contains(
                    'hidden')) {
                profileDropdown.classList.add('hidden');
            }
        });

        const btnGantiRole = document.getElementById('btnGantiRole');
        const modalRole = document.getElementById('modalRole');
        const closeModalRole = document.getElementById('closeModalRole');
        const modalOverlay = document.getElementById('modalOverlay');

        if (btnGantiRole) {
            btnGantiRole.addEventListener('click', () => {
                profileDropdown.classList.add('hidden');
                modalRole.classList.remove('hidden');
            });
        }

        const tutupModalRole = () => modalRole.classList.add('hidden');
        if (closeModalRole) closeModalRole.addEventListener('click', tutupModalRole);
        if (modalOverlay) modalOverlay.addEventListener('click', tutupModalRole);
    </script>

    @yield('script')

</body>

</html>
