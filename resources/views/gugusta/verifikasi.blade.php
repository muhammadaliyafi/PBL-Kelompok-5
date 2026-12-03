<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pengajuan Judul - SIPETA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50/50 font-sans text-slate-800 antialiased">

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
                    <a href="{{ route('gugusta.dashboard') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-2xl text-slate-200 hover:bg-slate-800/60 transition-all">
                        <svg class="w-5 h-5 stroke-[2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <!-- Verifikasi Proposal (Active) -->
                    <a href="{{ route('gugusta.verifikasi') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-bold rounded-2xl bg-blue-600 text-white shadow-lg shadow-blue-600/30 transition-all">
                        <svg class="w-5 h-5 stroke-[2.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Verifikasi Proposal</span>
                    </a>

                    <a href="{{ route('topik.index') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-2xl text-slate-200 hover:bg-slate-800/60 transition-all">
                        <svg class="w-5 h-5 stroke-[2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Kelola Bank Topik</span>
                    </a>

                    <!-- BOBOT KRITERIA (AHP) -->
                    <a href="{{ route('gugus.ahp.index') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-2xl text-slate-200 hover:bg-slate-800/60 transition-all">
                        <svg class="w-5 h-5 stroke-[2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <span>Bobot Kriteria (AHP)</span>
                    </a>

                    <a href="{{ url('/gugus-ta/mahasiswa') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-2xl text-slate-200 hover:bg-slate-800/60 transition-all">
                        <svg class="w-5 h-5 stroke-[2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span>Data Mahasiswa</span>
                    </a>

                    <a href="{{ url('/gugus-ta/dosen') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-2xl text-slate-200 hover:bg-slate-800/60 transition-all">
                        <svg class="w-5 h-5 stroke-[2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span>Data Dosen</span>
                    </a>

                    <a href="/gugus-ta/ploting"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-2xl text-slate-200 hover:bg-slate-800/60 transition-all">
                        <svg class="w-5 h-5 stroke-[2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <span>Ploting Dospem</span>
                    </a>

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
                class="h-16 bg-white border-b border-slate-200/80 flex items-center justify-between px-8 sticky top-0 z-10 shrink-0">
                <h1 class="text-sm font-medium text-slate-600">Sistem Informasi Proposal dan Tugas Akhir</h1>

                <div class="relative">
                    <button id="profileBtn"
                        class="flex items-center gap-3 focus:outline-none hover:bg-slate-50 p-1.5 rounded-lg transition-colors cursor-pointer">
                        <span
                            class="text-xs font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-md border border-slate-200">Admin
                            Gugus TA</span>
                        <div
                            class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-semibold text-xs tracking-wider shadow-sm">
                            AG</div>
                    </button>

                    <div id="profileDropdown"
                        class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl border border-slate-200/80 shadow-lg py-1.5 z-50">
                        <div class="px-4 py-2.5 border-b border-slate-100">
                            <p class="text-xs font-semibold text-slate-800">Admin Gugus TA</p>
                            <p class="text-[10px] text-slate-500">admin@politala.ac.id</p>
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
            <main class="p-8 max-w-7xl w-full mx-auto space-y-6">

                @if (session('success'))
                    <div
                        class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs font-semibold flex items-center gap-2 shadow-xs">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div
                        class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-xs font-semibold flex items-center gap-2 shadow-xs">
                        <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <!-- Banner Header -->
                <div
                    class="bg-[#0F172A] rounded-2xl p-6 text-white shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h3 class="text-base font-bold mb-1">Verifikasi Pengajuan Judul</h3>
                        <p class="text-slate-300 text-xs">Validasi akhir pengajuan judul mahasiswa yang telah
                            disetujui Dosen Pembimbing serta pengecekan kemiripan arsip</p>
                    </div>
                    <span
                        class="px-3 py-1 bg-slate-800 text-slate-300 rounded-xl text-xs font-semibold border border-slate-700 self-start sm:self-auto shrink-0">
                        Modul Gugus TA
                    </span>
                </div>

                @php
                    $activeStatus = request('status', '');

                    // Peta kategori teknologi standar per topik (A1 - A5) untuk pengelompokan optgroup
                    $topikLabels = [
                        'A1' => 'A1 - Sistem Informasi & API',
                        'A2' => 'A2 - Internet of Things (IoT)',
                        'A3' => 'A3 - Pengembangan Game',
                        'A4' => 'A4 - Virtual / Augmented Reality',
                        'A5' => 'A5 - Data Mining / AI / SPK',
                        'KUSTOM' => 'Spesifikasi Kustom / Lainnya',
                    ];

                    $kamusTopikTag = [
                        'A1' => [
                            'laravel 13',
                            'midtrans payment gateway',
                            'duitku payment gateway',
                            'fonnte whatsapp gateway',
                            'telegram bot api',
                            'rajaongkir api',
                            'google maps / geolocation api',
                            'smtp email notification',
                            'restful api integration',
                            'multi-role authentication (3+ role)',
                            'export laporan pdf & excel',
                            'qr code / barcode generator',
                        ],
                        'A2' => [
                            'esp32 / arduino microcontroller',
                            'mqtt broker protocol',
                            'sensor dht22 / suhu & kelembaban',
                            'sensor ultrasonik / jarak',
                            'sensor ph / turbidity air',
                            'relay aktuator otomatis',
                            'real-time web dashboard',
                            'telegram / wa alert notification',
                            'rest api data logging',
                            'grafik monitoring real-time',
                        ],
                        'A3' => [
                            'unity engine (c#)',
                            'godot engine',
                            'mysql / sqlite player database',
                            'sistem save & load progress',
                            'leaderboard & sistem skor',
                            'finite state machine (ai musuh)',
                            'inventory & quest system',
                            'audio & sound effects (sfx)',
                            '3+ level / stage bertahap',
                            'webgl / android build',
                        ],
                        'A4' => [
                            'unity 3d + vuforia sdk',
                            'arcore / arkit',
                            'webxr / three.js',
                            'blender 3d custom assets',
                            'marker-based tracking',
                            'markerless plane detection',
                            '3d object interaction & animasi',
                            'audio narasi & info panel',
                            'optimasi 30+ fps mobile/vr',
                        ],
                        'A5' => [
                            'metode ahp (analytical hierarchy process)',
                            'metode saw (simple additive weighting)',
                            'metode topsis',
                            'algoritma naive bayes',
                            'algoritma random forest / decision tree',
                            'algoritma k-means clustering',
                            'dataset riil 100-500+ record',
                            'visualisasi grafik & chart.js',
                            'uji akurasi / confusion matrix',
                            'export hasil perankingan pdf/excel',
                        ],
                    ];

                    $groupedTags = [];
                    foreach ($listIntegrasi ?? [] as $tagInt) {
                        $lower = strtolower(trim($tagInt));
                        $foundGroup = 'KUSTOM';
                        foreach ($kamusTopikTag as $kodeKamus => $daftarKamus) {
                            if (in_array($lower, $daftarKamus, true)) {
                                $foundGroup = $kodeKamus;
                                break;
                            }
                        }
                        $groupedTags[$foundGroup][] = $tagInt;
                    }
                @endphp

                <!-- Stat Overview Cards (Clickable Filter) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Total / Semua -->
                    <a href="{{ route('gugusta.verifikasi', array_merge(request()->except('status', 'page'))) }}"
                        class="bg-white rounded-2xl p-4 border transition-all flex items-center justify-between {{ $activeStatus === '' ? 'border-slate-900 ring-2 ring-slate-900/10 shadow-sm' : 'border-slate-200 hover:border-slate-300' }}">
                        <div>
                            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Semua
                                Pengajuan
                            </p>
                            <p class="text-2xl font-bold text-slate-900 mt-1">{{ $totalPengajuan ?? 0 }}</p>
                        </div>
                        <div class="p-2.5 bg-slate-100 text-slate-600 rounded-xl border border-slate-200/60">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                    </a>

                    <!-- Menunggu Review -->
                    <a href="{{ route('gugusta.verifikasi', array_merge(request()->except('page'), ['status' => 'Menunggu'])) }}"
                        class="bg-white rounded-2xl p-4 border transition-all flex items-center justify-between {{ $activeStatus === 'Menunggu' ? 'border-amber-500 ring-2 ring-amber-500/15 shadow-sm' : 'border-slate-200 hover:border-amber-300' }}">
                        <div>
                            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Menunggu
                                Review</p>
                            <p class="text-2xl font-bold text-amber-600 mt-1">{{ $menungguReview ?? 0 }}</p>
                        </div>
                        <div class="p-2.5 bg-amber-50 text-amber-600 rounded-xl border border-amber-200/60">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </a>

                    <!-- Telah Disetujui -->
                    <a href="{{ route('gugusta.verifikasi', array_merge(request()->except('page'), ['status' => 'Disetujui'])) }}"
                        class="bg-white rounded-2xl p-4 border transition-all flex items-center justify-between {{ $activeStatus === 'Disetujui' ? 'border-emerald-500 ring-2 ring-emerald-500/15 shadow-sm' : 'border-slate-200 hover:border-emerald-300' }}">
                        <div>
                            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Telah
                                Disetujui</p>
                            <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $telahDisetujui ?? 0 }}</p>
                        </div>
                        <div class="p-2.5 bg-emerald-50 text-emerald-600 rounded-xl border border-emerald-200/60">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </a>

                    <!-- Ditolak -->
                    <a href="{{ route('gugusta.verifikasi', array_merge(request()->except('page'), ['status' => 'Ditolak'])) }}"
                        class="bg-white rounded-2xl p-4 border transition-all flex items-center justify-between {{ $activeStatus === 'Ditolak' ? 'border-rose-500 ring-2 ring-rose-500/15 shadow-sm' : 'border-slate-200 hover:border-rose-300' }}">
                        <div>
                            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Ditolak</p>
                            <p class="text-2xl font-bold text-rose-600 mt-1">{{ $telahDitolak ?? 0 }}</p>
                        </div>
                        <div class="p-2.5 bg-rose-50 text-rose-600 rounded-xl border border-rose-200/60">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </a>
                </div>

                <!-- Table Card Container -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

                    <!-- Quick Status Filter Tabs -->
                    <div
                        class="px-5 pt-4 pb-3 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <a href="{{ route('gugusta.verifikasi', array_merge(request()->except('status', 'page'))) }}"
                                class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $activeStatus === '' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                                Semua
                            </a>
                            <a href="{{ route('gugusta.verifikasi', array_merge(request()->except('page'), ['status' => 'Menunggu'])) }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $activeStatus === 'Menunggu' ? 'bg-amber-500 text-white' : 'text-slate-600 hover:bg-amber-50 hover:text-amber-700' }}">
                                <span
                                    class="w-1.5 h-1.5 rounded-full {{ $activeStatus === 'Menunggu' ? 'bg-white' : 'bg-amber-500' }}"></span>
                                Menunggu Review
                            </a>
                            <a href="{{ route('gugusta.verifikasi', array_merge(request()->except('page'), ['status' => 'Disetujui'])) }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $activeStatus === 'Disetujui' ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-emerald-50 hover:text-emerald-700' }}">
                                <span
                                    class="w-1.5 h-1.5 rounded-full {{ $activeStatus === 'Disetujui' ? 'bg-white' : 'bg-emerald-500' }}"></span>
                                Disetujui (ACC)
                            </a>
                            <a href="{{ route('gugusta.verifikasi', array_merge(request()->except('page'), ['status' => 'Ditolak'])) }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $activeStatus === 'Ditolak' ? 'bg-rose-600 text-white' : 'text-slate-600 hover:bg-rose-50 hover:text-rose-700' }}">
                                <span
                                    class="w-1.5 h-1.5 rounded-full {{ $activeStatus === 'Ditolak' ? 'bg-white' : 'bg-rose-500' }}"></span>
                                Ditolak
                            </a>
                        </div>

                        <span id="proposalCountLabel" class="text-[11px] text-slate-400 font-medium">
                            Menampilkan {{ count($proposals ?? []) }} data
                        </span>
                    </div>

                    <!-- Search & Filter Bar -->
                    <form method="GET" action="{{ route('gugusta.verifikasi') }}"
                        class="p-4 border-b border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="relative flex-1 max-w-sm">
                            <span
                                class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Cari nama, NIM, judul, atau teknologi..."
                                class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 bg-white focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all">
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <!-- Dropdown Filter Topik (Client-side Instant Filter) -->
                            <select id="filterTopikSelect"
                                class="px-3 py-2 text-xs rounded-xl border border-slate-200 bg-white text-slate-700 focus:outline-none focus:border-blue-600 cursor-pointer">
                                <option value="">Semua Topik (A1 - A5)</option>
                                <option value="A1">A1 - Sistem Informasi</option>
                                <option value="A2">A2 - Internet of Things (IoT)</option>
                                <option value="A3">A3 - Pengembangan Game</option>
                                <option value="A4">A4 - Virtual / Augmented Reality</option>
                                <option value="A5">A5 - Data Mining / AI / SPK</option>
                            </select>

                            <!-- Dropdown Filter Teknologi & Spesifikasi (Dikelompokkan per Topik) -->
                            <select name="integrasi" id="filterTeknologiSelect" onchange="this.form.submit()"
                                class="px-3 py-2 text-xs rounded-xl border border-slate-200 bg-white text-slate-700 focus:outline-none focus:border-blue-600 cursor-pointer max-w-[240px]">
                                <option value="">Semua Teknologi &amp; Spesifikasi</option>
                                @foreach ($topikLabels as $kodeGroup => $labelGroup)
                                    @if (!empty($groupedTags[$kodeGroup]))
                                        <optgroup label="{{ $labelGroup }}"
                                            data-group-topik="{{ $kodeGroup }}">
                                            @foreach ($groupedTags[$kodeGroup] as $tagInt)
                                                <option value="{{ $tagInt }}"
                                                    {{ request('integrasi') == $tagInt ? 'selected' : '' }}>
                                                    {{ $tagInt }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endif
                                @endforeach
                            </select>

                            <!-- Dropdown Filter Status -->
                            <select name="status" onchange="this.form.submit()"
                                class="px-3 py-2 text-xs rounded-xl border border-slate-200 bg-white text-slate-700 focus:outline-none focus:border-blue-600 cursor-pointer">
                                <option value="">Semua Status</option>
                                <option value="Menunggu" {{ $activeStatus === 'Menunggu' ? 'selected' : '' }}>
                                    Menunggu Review</option>
                                <option value="Disetujui" {{ $activeStatus === 'Disetujui' ? 'selected' : '' }}>
                                    Disetujui</option>
                                <option value="Ditolak" {{ $activeStatus === 'Ditolak' ? 'selected' : '' }}>
                                    Ditolak</option>
                            </select>

                            @if (request()->filled('search') || request()->filled('integrasi') || request()->filled('status'))
                                <a href="{{ route('gugusta.verifikasi') }}"
                                    class="px-3 py-2 text-xs font-semibold text-slate-600 bg-white border border-slate-200 hover:bg-slate-100 rounded-xl transition-colors">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>

                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                    <th class="py-3.5 px-5">Mahasiswa</th>
                                    <th class="py-3.5 px-5">Judul Proposal, Topik &amp; Spesifikasi</th>
                                    <th class="py-3.5 px-5">Status</th>
                                    <th class="py-3.5 px-5 text-center">Aksi Keputusan</th>
                                </tr>
                            </thead>
                            <tbody id="proposalTableBody" class="divide-y divide-slate-100 text-xs">
                                @forelse ($proposals ?? [] as $item)
                                    @php
                                        $namaMhs = $item->nama_mahasiswa ?? ($item->mahasiswa->nama ?? '-');
                                        $nimMhs = $item->nim_mahasiswa ?? ($item->mahasiswa->nim ?? '-');
                                        $mhsId =
                                            $item->user_id ?? ($item->mahasiswa_id ?? ($item->mahasiswa->id ?? null));
                                        $kodeRowTopik = strtoupper(trim($item->kode_topik ?? ''));
                                        $tags = array_filter(
                                            array_map('trim', explode(',', $item->integrasi_sistem ?? '')),
                                        );
                                    @endphp
                                    <tr data-topik="{{ $kodeRowTopik }}"
                                        class="proposal-row hover:bg-slate-50/60 transition-colors">
                                        <td class="py-4 px-5 align-top">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-full bg-slate-800 text-white font-bold flex items-center justify-center text-[11px] tracking-wider shrink-0">
                                                    {{ strtoupper(substr($namaMhs, 0, 2)) }}
                                                </div>
                                                <div>
                                                    <div class="font-bold text-slate-900">{{ $namaMhs }}</div>
                                                    <div class="text-[11px] text-slate-400 font-mono mt-0.5">
                                                        {{ $nimMhs }}</div>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="py-4 px-5 align-top max-w-lg">
                                            <div class="font-semibold text-slate-800 leading-snug">
                                                {{ $item->judul }}
                                            </div>

                                            <div class="mt-2 flex flex-wrap items-center gap-1.5">
                                                <span
                                                    class="inline-block px-2.5 py-0.5 text-[11px] font-medium bg-slate-100 text-slate-700 border border-slate-200/80 rounded-md">
                                                    {{ ($item->kode_topik ? $item->kode_topik . ' - ' : '') . ($item->nama_topik ?? ($item->topik ?? 'Topik Terpilih')) }}
                                                </span>
                                                <span
                                                    class="inline-block px-2 py-0.5 text-[10px] font-medium text-emerald-700 bg-emerald-50/70 border border-emerald-200/70 rounded-md">
                                                    ✓ ACC Dospem
                                                </span>
                                                @if ($mhsId)
                                                    <a href="{{ route('gugus.ahp.index', ['mahasiswa_id' => $mhsId]) }}"
                                                        class="inline-flex items-center gap-1 px-2 py-0.5 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 rounded-md text-[10px] font-bold transition-colors">
                                                        <span>Audit Perhitungan SPK &rarr;</span>
                                                    </a>
                                                @endif
                                            </div>

                                            <!-- Daftar Tag Teknologi / Spesifikasi -->
                                            @if (count($tags) > 0)
                                                <div class="mt-2.5 flex flex-wrap gap-1.5">
                                                    @foreach ($tags as $tag)
                                                        <a href="{{ route('gugusta.verifikasi', array_merge(request()->query(), ['integrasi' => $tag])) }}"
                                                            title="Filter berdasarkan {{ $tag }}"
                                                            class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-medium transition-colors {{ request('integrasi') === $tag ? 'bg-slate-800 text-white' : 'bg-slate-100/90 text-slate-600 hover:bg-slate-200/80' }}">
                                                            {{ $tag }}
                                                        </a>
                                                    @endforeach
                                                </div>
                                            @endif

                                            @if (!empty($item->catatan_gugusta))
                                                <p
                                                    class="mt-2 text-[11px] text-slate-600 italic bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-200/70">
                                                    Catatan Gugus TA: "{{ $item->catatan_gugusta }}"
                                                </p>
                                            @endif
                                        </td>

                                        <td class="py-4 px-5 align-top whitespace-nowrap">
                                            @if (in_array($item->status, ['Disetujui', 'Disetujui Gugus TA', 'ACC Final']))
                                                <span
                                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                    Disetujui
                                                </span>
                                            @elseif (in_array($item->status, ['Ditolak', 'Ditolak Gugus TA']))
                                                <span
                                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200/70">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                    Ditolak
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200/70">
                                                    <span
                                                        class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                                    Menunggu Review
                                                </span>
                                            @endif
                                        </td>

                                        <td class="py-4 px-5 align-top whitespace-nowrap">
                                            @if (in_array($item->status, ['Disetujui Dospem', 'Menunggu Verifikasi Gugus TA']))
                                                <div class="flex items-center justify-center gap-2">
                                                    <form action="{{ url('/gugus-ta/verifikasi/' . $item->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('ACC judul ini dan otomatis simpan ke Arsip Judul?')">
                                                        @csrf
                                                        <input type="hidden" name="aksi" value="setujui">
                                                        <button type="submit"
                                                            class="px-3.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg text-xs transition-colors shadow-xs cursor-pointer">
                                                            ACC Judul
                                                        </button>
                                                    </form>

                                                    <button type="button"
                                                        onclick="openTolakModal('{{ $item->id }}', '{{ addslashes($namaMhs) }}')"
                                                        class="px-3 py-1.5 bg-white hover:bg-rose-50 text-rose-600 border border-slate-200 hover:border-rose-200 font-semibold rounded-lg text-xs transition-colors cursor-pointer">
                                                        Tolak
                                                    </button>
                                                </div>
                                            @else
                                                <div class="text-center text-[11px] text-slate-400 italic">
                                                    Terverifikasi
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-12 text-center text-slate-400">
                                            <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    stroke-width="1.5"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                </path>
                                            </svg>
                                            <p class="font-medium text-slate-500">Tidak ada pengajuan judul pada filter
                                                ini
                                            </p>
                                            <p class="text-[11px] text-slate-400 mt-0.5">Coba ubah filter status atau
                                                kata
                                                kunci pencarian Anda.</p>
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

    <!-- MODAL TOLAK VERIFIKASI JUDUL -->
    <div id="modalTolakJudul" class="hidden fixed inset-0 z-[100] items-center justify-center p-4">
        <div onclick="closeTolakModal()" class="absolute inset-0 bg-slate-900/60 backdrop-blur-xs cursor-pointer">
        </div>
        <div class="relative bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 bg-[#0F172A] text-white">
                <h3 class="text-base font-bold">Tolak Pengajuan Judul</h3>
                <p class="text-xs text-slate-300 mt-0.5">Mahasiswa: <span id="tolakNamaMhs"
                        class="font-semibold text-white"></span></p>
            </div>

            <form id="formTolakJudul" method="POST" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="aksi" value="tolak">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Alasan Penolakan / Catatan
                        Revisi</label>
                    <textarea name="catatan_gugusta" rows="3" required
                        placeholder="Contoh: Judul memiliki kemiripan tinggi dengan arsip sebelumnya, silakan perjelas studi kasus..."
                        class="w-full px-3.5 py-2.5 text-xs bg-slate-50/70 rounded-xl border border-slate-200 focus:bg-white focus:outline-none focus:border-slate-400"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeTolakModal()"
                        class="px-4 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-semibold rounded-xl cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-xs cursor-pointer">
                        Kirim Penolakan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <x-modal-role aktif="gugus_ta" />

    <!-- SCRIPT -->
    <script>
        const profileBtn = document.getElementById('profileBtn');
        const profileDropdown = document.getElementById('profileDropdown');

        if (profileBtn && profileDropdown) {
            profileBtn.addEventListener('click', (event) => {
                event.stopPropagation();
                profileDropdown.classList.toggle('hidden');
            });

            document.addEventListener('click', (event) => {
                if (!profileDropdown.contains(event.target) && !profileDropdown.classList.contains('hidden')) {
                    profileDropdown.classList.add('hidden');
                }
            });
        }

        const btnGantiRole = document.getElementById('btnGantiRole');
        const modalRole = document.getElementById('modalRole');
        const closeModalRole = document.getElementById('closeModalRole');
        const modalOverlay = document.getElementById('modalOverlay');

        if (btnGantiRole && modalRole) {
            btnGantiRole.addEventListener('click', () => {
                profileDropdown.classList.add('hidden');
                modalRole.classList.remove('hidden');
            });
        }

        const tutupModalRole = () => modalRole && modalRole.classList.add('hidden');
        if (closeModalRole) closeModalRole.addEventListener('click', tutupModalRole);
        if (modalOverlay) modalOverlay.addEventListener('click', tutupModalRole);

        // Cascading Filter Topik (A1 - A5) -> Filter Tabel & Opsi Teknologi
        const filterTopikSelect = document.getElementById('filterTopikSelect');
        const filterTeknologiSelect = document.getElementById('filterTeknologiSelect');
        const proposalRows = document.querySelectorAll('.proposal-row');
        const countLabel = document.getElementById('proposalCountLabel');

        // Simpan clone seluruh optgroup awal agar kompatibel di semua browser
        const allOptgroups = filterTeknologiSelect ?
            Array.from(filterTeknologiSelect.querySelectorAll('optgroup')).map(og => og.cloneNode(true)) : [];

        function updateTeknologiDropdown(selectedTopik) {
            if (!filterTeknologiSelect) return;

            const currentSelectedVal = filterTeknologiSelect.value;

            // Kumpulkan tag kustom yang muncul di baris milik selectedTopik
            const customTagsInTopik = new Set();
            if (selectedTopik !== '') {
                proposalRows.forEach(row => {
                    if ((row.getAttribute('data-topik') || '') === selectedTopik) {
                        row.querySelectorAll('a[title^="Filter berdasarkan "]').forEach(a => {
                            customTagsInTopik.add(a.textContent.trim().toLowerCase());
                        });
                    }
                });
            }

            // Kosongkan opsi selain default "Semua Teknologi & Spesifikasi"
            const defaultOption = filterTeknologiSelect.querySelector('option[value=""]');
            filterTeknologiSelect.innerHTML = '';
            if (defaultOption) filterTeknologiSelect.appendChild(defaultOption);

            let stillValid = false;

            allOptgroups.forEach(og => {
                const groupTopik = og.getAttribute('data-group-topik');

                if (selectedTopik === '' || groupTopik === selectedTopik) {
                    const clonedOg = og.cloneNode(true);
                    filterTeknologiSelect.appendChild(clonedOg);
                    if (Array.from(clonedOg.querySelectorAll('option')).some(o => o.value === currentSelectedVal)) {
                        stillValid = true;
                    }
                } else if (groupTopik === 'KUSTOM') {
                    // Tampilkan tag kustom hanya jika memang dipakai pada topik terpilih
                    const matchingCustomOpts = Array.from(og.querySelectorAll('option')).filter(opt =>
                        customTagsInTopik.has(opt.value.trim().toLowerCase())
                    );
                    if (matchingCustomOpts.length > 0) {
                        const clonedCustomOg = document.createElement('optgroup');
                        clonedCustomOg.label = og.label;
                        clonedCustomOg.setAttribute('data-group-topik', 'KUSTOM');
                        matchingCustomOpts.forEach(opt => {
                            const clonedOpt = opt.cloneNode(true);
                            clonedCustomOg.appendChild(clonedOpt);
                            if (clonedOpt.value === currentSelectedVal) stillValid = true;
                        });
                        filterTeknologiSelect.appendChild(clonedCustomOg);
                    }
                }
            });

            filterTeknologiSelect.value = stillValid ? currentSelectedVal : '';
        }

        if (filterTopikSelect) {
            filterTopikSelect.addEventListener('change', function() {
                const selectedTopik = this.value;
                let visibleCount = 0;

                proposalRows.forEach(row => {
                    const rowTopik = row.getAttribute('data-topik') || '';
                    if (selectedTopik === '' || rowTopik === selectedTopik) {
                        row.classList.remove('hidden');
                        visibleCount++;
                    } else {
                        row.classList.add('hidden');
                    }
                });

                if (countLabel) {
                    countLabel.textContent = `Menampilkan ${visibleCount} data`;
                }

                updateTeknologiDropdown(selectedTopik);
            });
        }

        function openTolakModal(id, nama) {
            document.getElementById('formTolakJudul').action = '/gugus-ta/verifikasi/' + id;
            document.getElementById('tolakNamaMhs').textContent = nama;
            const modal = document.getElementById('modalTolakJudul');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeTolakModal() {
            const modal = document.getElementById('modalTolakJudul');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }
    </script>
