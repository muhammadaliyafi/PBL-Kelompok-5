@extends('layouts.app')

@section('title', 'Status Validasi Judul')

@section('content')
    <div class="max-w-6xl mx-auto space-y-6">

        <!-- Banner Header -->
        <div
            class="bg-[#0F172A] rounded-2xl p-6 text-white shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-base font-bold mb-1">Detail Status Validasi Judul</h3>
                <p class="text-slate-300 text-xs">Pantau progress peninjauan dan riwayat catatan revisi dari Dosen
                    Pembimbing maupun Gugus TA</p>
            </div>
            <span
                class="px-3 py-1 bg-slate-800 text-slate-300 rounded-xl text-xs font-semibold border border-slate-700 self-start sm:self-auto shrink-0">
                Modul Validasi Judul
            </span>
        </div>

        @if (!$pengajuanJudul)
            <!-- STATE: BELUM PENGAJUAN JUDUL -->
            <div class="bg-white p-12 rounded-2xl border border-slate-200/80 shadow-sm text-center">
                <div
                    class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-blue-100">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                        </path>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-slate-800">Belum Ada Judul yang Diajukan</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">Anda belum mengajukan judul Tugas Akhir. Silakan
                    selesaikan pengajuan topik dan ajukan judul terlebih dahulu.</p>
                <a href="{{ route('mahasiswa.pengajuan-judul') }}"
                    class="inline-flex items-center space-x-2 mt-5 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-md transition">
                    <span>Ajukan Judul Sekarang</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3">
                        </path>
                    </svg>
                </a>
            </div>
        @else
            @php
                $statusRaw = $pengajuanJudul->status ?? 'Menunggu Dospem';
                $status = strtolower($statusRaw);

                // Status Gugus TA (Tahap 2)
                $isApprovedGugus = in_array($status, ['disetujui', 'disetujui gugus ta', 'acc final', 'disahkan']);
                $isRejectedGugus = in_array($status, ['ditolak gugus ta', 'ditolak']);
                $isWaitingGugus = in_array($status, ['disetujui dospem', 'menunggu verifikasi gugus ta']);

                // Status Dospem (Tahap 1: jika sudah sampai Gugus TA, berarti Dospem sudah ACC)
                $isApprovedDospem =
                    $isApprovedGugus || $isRejectedGugus || $isWaitingGugus || str_contains($status, 'acc');
                $isRevisionDospem = str_contains($status, 'revisi');
                $isRejectedDospem = str_contains($status, 'tolak dospem');

                // Ambil nama dospem dari tabel plotings
                $namaDospem =
                    $ploting->nama_dospem ??
                    ($pengajuanJudul->dospem_1 ?? ($pengajuanJudul->dospem ?? 'Belum Ditentukan'));
                $nipDospem = $ploting->nip_dospem ?? null;

                // Inisial Nama Dospem
                $words = array_values(array_filter(explode(' ', trim($namaDospem))));
                if (count($words) >= 2) {
                    $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
                } else {
                    $initials = strtoupper(substr($namaDospem, 0, 2));
                }

                // Catatan Dospem & Catatan Gugus TA
                $catatanDospem =
                    $pengajuanJudul->catatan ??
                    ($pengajuanJudul->catatan_dospem ?? ($pengajuanJudul->catatan_revisi ?? ''));

                $catatanGugus = $pengajuanJudul->catatan_gugusta ?? ($pengajuanJudul->catatan_gugus_ta ?? '');

                // Parsing Integrasi Sistem / Tags
                $rawIntegrasi = $pengajuanJudul->integrasi_sistem ?? '';
                $tags = array_filter(array_map('trim', explode(',', $rawIntegrasi)));
            @endphp

            <!-- CARD 1: INFORMASI DETAIL JUDUL & INTEGRASI -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-5">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Detail Judul Diajukan</h3>
                    <span class="text-xs font-medium text-slate-500">
                        {{ isset($pengajuanJudul->created_at) ? \Carbon\Carbon::parse($pengajuanJudul->created_at)->translatedFormat('d F Y') : '-' }}
                    </span>
                </div>

                <!-- Topik & Judul Utama -->
                <div class="space-y-2">
                    <div>
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200/60">
                            Topik: {{ $pengajuanJudul->nama_topik ?? '-' }}
                        </span>
                    </div>
                    <h4 class="text-base font-bold text-slate-900 leading-snug">
                        "{{ $pengajuanJudul->judul_ta ?? '-' }}"
                    </h4>
                </div>

                <!-- Grid Metadata (Jenis Kasus & Tools/Genre) -->
                @if (!empty($pengajuanJudul->jenis_kasus) || !empty($pengajuanJudul->genre_game) || !empty($pengajuanJudul->tools_game))
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                        @if (!empty($pengajuanJudul->jenis_kasus))
                            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200/60">
                                <span class="text-[10px] font-bold text-slate-400 uppercase block mb-0.5">Jenis / Studi
                                    Kasus</span>
                                <span class="text-xs font-bold text-slate-800 block truncate">
                                    {{ $pengajuanJudul->jenis_kasus }}
                                </span>
                            </div>
                        @endif

                        @if (!empty($pengajuanJudul->genre_game) || !empty($pengajuanJudul->tools_game))
                            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200/60">
                                <span class="text-[10px] font-bold text-slate-400 uppercase block mb-0.5">Genre & Tools /
                                    Software</span>
                                <span class="text-xs font-bold text-slate-800 block truncate">
                                    {{ implode(' - ', array_filter([$pengajuanJudul->genre_game ?? '', $pengajuanJudul->tools_game ?? ''])) }}
                                </span>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Integrasi Sistem / Dynamic Tags -->
                @if (!empty($tags))
                    <div class="space-y-2">
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Integrasi Sistem &
                            Feature Tags</span>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($tags as $tag)
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200/60 shadow-xs">
                                    <svg class="w-3.5 h-3.5 mr-1 text-indigo-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                    {{ $tag }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Deskripsi Singkat -->
                <div class="space-y-1">
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Deskripsi / Ringkasan
                        Kasus</span>
                    <div
                        class="p-4 bg-slate-50 rounded-xl border border-slate-200/60 text-xs text-slate-700 leading-relaxed font-normal">
                        {{ $pengajuanJudul->deskripsi_judul ?? 'Tidak ada deskripsi.' }}
                    </div>
                </div>
            </div>

            <!-- CARD 2: CATATAN & KOMENTAR VALIDASI DOSPEM -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">

                <!-- Header Icon Chat -->
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <div class="flex items-center space-x-3">
                        <div class="w-9 h-9 bg-blue-600 text-white rounded-xl flex items-center justify-center shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-sm font-bold text-slate-800">1. Catatan & Komentar Validasi Dospem</h3>
                    </div>
                    @if (!empty($pengajuanJudul->updated_at))
                        <span class="text-[11px] text-slate-400 font-medium">
                            Diperbarui:
                            {{ \Carbon\Carbon::parse($pengajuanJudul->updated_at)->translatedFormat('d M Y, H:i') }}
                        </span>
                    @endif
                </div>

                <!-- Content Area -->
                <div class="p-6 space-y-5">

                    <!-- Header Dospem & Status -->
                    <div
                        class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 bg-slate-50 rounded-xl border border-slate-200/60">
                        <div class="flex items-center space-x-3">
                            <div
                                class="w-11 h-11 bg-blue-600 text-white font-bold text-sm rounded-xl flex items-center justify-center shrink-0 shadow-sm">
                                {{ $initials }}
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900">{{ $namaDospem }}</h4>
                                <p class="text-xs text-slate-500 font-medium">
                                    Dosen Pembimbing {{ $nipDospem ? 'NIP. ' . $nipDospem : '' }}
                                </p>
                            </div>
                        </div>

                        <div>
                            @if ($isApprovedDospem)
                                <span
                                    class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                    Disetujui Dospem
                                </span>
                            @elseif($isRevisionDospem)
                                <span
                                    class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300">
                                    {{ $statusRaw }}
                                </span>
                            @elseif($isRejectedDospem)
                                <span
                                    class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-300">
                                    {{ $statusRaw }}
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800 border border-blue-300">
                                    {{ $statusRaw }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Box Catatan Dospem -->
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-700 uppercase tracking-wider block">
                            Catatan Pengoreksian Dospem:
                        </label>
                        <div
                            class="p-4 bg-slate-50 rounded-xl border border-slate-200 text-xs text-slate-700 leading-relaxed font-medium italic">
                            @if (!empty($catatanDospem))
                                "{{ $catatanDospem }}"
                            @else
                                @if ($isApprovedDospem)
                                    "Pengajuan judul disetujui oleh Dosen Pembimbing dan diteruskan ke Gugus TA untuk
                                    verifikasi arsip."
                                @else
                                    "Belum ada catatan umpan balik dari Dosen Pembimbing."
                                @endif
                            @endif
                        </div>
                    </div>

                    <!-- Tombol Aksi jika Revisi dari Dospem -->
                    @if ($isRevisionDospem)
                        <div class="pt-2 flex justify-end">
                            <a href="{{ route('mahasiswa.pengajuan-judul', ['edit' => 1]) }}"
                                class="px-6 py-2.5 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center space-x-2">
                                <span>Perbaiki & Kirim Ulang Judul</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                            </a>
                        </div>
                    @endif

                </div>

            </div>

            <!-- CARD 3: VERIFIKASI AKHIR & CEK ARSIP (GUGUS TA) -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">

                <!-- Header -->
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <div class="flex items-center space-x-3">
                        <div class="w-9 h-9 bg-indigo-600 text-white rounded-xl flex items-center justify-center shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-sm font-bold text-slate-800">2. Verifikasi Akhir & Cek Arsip (Gugus TA)</h3>
                    </div>

                    @if ($isApprovedGugus)
                        <span
                            class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                            Disetujui Final Gugus TA
                        </span>
                    @elseif ($isRejectedGugus)
                        <span
                            class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-300">
                            Ditolak Gugus TA
                        </span>
                    @elseif ($isWaitingGugus)
                        <span
                            class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300">
                            Menunggu Review Gugus TA
                        </span>
                    @else
                        <span
                            class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-500 border border-slate-200">
                            Menunggu ACC Dospem
                        </span>
                    @endif
                </div>

                <!-- Body -->
                <div class="p-6">
                    @if ($isRejectedGugus)
                        <div class="p-4 rounded-xl bg-rose-50/80 border border-rose-200 text-rose-900 space-y-4">
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-rose-600 block mb-1">
                                    Alasan Penolakan / Catatan Gugus TA:
                                </span>
                                <p class="text-xs font-semibold leading-relaxed italic">
                                    "{{ !empty($catatanGugus) ? $catatanGugus : 'Judul memiliki kemiripan tinggi dengan arsip Tugas Akhir sebelumnya. Silakan ajukan judul atau studi kasus yang berbeda.' }}"
                                </p>
                            </div>

                            <div class="pt-1 flex justify-end">
                                <a href="{{ route('mahasiswa.pengajuan-judul', ['edit' => 1]) }}"
                                    class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center space-x-2">
                                    <span>Perbaiki & Kirim Ulang Judul</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @elseif ($isApprovedGugus)
                        <div class="p-4 rounded-xl bg-emerald-50/80 border border-emerald-200 text-emerald-900 space-y-1">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-600 block">
                                Keterangan Pengesahan Gugus TA:
                            </span>
                            <p class="text-xs font-semibold leading-relaxed italic">
                                "{{ !empty($catatanGugus) ? $catatanGugus : 'Judul lolos verifikasi kemiripan arsip dan resmi disahkan oleh Gugus TA.' }}"
                            </p>
                        </div>
                    @elseif ($isWaitingGugus)
                        <div
                            class="p-4 rounded-xl bg-amber-50/70 border border-amber-200 text-amber-800 text-xs font-medium leading-relaxed">
                            Judul Anda telah disetujui Dosen Pembimbing dan saat ini sedang dalam tahap pengecekan kemiripan
                            arsip oleh <strong>Gugus TA</strong>.
                        </div>
                    @else
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/70 text-xs text-slate-500 italic">
                            Verifikasi kemiripan arsip dan pengesahan akhir oleh Gugus TA akan berjalan otomatis setelah
                            judul disetujui oleh Dosen Pembimbing.
                        </div>
                    @endif
                </div>

            </div>
        @endif

    </div>
@endsection
