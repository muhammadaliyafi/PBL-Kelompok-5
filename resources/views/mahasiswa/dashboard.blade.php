@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')
    @php
        $statusJudulRaw = strtolower($pengajuanJudul->status ?? '');
        $isJudulAcc = in_array($statusJudulRaw, ['disetujui', 'divalidasi', 'acc', 'acc final', 'disetujui gugus ta']);
        $isJudulDitolak = in_array($statusJudulRaw, ['ditolak', 'ditolak dospem', 'ditolak gugus ta', 'revisi']);

        // Hitung tahap aktif pada Alur 1 - 5
        $activeAlur = 1; // 1: Isi Kuesioner
        if ($topikDipilih) {
            $activeAlur = 3; // 3: Menunggu Ploting Dospem
        }
        if ($ploting) {
            $activeAlur = 4; // 4: Siap / Sedang Ajukan Judul
        }
        if ($pengajuanJudul && !$isJudulDitolak) {
            $activeAlur = 5; // 5: Tahap Validasi Dospem & Gugus TA
        }
        if ($isJudulAcc) {
            $activeAlur = 6; // Selesai semua (1-5 centang)
        }

        // Persentase progres bar
        $progressPercent = match (true) {
            $isJudulAcc => 100,
            $pengajuanJudul && !$isJudulDitolak => 80,
            (bool) $ploting => 60,
            (bool) $topikDipilih => 40,
            default => 15,
        };
    @endphp

    <div class="space-y-6 max-w-6xl mx-auto pb-8">

        <!-- 1. HERO WELCOME & PROFIL BANNER -->
        <div
            class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#0b132b] via-[#1e3a8a] to-[#2563eb] p-6 sm:p-8 text-white shadow-lg shadow-blue-950/15">
            <!-- Efek Glow Dekoratif -->
            <div class="pointer-events-none absolute -top-24 -right-24 h-72 w-72 rounded-full bg-white/10 blur-2xl"></div>
            <div class="pointer-events-none absolute -bottom-24 left-1/3 h-64 w-64 rounded-full bg-blue-400/15 blur-2xl">
            </div>

            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <!-- Sapaan & Info Sistem -->
                <div class="space-y-2.5 max-w-xl">
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 border border-white/20 text-[11px] font-semibold tracking-wide text-blue-100 backdrop-blur-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Mahasiswa D3 Teknologi Informasi &bull; Politala</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                        Halo, {{ Auth::user()->nama ?? (Auth::user()->name ?? 'Mahasiswa') }}!
                    </h1>
                    <p class="text-xs sm:text-sm text-blue-100/90 leading-relaxed">
                        Pantau progres pengajuan Tugas Akhir mulai dari analisis topik SPK, plotting pembimbing, hingga
                        validasi judul melalui SIPETA.
                    </p>
                </div>

                <!-- Kartu Profil & Tombol Logout -->
                <div class="flex items-center gap-3 self-start lg:self-center">
                    <div
                        class="flex items-center gap-3 bg-white/10 border border-white/20 backdrop-blur-md rounded-2xl px-4 py-3">
                        <div
                            class="w-10 h-10 bg-white text-blue-900 rounded-xl flex items-center justify-center font-extrabold text-sm shadow-sm shrink-0">
                            {{ strtoupper(substr(Auth::user()->nama ?? (Auth::user()->name ?? 'U'), 0, 2)) }}
                        </div>
                        <div class="text-left leading-tight">
                            <p class="text-xs font-bold text-white">
                                {{ Auth::user()->nama ?? (Auth::user()->name ?? 'Pengguna') }}
                            </p>
                            <p class="text-[11px] font-mono text-blue-200 mt-0.5">
                                NIM: {{ Auth::user()->nim ?? '-' }}
                            </p>
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" title="Keluar / Logout"
                            class="p-3 bg-white/10 hover:bg-rose-500/90 text-white border border-white/20 hover:border-rose-400 rounded-2xl transition-all backdrop-blur-md flex items-center justify-center cursor-pointer shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                </path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- 2. PROGRESS TUGAS AKHIR (DINAMIS STEPPER + PROGRESS BAR) -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                <div>
                    <div class="flex items-center gap-2.5">
                        <h2 class="text-base font-bold text-slate-900">Progress Tugas Akhir</h2>
                        <span
                            class="px-2.5 py-0.5 rounded-full bg-blue-50 border border-blue-200 text-blue-700 text-[11px] font-bold">
                            {{ $progressPercent }}% Selesai
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Status tahapan pengajuan topik & judul TA Anda saat ini.</p>
                </div>

                @if ($ploting)
                    <div
                        class="inline-flex items-center gap-2 text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3.5 py-2 rounded-xl">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>Dospem: {{ $ploting->nama_dospem }}</span>
                    </div>
                @elseif ($topikDipilih)
                    <div
                        class="inline-flex items-center gap-2 text-xs font-semibold text-amber-700 bg-amber-50 border border-amber-200 px-3.5 py-2 rounded-xl">
                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                        <span>Menunggu Ploting Gugus TA</span>
                    </div>
                @else
                    <div
                        class="inline-flex items-center gap-2 text-xs font-semibold text-slate-600 bg-slate-100 border border-slate-200 px-3.5 py-2 rounded-xl">
                        <span>Belum Memilih Topik</span>
                    </div>
                @endif
            </div>

            <!-- Stepper Container -->
            <div class="flex items-center justify-between w-full max-w-3xl mx-auto px-2 sm:px-6 py-2">

                <!-- STEP 1: Ajukan Topik -->
                <div class="flex flex-col items-center space-y-2.5 shrink-0">
                    <div
                        class="w-11 h-11 rounded-2xl flex items-center justify-center font-bold text-xs transition-all {{ $topikDipilih ? 'bg-blue-600 text-white shadow-md shadow-blue-600/25 ring-4 ring-blue-50' : 'bg-blue-50 text-blue-600 border-2 border-blue-600' }}">
                        @if ($topikDipilih)
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.5"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                            </svg>
                        @else
                            1
                        @endif
                    </div>
                    <div class="text-center">
                        <span class="block text-xs font-bold text-slate-800">Ajukan Topik</span>
                        <span
                            class="block text-[10px] {{ $topikDipilih ? 'text-emerald-600 font-semibold' : 'text-blue-600 font-medium' }}">
                            {{ $topikDipilih ? 'Selesai' : 'Tahap Saat Ini' }}
                        </span>
                    </div>
                </div>

                <!-- CONNECTOR 1 -> 2 -->
                <div class="flex-1 h-1 mx-3 sm:mx-5 bg-slate-100 rounded-full overflow-hidden self-center mb-8">
                    <div
                        class="h-full bg-gradient-to-r from-blue-600 to-blue-500 transition-all duration-500 {{ $topikDipilih ? 'w-full' : 'w-0' }}">
                    </div>
                </div>

                <!-- STEP 2: Ajukan Judul -->
                <div class="flex flex-col items-center space-y-2.5 shrink-0">
                    <div
                        class="w-11 h-11 rounded-2xl flex items-center justify-center font-bold text-xs transition-all
                        @if ($pengajuanJudul && !$isJudulDitolak) bg-blue-600 text-white shadow-md shadow-blue-600/25 ring-4 ring-blue-50
                        @elseif ($ploting) bg-blue-50 text-blue-600 border-2 border-blue-600
                        @else bg-slate-100 text-slate-400 border border-slate-200 @endif">
                        @if ($pengajuanJudul && !$isJudulDitolak)
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.5"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                            </svg>
                        @else
                            2
                        @endif
                    </div>
                    <div class="text-center">
                        <span
                            class="block text-xs font-bold {{ $ploting || $pengajuanJudul ? 'text-slate-800' : 'text-slate-400' }}">Ajukan
                            Judul</span>
                        <span
                            class="block text-[10px] {{ $pengajuanJudul && !$isJudulDitolak ? 'text-emerald-600 font-semibold' : ($ploting ? 'text-blue-600 font-medium' : 'text-slate-400') }}">
                            @if ($pengajuanJudul && !$isJudulDitolak)
                                Selesai
                            @elseif ($ploting)
                                Siap Diajukan
                            @else
                                Terkunci
                            @endif
                        </span>
                    </div>
                </div>

                <!-- CONNECTOR 2 -> 3 -->
                <div class="flex-1 h-1 mx-3 sm:mx-5 bg-slate-100 rounded-full overflow-hidden self-center mb-8">
                    <div
                        class="h-full bg-gradient-to-r from-blue-600 to-emerald-500 transition-all duration-500 {{ $pengajuanJudul && !$isJudulDitolak ? 'w-full' : 'w-0' }}">
                    </div>
                </div>

                <!-- STEP 3: Status Validasi -->
                <div class="flex flex-col items-center space-y-2.5 shrink-0">
                    <div
                        class="w-11 h-11 rounded-2xl flex items-center justify-center font-bold text-xs transition-all
                        @if ($isJudulAcc) bg-emerald-600 text-white shadow-md shadow-emerald-600/25 ring-4 ring-emerald-50
                        @elseif ($pengajuanJudul && !$isJudulDitolak) bg-blue-50 text-blue-600 border-2 border-blue-600
                        @else bg-slate-100 text-slate-400 border border-slate-200 @endif">
                        @if ($isJudulAcc)
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.5"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                            </svg>
                        @else
                            3
                        @endif
                    </div>
                    <div class="text-center">
                        <span
                            class="block text-xs font-bold {{ $pengajuanJudul && !$isJudulDitolak ? 'text-slate-800' : 'text-slate-400' }}">Status
                            Validasi</span>
                        <span
                            class="block text-[10px] {{ $isJudulAcc ? 'text-emerald-600 font-semibold' : ($pengajuanJudul && !$isJudulDitolak ? 'text-blue-600 font-medium' : 'text-slate-400') }}">
                            @if ($isJudulAcc)
                                ACC Final
                            @elseif ($pengajuanJudul && !$isJudulDitolak)
                                Proses ACC
                            @else
                                Terkunci
                            @endif
                        </span>
                    </div>
                </div>

            </div>
        </div>

        <!-- 3. TIGA CARD STATUS DINAMIS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- CARD 1: STATUS TOPIK -->
            <div
                class="bg-white border border-slate-200/80 hover:border-blue-300 rounded-2xl p-6 shadow-sm hover:shadow-md transition-all flex flex-col justify-between space-y-5 relative overflow-hidden">
                <div class="absolute top-0 inset-x-0 h-1 bg-blue-600"></div>

                <div class="space-y-3.5">
                    <div class="flex items-center justify-between">
                        <div
                            class="w-11 h-11 rounded-xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                </path>
                            </svg>
                        </div>
                        <span
                            class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $topikDipilih ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-blue-50 text-blue-700 border border-blue-200' }}">
                            {{ $topikDipilih ? 'Terpilih' : 'Langkah 1' }}
                        </span>
                    </div>

                    <div>
                        <span class="text-[11px] font-bold text-blue-600 uppercase tracking-wider block">STATUS
                            TOPIK</span>
                        <h3 class="text-base font-extrabold text-slate-900 mt-0.5">
                            {{ $topikDipilih ? 'Sudah Dipilih' : 'Belum Dipilih' }}
                        </h3>
                        @if ($topikDipilih)
                            <p class="text-xs font-semibold text-slate-700 mt-1.5 line-clamp-2 leading-relaxed">
                                {{ $topikDipilih->nama_topik }}
                            </p>
                        @else
                            <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                                Isi kuesioner SPK AHP-SAW untuk menentukan bidang topik TA yang paling sesuai.
                            </p>
                        @endif
                    </div>
                </div>

                <a href="{{ route('mahasiswa.pengajuan-topik') }}"
                    class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs rounded-xl shadow-sm shadow-blue-600/20 transition-all text-center flex items-center justify-center gap-2 cursor-pointer">
                    <span>{{ $topikDipilih ? 'Lihat Topik Pilihan' : 'Pilih Topik Sekarang' }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </a>
            </div>

            <!-- CARD 2: STATUS JUDUL -->
            <div
                class="bg-white border border-slate-200/80 {{ $isJudulDitolak ? 'hover:border-rose-300' : 'hover:border-amber-300' }} rounded-2xl p-6 shadow-sm hover:shadow-md transition-all flex flex-col justify-between space-y-5 relative overflow-hidden">
                <div
                    class="absolute top-0 inset-x-0 h-1 {{ $isJudulDitolak ? 'bg-rose-500' : ($ploting || $pengajuanJudul ? 'bg-amber-500' : 'bg-slate-300') }}">
                </div>

                <div class="space-y-3.5">
                    <div class="flex items-center justify-between">
                        <div
                            class="w-11 h-11 rounded-xl {{ $isJudulDitolak ? 'bg-rose-50 border-rose-100 text-rose-600' : ($ploting || $pengajuanJudul ? 'bg-amber-50 border-amber-100 text-amber-600' : 'bg-slate-100 border-slate-200 text-slate-400') }} border flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                        </div>
                        <span
                            class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                            {{ $isJudulDitolak ? 'bg-rose-50 text-rose-700 border border-rose-200' : ($ploting || $pengajuanJudul ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-slate-100 text-slate-500 border border-slate-200') }}">
                            Langkah 2
                        </span>
                    </div>

                    <div>
                        <span
                            class="text-[11px] font-bold {{ $isJudulDitolak ? 'text-rose-600' : ($ploting || $pengajuanJudul ? 'text-amber-600' : 'text-slate-400') }} uppercase tracking-wider block">STATUS
                            JUDUL</span>
                        <h3 class="text-base font-extrabold text-slate-900 mt-0.5">
                            @if ($pengajuanJudul)
                                {{ $pengajuanJudul->status ?? 'Sudah Diajukan' }}
                            @elseif ($ploting)
                                Siap Diajukan
                            @elseif ($topikDipilih)
                                Menunggu Ploting Dospem
                            @else
                                Belum Tersedia
                            @endif
                        </h3>

                        @if ($pengajuanJudul)
                            <p
                                class="text-xs font-semibold {{ $isJudulDitolak ? 'text-rose-700' : 'text-slate-700' }} mt-1.5 line-clamp-2 leading-relaxed">
                                "{{ $pengajuanJudul->judul_ta }}"
                            </p>
                        @elseif ($ploting)
                            <p class="text-xs text-emerald-700 font-semibold mt-1.5 leading-relaxed">
                                Dospem: {{ $ploting->nama_dospem }}
                            </p>
                        @elseif ($topikDipilih)
                            <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                                Gugus TA sedang memproses ploting Dospem untuk Anda.
                            </p>
                        @else
                            <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                                Selesaikan pemilihan topik terlebih dahulu.
                            </p>
                        @endif
                    </div>
                </div>

                @if ($pengajuanJudul)
                    <a href="{{ route('mahasiswa.pengajuan-judul') }}"
                        class="w-full py-2.5 px-4 {{ $isJudulDitolak ? 'bg-rose-600 hover:bg-rose-700 shadow-rose-600/20' : 'bg-amber-500 hover:bg-amber-600 shadow-amber-500/20' }} text-white font-semibold text-xs rounded-xl shadow-sm transition-all text-center flex items-center justify-center gap-2 cursor-pointer">
                        <span>{{ $isJudulDitolak ? 'Revisi / Ajukan Ulang' : 'Lihat Detail Judul' }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </a>
                @elseif ($topikDipilih && $ploting)
                    <a href="{{ route('mahasiswa.pengajuan-judul') }}"
                        class="w-full py-2.5 px-4 bg-amber-500 hover:bg-amber-600 text-white font-semibold text-xs rounded-xl shadow-sm shadow-amber-500/20 transition-all text-center flex items-center justify-center gap-2 cursor-pointer">
                        <span>Ajukan Judul Sekarang</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </a>
                @elseif ($topikDipilih && !$ploting)
                    <button type="button" disabled
                        class="w-full py-2.5 px-4 bg-slate-100 border border-slate-200 text-slate-400 font-semibold text-xs rounded-xl text-center flex items-center justify-center gap-2 cursor-not-allowed select-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <span>Menunggu Ploting Dospem</span>
                    </button>
                @else
                    <button type="button" disabled
                        class="w-full py-2.5 px-4 bg-slate-100 border border-slate-200 text-slate-400 font-semibold text-xs rounded-xl text-center flex items-center justify-center gap-2 cursor-not-allowed select-none">
                        <span>Pilih Topik Dulu</span>
                    </button>
                @endif
            </div>

            <!-- CARD 3: STATUS VALIDASI -->
            <div
                class="bg-white border border-slate-200/80 {{ $isJudulAcc ? 'hover:border-emerald-300' : 'hover:border-cyan-300' }} rounded-2xl p-6 shadow-sm hover:shadow-md transition-all flex flex-col justify-between space-y-5 relative overflow-hidden">
                <div
                    class="absolute top-0 inset-x-0 h-1 {{ $isJudulAcc ? 'bg-emerald-500' : ($pengajuanJudul ? 'bg-cyan-500' : 'bg-slate-300') }}">
                </div>

                <div class="space-y-3.5">
                    <div class="flex items-center justify-between">
                        <div
                            class="w-11 h-11 rounded-xl {{ $isJudulAcc ? 'bg-emerald-50 border-emerald-100 text-emerald-600' : ($pengajuanJudul ? 'bg-cyan-50 border-cyan-100 text-cyan-600' : 'bg-slate-100 border-slate-200 text-slate-400') }} border flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <span
                            class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                            {{ $isJudulAcc ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($pengajuanJudul ? 'bg-cyan-50 text-cyan-700 border border-cyan-200' : 'bg-slate-100 text-slate-500 border border-slate-200') }}">
                            Langkah 3
                        </span>
                    </div>

                    <div>
                        <span
                            class="text-[11px] font-bold {{ $isJudulAcc ? 'text-emerald-600' : ($pengajuanJudul ? 'text-cyan-600' : 'text-slate-400') }} uppercase tracking-wider block">STATUS
                            VALIDASI</span>
                        <h3 class="text-base font-extrabold text-slate-900 mt-0.5">
                            @if ($isJudulAcc)
                                Divalidasi & Disetujui
                            @elseif ($isJudulDitolak)
                                Perlu Perbaikan
                            @elseif ($pengajuanJudul)
                                Menunggu Verifikasi
                            @else
                                Belum Divalidasi
                            @endif
                        </h3>
                        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                            @if ($isJudulAcc)
                                Judul resmi telah disahkan dan terdaftar di arsip prodi.
                            @elseif ($pengajuanJudul)
                                Pantau progres pemeriksaan dari Dospem & Gugus TA.
                            @else
                                Tersedia setelah Anda mengajukan judul Tugas Akhir.
                            @endif
                        </p>
                    </div>
                </div>

                @if ($pengajuanJudul)
                    <a href="{{ route('mahasiswa.status-validasi') }}"
                        class="w-full py-2.5 px-4 {{ $isJudulAcc ? 'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-600/20' : 'bg-cyan-600 hover:bg-cyan-700 shadow-cyan-600/20' }} text-white font-semibold text-xs rounded-xl shadow-sm transition-all text-center flex items-center justify-center gap-2 cursor-pointer">
                        <span>Lihat Status Validasi</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </a>
                @else
                    <button type="button" disabled
                        class="w-full py-2.5 px-4 bg-slate-100 border border-slate-200 text-slate-400 font-semibold text-xs rounded-xl text-center flex items-center justify-center gap-2 cursor-not-allowed select-none">
                        <span>Ajukan Judul Dulu</span>
                    </button>
                @endif
            </div>

        </div>

        <!-- 4. ALUR PENGAJUAN TUGAS AKHIR (DINAMIS SESUAI TAHAP AKTIF) -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-5">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Alur Pengajuan Tugas Akhir</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Panduan 5 tahap pengajuan judul di Program Studi D3
                        Teknologi Informasi.</p>
                </div>
                <span
                    class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-semibold">
                    Tahap {{ min($activeAlur, 5) }} dari 5
                </span>
            </div>

            @php
                $stepsAlur = [
                    1 => [
                        'title' => 'Isi Kuesioner',
                        'desc' => 'Mengisi kriteria minat & nilai matkul untuk analisis SPK',
                    ],
                    2 => ['title' => 'Ajukan Topik', 'desc' => 'Memilih & mendaftarkan topik TA hasil rekomendasi'],
                    3 => ['title' => 'Ploting Dospem', 'desc' => 'Verifikasi topik & penentuan Dospem oleh Gugus TA'],
                    4 => ['title' => 'Ajukan Judul', 'desc' => 'Menginput judul Tugas Akhir sesuai topik disetujui'],
                    5 => [
                        'title' => 'Status Validasi',
                        'desc' => 'Persetujuan & validasi resmi dari Dospem & Gugus TA',
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5">
                @foreach ($stepsAlur as $num => $stepInfo)
                    @php
                        $isDone = $num < $activeAlur;
                        $isCurrent = $num === $activeAlur;
                    @endphp
                    <div
                        class="p-4 rounded-2xl space-y-3 text-center flex flex-col items-center transition-all relative
                        @if ($isDone) bg-emerald-50/50 border border-emerald-200
                        @elseif ($isCurrent) bg-blue-50/80 border-2 border-blue-500 shadow-sm
                        @else bg-slate-50/70 border border-slate-200/80 opacity-80 @endif">
                        <div
                            class="w-9 h-9 rounded-xl font-bold text-xs flex items-center justify-center shrink-0
                            @if ($isDone) bg-emerald-500 text-white shadow-xs
                            @elseif ($isCurrent) bg-blue-600 text-white ring-4 ring-blue-100 shadow-xs
                            @else bg-slate-200 text-slate-600 @endif">
                            @if ($isDone)
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            @else
                                {{ $num }}
                            @endif
                        </div>
                        <div class="space-y-1">
                            <h3
                                class="text-xs font-bold {{ $isCurrent ? 'text-blue-900' : ($isDone ? 'text-emerald-900' : 'text-slate-800') }}">
                                {{ $stepInfo['title'] }}
                            </h3>
                            <p class="text-[11px] text-slate-500 leading-relaxed">{{ $stepInfo['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
@endsection
