@extends('layout.koorprodi')

@section('title', 'Koor Prodi (Supervisor Eksekutif) - SIPETA')

@section('content')
    @php
        $namaKoor = Auth::user()->nama ?? (Auth::user()->name ?? 'Koordinator Prodi');
    @endphp

    <div class="space-y-7">

        <!-- 1. HERO WELCOME BANNER -->
        <div
            class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#0b132b] via-[#1e3a8a] to-[#2563eb] p-8 text-white shadow-lg shadow-blue-950/15 flex items-center justify-between gap-6">
            <div class="pointer-events-none absolute -top-24 -right-24 h-72 w-72 rounded-full bg-white/10 blur-2xl"></div>
            <div class="pointer-events-none absolute -bottom-24 left-1/3 h-64 w-64 rounded-full bg-blue-400/15 blur-2xl">
            </div>

            <div class="relative z-10 max-w-2xl">
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 border border-white/20 text-[11px] font-semibold tracking-wide text-blue-100 mb-3 backdrop-blur-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Supervisor Eksekutif Program Studi</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                    Selamat Datang, {{ $namaKoor }}!
                </h1>
                <p class="text-sm text-blue-100/90 mt-2 leading-relaxed">
                    Evaluasi makro tren topik penelitian, pemerataan distribusi beban dosen pembimbing,
                    serta pemantauan progres Tugas Akhir D3 Teknologi Informasi.
                </p>
            </div>

            <div
                class="relative z-10 hidden md:flex items-center justify-center w-20 h-20 rounded-2xl bg-white/10 border border-white/20 backdrop-blur-md shadow-inner shrink-0">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" stroke-width="1.75"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
            </div>
        </div>

        <!-- 2. 4 CARD STATISTIK EKSEKUTIF -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Total Mahasiswa TA -->
            <div
                class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-500">Total Mahasiswa TA</p>
                        <p class="text-3xl font-extrabold text-slate-900 mt-3 tracking-tight">
                            {{ $totalMahasiswa ?? 0 }}
                        </p>
                    </div>
                    <div
                        class="w-11 h-11 rounded-xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                    <span class="text-slate-400">Sudah terploting</span>
                    <span class="font-bold text-blue-600">{{ $totalTerploting ?? 0 }} mhs</span>
                </div>
            </div>

            <!-- Total Dosen Pembimbing -->
            <div
                class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-500">Total Dosen Pembimbing</p>
                        <p class="text-3xl font-extrabold text-slate-900 mt-3 tracking-tight">
                            {{ $totalDosen ?? 0 }}
                        </p>
                    </div>
                    <div
                        class="w-11 h-11 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                    <span class="text-slate-400">Status keaktifan</span>
                    <span class="font-semibold text-indigo-600">Dosen Aktif Prodi</span>
                </div>
            </div>

            <!-- Rata-rata Beban Bimbingan -->
            <div
                class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-500">Rata-rata Beban</p>
                        <p class="text-3xl font-extrabold text-slate-900 mt-3 tracking-tight">
                            {{ $avgBeban ?? 0 }}
                            <span class="text-xs font-semibold text-slate-400">mhs/dosen</span>
                        </p>
                    </div>
                    <div
                        class="w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                    <span class="text-slate-400">Indikator rasio</span>
                    <span class="font-semibold text-emerald-600">Beban Terdistribusi</span>
                </div>
            </div>

            <!-- Topik Paling Diminati -->
            <div
                class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-slate-500">Topik Terpopuler</p>
                        <p class="text-lg font-extrabold text-slate-900 mt-3.5 truncate" title="{{ $topikTerbanyak }}">
                            {{ $topikTerbanyak ?? 'Belum Ada Data' }}
                        </p>
                    </div>
                    <div
                        class="w-11 h-11 rounded-xl bg-amber-50 border border-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                    <span class="text-slate-400">Konsentrasi riset</span>
                    <span class="font-semibold text-amber-600">Dominan Prodi</span>
                </div>
            </div>
        </div>

        <!-- 3. SECTION VISUALISASI CHART -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Chart Donut Tren Topik -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h4 class="text-base font-bold text-slate-900">Tren Topik Tugas Akhir</h4>
                        <p class="text-xs text-slate-500 mt-0.5">Sebaran bidang minat berdasarkan pengajuan &amp; arsip.</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-600 text-[11px] font-semibold">
                        Distribusi Bidang
                    </span>
                </div>
                <div class="w-full h-64 flex items-center justify-center relative">
                    @if (array_sum($chartTopikData ?? []) > 0)
                        <canvas id="topicChart"></canvas>
                    @else
                        <div class="text-center space-y-1.5">
                            <p class="text-xs font-bold text-slate-600">Belum ada data statistik topik</p>
                            <p class="text-[11px] text-slate-400">Grafik akan muncul otomatis setelah mahasiswa memilih
                                topik.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Chart Bar Horizontal Pemerataan Beban -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h4 class="text-base font-bold text-slate-900">Pemerataan Beban Bimbingan</h4>
                        <p class="text-xs text-slate-500 mt-0.5">Jumlah mahasiswa aktif per dosen pembimbing.</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-[11px] font-semibold">
                        Distribusi Aktif
                    </span>
                </div>
                <div class="w-full h-64">
                    <canvas id="loadChart"></canvas>
                </div>
            </div>
        </div>

        <!-- 4. TABEL STATUS DISTRIBUSI BEBAN DOSEN -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h4 class="text-base font-bold text-slate-900">Status Distribusi Beban Dosen Pembimbing</h4>
                    <p class="text-xs text-slate-500 mt-0.5">Monitoring real-time pemerataan mahasiswa bimbingan tiap
                        dosen.</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold">
                    {{ count($dosenList ?? []) }} Dosen Terdaftar
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr
                            class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 px-6 w-12">No</th>
                            <th class="py-3.5 px-6">Dosen Pembimbing</th>
                            <th class="py-3.5 px-6">Peran &amp; Hak Akses</th>
                            <th class="py-3.5 px-6">Proporsi Beban</th>
                            <th class="py-3.5 px-6 text-center">Total Bimbingan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($dosenList ?? [] as $index => $dosen)
                            @php
                                $namaDsn = $dosen->nama ?? ($dosen->name ?? 'Dosen');
                                $nipDsn = $dosen->nip ?? ($dosen->nidn ?? ($dosen->nim_nip ?? 'NIDN belum diatur'));
                                $inisial = strtoupper(substr($namaDsn, 0, 2));
                                $peranDosen = $dosen->peran_label ?? 'Dosen Pembimbing';
                                $isDualRole = str_contains($peranDosen, '&');
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-4 px-6 text-xs font-semibold text-slate-400">{{ $index + 1 }}</td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-8 h-8 rounded-lg bg-indigo-50 border border-indigo-100 text-indigo-700 flex items-center justify-center text-xs font-bold shrink-0">
                                            {{ $inisial }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-800 text-xs">{{ $namaDsn }}</div>
                                            <div class="text-[11px] font-mono text-slate-400">{{ $nipDsn }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-medium border {{ $isDualRole ? 'bg-blue-50/70 text-blue-700 border-blue-200' : 'bg-slate-100 text-slate-600 border-slate-200/80' }}">
                                        @if ($isDualRole)
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                                        @endif
                                        {{ $peranDosen }}
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="w-40">
                                        <div class="flex items-center justify-between text-[11px] mb-1">
                                            <span class="font-semibold text-slate-700">{{ $dosen->persen_proporsi ?? 0 }}%
                                                dari total</span>
                                        </div>
                                        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                            <div class="h-full rounded-full bg-blue-600"
                                                style="width: {{ $dosen->persen_bar ?? 0 }}%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <span
                                        class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-blue-700 text-xs font-bold">
                                        {{ $dosen->total_bimbingan ?? 0 }} Mhs
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-10 text-xs text-slate-400">
                                    Belum ada data dosen pembimbing terdaftar di sistem.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection

@section('script')
    <script>
        // 1. Chart Donut Tren Topik
        const topicCanvas = document.getElementById('topicChart');
        if (topicCanvas) {
            new Chart(topicCanvas.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: @json($chartTopikLabels),
                    datasets: [{
                        data: @json($chartTopikData),
                        backgroundColor: ['#2563eb', '#0ea5e9', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899'],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 10,
                                padding: 14,
                                font: {
                                    size: 11
                                }
                            }
                        }
                    },
                    cutout: '65%'
                }
            });
        }

        // 2. Chart Bar Horizontal Beban Bimbingan
        const loadCanvas = document.getElementById('loadChart');
        if (loadCanvas) {
            new Chart(loadCanvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: @json($chartDosenLabels),
                    datasets: [{
                        label: 'Mahasiswa Bimbingan',
                        data: @json($chartDosenData),
                        backgroundColor: '#2563eb',
                        hoverBackgroundColor: '#1d4ed8',
                        borderRadius: 6,
                        barThickness: 18
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            min: 0,
                            grid: {
                                color: '#f1f5f9'
                            },
                            ticks: {
                                stepSize: 1,
                                precision: 0,
                                font: {
                                    size: 11
                                }
                            }
                        },
                        y: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    size: 11
                                }
                            }
                        }
                    }
                }
            });
        }
    </script>
@endsection
