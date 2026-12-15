<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ploting Dospem - SIPETA</title>
    <!-- Tailwind CSS CDN -->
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
                            <h3 class="text-base font-bold">Kelola Ploting Dosen Pembimbing</h3>
                            <span
                                class="px-2.5 py-0.5 bg-slate-800 text-slate-300 rounded-lg text-[10px] font-semibold border border-slate-700">
                                Penetapan Langsung
                            </span>
                        </div>
                        <p class="text-slate-300 text-xs">Atur dan tetapkan dosen pembimbing secara langsung untuk
                            mahasiswa Tugas Akhir</p>
                    </div>
                    <div
                        class="flex items-center gap-2 text-xs text-slate-300 bg-slate-800/80 border border-slate-700 px-3.5 py-2 rounded-xl self-start sm:self-auto shrink-0">
                        <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                        <span>Otoritas Gugus TA</span>
                    </div>
                </div>

                @php
                    $plotingCollection = collect($plotings ?? []);
                    $mhsCollection = collect($mahasiswas ?? []);
                    $dosenCollection = collect($dosens ?? []);

                    $totalTerploting = $plotingCollection->count();
                    $belumTerploting = max(0, $mhsCollection->count() - $totalTerploting);
                    $dosenMembimbing = $plotingCollection->pluck('dospem_id')->filter()->unique()->count();
                @endphp

                <!-- 3 STAT OVERVIEW CARDS -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <!-- Mahasiswa Terploting -->
                    <div
                        class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs flex items-center justify-between">
                        <div>
                            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Sudah
                                Diploting</p>
                            <p class="text-2xl font-bold text-slate-900 mt-1">{{ $totalTerploting }}</p>
                        </div>
                        <div class="p-2.5 bg-emerald-50 text-emerald-600 rounded-xl border border-emerald-200/60">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>

                    <!-- Belum Diploting -->
                    <div
                        class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs flex items-center justify-between">
                        <div>
                            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Belum
                                Diploting</p>
                            <p class="text-2xl font-bold text-amber-600 mt-1">{{ $belumTerploting }}</p>
                        </div>
                        <div class="p-2.5 bg-amber-50 text-amber-600 rounded-xl border border-amber-200/60">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                    </div>

                    <!-- Dosen Terlibat -->
                    <div
                        class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs flex items-center justify-between">
                        <div>
                            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Dospem
                                Terlibat</p>
                            <p class="text-2xl font-bold text-blue-600 mt-1">{{ $dosenMembimbing }} <span
                                    class="text-xs font-medium text-slate-400">/
                                    {{ $dosenCollection->count() }}</span>
                            </p>
                        </div>
                        <div class="p-2.5 bg-blue-50 text-blue-600 rounded-xl border border-blue-200/60">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- CARD FORM TAMBAH & TABEL -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

                    <!-- Form Ploting -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                        <div class="flex items-center justify-between pb-3.5 mb-4 border-b border-slate-100">
                            <div class="flex items-center gap-2">
                                <span
                                    class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </span>
                                <h3 class="text-sm font-bold text-slate-900">Form Ploting Dospem</h3>
                            </div>
                            <span
                                class="px-2 py-0.5 text-[10px] font-semibold text-slate-500 bg-slate-100 rounded-md uppercase tracking-wider">Langsung</span>
                        </div>

                        <form action="/gugus-ta/ploting" method="POST" class="space-y-4" novalidate>
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pilih
                                    Mahasiswa</label>
                                <select name="mahasiswa_id" required
                                    class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white text-slate-700 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all cursor-pointer">
                                    <option value="">-- Pilih Mahasiswa --</option>
                                    @foreach ($mahasiswas as $mhs)
                                        <option value="{{ $mhs->id }}">{{ $mhs->nim ?? '-' }} -
                                            {{ $mhs->nama }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Dosen
                                    Pembimbing</label>
                                <select name="dospem_id" required
                                    class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white text-slate-700 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all cursor-pointer">
                                    <option value="">-- Pilih Dosen Pembimbing --</option>
                                    @foreach ($dosens as $dosen)
                                        <option value="{{ $dosen->id }}">{{ $dosen->nama }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="pt-1">
                                <button type="submit"
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold py-2.5 rounded-xl transition-colors shadow-xs flex items-center justify-center gap-1.5 cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                    Tetapkan Ploting
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Tabel Daftar Ploting -->
                    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                        <div
                            class="p-4 border-b border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">Daftar Ploting
                                    Dospem</span>
                                <span
                                    class="px-2 py-0.5 text-[11px] font-semibold bg-slate-200/70 text-slate-700 rounded-md">
                                    {{ $plotingCollection->count() }}
                                </span>
                            </div>

                            <form action="/gugus-ta/ploting" method="GET"
                                class="flex flex-wrap items-center gap-2">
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
                                        placeholder="Cari mahasiswa / dosen..."
                                        class="w-full pl-8 pr-3 py-1.5 text-xs rounded-xl border border-slate-200 bg-white focus:outline-none focus:border-blue-600 sm:w-52 placeholder:text-slate-400">
                                </div>

                                <button type="submit"
                                    class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold px-3.5 py-1.5 rounded-xl transition-colors cursor-pointer">
                                    Cari
                                </button>

                                @if (request('search'))
                                    <a href="/gugus-ta/ploting"
                                        class="px-2.5 py-1.5 text-xs font-semibold text-slate-600 bg-white border border-slate-200 hover:bg-slate-100 rounded-xl transition-colors">
                                        Reset
                                    </a>
                                @endif
                            </form>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr
                                        class="bg-slate-50/80 text-slate-500 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200">
                                        <th class="py-3 px-4 w-10 text-center">No</th>
                                        <th class="py-3 px-5">Mahasiswa</th>
                                        <th class="py-3 px-5">Dosen Pembimbing</th>
                                        <th class="py-3 px-5 text-center w-28">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-xs text-slate-600">
                                    @forelse($plotings as $index => $item)
                                        <tr class="hover:bg-slate-50/70 transition-colors">
                                            <td class="py-3.5 px-4 text-center text-slate-400 font-mono">
                                                {{ $index + 1 }}
                                            </td>
                                            <td class="py-3.5 px-5 whitespace-nowrap">
                                                <div class="flex items-center gap-3">
                                                    <div
                                                        class="w-8 h-8 rounded-full bg-slate-800 text-white font-bold flex items-center justify-center text-[11px] tracking-wider shrink-0">
                                                        {{ strtoupper(substr($item->mahasiswa->nama ?? 'MH', 0, 2)) }}
                                                    </div>
                                                    <div>
                                                        <div class="font-bold text-slate-900">
                                                            {{ $item->mahasiswa->nama ?? 'Mahasiswa Terhapus' }}
                                                        </div>
                                                        <div class="text-[11px] text-slate-500 font-mono mt-0.5">
                                                            {{ $item->mahasiswa->nim ?? '-' }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-3.5 px-5 whitespace-nowrap">
                                                <div class="flex items-center gap-2.5">
                                                    <span
                                                        class="w-6 h-6 rounded-lg bg-blue-50 text-blue-600 border border-blue-200/70 flex items-center justify-center text-[10px] font-bold shrink-0">
                                                        DP
                                                    </span>
                                                    <div>
                                                        <div class="font-semibold text-slate-800">
                                                            {{ $item->dospem->nama ?? 'Dosen Terhapus' }}
                                                        </div>
                                                        @if (!empty($item->dospem->keahlian))
                                                            <div class="text-[11px] text-slate-400">
                                                                {{ $item->dospem->keahlian }}
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-3.5 px-5 text-center whitespace-nowrap">
                                                <div class="flex items-center justify-center gap-1.5">
                                                    <button type="button"
                                                        onclick="openEditPlotingModal('{{ $item->id }}', '{{ $item->dospem_id }}', '{{ addslashes($item->mahasiswa->nama ?? '') }}')"
                                                        class="p-1.5 text-slate-600 hover:text-blue-600 bg-slate-100/80 hover:bg-blue-50 border border-slate-200/70 hover:border-blue-200 rounded-lg transition-colors cursor-pointer"
                                                        title="Ganti Dosen Pembimbing">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                            </path>
                                                        </svg>
                                                    </button>

                                                    <form action="/gugus-ta/ploting/{{ $item->id }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Yakin ingin menghapus ploting ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="p-1.5 text-slate-600 hover:text-rose-600 bg-slate-100/80 hover:bg-rose-50 border border-slate-200/70 hover:border-rose-200 rounded-lg transition-colors cursor-pointer"
                                                            title="Hapus Ploting">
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
                                            <td colspan="4" class="py-12 text-center text-slate-400">
                                                <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                                <p class="font-medium text-slate-500">Belum ada data ploting dosen
                                                    pembimbing</p>
                                                <p class="text-[11px] text-slate-400 mt-0.5">Tetapkan pasangan
                                                    mahasiswa dan dosen pembimbing melalui formulir di samping.</p>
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

    <!-- MODAL EDIT PLOTING -->
    <div id="editPlotingModal"
        class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs hidden items-center justify-center z-[100] p-4">
        <div class="bg-white rounded-2xl max-w-md w-full shadow-xl overflow-hidden border border-slate-200">
            <div class="px-6 py-4 bg-[#0F172A] text-white flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold">Edit Ploting Dospem</h3>
                    <p class="text-xs text-slate-300 mt-0.5">Perbarui dosen pembimbing yang ditetapkan untuk mahasiswa
                    </p>
                </div>
                <button type="button" onclick="closeEditPlotingModal()"
                    class="text-slate-400 hover:text-white transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="editPlotingForm" method="POST" class="p-6 space-y-4" novalidate>
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Mahasiswa</label>
                    <input type="text" id="edit_mhs_name" disabled
                        class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-100 text-slate-500 font-medium">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Ganti Dosen Pembimbing</label>
                    <select id="edit_dospem_id" name="dospem_id" required
                        class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all cursor-pointer">
                        @foreach ($dosens as $dosen)
                            <option value="{{ $dosen->id }}">{{ $dosen->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" onclick="closeEditPlotingModal()"
                        class="px-4 py-2 bg-white border border-slate-200 text-slate-600 text-xs font-semibold rounded-xl hover:bg-slate-50 transition-colors cursor-pointer">Batal</button>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white text-xs font-bold rounded-xl hover:bg-blue-700 transition-colors shadow-xs cursor-pointer">Simpan
                        Perubahan</button>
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

        // Modal Edit Ploting (tanpa status)
        function openEditPlotingModal(id, dospemId, mhsName) {
            document.getElementById('editPlotingForm').action = '/gugus-ta/ploting/' + id;
            document.getElementById('edit_mhs_name').value = mhsName;
            document.getElementById('edit_dospem_id').value = dospemId;

            const modal = document.getElementById('editPlotingModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeEditPlotingModal() {
            const modal = document.getElementById('editPlotingModal');
            if (modal) {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }
        }
    </script>

</body>

</html>
