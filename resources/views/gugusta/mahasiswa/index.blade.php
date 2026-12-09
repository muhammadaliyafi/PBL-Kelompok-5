<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Mahasiswa - SIPETA</title>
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

                    <a href="{{ route('gugusta.verifikasi') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-2xl text-slate-200 hover:bg-slate-800/60 transition-all">
                        <svg class="w-5 h-5 stroke-[2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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


                    <!-- Bobot Kriteria (AHP) -->
                    <a href="{{ route('gugus.ahp.index') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-2xl text-slate-200 hover:bg-slate-800/60 transition-all">
                        <svg class="w-5 h-5 stroke-[2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <span>Bobot Kriteria (AHP)</span>
                    </a>

                    <!-- Data Mahasiswa (Active) -->
                    <a href="{{ url('/gugus-ta/mahasiswa') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-bold rounded-2xl bg-blue-600 text-white shadow-lg shadow-blue-600/30 transition-all">
                        <svg class="w-5 h-5 stroke-[2.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

                <!-- NOTIFIKASI -->
                @if ($errors->any())
                    <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-xs shadow-xs">
                        <div class="flex items-center gap-2 font-bold mb-1">
                            <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>Gagal Memproses Data!</span>
                        </div>
                        <ul class="list-disc list-inside space-y-0.5 text-rose-700 pl-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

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

                <!-- BANNER HEADER -->

                <!-- KOTAK ANTREAN VERIFIKASI MAHASISWA BARU (LAPISAN 2) -->
                @if (isset($mahasiswaPending) && $mahasiswaPending->count() > 0)
                    <div class="bg-amber-50/90 border border-amber-300 rounded-2xl p-5 shadow-xs space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5">
                                <span
                                    class="w-8 h-8 rounded-xl bg-amber-500 text-white flex items-center justify-center font-bold text-xs shadow-xs shrink-0">
                                    {{ $mahasiswaPending->count() }}
                                </span>
                                <div>
                                    <h4 class="text-sm font-bold text-amber-950">Antrean Verifikasi Kelayakan 4
                                        Semester</h4>
                                    <p class="text-xs text-amber-800">
                                        Mahasiswa berikut lolos filter angkatan NIM (&ge; 2 tahun studi) dan menunggu
                                        persetujuan Gugus TA untuk masuk ke sistem.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl border border-amber-200 overflow-x-auto">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead>
                                    <tr
                                        class="bg-amber-100/60 text-amber-900 text-[11px] font-bold uppercase tracking-wider border-b border-amber-200">
                                        <th class="py-2.5 px-4">Mahasiswa</th>
                                        <th class="py-2.5 px-4">NIM</th>
                                        <th class="py-2.5 px-4">Est. Angkatan</th>
                                        <th class="py-2.5 px-4">Waktu Login</th>
                                        <th class="py-2.5 px-4 text-right">Keputusan Gugus TA</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-amber-100">
                                    @foreach ($mahasiswaPending as $pending)
                                        @php
                                            $estAngkatan =
                                                !empty($pending->nim) && strlen($pending->nim) >= 2
                                                    ? '20' . substr($pending->nim, 0, 2)
                                                    : '-';
                                        @endphp
                                        <tr class="hover:bg-amber-50/40">
                                            <td class="py-3 px-4">
                                                <div class="font-bold text-slate-900">{{ $pending->nama }}</div>
                                                <div class="text-[11px] text-slate-500">{{ $pending->email }}</div>
                                            </td>
                                            <td class="py-3 px-4 font-mono font-semibold text-slate-800">
                                                {{ $pending->nim ?? '-' }}
                                            </td>
                                            <td class="py-3 px-4">
                                                <span
                                                    class="px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 border border-blue-200 font-semibold text-[11px]">
                                                    Angkatan {{ $estAngkatan }}
                                                </span>
                                            </td>
                                            <td class="py-3 px-4 text-slate-500">
                                                {{ $pending->created_at ? $pending->created_at->diffForHumans() : '-' }}
                                            </td>
                                            <td class="py-3 px-4">
                                                <div class="flex items-center justify-end gap-2">
                                                    <!-- Tombol ACC -->
                                                    <form action="{{ route('gugusta.mahasiswa.acc', $pending->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('ACC mahasiswa {{ addslashes($pending->nama) }} agar bisa masuk ke sistem pengajuan TA?')">
                                                        @csrf
                                                        <button type="submit"
                                                            class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-[11px] transition-colors flex items-center gap-1 cursor-pointer shadow-xs">
                                                            <svg class="w-3.5 h-3.5" fill="none"
                                                                stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M5 13l4 4L19 7" />
                                                            </svg>
                                                            ACC Masuk
                                                        </button>
                                                    </form>

                                                    <!-- Tombol Tolak -->
                                                    <button type="button"
                                                        onclick="openTolakVerifikasiModal('{{ $pending->id }}', '{{ addslashes($pending->nama) }}', '{{ $pending->nim }}')"
                                                        class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200 hover:border-rose-600 font-semibold text-[11px] transition-colors flex items-center gap-1 cursor-pointer">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                        </svg>
                                                        Tolak
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                <div
                    class="bg-[#0F172A] rounded-2xl p-6 text-white shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2.5 mb-1">
                            <h3 class="text-base font-bold">Kelola Data Mahasiswa</h3>
                            <span
                                class="px-2.5 py-0.5 bg-slate-800 text-slate-300 rounded-lg text-[10px] font-semibold border border-slate-700">
                                Modul Gugus TA
                            </span>
                        </div>
                        <p class="text-slate-300 text-xs">Pusat manajemen akun, impor massal CSV, dan pemantauan status
                            akademik mahasiswa Tugas Akhir</p>
                    </div>

                    <!-- Global Actions: Import CSV & Bersihkan Semua -->
                    <div class="flex flex-wrap items-center gap-2.5">
                        <form action="/gugus-ta/mahasiswa/import" method="POST" enctype="multipart/form-data"
                            class="flex items-center gap-2 bg-slate-800/90 p-1.5 border border-slate-700 rounded-xl">
                            @csrf
                            <input type="file" name="file_excel" accept=".csv" required
                                class="text-[11px] text-slate-300 max-w-[185px] file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-slate-700 file:text-white hover:file:bg-slate-600 cursor-pointer">
                            <button type="submit"
                                class="bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors flex items-center gap-1.5 shrink-0 cursor-pointer shadow-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                                Import CSV
                            </button>
                        </form>

                        <form action="/gugus-ta/mahasiswa-delete-all" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus SELURUH data mahasiswa?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="px-3.5 py-2 text-xs font-semibold text-rose-300 hover:text-white bg-rose-950/60 hover:bg-rose-600 border border-rose-800/70 hover:border-rose-600 rounded-xl transition-colors flex items-center gap-1.5 cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Bersihkan Semua
                            </button>
                        </form>
                    </div>
                </div>

                @php
                    $mhsCollection = collect($mahasiswa ?? []);
                    $statTotal = $totalMahasiswa ?? $mhsCollection->count();
                    $statAktif =
                        $mhsAktif ??
                        $mhsCollection->filter(fn($m) => ($m->status_aktif ?? 'Aktif') === 'Aktif')->count();
                    $statVeteran =
                        $mhsVeteran ??
                        $mhsCollection->filter(fn($m) => now()->year - ($m->angkatan ?? now()->year) >= 3)->count();
                    $activeStatus = request('status_aktif', '');
                @endphp

                <!-- 3 STAT OVERVIEW CARDS (CLICKABLE FILTER) -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <!-- Total Mahasiswa -->
                    <a href="{{ url('/gugus-ta/mahasiswa') . (request()->except('status_aktif', 'veteran', 'page') ? '?' . http_build_query(request()->except('status_aktif', 'veteran', 'page')) : '') }}"
                        class="bg-white rounded-2xl p-4 border transition-all flex items-center justify-between {{ $activeStatus === '' && !request('veteran') ? 'border-slate-900 ring-2 ring-slate-900/10 shadow-sm' : 'border-slate-200 hover:border-slate-300' }}">
                        <div>
                            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Total
                                Mahasiswa
                            </p>
                            <p class="text-2xl font-bold text-slate-900 mt-1">{{ $statTotal }}</p>
                        </div>
                        <div class="p-2.5 bg-slate-100 text-slate-600 rounded-xl border border-slate-200/60">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                    </a>

                    <!-- Mahasiswa Aktif -->
                    <a href="{{ url('/gugus-ta/mahasiswa?' . http_build_query(array_merge(request()->except('page', 'veteran'), ['status_aktif' => 'Aktif']))) }}"
                        class="bg-white rounded-2xl p-4 border transition-all flex items-center justify-between {{ $activeStatus === 'Aktif' ? 'border-emerald-500 ring-2 ring-emerald-500/15 shadow-sm' : 'border-slate-200 hover:border-emerald-300' }}">
                        <div>
                            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Status Aktif
                            </p>
                            <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $statAktif }}</p>
                        </div>
                        <div class="p-2.5 bg-emerald-50 text-emerald-600 rounded-xl border border-emerald-200/60">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </a>

                    <!-- Overtime / Veteran -->
                    <a href="{{ url('/gugus-ta/mahasiswa?' . http_build_query(array_merge(request()->except('page', 'status_aktif'), ['veteran' => '1']))) }}"
                        class="bg-white rounded-2xl p-4 border transition-all flex items-center justify-between {{ request('veteran') == '1' ? 'border-amber-500 ring-2 ring-amber-500/15 shadow-sm' : 'border-slate-200 hover:border-amber-300' }}">
                        <div>
                            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Overtime
                                (&ge;3
                                Thn)</p>
                            <p class="text-2xl font-bold text-amber-600 mt-1">{{ $statVeteran }}</p>
                        </div>
                        <div class="p-2.5 bg-amber-50 text-amber-600 rounded-xl border border-amber-200/60">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                    </a>
                </div>

                <!-- CARD FORM TAMBAH MANUAL & TABEL -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

                    <!-- Kolom Kiri: Form Tambah Manual -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                        <div class="flex items-center justify-between pb-3.5 mb-4 border-b border-slate-100">
                            <div class="flex items-center gap-2">
                                <span
                                    class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                                    </svg>
                                </span>
                                <h3 class="text-sm font-bold text-slate-900">Tambah Mahasiswa</h3>
                            </div>
                            <span
                                class="px-2 py-0.5 text-[10px] font-semibold text-slate-500 bg-slate-100 rounded-md uppercase tracking-wider">Manual</span>
                        </div>

                        <form action="/gugus-ta/mahasiswa" method="POST" class="space-y-4" novalidate>
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">NIM Mahasiswa</label>
                                <input type="text" name="nim" placeholder="Contoh: 2501301052" required
                                    class="w-full px-3.5 py-2.5 text-xs font-mono rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all placeholder:text-slate-400 placeholder:font-sans">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                                <input type="text" name="nama" placeholder="Contoh: Muhammad Ali Yafi" required
                                    class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all placeholder:text-slate-400">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tahun Angkatan</label>
                                <input type="number" name="angkatan" placeholder="Contoh: 2025" required
                                    min="2015" max="2030"
                                    class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all placeholder:text-slate-400 text-slate-700">
                            </div>

                            <div class="pt-1">
                                <button type="submit"
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold py-2.5 rounded-xl transition-colors shadow-xs flex items-center justify-center gap-1.5 cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                    Simpan Mahasiswa
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Kolom Kanan: Tabel Daftar Mahasiswa + Form Bulk Delete -->
                    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

                        <!-- Filter & Search Bar -->
                        <div
                            class="p-4 border-b border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">Daftar
                                    Mahasiswa</span>
                                <span
                                    class="px-2 py-0.5 text-[11px] font-semibold bg-slate-200/70 text-slate-700 rounded-md">
                                    {{ $mhsCollection->count() }}
                                </span>
                            </div>

                            <form action="/gugus-ta/mahasiswa" method="GET"
                                class="flex flex-wrap items-center gap-2">
                                <select name="angkatan" onchange="this.form.submit()"
                                    class="px-3 py-1.5 text-xs rounded-xl border border-slate-200 bg-white text-slate-700 focus:outline-none focus:border-blue-600 cursor-pointer">
                                    <option value="">Semua Angkatan</option>
                                    @foreach (['2025', '2024', '2023', '2022', '2021'] as $thn)
                                        <option value="{{ $thn }}"
                                            {{ request('angkatan') == $thn ? 'selected' : '' }}>
                                            Angkatan {{ $thn }}
                                        </option>
                                    @endforeach
                                </select>

                                <div class="relative">
                                    <span
                                        class="absolute inset-y-0 left-0 flex items-center pl-2.5 pointer-events-none text-slate-400">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </span>
                                    <input type="text" name="search" value="{{ request('search') }}"
                                        placeholder="Cari NIM / Nama..."
                                        class="pl-8 pr-3 py-1.5 text-xs rounded-xl border border-slate-200 bg-white focus:outline-none focus:border-blue-600 w-36 sm:w-44 placeholder:text-slate-400">
                                </div>

                                <button type="submit"
                                    class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold px-3 py-1.5 rounded-xl transition-colors cursor-pointer">
                                    Cari
                                </button>

                                @if (request('search') || request('angkatan') || request('status_aktif') || request('veteran'))
                                    <a href="/gugus-ta/mahasiswa"
                                        class="px-2.5 py-1.5 text-xs font-semibold text-slate-600 bg-white border border-slate-200 hover:bg-slate-100 rounded-xl transition-colors">
                                        Reset
                                    </a>
                                @endif
                            </form>
                        </div>

                        <!-- FORM BULK DELETE MELEKAT PADA TABEL -->
                        <form action="/gugus-ta/mahasiswa/bulk-delete" method="POST" id="bulkDeleteForm"
                            onsubmit="return confirm('Yakin ingin menghapus mahasiswa yang dipilih?')">
                            @csrf

                            <!-- Toolbar Aksi Terpilih -->
                            <div
                                class="px-5 py-2.5 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                                <div class="flex items-center gap-2 text-xs text-slate-500">
                                    <span id="selectedCount"
                                        class="px-2 py-0.5 rounded-md bg-white border border-slate-200 font-bold text-slate-800">0</span>
                                    <span>mahasiswa dipilih</span>
                                </div>
                                <button type="submit" id="btnBulkDelete" disabled
                                    class="px-3 py-1.5 text-xs font-semibold text-rose-600 bg-white border border-rose-200 rounded-lg hover:bg-rose-50 disabled:opacity-40 disabled:cursor-not-allowed transition-all flex items-center gap-1.5 cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    Hapus Terpilih
                                </button>
                            </div>

                            <!-- Table Area -->
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr
                                            class="bg-slate-50/80 text-slate-500 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200">
                                            <th class="py-3 px-4 w-10 text-center">
                                                <input type="checkbox" id="selectAll"
                                                    class="rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
                                            </th>
                                            <th class="py-3 px-3 w-10 text-center">No</th>
                                            <th class="py-3 px-5">Mahasiswa &amp; NIM</th>
                                            <th class="py-3 px-5">Angkatan</th>
                                            <th class="py-3 px-5 text-center">Status</th>
                                            <th class="py-3 px-5 text-center w-20">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 text-xs text-slate-600">
                                        @forelse($mahasiswa as $index => $mhs)
                                            <tr class="hover:bg-slate-50/70 transition-colors">
                                                <td class="py-3.5 px-4 text-center">
                                                    <input type="checkbox" name="ids[]"
                                                        value="{{ $mhs->id }}"
                                                        class="mhs-checkbox rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
                                                </td>
                                                <td class="py-3.5 px-3 text-center text-slate-400 font-mono">
                                                    {{ $index + 1 }}
                                                </td>
                                                <td class="py-3.5 px-5">
                                                    <div class="flex items-center gap-3">
                                                        <div
                                                            class="w-8 h-8 rounded-full bg-slate-800 text-white font-bold flex items-center justify-center text-[11px] tracking-wider shrink-0">
                                                            {{ strtoupper(substr($mhs->nama, 0, 2)) }}
                                                        </div>
                                                        <div>
                                                            <div class="font-bold text-slate-900">{{ $mhs->nama }}
                                                            </div>
                                                            <div class="text-[11px] font-mono text-slate-500 mt-0.5">
                                                                {{ $mhs->nim }}</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="py-3.5 px-5">
                                                    <div class="flex items-center gap-2">
                                                        <span
                                                            class="font-semibold text-slate-700">{{ $mhs->angkatan }}</span>

                                                        @if (now()->year - $mhs->angkatan >= 3)
                                                            <span
                                                                class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200/70"
                                                                title="Mahasiswa Overtime">
                                                                <span
                                                                    class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                                Veteran
                                                            </span>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td class="py-3.5 px-5 text-center">
                                                    @if (($mhs->status_aktif ?? 'Aktif') == 'Aktif')
                                                        <span
                                                            class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                                            <span
                                                                class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                            Aktif
                                                        </span>
                                                    @elseif($mhs->status_aktif == 'Cuti')
                                                        <span
                                                            class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200/70">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                            Cuti
                                                        </span>
                                                    @else
                                                        <span
                                                            class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200/70">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                            {{ $mhs->status_aktif }}
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="py-3.5 px-5 text-center">
                                                    <button type="button"
                                                        onclick="openEditMhsModal('{{ $mhs->id }}', '{{ $mhs->nim }}', '{{ addslashes($mhs->nama) }}', '{{ $mhs->angkatan }}', '{{ $mhs->status_aktif ?? 'Aktif' }}')"
                                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 text-slate-600 hover:text-blue-600 bg-slate-100/80 hover:bg-blue-50 border border-slate-200/70 hover:border-blue-200 rounded-lg transition-colors text-[11px] font-semibold cursor-pointer"
                                                        title="Edit Data Mahasiswa">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg>
                                                        Edit
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="py-12 text-center text-slate-400">
                                                    <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1.5"
                                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                                    <p class="font-medium text-slate-500">Belum ada data mahasiswa
                                                        ditemukan</p>
                                                    <p class="text-[11px] text-slate-400 mt-0.5">Tambahkan mahasiswa
                                                        secara manual, impor CSV, atau ubah filter pencarian.</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </form>
                    </div>

                </div>

            </main>
        </div>

    </div>

    <!-- MODAL POP-UP EDIT MAHASISWA -->
    <div id="editMhsModal"
        class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs hidden items-center justify-center z-[100] p-4">
        <div class="bg-white rounded-2xl max-w-md w-full shadow-xl overflow-hidden border border-slate-200">
            <div class="px-6 py-4 bg-[#0F172A] text-white flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold">Edit Data Mahasiswa</h3>
                    <p class="text-xs text-slate-300 mt-0.5">Perbarui identitas NIM, nama, angkatan, atau status aktif
                    </p>
                </div>
                <button type="button" onclick="closeEditMhsModal()"
                    class="text-slate-400 hover:text-white transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="editMhsForm" method="POST" class="p-6 space-y-4" novalidate>
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">NIM Mahasiswa</label>
                    <input type="text" id="edit_mhs_nim" name="nim" required
                        class="w-full px-3.5 py-2.5 text-xs font-mono rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                    <input type="text" id="edit_mhs_name" name="nama" required
                        class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tahun Angkatan</label>
                    <input type="number" id="edit_mhs_angkatan" name="angkatan" required min="2015"
                        max="2030"
                        class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Status Aktif</label>
                    <select id="edit_mhs_status_aktif" name="status_aktif"
                        class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all cursor-pointer">
                        <option value="Aktif">Aktif</option>
                        <option value="Cuti">Cuti</option>
                        <option value="Tidak Aktif">Tidak Aktif</option>
                    </select>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" onclick="closeEditMhsModal()"
                        class="px-4 py-2 bg-white border border-slate-200 text-slate-600 text-xs font-semibold rounded-xl hover:bg-slate-50 transition-colors cursor-pointer">Batal</button>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white text-xs font-bold rounded-xl hover:bg-blue-700 transition-colors shadow-xs cursor-pointer">Simpan
                        Perubahan</button>
                </div>
            </form>
        </div>
    </div>


    <!-- MODAL TOLAK VERIFIKASI MAHASISWA -->
    <div id="tolakVerifikasiModal"
        class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs hidden items-center justify-center z-[100] p-4">
        <div class="bg-white rounded-2xl max-w-md w-full shadow-xl overflow-hidden border border-slate-200">
            <div class="px-6 py-4 bg-rose-600 text-white flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold">Tolak Akses Mahasiswa</h3>
                    <p class="text-xs text-rose-100 mt-0.5" id="tolakMhsSubtitle">Mahasiswa belum memenuhi syarat 4
                        semester</p>
                </div>
                <button type="button" onclick="closeTolakVerifikasiModal()"
                    class="text-rose-200 hover:text-white transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="tolakVerifikasiForm" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Alasan Penolakan (Tampil di Layar
                        Mahasiswa)</label>
                    <textarea name="catatan_verifikasi" rows="3" required
                        placeholder="Contoh: Berdasarkan data akademik SIAKAD, Anda masih aktif di Semester 3 (mengulang semester) sehingga belum memenuhi syarat minimal 4 semester."
                        class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-rose-600 focus:ring-2 focus:ring-rose-600/10 transition-all"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" onclick="closeTolakVerifikasiModal()"
                        class="px-4 py-2 bg-white border border-slate-200 text-slate-600 text-xs font-semibold rounded-xl hover:bg-slate-50 transition-colors cursor-pointer">Batal</button>
                    <button type="submit"
                        class="px-4 py-2 bg-rose-600 text-white text-xs font-bold rounded-xl hover:bg-rose-700 transition-colors shadow-xs cursor-pointer">Konfirmasi
                        Tolak</button>
                </div>
            </form>
        </div>
    </div>

    <x-modal-role aktif="gugus_ta" />



    <!-- SCRIPT INTERAKTIF -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectAll = document.getElementById('selectAll');
            const checkboxes = document.querySelectorAll('.mhs-checkbox');
            const btnBulkDelete = document.getElementById('btnBulkDelete');
            const selectedCount = document.getElementById('selectedCount');

            function updateState() {
                const checked = document.querySelectorAll('.mhs-checkbox:checked');
                const count = checked.length;

                if (selectedCount) selectedCount.textContent = count;
                if (btnBulkDelete) btnBulkDelete.disabled = count === 0;

                if (selectAll && checkboxes.length > 0) {
                    selectAll.checked = count === checkboxes.length;
                }
            }

            if (selectAll) {
                selectAll.addEventListener('change', function() {
                    checkboxes.forEach(cb => cb.checked = selectAll.checked);
                    updateState();
                });
            }

            checkboxes.forEach(cb => {
                cb.addEventListener('change', updateState);
            });
        });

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

        function openEditMhsModal(id, nim, name, angkatan, status_aktif) {
            document.getElementById('editMhsForm').action = '/gugus-ta/mahasiswa/' + id;
            document.getElementById('edit_mhs_nim').value = nim;
            document.getElementById('edit_mhs_name').value = name;
            document.getElementById('edit_mhs_angkatan').value = angkatan;
            document.getElementById('edit_mhs_status_aktif').value = status_aktif;

            const modal = document.getElementById('editMhsModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeEditMhsModal() {
            const modal = document.getElementById('editMhsModal');
            if (modal) {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }
        }

        function openTolakVerifikasiModal(id, nama, nim) {
            document.getElementById('tolakVerifikasiForm').action = '/gugus-ta/mahasiswa/' + id + '/tolak-verifikasi';
            document.getElementById('tolakMhsSubtitle').textContent = nama + ' (' + nim + ')';

            const modal = document.getElementById('tolakVerifikasiModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeTolakVerifikasiModal() {
            const modal = document.getElementById('tolakVerifikasiModal');
            if (modal) {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }
        }
    </script>

</body>

</html>
