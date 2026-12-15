<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Dosen - SIPETA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50/50 font-sans text-slate-800 antialiased">

    <div class="flex h-screen overflow-hidden">

        @include('gugusta.partials.sidebar')

        <!-- MAIN CONTENT CONTAINER -->
        <div class="flex-1 flex flex-col overflow-y-auto">
            <!-- TOP NAVBAR -->
            <header
                class="h-16 bg-white border-b border-slate-200/80 flex items-center justify-between px-4 md:px-8 sticky top-0 z-10 shrink-0 gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <!-- Tombol Hamburger khusus HP -->
                    <button type="button" id="openGugusSidebar" aria-label="Buka Menu"
                        class="md:hidden w-9 h-9 rounded-xl border border-slate-200 bg-slate-50 hover:bg-blue-50 text-slate-700 flex items-center justify-center shrink-0 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <h1 class="text-xs sm:text-sm font-medium text-slate-600 truncate">
                        Sistem Informasi Proposal dan Tugas Akhir
                    </h1>
                </div>

                @php
                    $namaUser = Auth::user()->nama ?? (Auth::user()->name ?? 'Admin Gugus TA');
                    $emailUser = Auth::user()->email ?? 'admin@politala.ac.id';
                    $inisialUser = strtoupper(substr($namaUser, 0, 2));
                @endphp

                <div class="relative shrink-0">
                    <button id="profileBtn"
                        class="flex items-center gap-3 focus:outline-none hover:bg-slate-50 p-1.5 rounded-lg transition-colors cursor-pointer">
                        <span
                            class="hidden sm:inline-block text-xs font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-md border border-slate-200">
                            {{ $namaUser }}
                        </span>
                        <div
                            class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-semibold text-xs tracking-wider shadow-sm">
                            {{ $inisialUser }}
                        </div>
                    </button>

                    <div id="profileDropdown"
                        class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl border border-slate-200/80 shadow-lg py-1.5 z-50">
                        <div class="px-4 py-2.5 border-b border-slate-100">
                            <p class="text-xs font-semibold text-slate-800 truncate">{{ $namaUser }}</p>
                            <p class="text-[10px] text-slate-500 truncate">{{ $emailUser }}</p>
                        </div>

                        <button type="button" id="btnGantiRole"
                            class="w-full text-left px-4 py-2 text-xs text-slate-600 hover:bg-blue-50 hover:text-blue-600 transition-colors flex items-center gap-2 mt-1 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                            </svg>
                            Ganti Role
                        </button>

                        <form action="/logout" method="POST" class="block w-full">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-4 py-2 text-xs text-rose-600 hover:bg-rose-50 hover:text-rose-700 transition-colors flex items-center gap-2 cursor-pointer">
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
            <main class="p-4 sm:p-6 md:p-8 max-w-7xl w-full mx-auto space-y-6">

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
                <div
                    class="bg-[#0F172A] rounded-2xl p-6 text-white shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2.5 mb-1">
                            <h3 class="text-base font-bold">Kelola Data Dosen</h3>
                            <span
                                class="px-2.5 py-0.5 bg-slate-800 text-slate-300 rounded-lg text-[10px] font-semibold border border-slate-700">
                                Modul Gugus TA
                            </span>
                        </div>
                        <p class="text-slate-300 text-xs">Pusat kelola akun, NIP/NIDN, email SSO kampus, dan pengaturan
                            hak akses Dosen
                            Pembimbing, Koorprodi, serta Gugus TA</p>
                    </div>
                    <div
                        class="flex items-center gap-2 text-xs text-slate-300 bg-slate-800/80 border border-slate-700 px-3.5 py-2 rounded-xl self-start sm:self-auto shrink-0">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Database Dosen Aktif</span>
                    </div>
                </div>

                @php
                    $dosenCollection = collect($dosens ?? []);
                    $statTotalDosen = $totalDosen ?? $dosenCollection->count();
                    $koorprodiAktif = $dosenCollection->firstWhere('peran_akses', 'Dosen Pembimbing & Koorprodi');
                    $jumlahGugusTa = $dosenCollection->where('peran_akses', 'Dosen Pembimbing & Gugus TA')->count();
                @endphp

                <!-- 3 STAT OVERVIEW CARDS -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <!-- Total Dosen Pembimbing -->
                    <div
                        class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs flex items-center justify-between">
                        <div>
                            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Total Dosen
                                Pembimbing</p>
                            <p class="text-2xl font-bold text-slate-900 mt-1">{{ $statTotalDosen }}</p>
                        </div>
                        <div class="p-2.5 bg-slate-100 text-slate-600 rounded-xl border border-slate-200/60">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>

                    <!-- Koordinator Prodi Aktif -->
                    <div
                        class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Koordinator
                                Prodi Aktif</p>
                            <p class="text-sm font-bold text-indigo-700 mt-1.5 truncate"
                                title="{{ $koorprodiAktif->nama ?? 'Belum Ditetapkan' }}">
                                {{ $koorprodiAktif->nama ?? 'Belum Ditetapkan' }}
                            </p>
                        </div>
                        <div
                            class="p-2.5 bg-indigo-50 text-indigo-600 rounded-xl border border-indigo-200/60 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                    </div>

                    <!-- Tim Gugus TA -->
                    <div
                        class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs flex items-center justify-between">
                        <div>
                            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Akses Gugus TA
                            </p>
                            <p class="text-2xl font-bold text-blue-600 mt-1">{{ $jumlahGugusTa }} <span
                                    class="text-xs font-medium text-slate-400">Dosen</span></p>
                        </div>
                        <div class="p-2.5 bg-blue-50 text-blue-600 rounded-xl border border-blue-200/60">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                    </div>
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
                                <h3 class="text-sm font-bold text-slate-900">Tambah Dosen</h3>
                            </div>
                            <span
                                class="px-2 py-0.5 text-[10px] font-semibold text-slate-500 bg-slate-100 rounded-md uppercase tracking-wider">Manual</span>
                        </div>

                        <form action="{{ route('dosen.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">NIP Dosen</label>
                                <input type="text" name="nip" required maxlength="18"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 18)"
                                    value="{{ old('nip') }}" placeholder="Contoh: 199008262022032002"
                                    class="w-full px-3.5 py-2.5 text-xs font-mono rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all placeholder:text-slate-400 placeholder:font-sans">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap &amp;
                                    Gelar</label>
                                <input type="text" name="name" value="{{ old('name') }}"
                                    placeholder="Contoh: Nina Mia Aristi, M.Kom." required
                                    class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all placeholder:text-slate-400">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">
                                    Email Kampus (SSO Google)
                                    <span class="text-[10px] font-normal text-slate-400">(Opsional)</span>
                                </label>
                                <input type="email" name="email" value="{{ old('email') }}"
                                    placeholder="Contoh: nina.mia@politala.ac.id"
                                    class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all placeholder:text-slate-400">
                                <p class="text-[10px] text-slate-400 mt-1 leading-relaxed">
                                    Isi email <code class="text-slate-600">@politala.ac.id</code> asli agar dosen bisa
                                    langsung login via tombol Google.
                                </p>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Peran &amp; Hak
                                    Akses</label>
                                <select name="keahlian" required
                                    class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all text-slate-700 font-medium">
                                    <option value="Dosen Pembimbing" selected>Dosen Pembimbing</option>
                                    <option value="Dosen Pembimbing & Koorprodi">Dosen Pembimbing &amp; Koorprodi
                                    </option>
                                    <option value="Dosen Pembimbing & Gugus TA">Dosen Pembimbing &amp; Gugus TA
                                    </option>
                                </select>
                                <p class="text-[10px] text-slate-400 mt-1.5 leading-relaxed">
                                    Penunjukan <strong>Koorprodi</strong> baru otomatis menggantikan pejabat Koorprodi
                                    sebelumnya.
                                </p>
                            </div>
                            <div class="pt-1">
                                <button type="submit"
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold py-2.5 rounded-xl transition-colors shadow-xs flex items-center justify-center gap-1.5 cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                    Simpan Dosen
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Kolom Kanan: Tabel Daftar Dosen -->
                    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

                        <!-- Filter & Search Bar -->
                        <div
                            class="p-4 border-b border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">Daftar
                                    Dosen</span>
                                <span
                                    class="px-2 py-0.5 text-[11px] font-semibold bg-slate-200/70 text-slate-700 rounded-md">
                                    {{ $dosenCollection->count() }}
                                </span>
                            </div>

                            <form action="" method="GET" class="flex items-center gap-2 w-full sm:w-auto">
                                <div class="relative flex-1 sm:flex-initial">
                                    <span
                                        class="absolute inset-y-0 left-0 flex items-center pl-2.5 pointer-events-none text-slate-400">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </span>
                                    <input type="text" name="search" value="{{ request('search') }}"
                                        placeholder="Cari NIP / Nama / Email..."
                                        class="w-full pl-8 pr-3 py-1.5 text-xs rounded-xl border border-slate-200 bg-white focus:outline-none focus:border-blue-600 sm:w-52 placeholder:text-slate-400">
                                </div>

                                <button type="submit"
                                    class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold px-3.5 py-1.5 rounded-xl transition-colors cursor-pointer shrink-0">
                                    Cari
                                </button>

                                @if (request('search'))
                                    <a href="/gugus-ta/dosen"
                                        class="px-2.5 py-1.5 text-xs font-semibold text-slate-600 bg-white border border-slate-200 hover:bg-slate-100 rounded-xl transition-colors shrink-0">
                                        Reset
                                    </a>
                                @endif
                            </form>
                        </div>

                        <!-- Table Area -->
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr
                                        class="bg-slate-50/80 text-slate-500 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200 whitespace-nowrap">
                                        <th class="py-3 px-4 w-10 text-center">No</th>
                                        <th class="py-3 px-5">Dosen &amp; Identitas</th>
                                        <th class="py-3 px-5">Peran &amp; Hak Akses</th>
                                        <th class="py-3 px-5 text-center">Status</th>
                                        <th class="py-3 px-5 text-center w-28">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-xs text-slate-600">
                                    @forelse($dosens as $index => $dosen)
                                        @php
                                            $peran = $dosen->peran_akses ?? 'Dosen Pembimbing';
                                            $badgeStyle = match ($peran) {
                                                'Dosen Pembimbing & Koorprodi'
                                                    => 'bg-indigo-50 text-indigo-700 border-indigo-200 font-bold',
                                                'Dosen Pembimbing & Gugus TA'
                                                    => 'bg-blue-50 text-blue-700 border-blue-200 font-semibold',
                                                default
                                                    => 'bg-slate-100 text-slate-700 border-slate-200/70 font-medium',
                                            };
                                        @endphp
                                        <tr class="hover:bg-slate-50/70 transition-colors whitespace-nowrap">
                                            <td class="py-3.5 px-4 text-center text-slate-400 font-mono">
                                                {{ $index + 1 }}
                                            </td>
                                            <td class="py-3.5 px-5">
                                                <div class="flex items-center gap-3">
                                                    <div
                                                        class="w-8 h-8 rounded-full {{ $peran === 'Dosen Pembimbing & Koorprodi' ? 'bg-indigo-600' : 'bg-slate-800' }} text-white font-bold flex items-center justify-center text-[11px] tracking-wider shrink-0">
                                                        {{ strtoupper(substr($dosen->nama, 0, 2)) }}
                                                    </div>
                                                    <div>
                                                        <div class="font-bold text-slate-900">{{ $dosen->nama }}
                                                        </div>
                                                        <div class="text-[11px] font-mono text-slate-500 mt-0.5">
                                                            NIP: {{ $dosen->nip }}
                                                        </div>
                                                        <div class="text-[11px] text-blue-600 font-medium">
                                                            {{ $dosen->email }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-3.5 px-5">
                                                <span
                                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] border {{ $badgeStyle }}">
                                                    @if ($peran === 'Dosen Pembimbing & Koorprodi')
                                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-600"></span>
                                                    @elseif ($peran === 'Dosen Pembimbing & Gugus TA')
                                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                                                    @endif
                                                    {{ $peran }}
                                                </span>
                                            </td>
                                            <td class="py-3.5 px-5 text-center">
                                                <span
                                                    class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                    Aktif
                                                </span>
                                            </td>
                                            <td class="py-3.5 px-5 text-center">
                                                <div class="flex items-center justify-center gap-1.5">
                                                    <button type="button"
                                                        onclick="openEditModal('{{ $dosen->id }}', '{{ $dosen->nip }}', '{{ addslashes($dosen->nama) }}', '{{ addslashes($dosen->email) }}', '{{ addslashes($peran) }}')"
                                                        class="p-1.5 text-slate-600 hover:text-blue-600 bg-slate-100/80 hover:bg-blue-50 border border-slate-200/70 hover:border-blue-200 rounded-lg transition-colors cursor-pointer"
                                                        title="Edit Dosen & Peran">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                            </path>
                                                        </svg>
                                                    </button>

                                                    <form action="{{ route('dosen.destroy', $dosen->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus dosen ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="p-1.5 text-slate-600 hover:text-rose-600 bg-slate-100/80 hover:bg-rose-50 border border-slate-200/70 hover:border-rose-200 rounded-lg transition-colors cursor-pointer"
                                                            title="Hapus Dosen">
                                                            <svg class="w-3.5 h-3.5" fill="none"
                                                                stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="py-12 text-center text-slate-400">
                                                <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                </svg>
                                                <p class="font-medium text-slate-500">Belum ada data dosen terdaftar
                                                </p>
                                                <p class="text-[11px] text-slate-400 mt-0.5">Silakan tambahkan data
                                                    dosen pembimbing melalui formulir di samping.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

            </main>
        </div>

    </div>

    <!-- MODAL POP-UP EDIT DOSEN & PERAN -->
    <div id="editModal"
        class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs hidden items-center justify-center z-[100] p-4">
        <div class="bg-white rounded-2xl max-w-md w-full shadow-xl overflow-hidden border border-slate-200">
            <div class="px-6 py-4 bg-[#0F172A] text-white flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold">Edit Data &amp; Hak Akses Dosen</h3>
                    <p class="text-xs text-slate-300 mt-0.5">Atur NIP, nama lengkap, email SSO kampus, serta penugasan
                        peran
                    </p>
                </div>
                <button type="button" onclick="closeEditModal()"
                    class="text-slate-400 hover:text-white transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="editForm" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">NIP Dosen</label>
                    <input type="text" id="edit_nip" name="nip" required maxlength="18"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 18)"
                        class="w-full px-3.5 py-2.5 text-xs font-mono rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap &amp; Gelar</label>
                    <input type="text" id="edit_name" name="name" required
                        class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Email Kampus (SSO Google)</label>
                    <input type="email" id="edit_email" name="email"
                        placeholder="Contoh: nina.mia@politala.ac.id"
                        class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Peran &amp; Hak Akses</label>
                    <select id="edit_keahlian" name="keahlian" required
                        class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all text-slate-700 font-medium">
                        <option value="Dosen Pembimbing">Dosen Pembimbing</option>
                        <option value="Dosen Pembimbing & Koorprodi">Dosen Pembimbing &amp; Koorprodi</option>
                        <option value="Dosen Pembimbing & Gugus TA">Dosen Pembimbing &amp; Gugus TA</option>
                    </select>
                    <p class="text-[10px] text-slate-400 mt-1.5 leading-relaxed">
                        Catatan: Koorprodi tetap berstatus aktif sebagai Dosen Pembimbing. Memilih Koorprodi baru akan
                        otomatis menggantikan pejabat lama.
                    </p>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" onclick="closeEditModal()"
                        class="px-4 py-2 bg-white border border-slate-200 text-slate-600 text-xs font-semibold rounded-xl hover:bg-slate-50 transition-colors cursor-pointer">Batal</button>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white text-xs font-bold rounded-xl hover:bg-blue-700 transition-colors shadow-xs cursor-pointer">Simpan
                        Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <x-modal-role aktif="gugus_ta" />

    <!-- SCRIPT INTERAKTIF -->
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

        function openEditModal(id, nip, name, email, peran) {
            document.getElementById('editForm').action = '/gugus-ta/dosen/' + id;
            document.getElementById('edit_nip').value = nip;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_email').value = email;
            document.getElementById('edit_keahlian').value = peran;

            const modal = document.getElementById('editModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeEditModal() {
            const modal = document.getElementById('editModal');
            if (modal) {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }
        }
    </script>

</body>

</html>
