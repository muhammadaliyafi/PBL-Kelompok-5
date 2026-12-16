@extends('layout.koorprodi')

@section('title', 'Rekapitulasi Progres & Laporan TA - SIPETA')

@section('content')
    <div class="space-y-6">

        <!-- HEADER & TOMBOL EKSPOR -->
        <div
            class="bg-[#0F172A] rounded-2xl p-6 text-white shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-extrabold tracking-tight">Rekapitulasi Progres &amp; Laporan Tugas Akhir</h2>
                <p class="text-xs text-slate-300 mt-1">
                    Pemantauan status pengajuan topik, plotting dosen pembimbing, dan pengesahan judul mahasiswa prodi.
                </p>
            </div>

            <div class="no-print flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('koorprodi.rekapitulasi.export', request()->query()) }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Ekspor Excel (CSV)</span>
                </a>

                <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-sm transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Cetak / PDF</span>
                </button>
            </div>
        </div>

        <!-- FILTER PENCARIAN -->
        <div class="no-print bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <form method="GET" action="{{ route('koorprodi.rekapitulasi') }}"
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Cari Mahasiswa / Judul / Dospem</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Ketik NIM, nama mahasiswa, judul, atau dosen..."
                        class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Filter Status</label>
                    <select name="status"
                        class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500 bg-white">
                        <option value="">Semua Status</option>
                        <option value="sah" {{ request('status') == 'sah' ? 'selected' : '' }}>Sah / ACC Final</option>
                        <option value="review" {{ request('status') == 'review' ? 'selected' : '' }}>Menunggu Review
                        </option>
                        <option value="revisi" {{ request('status') == 'revisi' ? 'selected' : '' }}>Revisi / Ditolak
                        </option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Filter Bidang Topik</label>
                    <select name="topik"
                        class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500 bg-white">
                        <option value="">Semua Topik</option>
                        @foreach ($listTopik as $tp)
                            <option value="{{ $tp }}" {{ request('topik') == $tp ? 'selected' : '' }}>
                                {{ $tp }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Urutkan Data</label>
                    <select name="sort"
                        class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500 bg-white">
                        <option value="terbaru" {{ request('sort', 'terbaru') == 'terbaru' ? 'selected' : '' }}>Terbaru
                            Diperbarui</option>
                        <option value="nim_asc" {{ request('sort') == 'nim_asc' ? 'selected' : '' }}>NIM (Terkecil -
                            Terbesar)</option>
                        <option value="nim_desc" {{ request('sort') == 'nim_desc' ? 'selected' : '' }}>NIM (Terbesar -
                            Terkecil)</option>
                        <option value="nama_asc" {{ request('sort') == 'nama_asc' ? 'selected' : '' }}>Nama Mahasiswa (A -
                            Z)</option>
                        <option value="nama_desc" {{ request('sort') == 'nama_desc' ? 'selected' : '' }}>Nama Mahasiswa (Z
                            - A)</option>
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit"
                        class="flex-1 py-2 px-4 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition cursor-pointer">
                        Terapkan
                    </button>
                    @if (request()->hasAny(['search', 'status', 'topik', 'tahun', 'sort']))
                        <a href="{{ route('koorprodi.rekapitulasi') }}"
                            class="py-2 px-3 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold rounded-xl transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- TABEL REKAPITULASI MAHASISWA -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-800">Daftar Pengajuan Judul Tugas Akhir</h3>
                <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-bold">
                    Menampilkan {{ $rekapList->count() }} Pengajuan
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr
                            class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 px-4 w-10">No</th>
                            <th class="py-3.5 px-4">Mahasiswa</th>
                            <th class="py-3.5 px-4">Topik Pilihan</th>
                            <th class="py-3.5 px-4">Judul Tugas Akhir</th>
                            <th class="py-3.5 px-4">Dosen Pembimbing</th>
                            <th class="py-3.5 px-4">Status Progres</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse ($rekapList as $index => $mhs)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3.5 px-4 font-semibold text-slate-400">{{ $index + 1 }}</td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-800">{{ $mhs->nama_mahasiswa }}</div>
                                    <div class="text-[11px] font-mono text-slate-400">{{ $mhs->nim ?? '-' }}</div>
                                </td>
                                <td class="py-3.5 px-4">
                                    @if ($mhs->nama_topik)
                                        <span
                                            class="inline-block px-2 py-0.5 bg-blue-50 text-blue-700 font-bold rounded text-[10px] mb-0.5">
                                            {{ $mhs->kode_topik }}
                                        </span>
                                        <div class="font-medium text-slate-700">{{ $mhs->nama_topik }}</div>
                                    @else
                                        <span class="text-slate-400 italic">-</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 max-w-xs">
                                    @if ($mhs->judul_ta)
                                        <p class="font-semibold text-slate-800 line-clamp-2" title="{{ $mhs->judul_ta }}">
                                            {{ $mhs->judul_ta }}
                                        </p>
                                        @if (!empty($mhs->tgl_pengajuan_fmt))
                                            <div
                                                class="mt-1 inline-flex items-center gap-1 text-[10px] text-slate-500 font-medium">
                                                <svg class="w-3 h-3 text-slate-400 shrink-0" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                <span>Diajukan: {{ $mhs->tgl_pengajuan_fmt }}</span>
                                            </div>
                                        @endif
                                    @else
                                        <span class="text-slate-400 italic">-</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    @if ($mhs->nama_dospem)
                                        <div class="font-semibold text-slate-800">{{ $mhs->nama_dospem }}</div>
                                        <div class="text-[10px] font-mono text-slate-400">{{ $mhs->nip_dospem ?? '' }}
                                        </div>
                                    @else
                                        <span class="text-amber-600 font-medium">Belum diploting</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <span
                                        class="inline-block px-2.5 py-1 rounded-full border text-[11px] font-bold {{ $mhs->badge_color }}">
                                        {{ $mhs->status_progres }}
                                    </span>
                                    @if (!empty($mhs->tgl_status_fmt))
                                        <div class="text-[10px] text-slate-400 mt-1 pl-1">
                                            Update: {{ $mhs->tgl_status_fmt }}
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-slate-400">
                                    Belum ada data pengajuan judul yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
