<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Gugus TA - SIPETA</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50/70 font-sans text-slate-800 antialiased">

    <div class="flex h-screen overflow-hidden">

        <!-- SIDEBAR -->
        <aside
            class="w-64 bg-[#0b132b] text-white flex flex-col justify-between hidden md:flex p-4 border-r border-slate-800/50">
            <div>
                <!-- Logo & Brand -->
                <div class="flex items-center gap-3 px-3 py-4 mb-4">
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

                <!-- Navigation Menu -->
                <nav class="space-y-1.5">
                    <!-- Dashboard (Active) -->
                    <a href="{{ route('gugusta.dashboard') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-bold rounded-2xl bg-blue-600 text-white shadow-lg shadow-blue-600/30 transition-all">
                        <svg class="w-5 h-5 stroke-[2.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <!-- Verifikasi Proposal -->
                    <a href="{{ route('gugusta.verifikasi') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-2xl text-slate-200 hover:bg-slate-800/60 transition-all">
                        <svg class="w-5 h-5 stroke-[2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Verifikasi Proposal</span>
                    </a>

                    <!-- Kelola Bank Topik -->
                    <a href="{{ route('topik.index') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-2xl text-slate-200 hover:bg-slate-800/60 transition-all">
                        <svg class="w-5 h-5 stroke-[2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Kelola Bank Topik</span>
                    </a>

                    <!-- Bobot Kriteria (AHP) -->
                    <a href="{{ route('gugus.ahp.index') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-2xl text-slate-200 hover:bg-slate-800/60 transition-all">
                        <svg class="w-5 h-5 stroke-[2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <span>Bobot Kriteria (AHP)</span>
                    </a>

                    <!-- Data Mahasiswa -->
                    <a href="{{ url('/gugus-ta/mahasiswa') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-2xl text-slate-200 hover:bg-slate-800/60 transition-all">
                        <svg class="w-5 h-5 stroke-[2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span>Data Mahasiswa</span>
                    </a>

                    <!-- Data Dosen -->
                    <a href="{{ url('/gugus-ta/dosen') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-2xl text-slate-200 hover:bg-slate-800/60 transition-all">
                        <svg class="w-5 h-5 stroke-[2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span>Data Dosen</span>
                    </a>

                    <!-- Ploting Dospem -->
                    <a href="/gugus-ta/ploting"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-2xl text-slate-200 hover:bg-slate-800/60 transition-all">
                        <svg class="w-5 h-5 stroke-[2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <span>Ploting Dospem</span>
                    </a>

                    <!-- Arsip Judul -->
                    <a href="{{ route('arsip.index') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-2xl text-slate-200 hover:bg-slate-800/60 transition-all">
                        <svg class="w-5 h-5 stroke-[2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M5 8h14M5 8a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v1a2 2 0 01-2 2M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                        </svg>
                        <span>Arsip Judul</span>
                    </a>
                </nav>
            </div>

            <div class="p-3 text-xs text-slate-400 border-t border-slate-800/60 text-center font-mono">
                Gugus TA POV &copy; 2026
            </div>
        </aside>

        <!-- MAIN CONTENT CONTAINER -->
        <div class="flex-1 flex flex-col overflow-y-auto">

            <!-- TOP NAVBAR -->
            <header
                class="h-16 bg-white border-b border-slate-200/80 flex items-center justify-between px-8 sticky top-0 z-10">
                <h1 class="text-sm font-medium text-slate-600">Sistem Informasi Proposal dan Tugas Akhir</h1>

                @php
                    $namaUser = Auth::user()->nama ?? (Auth::user()->name ?? 'Admin Gugus TA');
                    $emailUser = Auth::user()->email ?? 'admin@politala.ac.id';
                    $inisialUser = strtoupper(substr($namaUser, 0, 2));
                @endphp

                <!-- User Profile & Dropdown Container -->
                <div class="relative">
                    <button id="profileBtn"
                        class="flex items-center gap-3 focus:outline-none hover:bg-slate-50 p-1.5 rounded-lg transition-colors cursor-pointer">
                        <span
                            class="text-xs font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-md border border-slate-200">
                            {{ $namaUser }}
                        </span>
                        <div
                            class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-semibold text-xs tracking-wider shadow-sm">
                            {{ $inisialUser }}
                        </div>
                    </button>

                    <!-- Dropdown Menu -->
                    <div id="profileDropdown"
                        class="hidden absolute right-0 mt-2 w-52 bg-white rounded-xl border border-slate-200/80 shadow-lg py-1.5 z-50">
                        <div class="px-4 py-2.5 border-b border-slate-100">
                            <p class="text-xs font-semibold text-slate-800 truncate">{{ $namaUser }}</p>
                            <p class="text-[10px] text-slate-500 truncate">{{ $emailUser }}</p>
                        </div>

                        <button type="button" id="btnGantiRole"
                            class="w-full text-left px-4 py-2 text-xs text-slate-600 hover:bg-blue-50 hover:text-blue-600 transition-colors flex items-center gap-2 mt-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                            </svg>
                            Ganti Role
                        </button>

                        <form action="/logout" method="POST" class="block w-full">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-4 py-2 text-xs text-rose-600 hover:bg-rose-50 hover:text-rose-700 transition-colors flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                    </path>
                                </svg>
                                Keluar Sistem
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- PAGE CONTENT -->
            <main class="p-8 max-w-7xl w-full mx-auto space-y-7">

                <!-- 1. HERO WELCOME BANNER -->
                <div
                    class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#0b132b] via-[#1e3a8a] to-[#2563eb] p-8 text-white shadow-lg shadow-blue-950/15 flex items-center justify-between gap-6">
                    <!-- Glow Accent -->
                    <div
                        class="pointer-events-none absolute -top-24 -right-24 h-72 w-72 rounded-full bg-white/10 blur-2xl">
                    </div>
                    <div
                        class="pointer-events-none absolute -bottom-24 left-1/3 h-64 w-64 rounded-full bg-blue-400/15 blur-2xl">
                    </div>

                    <div class="relative z-10 max-w-2xl">
                        <div
                            class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 border border-white/20 text-[11px] font-semibold tracking-wide text-blue-100 mb-3 backdrop-blur-sm">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>Administrator Gugus Tugas Akhir</span>
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                            Selamat Datang, {{ $namaUser }}!
                        </h1>
                        <p class="text-sm text-blue-100/90 mt-2 leading-relaxed">
                            Pusat kendali plotting dosen pembimbing, verifikasi judul akhir, bank topik penelitian,
                            serta monitoring progres Tugas Akhir mahasiswa D3 Teknologi Informasi.
                        </p>
                    </div>

                    <div
                        class="relative z-10 hidden md:flex items-center justify-center w-20 h-20 rounded-2xl bg-white/10 border border-white/20 backdrop-blur-md shadow-inner shrink-0">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" stroke-width="1.75"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                </div>

                <!-- 2. 4 KARTU STATISTIK GLOBAL PRODI -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    <!-- Total Mahasiswa -->
                    <div
                        class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-xs font-semibold text-slate-500">Total Mahasiswa</p>
                                <p class="text-3xl font-extrabold text-slate-900 mt-3 tracking-tight">
                                    {{ $totalMahasiswa ?? 0 }}
                                </p>
                            </div>
                            <div
                                class="w-11 h-11 rounded-xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                            <span class="text-slate-400">Terdaftar di sistem</span>
                            <a href="{{ url('/gugus-ta/mahasiswa') }}"
                                class="font-semibold text-blue-600 hover:underline">Detail →</a>
                        </div>
                    </div>

                    <!-- Total Dosen -->
                    <div
                        class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-xs font-semibold text-slate-500">Total Dosen Pembimbing</p>
                                <p class="text-3xl font-extrabold text-slate-900 mt-3 tracking-tight">
                                    {{ $totalDosen ?? 0 }}
                                </p>
                            </div>
                            <div
                                class="w-11 h-11 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                            <span class="text-slate-400">Dosen aktif prodi</span>
                            <a href="{{ url('/gugus-ta/dosen') }}"
                                class="font-semibold text-indigo-600 hover:underline">Detail →</a>
                        </div>
                    </div>

                    <!-- Topik Tersedia -->
                    <div
                        class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-xs font-semibold text-slate-500">Bank Topik Tersedia</p>
                                <p class="text-3xl font-extrabold text-slate-900 mt-3 tracking-tight">
                                    {{ $topikTersedia ?? 0 }}
                                </p>
                            </div>
                            <div
                                class="w-11 h-11 rounded-xl bg-amber-50 border border-amber-100 text-amber-600 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                            <span class="text-slate-400">Kategori riset TA</span>
                            <a href="{{ route('topik.index') }}"
                                class="font-semibold text-amber-600 hover:underline">Kelola →</a>
                        </div>
                    </div>

                    <!-- Arsip Judul -->
                    <div
                        class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-xs font-semibold text-slate-500">Total Arsip Judul</p>
                                <p class="text-3xl font-extrabold text-slate-900 mt-3 tracking-tight">
                                    {{ $totalArsip ?? 0 }}
                                </p>
                            </div>
                            <div
                                class="w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M5 8h14M5 8a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v1a2 2 0 01-2 2M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                            <span class="text-slate-400">Repositori judul TA</span>
                            <a href="{{ route('arsip.index') }}"
                                class="font-semibold text-emerald-600 hover:underline">Arsip →</a>
                        </div>
                    </div>
                </div>

                <!-- 3. ALUR KERJA GUGUS TA & AKSI CEPAT -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    <!-- Alur Verifikasi & Ploting (2 Kolom) -->
                    <div
                        class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-5">
                                <div>
                                    <h2 class="text-base font-bold text-slate-900">Alur Kerja Gugus Tugas Akhir</h2>
                                    <p class="text-xs text-slate-500 mt-0.5">Tahapan standar pengelolaan pengajuan
                                        topik
                                        hingga pengesahan judul TA.</p>
                                </div>
                                <span
                                    class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-[11px] font-semibold">3
                                    Tahap Utama</span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <!-- Step 1 -->
                                <div
                                    class="p-4 rounded-xl bg-slate-50 border border-slate-200/70 hover:border-blue-200 transition-colors">
                                    <div class="flex items-center gap-2.5 mb-2.5">
                                        <span
                                            class="w-7 h-7 rounded-lg bg-blue-600 text-white flex items-center justify-center text-xs font-bold shadow-sm">1</span>
                                        <span class="text-xs font-bold text-slate-800">Ploting Dospem</span>
                                    </div>
                                    <p class="text-xs text-slate-500 leading-relaxed">
                                        Menetapkan dosen pembimbing sesuai topik SPK pilihan mahasiswa.
                                    </p>
                                </div>

                                <!-- Step 2 -->
                                <div
                                    class="p-4 rounded-xl bg-slate-50 border border-slate-200/70 hover:border-blue-200 transition-colors">
                                    <div class="flex items-center gap-2.5 mb-2.5">
                                        <span
                                            class="w-7 h-7 rounded-lg bg-blue-600 text-white flex items-center justify-center text-xs font-bold shadow-sm">2</span>
                                        <span class="text-xs font-bold text-slate-800">Validasi Dospem</span>
                                    </div>
                                    <p class="text-xs text-slate-500 leading-relaxed">
                                        Dosen memeriksa kelayakan studi kasus & memberikan persetujuan judul.
                                    </p>
                                </div>

                                <!-- Step 3 -->
                                <div
                                    class="p-4 rounded-xl bg-slate-50 border border-slate-200/70 hover:border-blue-200 transition-colors">
                                    <div class="flex items-center gap-2.5 mb-2.5">
                                        <span
                                            class="w-7 h-7 rounded-lg bg-emerald-600 text-white flex items-center justify-center text-xs font-bold shadow-sm">3</span>
                                        <span class="text-xs font-bold text-slate-800">Verifikasi & Arsip</span>
                                    </div>
                                    <p class="text-xs text-slate-500 leading-relaxed">
                                        Gugus TA mengecek kemiripan arsip dan mengesahkan judul final.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div
                            class="mt-5 pt-4 border-t border-slate-100 flex items-center gap-2 text-xs text-slate-500">
                            <svg class="w-4 h-4 text-blue-500 shrink-0" fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Judul yang di-ACC Gugus TA akan otomatis tersimpan ke dalam database Arsip
                                Judul.</span>
                        </div>
                    </div>

                    <!-- Aksi Cepat (1 Kolom) -->
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm flex flex-col">
                        <h2 class="text-base font-bold text-slate-900">Aksi Cepat</h2>
                        <p class="text-xs text-slate-500 mt-0.5 mb-4">Pintasan modul administrasi utama.</p>

                        <div class="space-y-2.5 my-auto">
                            <a href="{{ route('gugusta.verifikasi') }}"
                                class="group flex items-center justify-between w-full px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition-all shadow-sm shadow-blue-600/20">
                                <span class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Verifikasi Proposal Masuk</span>
                                </span>
                                <span class="group-hover:translate-x-0.5 transition-transform">→</span>
                            </a>

                            <a href="/gugus-ta/ploting"
                                class="group flex items-center justify-between w-full px-4 py-3 bg-slate-50 hover:bg-blue-50/60 border border-slate-200 hover:border-blue-200 text-slate-700 hover:text-blue-700 text-xs font-semibold rounded-xl transition-all">
                                <span class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-slate-500 group-hover:text-blue-600" fill="none"
                                        stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>Ploting Dosen Pembimbing</span>
                                </span>
                                <span class="text-slate-400 group-hover:text-blue-600">→</span>
                            </a>

                            <a href="{{ url('/gugus-ta/mahasiswa') }}"
                                class="group flex items-center justify-between w-full px-4 py-3 bg-slate-50 hover:bg-blue-50/60 border border-slate-200 hover:border-blue-200 text-slate-700 hover:text-blue-700 text-xs font-semibold rounded-xl transition-all">
                                <span class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-slate-500 group-hover:text-blue-600" fill="none"
                                        stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                    <span>Kelola Data Mahasiswa</span>
                                </span>
                                <span class="text-slate-400 group-hover:text-blue-600">→</span>
                            </a>
                        </div>
                    </div>

                </div>

                <!-- 4. TRACKING PROPOSAL MAHASISWA -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Tracking Proposal Mahasiswa</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Pantauan status pengajuan judul terbaru di program
                                studi.</p>
                        </div>
                        <a href="{{ route('gugusta.verifikasi') }}"
                            class="text-xs font-semibold text-blue-600 hover:text-blue-700 hover:underline">
                            Lihat Semua Pengajuan →
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr
                                    class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    <th class="py-3.5 px-6">Mahasiswa</th>
                                    <th class="py-3.5 px-6">Topik / Judul Pilihan</th>
                                    <th class="py-3.5 px-6">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-600">
                                @forelse ($proposals ?? [] as $item)
                                    @php
                                        $st = $item->status ?? 'Menunggu';
                                        $isAcc = in_array($st, ['Disetujui', 'Disetujui Gugus TA', 'ACC Final']);
                                        $isTolak = in_array($st, ['Ditolak', 'Ditolak Gugus TA']);

                                        // Langsung ambil dari hasil leftJoin (tanpa memicu relasi User ke mysql_friend)
                                        $namaMhs = $item->nama ?? ($item->name ?? ($item->nama_mahasiswa ?? '-'));
                                        $nimMhs = $item->nim ?? ($item->nim_nip ?? ($item->nim_mahasiswa ?? null));
                                        $inisial = $namaMhs !== '-' ? strtoupper(substr($namaMhs, 0, 2)) : 'M';
                                    @endphp
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <td class="py-4 px-6">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-lg bg-blue-50 border border-blue-100 text-blue-700 flex items-center justify-center text-xs font-bold shrink-0">
                                                    {{ $inisial }}
                                                </div>
                                                <div>
                                                    <div class="font-bold text-slate-800 text-xs">
                                                        {{ $namaMhs }}
                                                    </div>
                                                    @if (!empty($nimMhs))
                                                        <div class="text-[11px] font-mono text-slate-400">
                                                            {{ $nimMhs }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 px-6 font-medium text-slate-700 text-xs">
                                            {{ $item->judul_ta ?? ($item->judul ?? ($item->nama_topik ?? '-')) }}
                                        </td>
                                        <td class="py-4 px-6">
                                            @if ($isAcc)
                                                <span
                                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-semibold rounded-full">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                    {{ $st }}
                                                </span>
                                            @elseif ($isTolak)
                                                <span
                                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-rose-50 border border-rose-200 text-rose-700 text-[11px] font-semibold rounded-full">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                    {{ $st }}
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-amber-50 border border-amber-200 text-amber-700 text-[11px] font-semibold rounded-full">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                    {{ $st }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="py-12 px-6 text-center">
                                            <div class="flex flex-col items-center justify-center space-y-2">
                                                <div
                                                    class="w-11 h-11 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                    </svg>
                                                </div>
                                                <p class="text-xs font-bold text-slate-700">Belum ada pengajuan judul
                                                    mahasiswa</p>
                                                <p class="text-[11px] text-slate-400 max-w-xs">
                                                    Data tracking akan otomatis muncul di sini setelah mahasiswa
                                                    mengajukan judul Tugas Akhir.
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </main>
        </div>

    </div>

    <x-modal-role aktif="gugus_ta" />

    <!-- SCRIPT UNTUK DROPDOWN PROFIL & MODAL ROLE -->
    <script>
        const profileBtn = document.getElementById('profileBtn');
        const profileDropdown = document.getElementById('profileDropdown');

        profileBtn.addEventListener('click', (event) => {
            event.stopPropagation();
            profileDropdown.classList.toggle('hidden');
        });

        document.addEventListener('click', (event) => {
            if (!profileDropdown.contains(event.target) && !profileDropdown.classList.contains('hidden')) {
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

</body>

</html>
