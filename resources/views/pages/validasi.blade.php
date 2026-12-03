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

        <!-- SIDEBAR DOSEN (Ukuran & bentuk 100% identik dengan layout/dosen.blade.php) -->
        <aside
            class="w-[245px] min-w-[245px] h-screen sticky top-0 bg-[#0f172a] text-white hidden md:flex flex-col justify-between shrink-0 shadow-[3px_0_12px_rgba(0,0,0,0.08)] z-[100]">
            <div>
                <!-- LOGO SIPETA -->
                <div class="min-h-[100px] px-[22px] py-[18px] flex items-center gap-[10px] border-b border-white/[0.08]">
                    <svg class="w-[36px] h-[36px] shrink-0 text-white" fill="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2L1 7.5L12 13L21 8.5V15H23V7.5L12 2Z" />
                        <path d="M4 11.2V16C4 17.8 7.6 20.2 12 20.2C16.4 20.2 20 17.8 20 16V11.2L12 15.5L4 11.2Z" />
                    </svg>
                    <div class="flex flex-col">
                        <h1 class="m-0 text-[20px] leading-[1.2] font-extrabold tracking-[0.3px] text-white">SIPETA</h1>
                        <p class="mt-[3px] mb-0 text-[11px] font-medium text-[#cbd5e1] whitespace-nowrap">Tugas Akhir
                            Politala</p>
                    </div>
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
            <header
                class="h-[70px] min-h-[70px] bg-white border-b border-[#e2e8f0] flex items-center justify-between px-[30px] sticky top-0 z-50 gap-[15px]">
                <h1 class="text-[15px] font-semibold text-[#334155]">Sistem Informasi Proposal dan Tugas Akhir</h1>
                <div class="flex items-center gap-[12px]">
                    <span
                        class="text-[12px] font-semibold text-[#475569] bg-[#f1f5f9] px-[13px] py-[9px] rounded-[8px] border border-[#e2e8f0]">
                        Dosen Pembimbing
                    </span>
                    <div
                        class="w-[40px] h-[40px] rounded-full bg-[#2864e8] text-white flex items-center justify-center font-extrabold text-[13px]">
                        DP
                    </div>
                </div>
            </header>

            <main class="flex-1 min-w-0 p-[28px] max-w-7xl w-full mx-auto space-y-6">

                <!-- Banner Header -->
                <div
                    class="bg-[#0F172A] rounded-2xl p-6 text-white shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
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
                        <table class="w-full text-left border-collapse">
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
                                            <span
                                                class="inline-block px-2.5 py-0.5 text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200 rounded-md">
                                                {{ ($item->kode_topik ? $item->kode_topik . ' - ' : '') . ($item->nama_topik ?? 'Topik') }}
                                            </span>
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
                                                <!-- Tahap 1: Tombol Periksa untuk Mengunci Sementara -->
                                                <form action="{{ route('dosen.validasi.periksa', $item->id) }}"
                                                    method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit"
                                                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl text-xs shadow-xs transition cursor-pointer">
                                                        Periksa &amp; Kunci
                                                    </button>
                                                </form>
                                            @else
                                                <!-- Tahap 2: Sudah Dikunci / Pernah Diperiksa -> Buka Panel Detail Keputusan -->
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

            <!-- Header Modal -->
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

            <!-- Body Modal -->
            <div class="p-6 space-y-5 max-h-[82vh] overflow-y-auto text-xs">
                <!-- Box Info Judul -->
                <div class="p-4 bg-slate-50/80 rounded-xl border border-slate-200/80 space-y-2.5">
                    <span id="panelTopik"
                        class="inline-block px-2.5 py-1 text-[11px] font-semibold bg-white text-slate-700 border border-slate-200 rounded-lg"></span>
                    <h4 id="panelJudulTa" class="text-sm font-bold text-slate-900 leading-relaxed"></h4>
                    <p id="panelKasus" class="text-[11px] text-slate-500 font-medium"></p>
                    <div id="panelTags" class="flex flex-wrap gap-1.5 pt-1"></div>
                </div>

                <!-- Deskripsi -->
                <div class="space-y-1.5">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">
                        Deskripsi &amp; Latar Belakang
                    </span>
                    <div id="panelDeskripsi"
                        class="p-4 bg-white rounded-xl border border-slate-200 text-slate-700 leading-relaxed">
                    </div>
                </div>

                <!-- Form Keputusan -->
                <form id="formKeputusanPanel" method="POST" class="space-y-4 pt-4 border-t border-slate-100">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1.5">
                            Catatan Evaluasi / Arahan Revisi
                            <span class="text-slate-400 font-normal">(Wajib diisi jika Revisi atau Tolak)</span>
                        </label>
                        <textarea name="catatan" id="panelCatatan" rows="3"
                            placeholder="Tuliskan catatan pengoreksian atau arahan perbaikan untuk mahasiswa..."
                            class="w-full px-3.5 py-2.5 text-xs bg-slate-50/60 rounded-xl border border-slate-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-400 transition"></textarea>
                    </div>

                    <!-- Footer Aksi (Hierarki warna bersih: 1 Primary solid, 2 Secondary subtle) -->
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

    <script>
        const proposalsData = @json($proposals);
        const autoOpenId = @json(request('review_id'));

        function openPanelPeriksa(item) {
            document.getElementById('formKeputusanPanel').action = '/dosen/validasi/' + item.id + '/keputusan';
            document.getElementById('panelNamaMhs').textContent = `${item.user_nama} (${item.user_nim})`;
            document.getElementById('panelTopik').textContent =
                `${item.kode_topik ? item.kode_topik + ' - ' : ''}${item.nama_topik || ''}`;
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
            const modal = document.getElementById('modalPanelPeriksa');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }

        // Otomatis buka modal pemeriksaan setelah dosen klik tombol "Periksa & Kunci"
        if (autoOpenId) {
            const target = proposalsData.find(p => String(p.id) === String(autoOpenId));
            if (target) {
                openPanelPeriksa(target);
            }
        }
    </script>
</body>

</html>
