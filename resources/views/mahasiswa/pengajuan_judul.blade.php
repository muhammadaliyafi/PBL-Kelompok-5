@extends('layouts.app')

@section('title', 'Pengajuan Judul Tugas Akhir')

@section('content')
    @php
        $kodeTopik = $topikDipilih->kode_topik ?? 'A1';
        $namaTopik = $topikDipilih->nama_topik ?? 'Sistem Informasi Terintegrasi (Sensor API)';
        $namaDospem = $ploting->nama_dospem ?? 'Belum Ditentukan';
        $nipDospem = $ploting->nip_dospem ?? '-';

        // Sinkronisasi Status Validasi (Dospem & Gugus TA)
        $statusRaw = $pengajuanJudul->status ?? 'Menunggu Dospem';
        $status = strtolower($statusRaw);

        $isApprovedGugus = in_array($status, ['disetujui', 'disetujui gugus ta', 'acc final', 'disahkan']);
        $isRejectedGugus = in_array($status, ['ditolak gugus ta', 'ditolak']);
        $isWaitingGugus = in_array($status, ['disetujui dospem', 'menunggu verifikasi gugus ta']);

        $isApprovedDospem = $isApprovedGugus || $isRejectedGugus || $isWaitingGugus || str_contains($status, 'acc');
        $isRevisionDospem = str_contains($status, 'revisi');
        $isRejectedDospem = str_contains($status, 'tolak dospem');

        // Kunci edit jika sudah disahkan final oleh Gugus TA
        $judulTerkunci = $isApprovedGugus;

        // Tag existing saat mode edit
        $existingTags = [];
        if (!empty($pengajuanJudul->integrasi_sistem)) {
            $existingTags = array_values(
                array_filter(array_map('trim', explode(',', $pengajuanJudul->integrasi_sistem))),
            );
        }

        // Database rekomendasi kebutuhan fungsional / teknologi / API sesuai topik
        $rekomendasiByTopik = [
            'A1' => [
                'Laravel 13',
                'Midtrans Payment Gateway',
                'Duitku Payment Gateway',
                'Fonnte WhatsApp Gateway',
                'Telegram Bot API',
                'RajaOngkir API',
                'Google Maps / Geolocation API',
                'SMTP Email Notification',
                'RESTful API Integration',
                'Multi-Role Authentication (3+ Role)',
                'Export Laporan PDF & Excel',
                'QR Code / Barcode Generator',
            ],
            'A2' => [
                'ESP32 / Arduino Microcontroller',
                'MQTT Broker Protocol',
                'Sensor DHT22 / Suhu & Kelembaban',
                'Sensor Ultrasonik / Jarak',
                'Sensor pH / Turbidity Air',
                'Relay Aktuator Otomatis',
                'Real-time Web Dashboard',
                'Telegram / WA Alert Notification',
                'REST API Data Logging',
                'Grafik Monitoring Real-time',
            ],
            'A3' => [
                'Unity Engine (C#)',
                'Godot Engine',
                'MySQL / SQLite Player Database',
                'Sistem Save & Load Progress',
                'Leaderboard & Sistem Skor',
                'Finite State Machine (AI Musuh)',
                'Inventory & Quest System',
                'Audio & Sound Effects (SFX)',
                '3+ Level / Stage Bertahap',
                'WebGL / Android Build',
            ],
            'A4' => [
                'Unity 3D + Vuforia SDK',
                'ARCore / ARKit',
                'WebXR / Three.js',
                'Blender 3D Custom Assets',
                'Marker-Based Tracking',
                'Markerless Plane Detection',
                '3D Object Interaction & Animasi',
                'Audio Narasi & Info Panel',
                'Optimasi 30+ FPS Mobile/VR',
            ],
            'A5' => [
                'Metode AHP (Analytical Hierarchy Process)',
                'Metode SAW (Simple Additive Weighting)',
                'Metode TOPSIS',
                'Algoritma Naive Bayes',
                'Algoritma Random Forest / Decision Tree',
                'Algoritma K-Means Clustering',
                'Dataset Riil 100-500+ Record',
                'Visualisasi Grafik & Chart.js',
                'Uji Akurasi / Confusion Matrix',
                'Export Hasil Perankingan PDF/Excel',
            ],
        ];

        // Database placeholder dinamis sesuai topik (A1 - A5)
        $placeholderByTopik = [
            'A1' => [
                'judul' =>
                    'Contoh: Sistem Informasi Manajemen Penyewaan Alat Outdoor Berbasis Web dengan Integrasi Payment Gateway dan Notifikasi WhatsApp...',
                'kasus' => 'Contoh: Penyewaan, Inventaris Stok, dan Transaksi Pembayaran pada Pelaihari Outdoor',
                'deskripsi' =>
                    'Contoh: Jelaskan kendala pencatatan transaksi manual di mitra, kebutuhan integrasi API pihak ketiga (pembayaran/notifikasi/ongkir), serta alur solusi sistem informasi yang dibangun...',
            ],
            'A2' => [
                'judul' =>
                    'Contoh: Sistem Monitoring Kualitas Air dan Otomatisasi Pakan Kolam Ikan Berbasis Internet of Things (IoT) Menggunakan ESP32...',
                'kasus' =>
                    'Contoh: Pemantauan Suhu, pH Air, dan Kontrol Aktuator Otomatis pada Budidaya Ikan Air Tawar',
                'deskripsi' =>
                    'Contoh: Jelaskan permasalahan pemantauan kondisi fisik di lapangan secara manual, jenis sensor & aktuator mikrokontroler yang digunakan, serta mekanisme dashboard real-time...',
            ],
            'A3' => [
                'judul' =>
                    'Contoh: Rancang Bangun Game Edukasi Sejarah Budaya Kalimantan Selatan Berbasis 2D Action RPG dengan Integrasi Database Skor...',
                'genre' => 'Contoh: 2D Action RPG / Edukasi / Puzzle Adventure',
                'tools' => 'Contoh: Unity Engine (C#), Aseprite, SQLite / MySQL',
                'deskripsi' =>
                    'Contoh: Jelaskan konsep gameplay utama, mekanik AI/level bertahap, serta bagaimana penyimpanan progres pemain atau leaderboard terintegrasi ke dalam database...',
            ],
            'A4' => [
                'judul' =>
                    'Contoh: Aplikasi Pengenalan Anatomi Tubuh Manusia dan Simulasi Praktikum Laboratorium Berbasis Augmented Reality (AR)...',
                'kasus' =>
                    'Contoh: Visualisasi Objek 3D Interaktif dan Simulasi Alat Praktikum untuk Media Pembelajaran',
                'deskripsi' =>
                    'Contoh: Jelaskan keterbatasan media pembelajaran konvensional/2D di objek studi, metode tracking (Marker-Based / Markerless), serta interaksi objek 3D yang ditawarkan...',
            ],
            'A5' => [
                'judul' =>
                    'Contoh: Sistem Pendukung Keputusan Penentuan Penerima Bantuan Sosial Menggunakan Metode Hybrid AHP dan TOPSIS...',
                'kasus' =>
                    'Contoh: Seleksi Penerima Bantuan / Klasifikasi Data Pelanggan Berdasarkan Dataset Riil 300+ Record',
                'deskripsi' =>
                    'Contoh: Jelaskan permasalahan subjektivitas pengambilan keputusan atau pola data pada mitra, sumber & jumlah dataset yang diolah, serta metode SPK/Data Mining yang diterapkan...',
            ],
        ];

        $listRekomendasi = $rekomendasiByTopik[$kodeTopik] ?? $rekomendasiByTopik['A1'];
        $placeholderAktif = $placeholderByTopik[$kodeTopik] ?? $placeholderByTopik['A1'];
    @endphp

    <div class="max-w-6xl mx-auto space-y-6">

        <!-- Banner Header -->
        <div
            class="bg-[#0F172A] rounded-2xl p-6 text-white shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-base font-bold mb-1">Pengajuan Judul Tugas Akhir</h3>
                <p class="text-slate-300 text-xs">Rumuskan judul penelitian, spesifikasi teknologi, dan studi kasus
                    berdasarkan topik SPK serta Dosen Pembimbing yang telah ditetapkan</p>
            </div>
            <span
                class="px-3 py-1 bg-slate-800 text-slate-300 rounded-xl text-xs font-semibold border border-slate-700 self-start sm:self-auto shrink-0">
                Modul Pengajuan Judul
            </span>
        </div>

        <!-- FLASH MESSAGES -->
        @if (session('success'))
            <div
                class="flex items-center gap-3 p-4 bg-emerald-50/90 border border-emerald-200 text-emerald-800 rounded-2xl text-xs font-semibold shadow-2xs">
                <div class="w-7 h-7 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div
                class="flex items-center gap-3 p-4 bg-rose-50/90 border border-rose-200 text-rose-800 rounded-2xl text-xs font-semibold shadow-2xs">
                <div class="w-7 h-7 rounded-xl bg-rose-500 text-white flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </div>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($pengajuanJudul && (!($isEdit ?? false) || $judulTerkunci))
            <!-- ================================================================= -->
            <!-- MODE RINGKASAN (SUDAH MENGAJUKAN) - DINAMIS SESUAI STATUS          -->
            <!-- ================================================================= -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- KARTU UTAMA JUDUL (8 COL) -->
                <div class="lg:col-span-8 bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">

                    <!-- Top Bar Status & Tombol Aksi -->
                    <div
                        class="px-6 md:px-8 py-5 bg-slate-50/80 border-b border-slate-200/70 flex flex-wrap items-center justify-between gap-3">
                        @if ($isApprovedGugus)
                            <div class="inline-flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                <span class="text-[11px] font-extrabold text-emerald-700 uppercase tracking-wider">
                                    Judul Disahkan Final Gugus TA
                                </span>
                            </div>
                        @elseif ($isRejectedGugus || $isRejectedDospem)
                            <div class="inline-flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                <span class="text-[11px] font-extrabold text-rose-700 uppercase tracking-wider">
                                    Judul Ditolak • Perlu Pengajuan Ulang
                                </span>
                            </div>
                        @elseif ($isRevisionDospem)
                            <div class="inline-flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                <span class="text-[11px] font-extrabold text-amber-700 uppercase tracking-wider">
                                    Perlu Revisi Dosen Pembimbing
                                </span>
                            </div>
                        @elseif ($isWaitingGugus)
                            <div class="inline-flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-indigo-600 animate-pulse"></span>
                                <span class="text-[11px] font-extrabold text-indigo-700 uppercase tracking-wider">
                                    ACC Dospem • Menunggu Pengesahan Gugus TA
                                </span>
                            </div>
                        @else
                            <div class="inline-flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                                <span class="text-[11px] font-extrabold text-blue-700 uppercase tracking-wider">
                                    Dokumen Judul Terdaftar
                                </span>
                            </div>
                        @endif

                        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                            @if (!$judulTerkunci)
                                <a href="{{ route('mahasiswa.pengajuan-judul', ['edit' => 1]) }}"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-white hover:bg-amber-50 text-amber-700 border border-amber-300 text-xs font-bold rounded-xl transition whitespace-nowrap shadow-2xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Edit / Revisi
                                </a>
                            @else
                                <span
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold rounded-xl whitespace-nowrap">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                    Judul Terkunci
                                </span>
                            @endif

                            <a href="{{ route('mahasiswa.status-validasi') }}"
                                class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition whitespace-nowrap shadow-sm shadow-blue-600/20">
                                <span>Status Validasi</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Isi Ringkasan -->
                    <div class="p-6 md:p-8 space-y-6">

                        <!-- Judul Highlight -->
                        <div
                            class="p-5 rounded-2xl bg-gradient-to-br from-slate-50 to-blue-50/40 border border-slate-200/80">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                                    Judul Tugas Akhir Diajukan
                                </span>
                                @if (!empty($pengajuanJudul->created_at))
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-500">
                                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        Diajukan:
                                        {{ \Carbon\Carbon::parse($pengajuanJudul->created_at)->timezone('Asia/Makassar')->locale('id')->translatedFormat('d M Y') }}
                                    </span>
                                @endif
                            </div>
                            <h2 class="text-base md:text-lg font-extrabold text-slate-900 leading-snug">
                                "{{ $pengajuanJudul->judul_ta }}"
                            </h2>
                        </div>

                        <!-- Grid Metadata -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div
                                class="p-4 rounded-2xl bg-white border border-slate-200/80 flex items-start gap-3.5 shadow-2xs">
                                <div
                                    class="w-10 h-10 rounded-xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">
                                        Topik Terpilih
                                    </span>
                                    <span class="text-xs font-extrabold text-slate-800 mt-1 block leading-snug">
                                        {{ $pengajuanJudul->nama_topik }}
                                    </span>
                                </div>
                            </div>

                            <div
                                class="p-4 rounded-2xl bg-white border border-slate-200/80 flex items-start gap-3.5 shadow-2xs">
                                <div
                                    class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">
                                        Dosen Pembimbing
                                    </span>
                                    <span class="text-xs font-extrabold text-slate-800 mt-1 block leading-snug">
                                        {{ $namaDospem }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Teknologi / API -->
                        <div class="space-y-2.5">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">
                                Spesifikasi Fungsional / Teknologi / API
                            </span>
                            <div class="flex flex-wrap gap-2">
                                @forelse ($existingTags as $tag)
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-indigo-50/80 text-indigo-700 border border-indigo-200/80">
                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                        {{ $tag }}
                                    </span>
                                @empty
                                    <span class="text-xs text-slate-400 italic">Tidak ada tag khusus yang
                                        ditambahkan.</span>
                                @endforelse
                            </div>
                        </div>

                        <!-- Deskripsi -->
                        <div class="space-y-2">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">
                                Deskripsi Singkat & Latar Belakang Masalah
                            </span>
                            <div
                                class="p-4 bg-slate-50/90 rounded-2xl border border-slate-200/70 text-xs text-slate-700 leading-relaxed">
                                {{ $pengajuanJudul->deskripsi_judul }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SIDEBAR ALUR VALIDASI DINAMIS (4 COL) -->
                <div class="lg:col-span-4 space-y-4">
                    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-5">
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">Alur Persetujuan Judul</h3>
                            <p class="text-[11px] text-slate-400 mt-0.5">Tahapan verifikasi sebelum masuk arsip prodi.</p>
                        </div>

                        <div
                            class="space-y-4 relative before:absolute before:left-3.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-100">
                            <!-- STEP 1: PENGAJUAN TERKIRIM -->
                            <!-- STEP 1: PENGAJUAN TERKIRIM -->
                            <div class="relative flex items-start gap-3.5">
                                <div
                                    class="w-7 h-7 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs font-bold shrink-0 z-10 shadow-xs">
                                    ✓
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-slate-800">1. Pengajuan Judul Terkirim</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">
                                        @if (!empty($pengajuanJudul->created_at))
                                            Terkirim pada
                                            <span class="font-semibold text-slate-600">
                                                {{ \Carbon\Carbon::parse($pengajuanJudul->created_at)->timezone('Asia/Makassar')->locale('id')->translatedFormat('d M Y') }}
                                            </span>.
                                        @else
                                            Draft judul &amp; spesifikasi tersimpan di sistem.
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <!-- STEP 2: VALIDASI DOSEN PEMBIMBING -->
                            <div class="relative flex items-start gap-3.5">
                                @if ($isApprovedDospem)
                                    <div
                                        class="w-7 h-7 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs font-bold shrink-0 z-10 shadow-xs">
                                        ✓
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-slate-800">2. Validasi Dosen Pembimbing</p>
                                        <p class="text-[11px] text-emerald-600 font-semibold mt-0.5">Disetujui oleh Dosen
                                            Pembimbing.</p>
                                    </div>
                                @elseif ($isRevisionDospem)
                                    <div
                                        class="w-7 h-7 rounded-full bg-amber-500 text-white flex items-center justify-center text-xs font-bold shrink-0 z-10 ring-4 ring-amber-50">
                                        !
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-amber-800">2. Validasi Dosen Pembimbing</p>
                                        <p class="text-[11px] text-amber-600 font-semibold mt-0.5">Perlu revisi sesuai
                                            catatan Dospem.</p>
                                    </div>
                                @elseif ($isRejectedDospem)
                                    <div
                                        class="w-7 h-7 rounded-full bg-rose-500 text-white flex items-center justify-center text-xs font-bold shrink-0 z-10 ring-4 ring-rose-50">
                                        ✕
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-rose-800">2. Validasi Dosen Pembimbing</p>
                                        <p class="text-[11px] text-rose-600 font-semibold mt-0.5">Ditolak oleh Dosen
                                            Pembimbing.</p>
                                    </div>
                                @else
                                    <div
                                        class="w-7 h-7 rounded-full bg-blue-600 text-white flex items-center justify-center text-xs font-bold shrink-0 z-10 ring-4 ring-blue-50">
                                        2
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-slate-800">2. Validasi Dosen Pembimbing</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">Pemeriksaan kelayakan studi kasus &
                                            metode.</p>
                                    </div>
                                @endif
                            </div>

                            <!-- STEP 3: PENGESAHAN GUGUS TA -->
                            <div class="relative flex items-start gap-3.5">
                                @if ($isApprovedGugus)
                                    <div
                                        class="w-7 h-7 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs font-bold shrink-0 z-10 shadow-xs">
                                        ✓
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-slate-800">3. Pengesahan Gugus TA</p>
                                        <p class="text-[11px] text-emerald-600 font-semibold mt-0.5">Judul lolos cek arsip
                                            & resmi disahkan.</p>
                                    </div>
                                @elseif ($isRejectedGugus)
                                    <div
                                        class="w-7 h-7 rounded-full bg-rose-500 text-white flex items-center justify-center text-xs font-bold shrink-0 z-10 ring-4 ring-rose-50">
                                        ✕
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-rose-800">3. Pengesahan Gugus TA</p>
                                        <p class="text-[11px] text-rose-600 font-semibold mt-0.5">Ditolak Gugus TA. Cek
                                            catatan revisi.</p>
                                    </div>
                                @elseif ($isWaitingGugus)
                                    <div
                                        class="w-7 h-7 rounded-full bg-blue-600 text-white flex items-center justify-center text-xs font-bold shrink-0 z-10 ring-4 ring-blue-50">
                                        3
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-slate-800">3. Pengesahan Gugus TA</p>
                                        <p class="text-[11px] text-blue-600 font-semibold mt-0.5">Sedang diverifikasi
                                            kemiripan arsip.</p>
                                    </div>
                                @else
                                    <div
                                        class="w-7 h-7 rounded-full bg-slate-100 text-slate-400 border border-slate-200 flex items-center justify-center text-xs font-bold shrink-0 z-10">
                                        3
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-slate-500">3. Pengesahan Gugus TA</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">Cek kemiripan arsip & pencatatan judul
                                            final.</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-100">
                            <a href="{{ route('mahasiswa.status-validasi') }}"
                                class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                                <span>Pantau Progress Validasi</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        @else
            <!-- ================================================================= -->
            <!-- MODE FORM INPUT / EDIT JUDUL - MODERN LAYOUT                      -->
            <!-- ================================================================= -->
            <form action="{{ route('mahasiswa.pengajuan-judul.simpan') }}" method="POST" id="formPengajuanJudul">
                @csrf
                <input type="hidden" name="kode_topik" value="{{ $kodeTopik }}">
                <input type="hidden" name="nama_topik" value="{{ $namaTopik }}">
                <input type="hidden" name="dynamic_tags" id="dynamicTagsHidden"
                    value="{{ implode(', ', $existingTags) }}">

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                    <!-- KOLOM KIRI: FORM UTAMA (8 COL) -->
                    <div
                        class="lg:col-span-8 bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 md:p-8 space-y-6">

                        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                            <div>
                                <h2 class="text-base font-extrabold text-slate-900">
                                    {{ $pengajuanJudul ? 'Revisi Pengajuan Judul TA' : 'Formulir Pengajuan Judul TA' }}
                                </h2>
                                <p class="text-xs text-slate-400 mt-0.5">
                                    Lengkapi seluruh kolom bertanda (<span class="text-rose-500 font-bold">*</span>)
                                    sebelum mengirim ke Dosen Pembimbing.
                                </p>
                            </div>
                            @if ($pengajuanJudul)
                                <a href="{{ route('mahasiswa.pengajuan-judul') }}"
                                    class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition">
                                    Batal Edit
                                </a>
                            @endif
                        </div>

                        <!-- 1. Judul TA -->
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-2">
                                Judul Tugas Akhir <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="judul_ta" required
                                value="{{ old('judul_ta', $pengajuanJudul->judul_ta ?? '') }}"
                                placeholder="{{ $placeholderAktif['judul'] }}"
                                class="w-full px-4 py-3.5 text-xs font-medium text-slate-800 bg-slate-50/80 border border-slate-200 rounded-2xl focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition">
                        </div>

                        <!-- 2. Conditional Field: Game (A3) vs Non-Game -->
                        @if ($kodeTopik === 'A3')
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-800 mb-2">Genre Game</label>
                                    <input type="text" name="genre_game"
                                        value="{{ old('genre_game', $pengajuanJudul->genre_game ?? '') }}"
                                        placeholder="Contoh: 2D Action-Adventure Souls-like / Edukasi"
                                        class="w-full px-4 py-3 text-xs font-medium text-slate-800 bg-slate-50/80 border border-slate-200 rounded-2xl focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-800 mb-2">Target Platform</label>
                                    <input type="text" name="tools_game"
                                        value="{{ old('tools_game', $pengajuanJudul->tools_game ?? '') }}"
                                        placeholder="Contoh: PC (Windows) / Android / WebGL"
                                        class="w-full px-4 py-3 text-xs font-medium text-slate-800 bg-slate-50/80 border border-slate-200 rounded-2xl focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition">
                                </div>
                            </div>
                        @else
                            <div>
                                <label class="block text-xs font-bold text-slate-800 mb-2">Jenis Studi Kasus /
                                    Mitra</label>
                                <input type="text" name="jenis_kasus"
                                    value="{{ old('jenis_kasus', $pengajuanJudul->jenis_kasus ?? '') }}"
                                    placeholder="{{ $placeholderAktif['kasus'] ?? '' }}"
                                    class="w-full px-4 py-3 text-xs font-medium text-slate-800 bg-slate-50/80 border border-slate-200 rounded-2xl focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition">
                            </div>
                        @endif

                        <!-- 3. KEBUTUHAN FUNGSIONAL / TEKNOLOGI / API -->
                        <div class="space-y-3 p-5 rounded-2xl bg-slate-50/70 border border-slate-200/80">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <label class="block text-xs font-bold text-slate-800">
                                    Kebutuhan Fungsional / Teknologi / API
                                </label>
                                <span id="tagCounterBadge"
                                    class="text-[11px] font-bold px-3 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                                    0 dipilih (Disarankan min. 3)
                                </span>
                            </div>

                            <!-- Input + Dropdown Rekomendasi Dinamis -->
                            <div class="relative" id="tagAutocompleteWrapper">
                                <div class="flex items-center gap-2">
                                    <div class="relative flex-1">
                                        <input type="text" id="tagSearchInput" autocomplete="off"
                                            placeholder="Klik untuk melihat rekomendasi atau ketik teknologi..."
                                            class="w-full px-4 py-3 pr-9 text-xs font-medium text-slate-800 bg-white border border-slate-300 rounded-2xl focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition">
                                        <button type="button" id="toggleDropdownBtn"
                                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-blue-600 cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 9l-7 7-7-7"></path>
                                            </svg>
                                        </button>
                                    </div>
                                    <button type="button" id="addCustomTagBtn"
                                        class="px-5 py-3 bg-[#0f172a] hover:bg-slate-800 text-white text-xs font-bold rounded-2xl transition shrink-0 cursor-pointer shadow-xs">
                                        + Tambah
                                    </button>
                                </div>

                                <!-- DROPDOWN MENU REKOMENDASI -->
                                <div id="tagDropdownList"
                                    class="hidden absolute left-0 right-24 mt-1.5 bg-white border border-slate-200 rounded-2xl shadow-xl z-30 max-h-56 overflow-y-auto divide-y divide-slate-100">
                                </div>
                            </div>

                            <!-- Quick-Pick Rekomendasi Cepat Sesuai Topik -->
                            <div class="pt-1">
                                <span class="text-[11px] font-semibold text-slate-500 block mb-2">
                                    Rekomendasi cepat topik <strong class="text-slate-700">{{ $namaTopik }}</strong>:
                                </span>
                                <div id="quickPickContainer" class="flex flex-wrap gap-1.5"></div>
                            </div>

                            <!-- Container Badge Tag Terpilih -->
                            <div id="selectedTagsContainer"
                                class="min-h-[48px] p-3.5 bg-white border border-dashed border-slate-300 rounded-2xl flex flex-wrap items-center gap-2">
                                <span id="emptyTagHint" class="text-[11px] text-slate-400 italic">
                                    Belum ada kebutuhan fungsional dipilih. Pilih minimal 3 item dari dropdown atau ketik
                                    manual.
                                </span>
                            </div>
                        </div>

                        <!-- 4. Deskripsi Singkat -->
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-2">
                                Deskripsi Singkat & Latar Belakang Masalah <span class="text-rose-500">*</span>
                            </label>
                            <textarea name="deskripsi_judul" rows="4" required placeholder="{{ $placeholderAktif['deskripsi'] }}"
                                class="w-full px-4 py-3 text-xs font-medium text-slate-800 bg-slate-50/80 border border-slate-200 rounded-2xl focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition leading-relaxed">{{ old('deskripsi_judul', $pengajuanJudul->deskripsi_judul ?? '') }}</textarea>
                        </div>

                    </div>

                    <!-- KOLOM KANAN: RINGKASAN & SUBMIT (4 COL) -->
                    <div class="lg:col-span-4 space-y-4 lg:sticky lg:top-6">
                        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                            <h3 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">
                                Ringkasan Plotting
                            </h3>

                            <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200/80 flex items-start gap-3">
                                <div
                                    class="w-9 h-9 rounded-xl bg-blue-600 text-white flex items-center justify-center text-xs font-extrabold shrink-0">
                                    {{ $kodeTopik }}
                                </div>
                                <div class="min-w-0">
                                    <span class="text-[10px] font-extrabold text-blue-600 uppercase tracking-wider block">
                                        Topik Terpilih
                                    </span>
                                    <p class="text-xs font-extrabold text-slate-900 mt-0.5 leading-snug">
                                        {{ $namaTopik }}
                                    </p>
                                </div>
                            </div>

                            <div
                                class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200/80 flex items-start gap-3">
                                <div
                                    class="w-9 h-9 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <span
                                        class="text-[10px] font-extrabold text-emerald-600 uppercase tracking-wider block">
                                        Dosen Pembimbing
                                    </span>
                                    <p class="text-xs font-extrabold text-slate-900 mt-0.5 leading-snug">
                                        {{ $namaDospem }}
                                    </p>
                                </div>
                            </div>

                            <div
                                class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70 text-[11px] text-slate-500 leading-relaxed">
                                Pastikan judul sesuai dengan batas minimum topik pilihan Anda agar proses validasi Dosen &
                                Gugus TA berjalan lancar.
                            </div>

                            <button type="submit"
                                class="w-full py-3.5 px-5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-extrabold text-xs rounded-2xl shadow-lg shadow-blue-600/25 transition flex items-center justify-center gap-2 cursor-pointer">
                                <span>{{ $pengajuanJudul ? 'Simpan Perubahan Judul' : 'Ajukan Judul Tugas Akhir' }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </button>
                        </div>
                    </div>

                </div>
            </form>
        @endif

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const suggestions = @json($listRekomendasi);
            let selectedTags = @json($existingTags);

            const searchInput = document.getElementById('tagSearchInput');
            const toggleBtn = document.getElementById('toggleDropdownBtn');
            const addBtn = document.getElementById('addCustomTagBtn');
            const dropdownList = document.getElementById('tagDropdownList');
            const quickPickContainer = document.getElementById('quickPickContainer');
            const selectedContainer = document.getElementById('selectedTagsContainer');
            const hiddenInput = document.getElementById('dynamicTagsHidden');
            const counterBadge = document.getElementById('tagCounterBadge');
            const wrapper = document.getElementById('tagAutocompleteWrapper');

            if (!searchInput) return;

            function syncHiddenAndCounter() {
                hiddenInput.value = selectedTags.join(', ');
                const count = selectedTags.length;
                counterBadge.textContent = `${count} dipilih (Disarankan min. 3)`;
                if (count >= 3) {
                    counterBadge.className =
                        'text-[11px] font-bold px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200';
                } else {
                    counterBadge.className =
                        'text-[11px] font-bold px-3 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200';
                }
            }

            function renderSelectedTags() {
                selectedContainer.innerHTML = '';
                if (selectedTags.length === 0) {
                    selectedContainer.innerHTML =
                        `<span class="text-[11px] text-slate-400 italic">Belum ada kebutuhan fungsional dipilih. Pilih minimal 3 item dari dropdown atau ketik manual.</span>`;
                } else {
                    selectedTags.forEach((tag, index) => {
                        const badge = document.createElement('span');
                        badge.className =
                            'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200 shadow-2xs';
                        badge.innerHTML = `
                            <span>⚡ ${tag}</span>
                            <button type="button" data-idx="${index}" class="remove-tag-btn text-indigo-400 hover:text-rose-600 font-extrabold ml-0.5 cursor-pointer">&times;</button>
                        `;
                        selectedContainer.appendChild(badge);
                    });
                }
                syncHiddenAndCounter();
                renderQuickPicks();
            }

            function renderQuickPicks() {
                quickPickContainer.innerHTML = '';
                suggestions.slice(0, 6).forEach(item => {
                    const isPicked = selectedTags.some(t => t.toLowerCase() === item.toLowerCase());
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = isPicked ?
                        'px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300 cursor-default' :
                        'px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-white hover:bg-blue-50 text-slate-600 hover:text-blue-700 border border-slate-200 hover:border-blue-300 transition cursor-pointer';
                    btn.textContent = isPicked ? `✓ ${item}` : `+ ${item}`;
                    if (!isPicked) {
                        btn.addEventListener('click', () => addTag(item));
                    }
                    quickPickContainer.appendChild(btn);
                });
            }

            function renderDropdown(keyword = '') {
                const q = keyword.trim().toLowerCase();
                const filtered = suggestions.filter(item => {
                    const notSelected = !selectedTags.some(t => t.toLowerCase() === item.toLowerCase());
                    const matchQuery = q === '' || item.toLowerCase().includes(q);
                    return notSelected && matchQuery;
                });

                dropdownList.innerHTML = '';

                if (filtered.length === 0 && q === '') {
                    dropdownList.classList.add('hidden');
                    return;
                }

                filtered.forEach(item => {
                    const row = document.createElement('button');
                    row.type = 'button';
                    row.className =
                        'w-full text-left px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-700 flex items-center justify-between transition cursor-pointer';
                    row.innerHTML = `
                        <span>${item}</span>
                        <span class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-md">+ Pilih</span>
                    `;
                    row.addEventListener('click', () => {
                        addTag(item);
                        searchInput.value = '';
                        renderDropdown('');
                        searchInput.focus();
                    });
                    dropdownList.appendChild(row);
                });

                if (q !== '' && !suggestions.some(s => s.toLowerCase() === q) && !selectedTags.some(t => t
                        .toLowerCase() === q)) {
                    const customRow = document.createElement('button');
                    customRow.type = 'button';
                    customRow.className =
                        'w-full text-left px-4 py-2.5 text-xs font-bold text-indigo-700 bg-indigo-50/50 hover:bg-indigo-100 flex items-center justify-between transition cursor-pointer';
                    customRow.innerHTML = `
                        <span>Tambah kustom: "${keyword.trim()}"</span>
                        <span class="text-[10px] font-extrabold bg-indigo-600 text-white px-2 py-0.5 rounded-md">Enter ↵</span>
                    `;
                    customRow.addEventListener('click', () => {
                        addTag(keyword.trim());
                        searchInput.value = '';
                        dropdownList.classList.add('hidden');
                    });
                    dropdownList.appendChild(customRow);
                }

                if (dropdownList.children.length > 0) {
                    dropdownList.classList.remove('hidden');
                } else {
                    dropdownList.classList.add('hidden');
                }
            }

            function addTag(value) {
                const clean = value.trim();
                if (!clean) return;
                if (!selectedTags.some(t => t.toLowerCase() === clean.toLowerCase())) {
                    selectedTags.push(clean);
                    renderSelectedTags();
                }
            }

            searchInput.addEventListener('focus', () => renderDropdown(searchInput.value));
            searchInput.addEventListener('input', () => renderDropdown(searchInput.value));

            searchInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    if (searchInput.value.trim() !== '') {
                        addTag(searchInput.value);
                        searchInput.value = '';
                        renderDropdown('');
                    }
                }
            });

            toggleBtn.addEventListener('click', function() {
                if (dropdownList.classList.contains('hidden')) {
                    renderDropdown(searchInput.value);
                    searchInput.focus();
                } else {
                    dropdownList.classList.add('hidden');
                }
            });

            addBtn.addEventListener('click', function() {
                if (searchInput.value.trim() !== '') {
                    addTag(searchInput.value);
                    searchInput.value = '';
                    dropdownList.classList.add('hidden');
                }
            });

            selectedContainer.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-tag-btn')) {
                    const idx = parseInt(e.target.getAttribute('data-idx'));
                    selectedTags.splice(idx, 1);
                    renderSelectedTags();
                }
            });

            document.addEventListener('click', function(e) {
                if (!wrapper.contains(e.target)) {
                    dropdownList.classList.add('hidden');
                }
            });

            renderSelectedTags();
        });
    </script>
@endsection
