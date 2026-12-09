<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Arsip Judul TA - SIPETA</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50/50 font-sans text-slate-800 antialiased">

    @php
        $arsipJson = $arsips
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'nama' => $item->nama ?? '-',
                    'nim' => $item->nim ?? '-',
                    'judul' => $item->judul_proposal ?? ($item->judul ?? '-'),
                    'topik' => $item->topik ?? '-',
                    'tahun' => (string) ($item->tahun ?? '-'),
                ];
            })
            ->values();

        $listTopik = $arsips->pluck('topik')->filter()->unique()->values();
        $listTahun =
            isset($daftarTahun) && count($daftarTahun)
                ? collect($daftarTahun)->filter()->unique()->sortDesc()->values()
                : $arsips->pluck('tahun')->filter()->unique()->sortDesc()->values();
    @endphp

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
                        class="flex items-center gap-3 px-4 py-3 text-sm font-bold rounded-2xl bg-blue-600 text-white shadow-lg shadow-blue-600/30 transition-all">
                        <svg class="w-5 h-5 stroke-[2.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

                <!-- User Profile & Dropdown Container -->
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

                    <!-- Dropdown Menu -->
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

            <!-- PAGE CONTENT (Persis Style Arsip Judul Dospem + Fitur Gugus TA) -->
            <main class="p-8 w-full">
                <div class="arsip-wrapper">
                    <!-- Banner Header -->
                    <div class="arsip-banner">
                        <div>
                            <h3>Data Arsip Judul TA</h3>
                            <p>Bank pencarian referensi judul dan topik proposal Tugas Akhir yang telah terarsip</p>
                        </div>
                        <span class="arsip-badge-total">
                            <svg width="14" height="14" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                </path>
                            </svg>
                            Total Arsip: {{ $totalJudul ?? $arsips->count() }} Judul
                        </span>
                    </div>

                    @if (session('success'))
                        <div class="arsip-alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Filter, Search & Aksi Pengelola (Import / Hapus Semua) -->
                    <div class="arsip-filter-card">
                        <div class="arsip-filter-grid">
                            <!-- Input Text Search -->
                            <div class="arsip-search-wrap">
                                <div class="arsip-search-icon">
                                    <svg width="16" height="16" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                                <input type="text" id="filterSearch" value="{{ request('search') }}"
                                    placeholder="Cari kata kunci judul, nama, atau NIM..." class="arsip-input">
                            </div>

                            <!-- Filter Topik -->
                            <div>
                                <select id="filterTopik" class="arsip-select">
                                    <option value="">-- Semua Topik --</option>
                                    @foreach ($listTopik as $t)
                                        <option value="{{ $t }}"
                                            {{ request('topik') == $t ? 'selected' : '' }}>
                                            {{ $t }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Filter Tahun -->
                            <div>
                                <select id="filterTahun" class="arsip-select">
                                    <option value="">-- Semua Tahun --</option>
                                    @foreach ($listTahun as $th)
                                        <option value="{{ $th }}"
                                            {{ (string) request('tahun') === (string) $th && request('tahun') !== 'semua' ? 'selected' : '' }}>
                                            {{ $th }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Toolbar Fitur Gugus TA: Import Excel & Hapus Semua Data -->
                        <div class="arsip-admin-toolbar">
                            <span class="arsip-admin-label">Kelola Data Arsip:</span>

                            <div class="arsip-admin-actions">
                                <!-- Form Import Excel -->
                                <form action="{{ route('arsip.import') }}" method="POST"
                                    enctype="multipart/form-data" class="arsip-import-form">
                                    @csrf
                                    <input type="file" name="file" required accept=".xlsx, .xls, .csv"
                                        class="arsip-file-input">
                                    <button type="submit" class="arsip-btn-primary">
                                        <svg width="14" height="14" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                        </svg>
                                        Import Excel
                                    </button>
                                </form>

                                <!-- Tombol Hapus Semua Data -->
                                <form action="{{ route('arsip.delete-all') }}" method="POST"
                                    onsubmit="return confirm('⚠️ Yakin ingin menghapus SELURUH data arsip judul?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="arsip-btn-danger">
                                        <svg width="14" height="14" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        Hapus Semua Data
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Tabel Data Arsip -->
                    <div class="arsip-table-card">
                        <div class="arsip-table-scroll">
                            <table class="arsip-table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Mahasiswa</th>
                                        <th>NIM</th>
                                        <th>Judul Proposal</th>
                                        <th>Topik</th>
                                        <th style="text-align: center;">Tahun</th>
                                        <th style="text-align: right;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="arsipTableBody"></tbody>
                            </table>
                        </div>

                        <!-- Pagination Kotak Hitam -->
                        <div id="arsipPaginationBar" class="arsip-pagination-bar" style="display: none;">
                            <p id="arsipPaginationInfo" class="arsip-pagination-info"></p>
                            <div id="arsipPaginationButtons" class="arsip-dark-buttons"></div>
                        </div>
                    </div>
                </div>
            </main>
        </div>

    </div>

    <x-modal-role aktif="gugus_ta" />

    <style>
        .arsip-wrapper,
        .arsip-wrapper * {
            box-sizing: border-box;
        }

        .arsip-wrapper {
            max-width: 1152px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        /* Banner Header */
        .arsip-banner {
            background: #0F172A;
            border-radius: 16px;
            padding: 24px;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.06);
        }

        .arsip-banner h3 {
            margin: 0 0 4px;
            font-size: 16px;
            font-weight: 700;
            color: #ffffff;
        }

        .arsip-banner p {
            margin: 0;
            font-size: 12px;
            color: #cbd5e1;
        }

        .arsip-badge-total {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            background: #1e293b;
            color: #cbd5e1;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid #334155;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .arsip-badge-total svg {
            color: #60a5fa;
        }

        .arsip-alert-success {
            padding: 14px 18px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #047857;
            font-size: 12px;
            font-weight: 500;
            border-radius: 14px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
        }

        /* Filter & Search Bar */
        .arsip-filter-card {
            background: #ffffff;
            padding: 20px;
            border-radius: 16px;
            border: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .arsip-filter-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 12px;
        }

        .arsip-search-wrap {
            position: relative;
        }

        .arsip-search-icon {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 14px;
            display: flex;
            align-items: center;
            pointer-events: none;
            color: #94a3b8;
        }

        .arsip-input {
            width: 100%;
            height: 40px;
            padding: 0 16px 0 40px;
            font-size: 12px;
            background: #f8fafc;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            color: #1e293b;
            outline: none;
            transition: all 0.2s;
        }

        .arsip-input:focus,
        .arsip-select:focus {
            background: #ffffff;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        .arsip-select {
            width: 100%;
            height: 40px;
            padding: 0 12px;
            font-size: 12px;
            background: #f8fafc;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            color: #334155;
            font-weight: 500;
            outline: none;
            cursor: pointer;
        }

        /* Toolbar Fitur Admin / Gugus TA */
        .arsip-admin-toolbar {
            padding-top: 14px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .arsip-admin-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
        }

        .arsip-admin-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .arsip-import-form {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f8fafc;
            padding: 4px 6px 4px 10px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }

        .arsip-file-input {
            font-size: 11px;
            color: #475569;
            max-width: 210px;
        }

        .arsip-file-input::file-selector-button {
            margin-right: 8px;
            padding: 5px 10px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s;
        }

        .arsip-file-input::file-selector-button:hover {
            background: #f1f5f9;
        }

        .arsip-btn-primary,
        .arsip-btn-danger {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 34px;
            padding: 0 14px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            color: #ffffff;
            border: none;
            cursor: pointer;
            white-space: nowrap;
            transition: background-color 0.15s;
        }

        .arsip-btn-primary {
            background: #2563eb;
        }

        .arsip-btn-primary:hover {
            background: #1d4ed8;
        }

        .arsip-btn-danger {
            background: #e11d48;
            height: 38px;
            border-radius: 12px;
        }

        .arsip-btn-danger:hover {
            background: #be123c;
        }

        /* Tabel */
        .arsip-table-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .arsip-table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        .arsip-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .arsip-table thead tr {
            background: rgba(248, 250, 252, 0.8);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }

        .arsip-table th {
            padding: 14px 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            white-space: nowrap;
        }

        .arsip-table td {
            padding: 16px 20px;
            font-size: 12px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .arsip-table tbody tr:hover {
            background: rgba(248, 250, 252, 0.6);
        }

        .arsip-table tbody tr:last-child td {
            border-bottom: none;
        }

        .td-no {
            color: #94a3b8;
            font-weight: 500;
        }

        .td-nama {
            font-weight: 700;
            color: #1e293b;
        }

        .badge-nim {
            display: inline-flex;
            align-items: center;
            padding: 2px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 500;
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .td-judul {
            max-width: 448px;
            color: #1e293b;
            font-weight: 500;
            line-height: 1.625;
        }

        .badge-topik {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid rgba(191, 219, 254, 0.6);
            white-space: nowrap;
        }

        .td-tahun {
            text-align: center;
            font-weight: 700;
            color: #475569;
            white-space: nowrap;
        }

        .td-aksi {
            text-align: right;
            white-space: nowrap;
        }

        .btn-hapus-row {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            color: #e11d48;
            background: #fff1f2;
            border: 1px solid #fecdd3;
            cursor: pointer;
            transition: all 0.15s;
        }

        .btn-hapus-row:hover {
            background: #ffe4e6;
            color: #be123c;
        }

        /* Pagination Kotak Hitam */
        .arsip-pagination-bar {
            padding: 16px 20px;
            border-top: 1px solid #f1f5f9;
            background: rgba(248, 250, 252, 0.5);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .arsip-pagination-info {
            margin: 0;
            font-size: 13px;
            color: #475569;
        }

        .arsip-pagination-info span {
            font-weight: 600;
            color: #0f172a;
        }

        .arsip-dark-buttons {
            display: inline-flex;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.12);
        }

        .arsip-page-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 12px;
            font-size: 13px;
            font-weight: 500;
            background-color: #1f2937;
            border: 1px solid #374151;
            margin-left: -1px;
            color: #d1d5db;
            cursor: pointer;
            user-select: none;
            transition: background-color 0.15s, color 0.15s;
        }

        .arsip-page-btn:first-child {
            margin-left: 0;
        }

        .arsip-page-btn:hover:not(.disabled):not(.active):not(.dots) {
            background-color: #111827;
            color: #ffffff;
        }

        .arsip-page-btn.active {
            background-color: #374151;
            color: #ffffff;
            font-weight: 700;
        }

        .arsip-page-btn.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .arsip-page-btn.dots {
            cursor: default;
        }

        @media (max-width: 768px) {
            .arsip-banner {
                flex-direction: column;
                align-items: flex-start;
            }

            .arsip-filter-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <!-- SCRIPT INTERAKTIF -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Profile Dropdown & Modal Role
            const profileBtn = document.getElementById('profileBtn');
            const profileDropdown = document.getElementById('profileDropdown');

            if (profileBtn && profileDropdown) {
                profileBtn.addEventListener('click', (event) => {
                    event.stopPropagation();
                    profileDropdown.classList.toggle('hidden');
                });

                document.addEventListener('click', (event) => {
                    if (!profileDropdown.contains(event.target) && !profileDropdown.classList.contains(
                            'hidden')) {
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

            // 2. Client-side Search, Filter & Pagination (Persis Dospem)
            const rawData = @json($arsipJson);
            const destroyUrlTemplate = @json(route('arsip.destroy', '__ID__'));
            const csrfToken = @json(csrf_token());
            const perPage = 10;
            let currentPage = 1;

            const searchInput = document.getElementById('filterSearch');
            const topikSelect = document.getElementById('filterTopik');
            const tahunSelect = document.getElementById('filterTahun');
            const tableBody = document.getElementById('arsipTableBody');
            const paginationBar = document.getElementById('arsipPaginationBar');
            const paginationInfo = document.getElementById('arsipPaginationInfo');
            const paginationButtons = document.getElementById('arsipPaginationButtons');

            function escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = text ?? '';
                return div.innerHTML;
            }

            function getFilteredData() {
                const keyword = (searchInput.value || '').toLowerCase().trim();
                const topik = topikSelect.value;
                const tahun = tahunSelect.value;

                return rawData.filter(item => {
                    const matchKeyword = !keyword ||
                        item.judul.toLowerCase().includes(keyword) ||
                        item.nama.toLowerCase().includes(keyword) ||
                        item.nim.toLowerCase().includes(keyword);

                    const matchTopik = !topik || item.topik === topik;
                    const matchTahun = !tahun || item.tahun === tahun;

                    return matchKeyword && matchTopik && matchTahun;
                });
            }

            function buildPageNumbers(current, total) {
                if (total <= 12) {
                    return Array.from({
                        length: total
                    }, (_, i) => i + 1);
                }

                const pages = [];
                if (current <= 7) {
                    for (let i = 1; i <= 10; i++) pages.push(i);
                    pages.push('...', total - 1, total);
                } else if (current >= total - 6) {
                    pages.push(1, 2, '...');
                    for (let i = total - 9; i <= total; i++) pages.push(i);
                } else {
                    pages.push(1, 2, '...', current - 2, current - 1, current, current + 1, current + 2, '...',
                        total - 1, total);
                }
                return pages;
            }

            function render() {
                const filtered = getFilteredData();
                const totalItems = filtered.length;
                const totalPages = Math.max(1, Math.ceil(totalItems / perPage));

                if (currentPage > totalPages) currentPage = totalPages;

                const startIndex = (currentPage - 1) * perPage;
                const pageItems = filtered.slice(startIndex, startIndex + perPage);

                if (pageItems.length === 0) {
                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="7" style="padding: 48px 20px; text-align: center; color: #94a3b8;">
                                <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    style="margin: 0 auto 12px; color: #cbd5e1; display: block;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                    </path>
                                </svg>
                                <p style="font-weight: 500; color: #475569; margin: 0;">Belum ada data arsip judul yang ditemukan.</p>
                                <p style="font-size: 11px; color: #94a3b8; margin: 4px 0 0;">Coba ubah kata kunci atau pilihan filter Anda.</p>
                            </td>
                        </tr>
                    `;
                    paginationBar.style.display = 'none';
                    return;
                }

                tableBody.innerHTML = pageItems.map((item, idx) => {
                    const destroyAction = destroyUrlTemplate.replace('__ID__', encodeURIComponent(item.id));
                    return `
                        <tr>
                            <td class="td-no">${startIndex + idx + 1}</td>
                            <td class="td-nama">${escapeHtml(item.nama)}</td>
                            <td><span class="badge-nim">${escapeHtml(item.nim)}</span></td>
                            <td class="td-judul">${escapeHtml(item.judul)}</td>
                            <td><span class="badge-topik">${escapeHtml(item.topik)}</span></td>
                            <td class="td-tahun">${escapeHtml(item.tahun)}</td>
                            <td class="td-aksi">
                                <form action="${destroyAction}" method="POST" style="display:inline;"
                                    onsubmit="return confirm('Yakin hapus arsip ini?')">
                                    <input type="hidden" name="_token" value="${csrfToken}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="btn-hapus-row">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    `;
                }).join('');

                if (totalPages > 1) {
                    paginationBar.style.display = 'flex';
                    const from = startIndex + 1;
                    const to = startIndex + pageItems.length;
                    paginationInfo.innerHTML =
                        `Showing <span>${from}</span> to <span>${to}</span> of <span>${totalItems}</span> results`;

                    let btnsHtml = `
                        <button type="button" class="arsip-page-btn ${currentPage === 1 ? 'disabled' : ''}" data-page="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''}>
                            &lsaquo;
                        </button>
                    `;

                    buildPageNumbers(currentPage, totalPages).forEach(p => {
                        if (p === '...') {
                            btnsHtml += `<span class="arsip-page-btn dots">...</span>`;
                        } else {
                            btnsHtml += `
                                <button type="button" class="arsip-page-btn ${p === currentPage ? 'active' : ''}" data-page="${p}">
                                    ${p}
                                </button>
                            `;
                        }
                    });

                    btnsHtml += `
                        <button type="button" class="arsip-page-btn ${currentPage === totalPages ? 'disabled' : ''}" data-page="${currentPage + 1}" ${currentPage === totalPages ? 'disabled' : ''}>
                            &rsaquo;
                        </button>
                    `;

                    paginationButtons.innerHTML = btnsHtml;
                } else {
                    paginationBar.style.display = 'none';
                }
            }

            paginationButtons.addEventListener('click', function(e) {
                const btn = e.target.closest('button[data-page]');
                if (!btn || btn.disabled) return;
                currentPage = parseInt(btn.dataset.page, 10);
                render();
            });

            searchInput.addEventListener('input', function() {
                currentPage = 1;
                render();
            });

            topikSelect.addEventListener('change', function() {
                currentPage = 1;
                render();
            });

            tahunSelect.addEventListener('change', function() {
                currentPage = 1;
                render();
            });

            render();
        });
    </script>

</body>

</html>
