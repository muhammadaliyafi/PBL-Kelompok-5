<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Bobot AHP - SIPETA</title>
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

                    <!-- BOBOT KRITERIA (AHP) -->
                    <a href="{{ route('gugus.ahp.index') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-bold rounded-2xl bg-blue-600 text-white shadow-lg shadow-blue-600/30 transition-all">
                        <svg class="w-5 h-5 stroke-[2.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

        <!-- MAIN CONTENT -->
        <div class="flex-1 flex flex-col overflow-y-auto">

            <!-- TOP NAVBAR -->
            <header
                class="h-16 bg-white border-b border-slate-200/80 flex items-center justify-between px-8 sticky top-0 z-30 shrink-0">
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
            <main class="p-8 max-w-7xl w-full mx-auto space-y-6">

                @if (session('success'))
                    <div
                        class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs font-semibold flex items-center gap-2 shadow-xs">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 13l4 4L19 7" />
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
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <!-- BANNER HEADER -->
                <div
                    class="bg-[#0F172A] rounded-2xl p-6 text-white shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2.5 mb-1">
                            <h3 class="text-base font-bold">Pengaturan Bobot Kriteria SPK (Metode AHP)</h3>
                            <span
                                class="px-2.5 py-0.5 bg-blue-500/20 text-blue-300 rounded-lg text-[10px] font-semibold border border-blue-400/30">
                                Hybrid AHP - SAW
                            </span>
                        </div>
                        <p class="text-slate-300 text-xs">Atur matriks perbandingan berpasangan skala Saaty. Bobot yang
                            konsisten (CR &lt; 0.1) otomatis digunakan pada perankingan topik mahasiswa.</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" onclick="resetDefault()"
                            class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 text-xs font-semibold transition cursor-pointer">
                            Reset Sama Penting (1)
                        </button>
                    </div>
                </div>

                <!-- 1. MATRIKS PERBANDINGAN BERPASANGAN -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm relative z-20">
                    <div
                        class="flex flex-col md:flex-row md:items-center justify-between border-b border-slate-100 pb-4 mb-5 gap-3">
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">1. Matriks Perbandingan Berpasangan (Skala
                                Saaty)</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Klik sel perbandingan di atas diagonal; nilai
                                kebalikannya (1/x) dan diagonal utama (1) otomatis terisi.</p>
                        </div>
                        <div id="crBadge"
                            class="px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-500 self-start md:self-auto">
                            CR: Menghitung...
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                        <!-- Matriks 3x3 -->
                        <div class="lg:col-span-8">
                            <table class="w-full text-xs text-left border border-slate-200 rounded-xl shadow-xs">
                                <thead class="bg-[#0F172A] text-white text-[11px] uppercase tracking-wider">
                                    <tr>
                                        <th class="px-4 py-3 w-1/4 rounded-tl-xl">Kriteria</th>
                                        <th class="px-4 py-3 text-center w-1/4">C1: Minat</th>
                                        <th class="px-4 py-3 text-center w-1/4">C2: Nilai Prasyarat</th>
                                        <th class="px-4 py-3 text-center w-1/4 rounded-tr-xl">C3: Estimasi Biaya</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-slate-200">
                                    <tr>
                                        <td class="px-4 py-3.5 font-bold text-slate-800 bg-slate-50">C1: Minat</td>
                                        <td class="px-4 py-3 text-center bg-slate-50/50">
                                            <div class="custom-dd relative inline-block w-24" data-cell="1_1"
                                                data-locked="1"></div>
                                        </td>
                                        <td class="px-4 py-3 text-center bg-blue-50/40">
                                            <div class="custom-dd relative inline-block w-24" data-cell="1_2"></div>
                                        </td>
                                        <td class="px-4 py-3 text-center bg-blue-50/40">
                                            <div class="custom-dd relative inline-block w-24" data-cell="1_3"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3.5 font-bold text-slate-800 bg-slate-50">C2: Nilai
                                            Prasyarat</td>
                                        <td class="px-4 py-3 text-center bg-slate-50/50">
                                            <div class="custom-dd relative inline-block w-24" data-cell="2_1"></div>
                                        </td>
                                        <td class="px-4 py-3 text-center bg-slate-50/50">
                                            <div class="custom-dd relative inline-block w-24" data-cell="2_2"
                                                data-locked="1"></div>
                                        </td>
                                        <td class="px-4 py-3 text-center bg-blue-50/40">
                                            <div class="custom-dd relative inline-block w-24" data-cell="2_3"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3.5 font-bold text-slate-800 bg-slate-50 rounded-bl-xl">C3:
                                            Estimasi Biaya</td>
                                        <td class="px-4 py-3 text-center bg-slate-50/50">
                                            <div class="custom-dd relative inline-block w-24" data-cell="3_1"></div>
                                        </td>
                                        <td class="px-4 py-3 text-center bg-slate-50/50">
                                            <div class="custom-dd relative inline-block w-24" data-cell="3_2"></div>
                                        </td>
                                        <td class="px-4 py-3 text-center bg-slate-50/50 rounded-br-xl">
                                            <div class="custom-dd relative inline-block w-24" data-cell="3_3"
                                                data-locked="1"></div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Keterangan Skala Saaty -->
                        <div
                            class="lg:col-span-4 bg-slate-50 border border-slate-200 rounded-xl p-4 text-xs space-y-2">
                            <p
                                class="font-bold text-slate-800 uppercase tracking-wide border-b border-slate-200 pb-1.5">
                                Panduan Skala Saaty
                            </p>
                            <div class="grid grid-cols-2 gap-x-2 gap-y-1.5 text-slate-600">
                                <div><span class="font-bold text-blue-700">1</span> : Sama penting</div>
                                <div><span class="font-bold text-blue-700">7</span> : Sangat penting</div>
                                <div><span class="font-bold text-blue-700">3</span> : Sedikit lebih penting</div>
                                <div><span class="font-bold text-blue-700">9</span> : Mutlak lebih penting</div>
                                <div><span class="font-bold text-blue-700">5</span> : Lebih penting</div>
                                <div><span class="font-bold text-slate-500">2,4,6,8</span> : Nilai tengah</div>
                            </div>
                            <div class="pt-2 border-t border-slate-200 text-[11px] text-slate-500">
                                <span class="font-bold text-blue-700">1/2 – 1/9</span> : Kebalikan (kriteria baris
                                kurang penting dibanding kriteria kolom).
                            </div>
                        </div>
                    </div>

                    <!-- Transparansi Normalisasi & Bobot Prioritas -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6 pt-6 border-t border-slate-100">
                        <div class="overflow-x-auto">
                            <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">
                                A. Matriks Normalisasi AHP (Tiap Sel &divide; Jumlah Kolom)
                            </p>
                            <table class="w-full text-xs text-left border border-slate-200 rounded-xl overflow-hidden">
                                <thead class="bg-slate-800 text-white text-[11px] uppercase">
                                    <tr>
                                        <th class="px-4 py-2.5">Kriteria</th>
                                        <th class="px-4 py-2.5 text-center">C1</th>
                                        <th class="px-4 py-2.5 text-center">C2</th>
                                        <th class="px-4 py-2.5 text-center">C3</th>
                                    </tr>
                                </thead>
                                <tbody id="tabelNormAHP" class="bg-white divide-y divide-slate-200"></tbody>
                            </table>
                        </div>

                        <div class="overflow-x-auto">
                            <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">
                                B. Hasil Bobot Prioritas AHP (Rata-Rata Baris &rarr; Dipakai SAW)
                            </p>
                            <table class="w-full text-xs text-left border border-slate-200 rounded-xl overflow-hidden">
                                <thead class="bg-blue-600 text-white text-[11px] uppercase">
                                    <tr>
                                        <th class="px-4 py-2.5">Kriteria</th>
                                        <th class="px-4 py-2.5 text-center">Bobot Desimal (W<sub>j</sub>)</th>
                                        <th class="px-4 py-2.5 text-center">Persentase (%)</th>
                                    </tr>
                                </thead>
                                <tbody id="tabelBobotAHP" class="bg-white divide-y divide-slate-200 font-semibold">
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Detail Uji Konsistensi & Tombol Simpan Kebijakan -->
                    <div
                        class="mt-6 pt-5 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div id="detailKonsistensi"
                            class="text-xs text-slate-600 font-mono bg-slate-50 px-3.5 py-2 rounded-xl border border-slate-200">
                            &lambda;max: - | CI: - | RI (n=3): 0.58 | CR: -
                        </div>

                        <form action="{{ route('gugus.ahp.store') }}" method="POST"
                            class="flex items-center gap-3">
                            @csrf
                            <input type="hidden" name="matriks_json" id="input_matriks_json">
                            <input type="hidden" name="bobot_minat" id="input_bobot_minat">
                            <input type="hidden" name="bobot_nilai" id="input_bobot_nilai">
                            <input type="hidden" name="bobot_biaya" id="input_bobot_biaya">
                            <input type="hidden" name="consistency_ratio" id="input_cr">

                            <button type="submit" id="btnSimpanAHP"
                                class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 disabled:bg-slate-300 disabled:cursor-not-allowed text-white text-xs font-bold rounded-xl shadow-xs transition cursor-pointer">
                                Simpan & Terapkan ke SAW Mahasiswa
                            </button>
                        </form>
                    </div>
                </div>

                <!-- 2. AUDIT & SIMULASI TRANSPARANSI SAW LIVE -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm relative z-10">
                    <div
                        class="border-b border-slate-100 pb-4 mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">2. Audit &amp; Simulasi Perhitungan SAW
                                (Menggunakan Bobot AHP di Atas)</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Pilih data simulasi atau data riil mahasiswa untuk
                                memverifikasi normalisasi (R) dan skor akhir (V).</p>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <label for="pilihDataMhs" class="text-xs font-semibold text-slate-500">Sumber
                                Data:</label>
                            <select id="pilihDataMhs" onchange="gantiSumberData(this.value)"
                                class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none cursor-pointer">
                                <option value="simulasi"
                                    {{ ($selectedMhsId ?? 'simulasi') == 'simulasi' ? 'selected' : '' }}>
                                    Data Simulasi Contoh
                                </option>
                                @foreach ($mahasiswaList ?? [] as $m)
                                    <option value="{{ $m->id }}"
                                        {{ ($selectedMhsId ?? '') == $m->id ? 'selected' : '' }}>
                                        {{ $m->nama }} ({{ $m->nim ?? 'Mhs' }})
                                        {{ $m->topik_dipilih ? '• Pilih ' . $m->topik_dipilih : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Banner Info Mahasiswa Terpilih (Muncul saat mode audit mahasiswa riil aktif) -->
                    <div id="bannerAuditMhs"
                        class="hidden mb-5 p-3.5 rounded-xl bg-blue-50/80 border border-blue-200 text-xs text-blue-900 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="overflow-x-auto">
                            <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">A. Matriks
                                Keputusan Awal (X)</p>
                            <table class="w-full text-xs text-left border border-slate-200 rounded-xl overflow-hidden">
                                <thead class="bg-slate-800 text-white text-[11px] uppercase">
                                    <tr>
                                        <th class="px-3 py-2.5">Alternatif Topik</th>
                                        <th class="px-3 py-2.5 text-center">C1: Minat<br><span
                                                class="text-[10px] text-emerald-300">(Benefit)</span></th>
                                        <th class="px-3 py-2.5 text-center">C2: Nilai<br><span
                                                class="text-[10px] text-emerald-300">(Benefit)</span></th>
                                        <th class="px-3 py-2.5 text-center">C3: Biaya<br><span
                                                class="text-[10px] text-amber-300">(Cost)</span></th>
                                    </tr>
                                </thead>
                                <tbody id="tabelAwalSAW" class="bg-white divide-y divide-slate-200"></tbody>
                            </table>
                        </div>

                        <div class="overflow-x-auto">
                            <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">B.
                                Normalisasi (R) &amp; Nilai Preferensi Akhir (V)</p>
                            <table class="w-full text-xs text-left border border-slate-200 rounded-xl overflow-hidden">
                                <thead class="bg-[#0F172A] text-white text-[11px] uppercase">
                                    <tr>
                                        <th class="px-3 py-2.5">Topik</th>
                                        <th class="px-3 py-2.5 text-center">R1</th>
                                        <th class="px-3 py-2.5 text-center">R2</th>
                                        <th class="px-3 py-2.5 text-center">R3</th>
                                        <th class="px-3 py-2.5 text-center bg-blue-700">Skor (V)</th>
                                        <th class="px-3 py-2.5 text-center bg-blue-800">Rank</th>
                                    </tr>
                                </thead>
                                <tbody id="tabelHasilSAW" class="bg-white divide-y divide-slate-200"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>

    <x-modal-role aktif="gugus_ta" />

    <script>
        const opsiSaaty = [{
                key: '1',
                label: '1',
                val: 1,
                inv: '1'
            },
            {
                key: '2',
                label: '2',
                val: 2,
                inv: '1/2'
            },
            {
                key: '3',
                label: '3',
                val: 3,
                inv: '1/3'
            },
            {
                key: '4',
                label: '4',
                val: 4,
                inv: '1/4'
            },
            {
                key: '5',
                label: '5',
                val: 5,
                inv: '1/5'
            },
            {
                key: '6',
                label: '6',
                val: 6,
                inv: '1/6'
            },
            {
                key: '7',
                label: '7',
                val: 7,
                inv: '1/7'
            },
            {
                key: '8',
                label: '8',
                val: 8,
                inv: '1/8'
            },
            {
                key: '9',
                label: '9',
                val: 9,
                inv: '1/9'
            },
            {
                key: '1/2',
                label: '1/2',
                val: 1 / 2,
                inv: '2'
            },
            {
                key: '1/3',
                label: '1/3',
                val: 1 / 3,
                inv: '3'
            },
            {
                key: '1/4',
                label: '1/4',
                val: 1 / 4,
                inv: '4'
            },
            {
                key: '1/5',
                label: '1/5',
                val: 1 / 5,
                inv: '5'
            },
            {
                key: '1/6',
                label: '1/6',
                val: 1 / 6,
                inv: '6'
            },
            {
                key: '1/7',
                label: '1/7',
                val: 1 / 7,
                inv: '7'
            },
            {
                key: '1/8',
                label: '1/8',
                val: 1 / 8,
                inv: '8'
            },
            {
                key: '1/9',
                label: '1/9',
                val: 1 / 9,
                inv: '9'
            }
        ];

        const mapOpsi = Object.fromEntries(opsiSaaty.map(o => [o.key, o]));

        // Muat matriks tersimpan dari DB (jika ada), atau default '1'
        const savedMatriks = @json(json_decode($ahp->matriks_json ?? '{}', true));
        const nilaiMatriks = {
            '1_1': '1',
            '1_2': savedMatriks['1_2'] || '1',
            '1_3': savedMatriks['1_3'] || '1',
            '2_1': savedMatriks['2_1'] || '1',
            '2_2': '1',
            '2_3': savedMatriks['2_3'] || '1',
            '3_1': savedMatriks['3_1'] || '1',
            '3_2': savedMatriks['3_2'] || '1',
            '3_3': '1'
        };

        document.querySelectorAll('.custom-dd').forEach(container => {
            const cell = container.dataset.cell;
            const isLocked = container.dataset.locked === '1';

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.id = 'btn_' + cell;

            if (isLocked) {
                btn.disabled = true;
                btn.className =
                    'w-full h-9 px-2.5 rounded-xl border border-slate-200 bg-slate-100 text-xs font-bold text-slate-500 flex items-center justify-center cursor-not-allowed';
                btn.innerHTML = `<span id="label_${cell}">1</span>`;
                container.appendChild(btn);
                return;
            }

            btn.className =
                'w-full h-9 px-2.5 rounded-xl border border-slate-300 bg-white text-xs font-bold text-slate-800 shadow-2xs flex items-center justify-between hover:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 cursor-pointer';
            btn.innerHTML =
                `<span id="label_${cell}" class="mx-auto">${nilaiMatriks[cell]}</span><svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>`;

            const menu = document.createElement('div');
            menu.id = 'menu_' + cell;
            menu.className =
                'dd-menu hidden absolute left-0 top-full mt-1 w-full max-h-48 overflow-y-auto bg-white border border-slate-200 rounded-xl shadow-xl z-50 py-1';

            opsiSaaty.forEach(o => {
                const item = document.createElement('button');
                item.type = 'button';
                item.className =
                    'w-full px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-blue-600 hover:text-white text-center transition cursor-pointer';
                item.textContent = o.label;
                item.onclick = (e) => {
                    e.stopPropagation();
                    pilihNilai(cell, o.key);
                    tutupSemuaMenu();
                };
                menu.appendChild(item);
            });

            btn.onclick = (e) => {
                e.stopPropagation();
                const isHidden = menu.classList.contains('hidden');
                tutupSemuaMenu();
                if (isHidden) menu.classList.remove('hidden');
            };

            container.appendChild(btn);
            container.appendChild(menu);
        });

        function tutupSemuaMenu() {
            document.querySelectorAll('.dd-menu').forEach(m => m.classList.add('hidden'));
        }
        document.addEventListener('click', tutupSemuaMenu);

        function setTampilanSel(cell, key) {
            nilaiMatriks[cell] = key;
            const lbl = document.getElementById('label_' + cell);
            if (lbl) lbl.textContent = key;
        }

        function pilihNilai(sumber, key) {
            setTampilanSel(sumber, key);
            const pasangan = {
                '1_2': '2_1',
                '2_1': '1_2',
                '1_3': '3_1',
                '3_1': '1_3',
                '2_3': '3_2',
                '3_2': '2_3'
            };
            if (pasangan[sumber]) {
                setTampilanSel(pasangan[sumber], mapOpsi[key].inv);
            }
            hitungDariMatriks();
        }

        function resetDefault() {
            Object.keys(nilaiMatriks).forEach(cell => setTampilanSel(cell, '1'));
            hitungDariMatriks();
        }

        // Data Mahasiswa Riil & Simulasi Default
        const dataMahasiswaRiil = @json($mahasiswaList ?? []);
        const defaultSimulasi = [{
                kode: 'A1',
                nama: 'Sistem Informasi Terintegrasi',
                c1: 5,
                c2: 88,
                c3: 2
            },
            {
                kode: 'A2',
                nama: 'Internet of Things (IoT)',
                c1: 3,
                c2: 80,
                c3: 3
            },
            {
                kode: 'A3',
                nama: 'Pengembangan Game',
                c1: 4,
                c2: 82,
                c3: 1
            },
            {
                kode: 'A4',
                nama: 'Virtual / Augmented Reality',
                c1: 2,
                c2: 75,
                c3: 2
            },
            {
                kode: 'A5',
                nama: 'Data Mining / AI / SPK',
                c1: 4,
                c2: 90,
                c3: 1
            }
        ];

        let alternatifTopik = [...defaultSimulasi];
        let topikDipilihMhs = null;

        function gantiSumberData(val) {
            const banner = document.getElementById('bannerAuditMhs');
            if (val === 'simulasi') {
                alternatifTopik = [...defaultSimulasi];
                topikDipilihMhs = null;
                banner.classList.add('hidden');
            } else {
                const mhs = dataMahasiswaRiil.find(m => String(m.id) === String(val));
                if (mhs) {
                    topikDipilihMhs = mhs.topik_dipilih || null;
                    alternatifTopik = [{
                            kode: 'A1',
                            nama: 'Sistem Informasi Terintegrasi',
                            c1: mhs.topik_dipilih === 'A1' ? 5 : 3,
                            c2: parseFloat(mhs.nilai_topik.A1),
                            c3: 2
                        },
                        {
                            kode: 'A2',
                            nama: 'Internet of Things (IoT)',
                            c1: mhs.topik_dipilih === 'A2' ? 5 : 3,
                            c2: parseFloat(mhs.nilai_topik.A2),
                            c3: 3
                        },
                        {
                            kode: 'A3',
                            nama: 'Pengembangan Game',
                            c1: mhs.topik_dipilih === 'A3' ? 5 : 3,
                            c2: parseFloat(mhs.nilai_topik.A3),
                            c3: 1
                        },
                        {
                            kode: 'A4',
                            nama: 'Virtual / Augmented Reality',
                            c1: mhs.topik_dipilih === 'A4' ? 5 : 3,
                            c2: parseFloat(mhs.nilai_topik.A4),
                            c3: 2
                        },
                        {
                            kode: 'A5',
                            nama: 'Data Mining / AI / SPK',
                            c1: mhs.topik_dipilih === 'A5' ? 5 : 3,
                            c2: parseFloat(mhs.nilai_topik.A5),
                            c3: 1
                        }
                    ];

                    banner.classList.remove('hidden');
                    banner.innerHTML = `
                        <div>
                            <span class="font-bold">Mode Audit Mahasiswa:</span> ${mhs.nama} (${mhs.nim ?? '-'})
                        </div>
                        <div>
                            Topik Dipilih: <span class="font-extrabold px-2 py-0.5 bg-blue-600 text-white rounded-md">${mhs.topik_dipilih ?? 'Belum Memilih'}</span>
                            ${mhs.skor_tersimpan ? `<span class="ml-2 font-semibold">• Skor V Tersimpan: <b>${parseFloat(mhs.skor_tersimpan).toFixed(4)}</b></span>` : ''}
                        </div>
                    `;
                }
            }
            hitungDariMatriks();
        }

        function hitungDariMatriks() {
            const namaKriteria = ['C1: Minat', 'C2: Nilai Prasyarat', 'C3: Estimasi Biaya'];

            let htmlAwal = '';
            alternatifTopik.forEach(item => {
                const isPicked = topikDipilihMhs === item.kode;
                const badgePicked = isPicked ?
                    `<span class="ml-1.5 px-1.5 py-0.5 bg-blue-600 text-white text-[9px] font-bold rounded">DIPILIH</span>` :
                    '';
                htmlAwal += `<tr class="${isPicked ? 'bg-blue-50/50' : ''}">
                    <td class="px-3 py-2.5 font-medium text-slate-800"><b>${item.kode}</b> - ${item.nama}${badgePicked}</td>
                    <td class="px-3 py-2.5 text-center">${item.c1}</td>
                    <td class="px-3 py-2.5 text-center">${item.c2}</td>
                    <td class="px-3 py-2.5 text-center">${item.c3}</td>
                </tr>`;
            });
            document.getElementById('tabelAwalSAW').innerHTML = htmlAwal;

            const getVal = (cell) => mapOpsi[nilaiMatriks[cell]].val;
            const M = [
                [getVal('1_1'), getVal('1_2'), getVal('1_3')],
                [getVal('2_1'), getVal('2_2'), getVal('2_3')],
                [getVal('3_1'), getVal('3_2'), getVal('3_3')]
            ];

            const sumCol = [
                M[0][0] + M[1][0] + M[2][0],
                M[0][1] + M[1][1] + M[2][1],
                M[0][2] + M[1][2] + M[2][2]
            ];

            const bobot = [0, 0, 0];
            let htmlNormAHP = '';

            for (let i = 0; i < 3; i++) {
                const n0 = M[i][0] / sumCol[0];
                const n1 = M[i][1] / sumCol[1];
                const n2 = M[i][2] / sumCol[2];
                bobot[i] = (n0 + n1 + n2) / 3;

                htmlNormAHP += `<tr>
                    <td class="px-4 py-2.5 font-semibold text-slate-700">${namaKriteria[i]}</td>
                    <td class="px-4 py-2.5 text-center text-slate-600">${n0.toFixed(4)}</td>
                    <td class="px-4 py-2.5 text-center text-slate-600">${n1.toFixed(4)}</td>
                    <td class="px-4 py-2.5 text-center text-slate-600">${n2.toFixed(4)}</td>
                </tr>`;
            }
            document.getElementById('tabelNormAHP').innerHTML = htmlNormAHP;

            let lambdaMax = 0;
            for (let i = 0; i < 3; i++) {
                const rowSumWeighted = (M[i][0] * bobot[0]) + (M[i][1] * bobot[1]) + (M[i][2] * bobot[2]);
                lambdaMax += rowSumWeighted / bobot[i];
            }
            lambdaMax = lambdaMax / 3;
            const ci = (lambdaMax - 3) / 2;
            const cr = Math.abs(ci / 0.58);

            const crBadge = document.getElementById('crBadge');
            if (cr < 0.1) {
                crBadge.className =
                    'px-3 py-1.5 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200';
                crBadge.innerText = `CR: ${cr.toFixed(4)} (Konsisten < 0.1)`;
            } else {
                crBadge.className =
                    'px-3 py-1.5 rounded-xl text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200';
                crBadge.innerText = `CR: ${cr.toFixed(4)} (Tidak Konsisten >= 0.1!)`;
            }

            document.getElementById('detailKonsistensi').innerText =
                `λmax: ${lambdaMax.toFixed(4)}  |  CI: ${ci.toFixed(4)}  |  RI (n=3): 0.58  |  CR: ${cr.toFixed(4)}`;

            let htmlBobot = '';
            for (let i = 0; i < 3; i++) {
                htmlBobot += `<tr>
                    <td class="px-4 py-2.5 text-slate-700">${namaKriteria[i]}</td>
                    <td class="px-4 py-2.5 text-center text-blue-700">${bobot[i].toFixed(4)}</td>
                    <td class="px-4 py-2.5 text-center text-emerald-600">${(bobot[i] * 100).toFixed(2)}%</td>
                </tr>`;
            }
            document.getElementById('tabelBobotAHP').innerHTML = htmlBobot;

            // Update hidden form inputs untuk disimpan ke DB
            document.getElementById('input_matriks_json').value = JSON.stringify(nilaiMatriks);
            document.getElementById('input_bobot_minat').value = bobot[0].toFixed(4);
            document.getElementById('input_bobot_nilai').value = bobot[1].toFixed(4);
            document.getElementById('input_bobot_biaya').value = bobot[2].toFixed(4);
            document.getElementById('input_cr').value = cr.toFixed(4);
            document.getElementById('btnSimpanAHP').disabled = (cr >= 0.1);

            // Hitung Simulasi / Audit SAW
            const maxC1 = Math.max(...alternatifTopik.map(a => a.c1));
            const maxC2 = Math.max(...alternatifTopik.map(a => a.c2));
            const minC3 = Math.min(...alternatifTopik.map(a => a.c3));

            const hasilSAW = alternatifTopik.map(item => {
                const r1 = item.c1 / maxC1;
                const r2 = item.c2 / maxC2;
                const r3 = minC3 / item.c3;
                const skorV = (r1 * bobot[0]) + (r2 * bobot[1]) + (r3 * bobot[2]);
                return {
                    ...item,
                    r1,
                    r2,
                    r3,
                    skorV
                };
            });

            const ranked = [...hasilSAW].sort((a, b) => b.skorV - a.skorV);

            let htmlHasil = '';
            hasilSAW.forEach(item => {
                const rank = ranked.findIndex(r => r.kode === item.kode) + 1;
                const isPicked = topikDipilihMhs === item.kode;
                const highlight = isPicked ? 'bg-blue-50/80 font-bold' : (rank === 1 ?
                    'bg-emerald-50/50 font-semibold' : '');
                htmlHasil += `<tr class="${highlight}">
                    <td class="px-3 py-2.5 text-slate-800"><b>${item.kode}</b></td>
                    <td class="px-3 py-2.5 text-center text-slate-600">${item.r1.toFixed(2)}</td>
                    <td class="px-3 py-2.5 text-center text-slate-600">${item.r2.toFixed(2)}</td>
                    <td class="px-3 py-2.5 text-center text-slate-600">${item.r3.toFixed(2)}</td>
                    <td class="px-3 py-2.5 text-center font-extrabold text-blue-700">${item.skorV.toFixed(4)}</td>
                    <td class="px-3 py-2.5 text-center">
                        <span class="px-2 py-0.5 rounded-full text-[11px] ${rank === 1 ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-slate-700'}">
                            #${rank}
                        </span>
                    </td>
                </tr>`;
            });
            document.getElementById('tabelHasilSAW').innerHTML = htmlHasil;
        }

        // Inisialisasi awal (cek apakah URL membawa ?mahasiswa_id=...)
        const initialSelect = document.getElementById('pilihDataMhs');
        if (initialSelect && initialSelect.value !== 'simulasi') {
            gantiSumberData(initialSelect.value);
        } else {
            hitungDariMatriks();
        }
        // Script Dropdown Profil & Modal Ganti Role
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
    </script>
</body>

</script>

</body>

</html>
