<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Judul - Dosen Pembimbing | SIPETA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-800 antialiased" style="font-family: Arial, Helvetica, sans-serif;">

    <div class="flex min-h-screen w-full">

        <!-- BACKDROP GELAP MOBILE -->
        <div id="mobileSidebarBackdrop" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-[90] md:hidden">
        </div>

        <!-- SIDEBAR DOSEN (DRAWER DI HP, STICKY DI DESKTOP) -->
        <aside id="mobileSidebar"
            class="fixed inset-y-0 left-0 -translate-x-full md:translate-x-0 md:sticky md:top-0 w-[250px] md:w-[245px] min-w-[245px] h-screen bg-[#0f172a] text-white flex flex-col justify-between shrink-0 shadow-[3px_0_12px_rgba(0,0,0,0.08)] z-[100] transition-transform duration-200 ease-in-out">
            <div>
                <!-- LOGO SIPETA -->
                <div
                    class="min-h-[85px] md:min-h-[100px] px-[22px] py-[18px] flex items-center justify-between gap-[10px] border-b border-white/[0.08]">
                    <div class="flex items-center gap-[10px]">
                        <svg class="w-[36px] h-[36px] shrink-0 text-white" fill="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2L1 7.5L12 13L21 8.5V15H23V7.5L12 2Z" />
                            <path d="M4 11.2V16C4 17.8 7.6 20.2 12 20.2C16.4 20.2 20 17.8 20 16V11.2L12 15.5L4 11.2Z" />
                        </svg>
                        <div class="flex flex-col">
                            <h1 class="m-0 text-[20px] leading-[1.2] font-extrabold tracking-[0.3px] text-white">SIPETA
                            </h1>
                            <p class="mt-[3px] mb-0 text-[11px] font-medium text-[#cbd5e1] whitespace-nowrap">Tugas
                                Akhir
                                Politala</p>
                        </div>
                    </div>

                    <!-- Tombol Close (X) khusus HP -->
                    <button type="button" id="closeMobileSidebar"
                        class="md:hidden w-8 h-8 rounded-lg bg-white/10 text-slate-300 hover:text-white flex items-center justify-center text-xl leading-none cursor-pointer">
                        &times;
                    </button>
                </div>

                <!-- MENU SIDEBAR -->
                <nav class="px-[11px] py-[14px]">
                    <!-- DASHBOARD -->
                    <a href="{{ route('dosen.dashboard') }}"
                        class="flex items-center gap-[11px] px-[15px] py-[11px] mb-[5px] rounded-[12px] text-[#cbd5e1] text-[13px] font-bold hover:bg-[#334155]/70 hover:text-white transition-all duration-200">
                        <svg class="w-[19px] h-[19px] min-w-[19px]" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 10.5L12 3L21 10.5" />
                            <path d="M5 9.5V21H19V9.5" />
                            <path d="M9 21V14H15V21" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <!-- VERIFIKASI JUDUL (ACTIVE) -->
                    <a href="{{ route('dosen.validasi') }}"
                        class="flex items-center gap-[11px] px-[15px] py-[11px] mb-[5px] rounded-[12px] bg-[#2864e8] text-white text-[13px] font-bold shadow-[0_4px_10px_rgba(37,99,235,0.15)] transition-all duration-200">
                        <svg class="w-[19px] h-[19px] min-w-[19px]" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6A2 2 0 004 4V20A2 2 0 006 22H18A2 2 0 0020 20V8Z" />
                            <path d="M14 2V8H20" />
                            <path d="M8 13H16" />
                            <path d="M8 17H16" />
                        </svg>
                        <span>Verifikasi Judul</span>
                    </a>

                    <!-- DATA ARSIP -->
                    <a href="{{ route('dosen.arsip') }}"
                        class="flex items-center gap-[11px] px-[15px] py-[11px] mb-[5px] rounded-[12px] text-[#cbd5e1] text-[13px] font-bold hover:bg-[#334155]/70 hover:text-white transition-all duration-200">
                        <svg class="w-[19px] h-[19px] min-w-[19px]" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4H20V8H4Z" />
                            <path d="M5 8V20H19V8" />
                            <path d="M9 12H15" />
                        </svg>
                        <span>Data Arsip</span>
                    </a>
                </nav>
            </div>

            <!-- FOOTER SIDEBAR -->
            <div class="px-[10px] py-[14px] border-t border-white/[0.08] text-center">
                <p class="m-0 text-[10px] font-semibold text-[#94a3b8] tracking-[0.3px]">
                    Dosen Pembimbing POV &copy; 2026
                </p>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="flex-1 min-w-0 flex flex-col min-h-screen">

            @php
                $userLogin = Auth::user();
                $namaDosen = $userLogin->nama ?? ($userLogin->name ?? 'Dosen Pembimbing');
                $emailDosen = $userLogin->email ?? 'dosen@politala.ac.id';
                $inisialDosen = strtoupper(substr($namaDosen, 0, 2));
                $roleDosen = $userLogin->role ?? 'dosen';
                $peranAkses = $userLogin->keahlian ?? '';

                $punyaGugusTA =
                    in_array($roleDosen, ['admin', 'gugus_ta']) || $peranAkses === 'Dosen Pembimbing & Gugus TA';

                $punyaKoorprodi =
                    in_array($roleDosen, ['koorprodi', 'kaprodi']) || $peranAkses === 'Dosen Pembimbing & Koorprodi';
            @endphp

            <header
                class="h-[64px] md:h-[70px] min-h-[64px] md:min-h-[70px] bg-white border-b border-[#e2e8f0] flex items-center justify-between px-4 md:px-[30px] sticky top-0 z-50 gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <!-- Tombol Hamburger khusus HP -->
                    <button type="button" id="openMobileSidebar" aria-label="Buka Menu"
                        class="md:hidden w-9 h-9 rounded-xl border border-slate-200 bg-slate-50 hover:bg-blue-50 text-slate-700 flex items-center justify-center shrink-0 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <h1 class="text-xs sm:text-[15px] font-semibold text-[#334155] truncate">
                        Sistem Informasi Proposal dan Tugas Akhir
                    </h1>
                </div>

                <div class="relative shrink-0">
                    <button type="button" id="profileBtn"
                        class="flex items-center gap-[12px] p-[5px] rounded-[10px] hover:bg-[#f1f5f9] transition-colors cursor-pointer focus:outline-none">
                        <span
                            class="hidden sm:inline-block text-[12px] font-semibold text-[#475569] bg-[#f1f5f9] px-[13px] py-[9px] rounded-[8px] border border-[#e2e8f0]">
                            {{ $namaDosen }}
                        </span>
                        <div
                            class="w-[40px] h-[40px] rounded-full bg-[#2864e8] text-white flex items-center justify-center font-extrabold text-[13px]">
                            {{ $inisialDosen }}
                        </div>
                    </button>

                    <!-- DROPDOWN PROFIL -->
                    <div id="profileDropdown"
                        class="hidden absolute right-0 mt-2.5 w-56 bg-white rounded-xl border border-slate-200 shadow-lg py-1.5 z-50">
                        <div class="px-4 py-2.5 border-b border-slate-100">
                            <p class="text-xs font-bold text-slate-800 truncate">{{ $namaDosen }}</p>
                            <p class="text-[11px] text-slate-500 truncate">{{ $emailDosen }}</p>
                        </div>

                        <button type="button" id="btnGantiRole"
                            class="w-full text-left px-4 py-2.5 text-xs font-semibold text-slate-600 hover:bg-blue-50 hover:text-blue-600 transition-colors flex items-center gap-2.5 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                            </svg>
                            Ganti Role
                        </button>

                        <form action="/logout" method="POST" class="block w-full">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-4 py-2.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition-colors flex items-center gap-2.5 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                Keluar Sistem
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="flex-1 min-w-0 p-4 sm:p-6 md:p-[28px] max-w-7xl w-full mx-auto space-y-6">

                <!-- Banner Header -->
                <div
                    class="bg-[#0F172A] rounded-2xl p-5 sm:p-6 text-white shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h3 class="text-base font-bold mb-1">Verifikasi Pengajuan Judul Bimbingan</h3>
                        <p class="text-slate-300 text-xs">Klik tombol <strong class="text-white">Periksa &amp;
                                Kunci</strong> untuk mengunci
                            sementara pengajuan mahasiswa agar tidak diubah selama proses peninjauan</p>
                    </div>
                    <span
                        class="px-3 py-1 bg-slate-800 text-slate-300 rounded-xl text-xs font-semibold border border-slate-700 self-start sm:self-auto shrink-0">
                        Modul Validasi Dospem
                    </span>
                </div>

                @if (session('success'))
                    <div
                        class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs font-semibold">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-xs font-semibold">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[680px]">
                            <thead>
                                <tr
                                    class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                    <th class="py-3.5 px-5">Mahasiswa</th>
                                    <th class="py-3.5 px-5">Topik &amp; Judul Pengajuan</th>
                                    <th class="py-3.5 px-5">Status</th>
                                    <th class="py-3.5 px-5 text-center">Aksi Validasi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @forelse ($proposals as $item)
                                    @php
                                        $st = strtolower($item->status ?? '');
                                        $isLockedChecking = str_contains($st, 'sedang diperiksa');
                                        $isNewWaiting = in_array($st, ['menunggu dospem', 'menunggu verifikasi']);
                                    @endphp
                                    <tr class="hover:bg-slate-50/60 transition-colors">
                                        <td class="py-4 px-5 align-top">
                                            <div class="font-bold text-slate-900">{{ $item->user_nama ?? '-' }}</div>
                                            <div class="text-[11px] text-slate-400 font-mono mt-0.5">
                                                {{ $item->user_nim ?? '-' }}</div>
                                        </td>

                                        <td class="py-4 px-5 align-top max-w-xl space-y-1.5">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span
                                                    class="inline-block px-2.5 py-0.5 text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200 rounded-md">
                                                    {{ ($item->kode_topik ? $item->kode_topik . ' - ' : '') . ($item->nama_topik ?? 'Topik') }}
                                                </span>

                                                @if (!empty($item->created_at))
                                                    <span
                                                        class="inline-flex items-center gap-1 text-[11px] text-slate-500 font-medium">
                                                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0"
                                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                        </svg>
                                                        Diajukan:
                                                        {{ \Carbon\Carbon::parse($item->created_at)->timezone('Asia/Makassar')->locale('id')->translatedFormat('d M Y') }}

                                                    </span>
                                                @endif
                                            </div>

                                            <div class="font-bold text-slate-800 leading-snug">
                                                {{ $item->judul_ta }}
                                            </div>
                                            @if (!empty($item->deskripsi_judul))
                                                <p class="text-[11px] text-slate-500 leading-relaxed line-clamp-2">
                                                    {{ $item->deskripsi_judul }}
                                                </p>
                                            @endif
                                            @if (!empty($item->catatan))
                                                <p
                                                    class="text-[11px] text-slate-600 italic bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-200">
                                                    Catatan: "{{ $item->catatan }}"
                                                </p>
                                            @endif
                                        </td>

                                        <td class="py-4 px-5 align-top whitespace-nowrap">
                                            @if (str_contains($st, 'disetujui') || str_contains($st, 'acc'))
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    {{ $item->status }}
                                                </span>
                                            @elseif ($isLockedChecking)
                                                <span
                                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                                    🔒 {{ $item->status }}
                                                </span>
                                            @elseif (str_contains($st, 'revisi'))
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                                    {{ $item->status }}
                                                </span>
                                            @elseif (str_contains($st, 'tolak'))
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                                    {{ $item->status }}
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                                    {{ $item->status }}
                                                </span>
                                            @endif
                                        </td>

                                        <td class="py-4 px-5 align-top text-center whitespace-nowrap">
                                            @if ($isNewWaiting)
                                                <form action="{{ route('dosen.validasi.periksa', $item->id) }}"
                                                    method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit"
                                                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl text-xs shadow-xs transition cursor-pointer">
                                                        Periksa &amp; Kunci
                                                    </button>
                                                </form>
                                            @else
                                                <button type="button"
                                                    onclick='openPanelPeriksa(@json($item))'
                                                    class="px-4 py-2 {{ $isLockedChecking ? 'bg-indigo-600 hover:bg-indigo-700 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }} font-bold rounded-xl text-xs transition cursor-pointer">
                                                    {{ $isLockedChecking ? 'Lanjut Periksa' : 'Detail / Ubah Keputusan' }}
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-12 text-center text-slate-400">
                                            Belum ada pengajuan judul dari mahasiswa bimbingan (pastikan mahasiswa sudah
                                            di-ploting di Gugus TA).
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

    <!-- MODAL PANEL PEMERIKSAAN LENGKAP & KEPUTUSAN DOSPEM -->
    <div id="modalPanelPeriksa" class="hidden fixed inset-0 z-50 items-center justify-center p-4">
        <div onclick="closePanelPeriksa()" class="absolute inset-0 bg-slate-900/60 backdrop-blur-xs"></div>
        <div class="relative bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-2xl overflow-hidden">

            <div class="px-6 py-4 bg-[#0F172A] text-white flex items-center justify-between">
                <div class="space-y-1">
                    <span
                        class="inline-flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-wider text-slate-300 bg-slate-800/90 border border-slate-700 px-2.5 py-0.5 rounded-md">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                        Pengajuan Dikunci Sementara
                    </span>
                    <h3 class="text-base font-bold tracking-tight" id="panelNamaMhs">Nama Mahasiswa</h3>
                </div>
                <button type="button" onclick="closePanelPeriksa()"
                    class="w-8 h-8 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                    &times;
                </button>
            </div>

            <div class="p-6 space-y-5 max-h-[82vh] overflow-y-auto text-xs">
                <div class="p-4 bg-slate-50/80 rounded-xl border border-slate-200/80 space-y-2.5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span id="panelTopik"
                            class="inline-block px-2.5 py-1 text-[11px] font-semibold bg-white text-slate-700 border border-slate-200 rounded-lg"></span>
                        <span id="panelTanggal" class="text-[11px] font-medium text-slate-500"></span>
                    </div>
                    <h4 id="panelJudulTa" class="text-sm font-bold text-slate-900 leading-relaxed"></h4>
                    <p id="panelKasus" class="text-[11px] text-slate-500 font-medium"></p>
                    <div id="panelTags" class="flex flex-wrap gap-1.5 pt-1"></div>
                </div>

                <div class="space-y-1.5">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">
                        Deskripsi &amp; Latar Belakang
                    </span>
                    <div id="panelDeskripsi"
                        class="p-4 bg-white rounded-xl border border-slate-200 text-slate-700 leading-relaxed">
                    </div>
                </div>

                <form id="formKeputusanPanel" method="POST" class="space-y-4 pt-4 border-t border-slate-100">
                    @csrf
                    <div>
                        <label for="panelCatatan" class="block text-xs font-bold text-slate-800 mb-1.5">
                            Catatan Evaluasi / Arahan Revisi
                            <span class="text-slate-400 font-normal">(Wajib diisi jika Revisi atau Tolak)</span>
                        </label>

                        <!-- PERINGATAN VALIDASI DI DALAM POP-UP -->
                        <div id="alertCatatanPopUp"
                            class="hidden mb-2.5 p-3 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-[11px] font-semibold flex items-center gap-2">
                            <svg class="w-4 h-4 shrink-0 text-rose-600" fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <span id="alertCatatanText">Catatan evaluasi wajib diisi terlebih dahulu sebelum memilih
                                Revisi atau Tolak Judul.</span>
                        </div>

                        <textarea name="catatan" id="panelCatatan" rows="3"
                            placeholder="Tuliskan catatan pengoreksian atau arahan perbaikan untuk mahasiswa..."
                            class="w-full px-3.5 py-2.5 text-xs bg-slate-50/60 rounded-xl border border-slate-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-400 transition"></textarea>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 pt-2">
                        <button type="submit" name="status" value="Ditolak"
                            class="px-4 py-2.5 bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 font-semibold rounded-xl transition cursor-pointer">
                            Tolak Judul
                        </button>

                        <div class="flex flex-wrap items-center gap-2">
                            <button type="submit" name="status" value="Revisi"
                                class="px-4 py-2.5 bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 font-semibold rounded-xl transition cursor-pointer">
                                Kembalikan untuk Revisi
                            </button>
                            <button type="submit" name="status" value="Disetujui (ACC)"
                                class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-xs transition cursor-pointer">
                                ACC &amp; Teruskan ke Gugus TA
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL GANTI ROLE -->
    <div id="modalRole" class="hidden fixed inset-0 z-[9999] flex items-center justify-center p-5">
        <div id="modalOverlay" class="absolute inset-0 bg-slate-900/60 backdrop-blur-[3px]"></div>

        <div class="relative w-full max-w-[400px] p-6 bg-white rounded-2xl shadow-2xl border border-slate-100">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-[17px] font-bold text-slate-800">Pilih Hak Akses</h3>
                <button type="button" id="closeModalRole"
                    class="text-2xl leading-none text-slate-400 hover:text-rose-600 cursor-pointer">&times;</button>
            </div>

            <div class="flex flex-col gap-3">
                @if ($punyaGugusTA)
                    <a href="{{ url('/gugus-ta/dashboard') }}"
                        class="flex items-center justify-between p-3.5 border border-slate-200 rounded-xl hover:bg-slate-50 hover:border-blue-300 transition">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-9 h-9 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-xs font-bold">
                                AG</div>
                            <div>
                                <div class="text-[13px] font-bold text-slate-700">Admin Gugus TA</div>
                                <div class="text-[10px] text-slate-400 mt-0.5">Pusat Kendali Sistem</div>
                            </div>
                        </div>
                    </a>
                @endif

                <div class="flex items-center justify-between p-3.5 bg-blue-50 border-2 border-blue-600 rounded-xl">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center text-xs font-bold">
                            DP</div>
                        <div>
                            <div class="text-[13px] font-bold text-blue-800">Dosen Pembimbing</div>
                            <div class="text-[10px] text-blue-600 mt-0.5">Sedang Aktif</div>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>

                @if ($punyaKoorprodi)
                    <a href="{{ url('/koorprodi/dashboard') }}"
                        class="flex items-center justify-between p-3.5 border border-slate-200 rounded-xl hover:bg-slate-50 hover:border-blue-300 transition">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-9 h-9 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-xs font-bold">
                                KP</div>
                            <div>
                                <div class="text-[13px] font-bold text-slate-700">Koordinator Prodi</div>
                                <div class="text-[10px] text-slate-400 mt-0.5">Akses Penuh Akademik</div>
                            </div>
                        </div>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <script>
        // DRAWER SIDEBAR MOBILE
        const mobileSidebar = document.getElementById('mobileSidebar');
        const mobileSidebarBackdrop = document.getElementById('mobileSidebarBackdrop');
        const openMobileSidebar = document.getElementById('openMobileSidebar');
        const closeMobileSidebar = document.getElementById('closeMobileSidebar');

        function bukaSidebarMobile() {
            if (mobileSidebar) mobileSidebar.classList.remove('-translate-x-full');
            if (mobileSidebarBackdrop) mobileSidebarBackdrop.classList.remove('hidden');
        }

        function tutupSidebarMobile() {
            if (mobileSidebar) mobileSidebar.classList.add('-translate-x-full');
            if (mobileSidebarBackdrop) mobileSidebarBackdrop.classList.add('hidden');
        }

        if (openMobileSidebar) openMobileSidebar.addEventListener('click', bukaSidebarMobile);
        if (closeMobileSidebar) closeMobileSidebar.addEventListener('click', tutupSidebarMobile);
        if (mobileSidebarBackdrop) mobileSidebarBackdrop.addEventListener('click', tutupSidebarMobile);

        const proposalsData = @json($proposals);
        const autoOpenId = @json(request('review_id'));

        const formKeputusanPanel = document.getElementById('formKeputusanPanel');
        const panelCatatan = document.getElementById('panelCatatan');
        const alertCatatanPopUp = document.getElementById('alertCatatanPopUp');
        const alertCatatanText = document.getElementById('alertCatatanText');

        function resetPeringatanCatatan() {
            if (alertCatatanPopUp) alertCatatanPopUp.classList.add('hidden');
            if (panelCatatan) {
                panelCatatan.classList.remove('border-rose-500', 'ring-2', 'ring-rose-500/20', 'bg-rose-50/30');
                panelCatatan.classList.add('border-slate-200', 'bg-slate-50/60');
            }
        }

        if (panelCatatan) {
            panelCatatan.addEventListener('input', () => {
                if (panelCatatan.value.trim().length > 0) {
                    resetPeringatanCatatan();
                }
            });
        }

        if (formKeputusanPanel) {
            formKeputusanPanel.addEventListener('submit', (e) => {
                const tombolDiklik = e.submitter ? e.submitter.value : '';
                const isiCatatan = panelCatatan ? panelCatatan.value.trim() : '';

                if ((tombolDiklik === 'Revisi' || tombolDiklik === 'Ditolak') && isiCatatan === '') {
                    e.preventDefault();

                    const labelAksi = tombolDiklik === 'Revisi' ? 'Kembalikan untuk Revisi' : 'Tolak Judul';
                    if (alertCatatanText) {
                        alertCatatanText.textContent =
                            `Peringatan: Catatan evaluasi wajib diisi sebelum menekan "${labelAksi}".`;
                    }
                    if (alertCatatanPopUp) alertCatatanPopUp.classList.remove('hidden');

                    if (panelCatatan) {
                        panelCatatan.classList.remove('border-slate-200', 'bg-slate-50/60');
                        panelCatatan.classList.add('border-rose-500', 'ring-2', 'ring-rose-500/20',
                            'bg-rose-50/30');
                        panelCatatan.focus();
                    }
                }
            });
        }

        function openPanelPeriksa(item) {
            resetPeringatanCatatan();
            document.getElementById('formKeputusanPanel').action = '/dosen/validasi/' + item.id + '/keputusan';
            document.getElementById('panelNamaMhs').textContent = `${item.user_nama} (${item.user_nim})`;
            document.getElementById('panelTopik').textContent =
                `${item.kode_topik ? item.kode_topik + ' - ' : ''}${item.nama_topik || ''}`;

            const panelTanggal = document.getElementById('panelTanggal');
            if (panelTanggal) {
                if (item.created_at) {
                    const tgl = new Date(item.created_at);
                    const fmt = new Intl.DateTimeFormat('id-ID', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit',
                        timeZone: 'Asia/Makassar'
                    }).format(tgl);
                    panelTanggal.textContent = `Diajukan: ${fmt} WITA`;
                } else {
                    panelTanggal.textContent = '';
                }
            }

            document.getElementById('panelJudulTa').textContent = item.judul_ta || '-';
            document.getElementById('panelKasus').textContent = item.jenis_kasus ?
                `Studi Kasus / Mitra: ${item.jenis_kasus}` : '';
            document.getElementById('panelDeskripsi').textContent = item.deskripsi_judul || '-';
            document.getElementById('panelCatatan').value = item.catatan || '';

            const tagsEl = document.getElementById('panelTags');
            tagsEl.innerHTML = '';
            if (item.integrasi_sistem) {
                item.integrasi_sistem.split(',').map(t => t.trim()).filter(Boolean).forEach(tag => {
                    const span = document.createElement('span');
                    span.className =
                        'px-2.5 py-1 rounded-md text-[11px] font-medium bg-slate-200/70 text-slate-700';
                    span.textContent = tag;
                    tagsEl.appendChild(span);
                });
            }

            const modal = document.getElementById('modalPanelPeriksa');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closePanelPeriksa() {
            resetPeringatanCatatan();
            const modal = document.getElementById('modalPanelPeriksa');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }

        if (autoOpenId) {
            const target = proposalsData.find(p => String(p.id) === String(autoOpenId));
            if (target) {
                openPanelPeriksa(target);
            }
        }

        const profileBtn = document.getElementById('profileBtn');
        const profileDropdown = document.getElementById('profileDropdown');
        const btnGantiRole = document.getElementById('btnGantiRole');
        const modalRole = document.getElementById('modalRole');
        const closeModalRole = document.getElementById('closeModalRole');
        const modalOverlay = document.getElementById('modalOverlay');

        if (profileBtn && profileDropdown) {
            profileBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                profileDropdown.classList.toggle('hidden');
            });

            document.addEventListener('click', (e) => {
                if (!profileDropdown.contains(e.target) && !profileBtn.contains(e.target)) {
                    profileDropdown.classList.add('hidden');
                }
            });
        }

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

</html>
