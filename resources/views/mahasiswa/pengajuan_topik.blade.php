@extends('layouts.app')

@section('title', 'Pengajuan Topik TA')

@section('content')
    <div class="space-y-6 max-w-5xl mx-auto" x-data="{
        currentFormStep: 1,
        stepError: '',
        validateStep1() {
            this.stepError = '';
            const container = document.getElementById('step1Container');
            if (!container) return true;
    
            const radios = container.querySelectorAll('input[type=radio]');
            const groupNames = [...new Set(Array.from(radios).map(r => r.name))];
    
            for (const name of groupNames) {
                const checked = container.querySelector(`input[name='${name}']:checked`);
                const card = container.querySelector(`input[name='${name}']`)?.closest('.topic-card');
                if (!checked) {
                    if (card) {
                        card.classList.add('border-rose-400', 'ring-2', 'ring-rose-500/20', 'bg-rose-50/30');
                        card.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                    this.stepError = 'Harap pilih skala minat (1 - 5) untuk seluruh topik pada Langkah 1 sebelum melanjutkan.';
                    return false;
                } else if (card) {
                    card.classList.remove('border-rose-400', 'ring-2', 'ring-rose-500/20', 'bg-rose-50/30');
                }
            }
            return true;
        },
        validateStep2() {
            this.stepError = '';
            const container = document.getElementById('step2Container');
            if (!container) return true;
    
            const inputs = container.querySelectorAll('input[type=number]');
            for (const inp of inputs) {
                const raw = inp.value.trim();
                const val = Number(raw);
                if (raw === '' || Number.isNaN(val) || val < 0 || val > 100) {
                    inp.classList.add('border-rose-500', 'ring-2', 'ring-rose-500/20', 'bg-rose-50/30');
                    inp.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    inp.focus();
                    this.stepError = 'Harap isi seluruh nilai mata kuliah prasyarat dengan angka valid (0 - 100) sebelum melanjutkan.';
                    return false;
                } else {
                    inp.classList.remove('border-rose-500', 'ring-2', 'ring-rose-500/20', 'bg-rose-50/30');
                }
            }
            return true;
        },
        goToStep(target) {
            if (target === this.currentFormStep) return;
    
            if (target < this.currentFormStep) {
                this.stepError = '';
                this.currentFormStep = target;
                window.scrollTo({ top: 0, behavior: 'smooth' });
                return;
            }
    
            if (target >= 2 && !this.validateStep1()) {
                this.currentFormStep = 1;
                return;
            }
    
            if (target >= 3 && !this.validateStep2()) {
                this.currentFormStep = 2;
                return;
            }
    
            this.stepError = '';
            this.currentFormStep = target;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }">

        <!-- Alert Notifikasi Success -->
        @if (session('success'))
            <div
                class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-3.5 rounded-xl text-xs font-semibold flex items-center justify-between shadow-xs">
                <div class="flex items-center space-x-2">
                    <svg width="16" height="16" style="width:16px; height:16px;"
                        class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()"
                    class="text-emerald-500 hover:text-emerald-700 font-bold cursor-pointer">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div
                class="bg-rose-50 border border-rose-200 text-rose-700 px-5 py-3.5 rounded-xl text-xs font-semibold flex items-center justify-between shadow-xs">
                <span>{{ session('error') }}</span>
                <button onclick="this.parentElement.remove()"
                    class="text-rose-500 hover:text-rose-700 font-bold cursor-pointer">&times;</button>
            </div>
        @endif

        <!-- Banner Header -->
        <div
            class="bg-[#0F172A] rounded-2xl p-6 text-white shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-base font-bold mb-1">Detail Pengajuan Topik Tugas Akhir</h3>
                <p class="text-slate-300 text-xs">Informasi topik terpilih, hasil perhitungan SPK AHP-SAW, dan status
                    plotting Dosen Pembimbing</p>
            </div>
            <span
                class="px-3 py-1 bg-slate-800 text-slate-300 rounded-xl text-xs font-semibold border border-slate-700 self-start sm:self-auto">
                Modul Pengajuan Topik
            </span>
        </div>

        @php
            $sudahDiplot = isset($ploting) && $ploting;
            $sudahAjukanJudul = isset($pengajuanJudul) && $pengajuanJudul;
            $topikTerkunci = $sudahDiplot || $sudahAjukanJudul;
            $spkTersedia = !empty($hasilSpk) && !request()->boolean('reset');
        @endphp

        {{-- KONDISI 1: CARD HASIL SETELAH MAHASISWA MEMILIH TOPIK --}}
        @if ($topikDipilih && !(($isRehitung ?? false) && !$topikTerkunci) && !session('hasil_spk'))
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-6 space-y-6">

                    <!-- Header Card Topik & Status Dinamis -->
                    <div
                        class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100">
                        <div class="flex items-center space-x-3">
                            <span class="px-3.5 py-2 bg-blue-600 text-white font-extrabold text-xs rounded-xl shadow-xs">
                                {{ $topikDipilih->kode_topik ?? 'A1' }}
                            </span>
                            <div>
                                <h4 class="text-sm font-bold text-slate-800">{{ $topikDipilih->nama_topik }}</h4>
                                <span class="text-[11px] text-slate-400">Topik Utama Pilihan Mahasiswa</span>
                            </div>
                        </div>

                        <div class="flex items-center space-x-2">
                            @if ($sudahDiplot)
                                <span
                                    class="px-3.5 py-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200/80 rounded-xl text-xs font-bold flex items-center space-x-2 uppercase">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    <span>STATUS: SUDAH DIPLOTING GUGUS TA</span>
                                </span>
                            @else
                                <span
                                    class="px-3.5 py-1.5 bg-amber-50 text-amber-700 border border-amber-200/80 rounded-xl text-xs font-bold flex items-center space-x-2 uppercase">
                                    <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                    <span>STATUS: MENUNGGU PLOTTING GUGUS TA</span>
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Detail Grid Info (3 Kolom: Waktu, Nilai V, Status Dospem) -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-slate-50 border border-slate-200/80 p-4 rounded-xl space-y-1">
                            <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider block">Waktu
                                Pengajuan:</span>
                            <p class="text-xs font-bold text-slate-700 flex items-center space-x-1.5">
                                <svg width="14" height="14" style="width:14px; height:14px;"
                                    class="text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                                <span>{{ \Carbon\Carbon::parse($topikDipilih->created_at ?? now())->translatedFormat('d F Y • H:i') }}
                                    WITA</span>
                            </p>
                        </div>

                        <div class="bg-indigo-50/60 border border-indigo-200/80 p-4 rounded-xl space-y-1">
                            <span class="text-[10px] font-semibold text-indigo-600 uppercase tracking-wider block">Nilai SPK
                                (V Score):</span>
                            <p class="text-xs font-bold text-indigo-900 flex items-center space-x-1.5">
                                <svg width="14" height="14" style="width:14px; height:14px;"
                                    class="text-indigo-600 shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                    </path>
                                </svg>
                                <span>Nilai V: {{ number_format((float) ($topikDipilih->nilai_v ?? 0), 4) }}</span>
                            </p>
                        </div>

                        <div
                            class="{{ $sudahDiplot ? 'bg-emerald-50/60 border-emerald-200/80' : 'bg-slate-50 border-slate-200/80' }} border p-4 rounded-xl space-y-1">
                            <span
                                class="text-[10px] font-semibold {{ $sudahDiplot ? 'text-emerald-700' : 'text-slate-400' }} uppercase tracking-wider block">
                                Dosen Pembimbing:
                            </span>
                            @if ($sudahDiplot)
                                <p class="text-xs font-extrabold text-slate-800 truncate"
                                    title="{{ $ploting->nama_dospem }}">
                                    {{ $ploting->nama_dospem }}
                                </p>
                                @if (!empty($ploting->nip_dospem))
                                    <span class="text-[10px] text-emerald-700 font-semibold block">NIP.
                                        {{ $ploting->nip_dospem }}</span>
                                @endif
                            @else
                                <p class="text-xs font-semibold text-slate-500 italic">Menunggu Plotting Gugus TA</p>
                            @endif
                        </div>
                    </div>

                    <!-- Batas Minimum Topik Terpilih -->
                    @if (isset($alternatif[$topikDipilih->kode_topik ?? 'A1']))
                        <div class="bg-slate-50 border border-slate-200 p-4 rounded-xl space-y-2">
                            <span class="text-xs font-bold text-slate-700 block">Batas Minimum Pengerjaan Topik Ini:</span>
                            <ul class="list-disc list-inside text-xs text-slate-600 space-y-1">
                                @foreach ($alternatif[$topikDipilih->kode_topik ?? 'A1']['batas_minimum'] as $bm)
                                    <li>{{ $bm }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Bottom Action Controls -->
                    <div
                        class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">

                        @if (!$topikTerkunci)
                            <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                                <a href="{{ route('mahasiswa.pengajuan-topik', ['rehitung' => 1]) }}"
                                    class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition flex items-center space-x-1.5">
                                    <svg width="14" height="14" style="width:14px; height:14px;"
                                        class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                        </path>
                                    </svg>
                                    <span>Ganti / Hitung Ulang Topik</span>
                                </a>

                                <form action="{{ route('mahasiswa.pengajuan-topik.batal') }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin membatalkan pengajuan topik ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-4 py-2.5 bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold rounded-xl text-xs transition flex items-center space-x-1.5 border border-rose-100 cursor-pointer">
                                        <svg width="14" height="14" style="width:14px; height:14px;"
                                            class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                            </path>
                                        </svg>
                                        <span>Batalkan Pengajuan</span>
                                    </button>
                                </form>
                            </div>
                        @else
                            <div
                                class="inline-flex items-center space-x-2 px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-[11px] font-semibold text-slate-500 w-full sm:w-auto">
                                <svg width="14" height="14" style="width:14px; height:14px;"
                                    class="text-slate-400 shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                    </path>
                                </svg>
                                <span>
                                    {{ $sudahAjukanJudul ? 'Topik terkunci (sudah dipakai pada pengajuan judul)' : 'Topik terkunci (sudah diploting oleh Gugus TA)' }}
                                </span>
                            </div>
                        @endif

                        <a href="{{ route('mahasiswa.pengajuan-judul') }}"
                            class="w-full sm:w-auto px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl text-xs transition shadow-md flex items-center justify-center space-x-2">
                            <span>{{ $sudahAjukanJudul ? 'Lihat Pengajuan Judul' : 'Lanjut ke Pengajuan Judul' }}</span>
                            <svg width="16" height="16" style="width:16px; height:16px;" class="w-4 h-4"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>
                    </div>

                </div>
            </div>
            {{-- KONDISI 2: TAMPILAN FORM KUESIONER / HASIL SPK REKOMENDASI --}}
        @else
            @if ($spkTersedia)
                @php
                    $spkResults = $hasilSpk;
                    $bobotAktif = $spkResults[0]['bobot_ahp'] ?? ['w1' => 0.3333, 'w2' => 0.3333, 'w3' => 0.3334];
                @endphp

                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-6">
                    <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                        <div>
                            <h4 class="text-sm font-bold text-slate-800">Hasil Rekomendasi Topik (SPK AHP-SAW)</h4>
                            <p class="text-xs text-slate-500 mt-0.5">Diurutkan berdasarkan skor preferensi (V) tertinggi
                                sesuai profil minat, nilai, dan anggaran Anda.</p>
                        </div>
                        <a href="{{ route('mahasiswa.pengajuan-topik', ['rehitung' => 1, 'reset' => 1]) }}"
                            class="text-xs font-bold text-slate-500 hover:text-slate-800">
                            &larr; Isi Ulang Kuesioner
                        </a>
                    </div>

                    <div class="space-y-4">
                        @foreach ($spkResults as $idx => $item)
                            <div
                                class="border {{ $idx === 0 ? 'border-blue-300 bg-blue-50/30' : 'border-slate-200 bg-slate-50/50' }} rounded-2xl p-5 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:border-blue-400 transition">
                                <div class="flex items-start space-x-3.5">
                                    <span
                                        class="px-3 py-1.5 {{ $idx === 0 ? 'bg-blue-600' : 'bg-slate-800' }} text-white font-bold text-xs rounded-xl shadow-xs">
                                        #{{ $idx + 1 }} • {{ $item['kode'] }}
                                    </span>
                                    <div class="space-y-1">
                                        <h5 class="text-sm font-bold text-slate-800">{{ $item['nama'] }}</h5>
                                        <div class="flex flex-wrap items-center gap-2 pt-0.5">
                                            <span
                                                class="inline-block px-2.5 py-0.5 text-[10px] font-bold rounded-lg border {{ $item['badgeColor'] }}">
                                                {{ $item['keterangan'] }}
                                            </span>
                                            <span class="text-xs font-semibold text-slate-600">
                                                Nilai SPK (V): <strong class="text-blue-600">{{ $item['v'] }}</strong>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <form action="{{ route('mahasiswa.kuesioner.pilih') }}" method="POST" class="shrink-0">
                                    @csrf
                                    <input type="hidden" name="kode_topik" value="{{ $item['kode'] }}">
                                    <input type="hidden" name="nama_topik" value="{{ $item['nama'] }}">
                                    <input type="hidden" name="nilai_v" value="{{ $item['v'] }}">
                                    <button type="submit"
                                        class="w-full sm:w-auto px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-xs transition cursor-pointer">
                                        Pilih Topik Ini &rarr;
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>

                    <!-- PANEL TRANSPARANSI PERHITUNGAN HYBRID AHP - SAW -->
                    <details class="mt-4 bg-slate-50/70 rounded-2xl border border-slate-200 overflow-hidden group">
                        <summary
                            class="px-5 py-3.5 bg-slate-100/80 hover:bg-slate-100 cursor-pointer flex items-center justify-between text-xs font-bold text-slate-800 select-none transition-colors">
                            <div class="flex items-center gap-2.5">
                                <span class="p-1.5 rounded-lg bg-blue-600 text-white">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                    </svg>
                                </span>
                                <span>Lihat Transparansi Perhitungan SPK (Bobot AHP &amp; Normalisasi SAW)</span>
                            </div>
                            <span class="text-[11px] font-semibold text-blue-600 group-open:hidden">Klik untuk rincian
                                &darr;</span>
                            <span class="text-[11px] font-semibold text-slate-500 hidden group-open:inline">Tutup rincian
                                &uarr;</span>
                        </summary>

                        <div class="p-5 bg-white border-t border-slate-200 space-y-5 text-xs">
                            <!-- 1. Bobot Kriteria dari Gugus TA (AHP) -->
                            <div class="bg-blue-50/70 border border-blue-200/80 rounded-xl p-4">
                                <p class="font-bold text-blue-900 mb-2.5">1. Bobot Kriteria Aktif (Ditetapkan Gugus TA via
                                    Metode AHP)</p>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <div class="bg-white p-3 rounded-lg border border-blue-100">
                                        <span class="text-[11px] text-slate-500 block">C1: Minat Mahasiswa (Benefit)</span>
                                        <span class="text-sm font-extrabold text-blue-700">
                                            {{ number_format($bobotAktif['w1'], 4) }}
                                            ({{ number_format($bobotAktif['w1'] * 100, 2) }}%)
                                        </span>
                                    </div>
                                    <div class="bg-white p-3 rounded-lg border border-blue-100">
                                        <span class="text-[11px] text-slate-500 block">C2: Rata-Rata Nilai Prasyarat
                                            (Benefit)</span>
                                        <span class="text-sm font-extrabold text-blue-700">
                                            {{ number_format($bobotAktif['w2'], 4) }}
                                            ({{ number_format($bobotAktif['w2'] * 100, 2) }}%)
                                        </span>
                                    </div>
                                    <div class="bg-white p-3 rounded-lg border border-blue-100">
                                        <span class="text-[11px] text-slate-500 block">C3: Estimasi Biaya Proyek
                                            (Cost)</span>
                                        <span class="text-sm font-extrabold text-blue-700">
                                            {{ number_format($bobotAktif['w3'], 4) }}
                                            ({{ number_format($bobotAktif['w3'] * 100, 2) }}%)
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- 2. Tabel Matriks Keputusan (X), Normalisasi (R), dan Skor Akhir (V) -->
                            <div class="overflow-x-auto">
                                <p class="font-bold text-slate-800 mb-2">
                                    2. Matriks Keputusan (X), Normalisasi SAW (R), &amp; Skor Preferensi (V = &Sigma;
                                    W<sub>j</sub> &times; R<sub>ij</sub>)
                                </p>
                                <table class="w-full text-left border border-slate-200 rounded-xl overflow-hidden">
                                    <thead class="bg-[#0F172A] text-white text-[11px] uppercase">
                                        <tr>
                                            <th class="px-3 py-2.5">Topik</th>
                                            <th class="px-3 py-2.5 text-center">C1 (Minat)</th>
                                            <th class="px-3 py-2.5 text-center">C2 (Nilai)</th>
                                            <th class="px-3 py-2.5 text-center">C3 (Biaya)</th>
                                            <th class="px-3 py-2.5 text-center bg-slate-800">R1</th>
                                            <th class="px-3 py-2.5 text-center bg-slate-800">R2</th>
                                            <th class="px-3 py-2.5 text-center bg-slate-800">R3</th>
                                            <th class="px-3 py-2.5 text-center bg-blue-700">Skor Akhir (V)</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-200 bg-white">
                                        @foreach ($spkResults as $row)
                                            <tr class="hover:bg-slate-50">
                                                <td class="px-3 py-2.5 font-semibold text-slate-800">
                                                    {{ $row['kode'] }} - {{ $row['nama'] }}
                                                </td>
                                                <td class="px-3 py-2.5 text-center">{{ $row['c1'] }}</td>
                                                <td class="px-3 py-2.5 text-center">{{ $row['c2'] }}</td>
                                                <td class="px-3 py-2.5 text-center">{{ $row['c3'] ?? '-' }}</td>
                                                <td class="px-3 py-2.5 text-center font-mono text-slate-600">
                                                    {{ $row['r1'] ?? '-' }}</td>
                                                <td class="px-3 py-2.5 text-center font-mono text-slate-600">
                                                    {{ $row['r2'] ?? '-' }}</td>
                                                <td class="px-3 py-2.5 text-center font-mono text-slate-600">
                                                    {{ $row['r3'] ?? '-' }}</td>
                                                <td class="px-3 py-2.5 text-center font-extrabold text-blue-700">
                                                    {{ $row['v'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </details>
                </div>
            @else
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-6">

                    <!-- 3 TOMBOL OVAL TAB BERSAMPINGAN (DENGAN GATE VALIDASI) -->
                    <div class="bg-slate-50 p-2 rounded-2xl border border-slate-200/80">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                            <button type="button" @click="goToStep(1)"
                                class="w-full py-3 px-4 rounded-xl font-bold text-xs flex items-center justify-center space-x-2.5 transition-all shadow-xs cursor-pointer"
                                :class="currentFormStep === 1 ?
                                    'bg-blue-600 text-white shadow-blue-500/20 ring-2 ring-blue-600/20' :
                                    'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200/60'">
                                <span
                                    class="w-6 h-6 rounded-full flex items-center justify-center text-[11px] font-extrabold shadow-xs"
                                    :class="currentFormStep === 1 ? 'bg-white text-blue-600' : 'bg-slate-200 text-slate-600'">1</span>
                                <span>Minat Topik</span>
                            </button>

                            <button type="button" @click="goToStep(2)"
                                class="w-full py-3 px-4 rounded-xl font-bold text-xs flex items-center justify-center space-x-2.5 transition-all shadow-xs cursor-pointer"
                                :class="currentFormStep === 2 ?
                                    'bg-blue-600 text-white shadow-blue-500/20 ring-2 ring-blue-600/20' :
                                    'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200/60'">
                                <span
                                    class="w-6 h-6 rounded-full flex items-center justify-center text-[11px] font-extrabold shadow-xs"
                                    :class="currentFormStep === 2 ? 'bg-white text-blue-600' : 'bg-slate-200 text-slate-600'">2</span>
                                <span>Nilai Prasyarat</span>
                            </button>

                            <button type="button" @click="goToStep(3)"
                                class="w-full py-3 px-4 rounded-xl font-bold text-xs flex items-center justify-center space-x-2.5 transition-all shadow-xs cursor-pointer"
                                :class="currentFormStep === 3 ?
                                    'bg-blue-600 text-white shadow-blue-500/20 ring-2 ring-blue-600/20' :
                                    'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200/60'">
                                <span
                                    class="w-6 h-6 rounded-full flex items-center justify-center text-[11px] font-extrabold shadow-xs"
                                    :class="currentFormStep === 3 ? 'bg-white text-blue-600' : 'bg-slate-200 text-slate-600'">3</span>
                                <span>Biaya / Budget</span>
                            </button>
                        </div>
                    </div>

                    <!-- BANNER PERINGATAN VALIDASI PER STEP -->
                    <div x-show="stepError !== ''" x-transition
                        class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-xs font-semibold flex items-center justify-between gap-2"
                        style="display: none;">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span x-text="stepError"></span>
                        </div>
                        <button type="button" @click="stepError = ''"
                            class="text-rose-500 hover:text-rose-700 font-bold cursor-pointer">&times;</button>
                    </div>

                    <!-- FORM ISIAN KUESIONER -->
                    <form id="formKuesionerSpk" action="{{ route('mahasiswa.kuesioner.hitung') }}" method="POST">
                        @csrf

                        <!-- STEP 1 -->
                        <div id="step1Container" x-show="currentFormStep === 1" class="space-y-6">
                            <div class="space-y-1">
                                <h4 class="text-sm font-bold text-slate-800">Langkah 1: Kriteria Minat Topik (C1)</h4>
                                <p class="text-xs text-slate-500">Pilih skala minat Anda dari 1 (Sangat Tidak Minat) sampai
                                    5 (Sangat Minat) untuk seluruh topik di bawah ini.</p>
                            </div>

                            <div class="space-y-4">
                                @if (isset($alternatif))
                                    @foreach ($alternatif as $kode => $alt)
                                        <div
                                            class="topic-card bg-slate-50 p-4 rounded-xl border border-slate-200/80 space-y-3 transition-all">
                                            <div class="flex items-center space-x-2">
                                                <span
                                                    class="px-2.5 py-0.5 bg-blue-600 text-white font-bold text-[10px] rounded-lg">{{ $kode }}</span>
                                                <span class="text-xs font-bold text-slate-800">{{ $alt['nama'] }}</span>
                                            </div>

                                            <div
                                                class="bg-white p-3 rounded-lg border border-slate-200/60 text-[11px] text-slate-600 space-y-1">
                                                <span class="font-bold text-slate-700 block">Batas Minimum Topik:</span>
                                                <ul class="list-disc list-inside space-y-0.5 text-slate-500">
                                                    @foreach ($alt['batas_minimum'] as $bm)
                                                        <li>{{ $bm }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>

                                            <div
                                                class="flex items-center justify-between pt-2 border-t border-slate-200/60">
                                                <span class="text-[10px] font-semibold text-slate-500">Rating Minat (1 -
                                                    5):</span>
                                                <div class="flex space-x-2">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <label class="cursor-pointer">
                                                            <input type="radio" name="minat[{{ $kode }}]"
                                                                value="{{ $i }}" class="sr-only peer"
                                                                @change="$el.closest('.topic-card')?.classList.remove('border-rose-400', 'ring-2', 'ring-rose-500/20', 'bg-rose-50/30'); stepError = ''"
                                                                required>
                                                            <span
                                                                class="w-8 h-8 flex items-center justify-center text-xs font-bold rounded-lg border border-slate-300 text-slate-600 peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-600 hover:bg-slate-100 transition">
                                                                {{ $i }}
                                                            </span>
                                                        </label>
                                                    @endfor
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>

                            <div class="pt-4 border-t border-slate-100 flex justify-end">
                                <button type="button" @click="goToStep(2)"
                                    class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-md transition flex items-center space-x-2 cursor-pointer">
                                    <span>Lanjut ke Step 2 (Nilai Prasyarat)</span>
                                    <svg width="16" height="16" style="width:16px; height:16px;" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- STEP 2 -->
                        <div id="step2Container" x-show="currentFormStep === 2" class="space-y-6"
                            style="display: none;">
                            <div class="space-y-1">
                                <h4 class="text-sm font-bold text-slate-800">Langkah 2: Nilai Mata Kuliah Prasyarat (C2)
                                </h4>
                                <p class="text-xs text-slate-500">Ketik nilai hasil studi Anda (angka 0 - 100) untuk 3 mata
                                    kuliah pendukung pada masing-masing topik.</p>
                            </div>

                            <div class="space-y-4">
                                @if (isset($alternatif))
                                    @foreach ($alternatif as $kode => $alt)
                                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-200/80 space-y-3">
                                            <div class="flex items-center space-x-2">
                                                <span
                                                    class="px-2.5 py-0.5 bg-slate-800 text-white font-bold text-[10px] rounded-lg">{{ $kode }}</span>
                                                <span class="text-xs font-bold text-slate-800">{{ $alt['nama'] }}</span>
                                            </div>

                                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                                                @foreach ($alt['matkul'] as $idx => $namaMatkul)
                                                    <div class="space-y-1">
                                                        <label
                                                            class="text-[10px] font-semibold text-slate-600 block truncate"
                                                            title="{{ $namaMatkul }}">
                                                            {{ $namaMatkul }}
                                                        </label>
                                                        <input type="number"
                                                            name="nilai_matkul[{{ $kode }}][{{ $idx }}]"
                                                            min="0" max="100" required
                                                            @input="$el.classList.remove('border-rose-500', 'ring-2', 'ring-rose-500/20', 'bg-rose-50/30'); stepError = ''"
                                                            placeholder="Nilai (0-100)"
                                                            class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-xs font-semibold text-slate-800 focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>

                            <div class="pt-4 border-t border-slate-100 flex justify-between">
                                <button type="button" @click="goToStep(1)"
                                    class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition cursor-pointer">
                                    &larr; Kembali ke Step 1
                                </button>
                                <button type="button" @click="goToStep(3)"
                                    class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-md transition flex items-center space-x-2 cursor-pointer">
                                    <span>Lanjut ke Step 3 (Estimasi Biaya)</span>
                                    <svg width="16" height="16" style="width:16px; height:16px;" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- STEP 3 -->
                        <div id="step3Container" x-show="currentFormStep === 3" class="space-y-6"
                            style="display: none;">
                            <div class="space-y-1">
                                <h4 class="text-sm font-bold text-slate-800">Langkah 3: Estimasi Kemampuan Biaya (C3)</h4>
                                <p class="text-xs text-slate-500">Pilih jangkauan biaya pengerjaan Tugas Akhir yang sanggup
                                    Anda alokasikan.</p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <label class="cursor-pointer">
                                    <input type="radio" name="anggaran" value="1" class="sr-only peer"
                                        @change="stepError = ''" required>
                                    <div
                                        class="p-4 bg-slate-50 border border-slate-200 rounded-xl peer-checked:border-blue-600 peer-checked:bg-blue-50/50 transition h-full">
                                        <p class="text-xs font-bold text-slate-800">Sangat Hemat (&lt; Rp 500.000)</p>
                                        <p class="text-[10px] text-slate-500 mt-1">Cocok untuk topik Software, Web, Data
                                            Mining / SPK.</p>
                                    </div>
                                </label>

                                <label class="cursor-pointer">
                                    <input type="radio" name="anggaran" value="2" class="sr-only peer"
                                        @change="stepError = ''" required>
                                    <div
                                        class="p-4 bg-slate-50 border border-slate-200 rounded-xl peer-checked:border-blue-600 peer-checked:bg-blue-50/50 transition h-full">
                                        <p class="text-xs font-bold text-slate-800">Sedang (Rp 500.000 - Rp 1.500.000)</p>
                                        <p class="text-[10px] text-slate-500 mt-1">Cocok untuk Game Dev (Asset) & Sensor
                                            Standar.</p>
                                    </div>
                                </label>

                                <label class="cursor-pointer">
                                    <input type="radio" name="anggaran" value="3" class="sr-only peer"
                                        @change="stepError = ''" required>
                                    <div
                                        class="p-4 bg-slate-50 border border-slate-200 rounded-xl peer-checked:border-blue-600 peer-checked:bg-blue-50/50 transition h-full">
                                        <p class="text-xs font-bold text-slate-800">Tinggi (&gt; Rp 1.500.000)</p>
                                        <p class="text-[10px] text-slate-500 mt-1">Cocok untuk IoT Kompleks & Headset
                                            VR/AR.</p>
                                    </div>
                                </label>
                            </div>

                            <div class="pt-4 border-t border-slate-100 flex justify-between">
                                <button type="button" @click="goToStep(2)"
                                    class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition cursor-pointer">
                                    &larr; Kembali ke Step 2
                                </button>
                                <button type="submit" id="btnHitungSpk"
                                    class="px-7 py-3 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-md transition flex items-center space-x-2 cursor-pointer">
                                    <span>Hitung Rekomendasi SPK</span>
                                    <svg width="16" height="16" style="width:16px; height:16px;" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                    </form>
                </div>

                <script>
                    document.getElementById('btnHitungSpk')?.addEventListener('click', function(e) {
                        const anggaranChecked = document.querySelector('#step3Container input[name="anggaran"]:checked');
                        if (!anggaranChecked) {
                            e.preventDefault();
                            alert('Harap pilih salah satu opsi Estimasi Kemampuan Biaya pada Langkah 3 terlebih dahulu.');
                        }
                    });
                </script>
            @endif
        @endif

    </div>
@endsection
