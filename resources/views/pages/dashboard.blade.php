@extends('layout.dosen')

@section('title', 'Dashboard Dosen')

@section('content')
    <style>
        .dashboard {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: #0f172a;
        }

        .dashboard * {
            box-sizing: border-box;
        }

        /* Welcome Hero Banner */
        .welcome-card {
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 24px;
            padding: 32px;
            margin-bottom: 28px;
            border-radius: 20px;
            color: #fff;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #2563eb 100%);
            box-shadow: 0 12px 28px -6px rgba(30, 58, 138, 0.25);
        }

        .welcome-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.12) 0%, transparent 70%);
            pointer-events: none;
        }

        .welcome-content {
            position: relative;
            z-index: 1;
            max-width: 640px;
        }

        .role-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            margin-bottom: 12px;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.2);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.03em;
            color: #e0e7ff;
            backdrop-filter: blur(4px);
        }

        .welcome-card h1 {
            margin: 0 0 8px;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #ffffff;
        }

        .welcome-card p {
            margin: 0;
            font-size: 13.5px;
            line-height: 1.6;
            color: #cbd5e1;
        }

        .welcome-illustration {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 72px;
            height: 72px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #ffffff;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12);
        }

        /* Section Headings */
        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 16px;
            margin: 28px 0 16px;
        }

        .section-heading h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.01em;
        }

        .section-heading p {
            margin: 4px 0 0;
            color: #64748b;
            font-size: 12.5px;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .stat-card {
            position: relative;
            padding: 20px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
            transition: all 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.07);
            border-color: #cbd5e1;
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
        }

        .stat-label {
            color: #64748b;
            font-size: 12.5px;
            font-weight: 600;
            line-height: 1.4;
        }

        .stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 42px;
            height: 42px;
            border-radius: 12px;
        }

        .icon-blue {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #dbeafe;
        }

        .icon-amber {
            background: #fffbeb;
            color: #d97706;
            border: 1px solid #fef3c7;
        }

        .icon-emerald {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #d1fae5;
        }

        .icon-rose {
            background: #fff1f2;
            color: #e11d48;
            border: 1px solid #ffe4e6;
        }

        .stat-bottom {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            margin-top: 14px;
        }

        .stat-number {
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1;
            letter-spacing: -0.02em;
        }

        .stat-sub {
            font-size: 11px;
            font-weight: 500;
            color: #94a3b8;
        }

        /* Daftar Mahasiswa Bimbingan Card */
        .bimbingan-card {
            margin-top: 28px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
            overflow: hidden;
        }

        .bimbingan-header {
            padding: 20px 24px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .bimbingan-header h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
        }

        .bimbingan-header p {
            margin: 4px 0 0;
            font-size: 12.5px;
            color: #64748b;
        }

        .bimbingan-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .bimbingan-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            min-width: 650px;
        }

        .bimbingan-table thead th {
            padding: 12px 20px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .bimbingan-table tbody td {
            padding: 15px 20px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 12.5px;
            vertical-align: top;
        }

        .bimbingan-table tbody tr:last-child td {
            border-bottom: none;
        }

        .bimbingan-table tbody tr:hover {
            background: #f8fafc;
        }

        .mhs-name {
            font-weight: 700;
            color: #0f172a;
        }

        .mhs-nim {
            font-size: 11px;
            color: #64748b;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            margin-top: 2px;
        }

        .topic-pill {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 6px;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            font-size: 11px;
            font-weight: 700;
        }

        .judul-text {
            margin-top: 6px;
            font-weight: 600;
            color: #1e293b;
            line-height: 1.45;
        }

        .judul-empty {
            margin-top: 6px;
            font-size: 12px;
            font-style: italic;
            color: #94a3b8;
        }

        .date-meta {
            margin-top: 5px;
            font-size: 11px;
            color: #64748b;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .st-emerald {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .st-amber {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .st-rose {
            background: #fff1f2;
            color: #be123c;
            border: 1px solid #fecdd3;
        }

        .st-blue {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }

        .st-slate {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #cbd5e1;
        }

        .btn-detail-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 7px 13px;
            border-radius: 10px;
            background: #0f172a;
            color: #ffffff;
            font-size: 11.5px;
            font-weight: 700;
            text-decoration: none;
            transition: background 0.2s ease;
            white-space: nowrap;
        }

        .btn-detail-link:hover {
            background: #2563eb;
        }

        /* Workflow Card (Alur Kerja) */
        .workflow-card {
            margin-top: 28px;
            padding: 24px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        }

        .workflow-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 18px;
        }

        .workflow-header h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
        }

        .workflow-header p {
            margin: 4px 0 0;
            font-size: 12.5px;
            color: #64748b;
        }

        .workflow-badge {
            padding: 5px 12px;
            border-radius: 9999px;
            background: #f1f5f9;
            color: #475569;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .workflow-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .workflow-step {
            padding: 18px;
            border-radius: 14px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        }

        .workflow-step.active-step {
            background: #eff6ff;
            border-color: #bfdbfe;
        }

        .step-title-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .step-num {
            width: 26px;
            height: 26px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 800;
            color: #ffffff;
            flex-shrink: 0;
        }

        .step-title {
            font-size: 13.5px;
            font-weight: 700;
            color: #0f172a;
        }

        .step-desc {
            margin: 0;
            font-size: 12.5px;
            line-height: 1.55;
            color: #475569;
        }

        .workflow-footer {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid #f1f5f9;
            font-size: 12px;
            color: #64748b;
        }

        @media (max-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 900px) {
            .workflow-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .welcome-card {
                flex-direction: column;
                align-items: flex-start;
                padding: 24px;
            }

            .welcome-illustration {
                display: none;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .section-heading {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

    <div class="dashboard">

        <!-- HERO WELCOME BANNER -->
        <div class="welcome-card">
            <div class="welcome-content">
                <div class="role-pill">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <span>Dosen Pembimbing Tugas Akhir</span>
                </div>
                <h1>Selamat Datang, {{ Auth::user()->nama ?? 'Dosen Pembimbing' }}!</h1>
                <p>
                    Pantau ringkasan mahasiswa bimbingan hasil plotting Gugus TA dan kelola proses validasi pengajuan
                    judul Tugas Akhir secara terintegrasi.
                </p>
            </div>

            <div class="welcome-illustration">
                <svg width="34" height="34" fill="none" stroke="currentColor" stroke-width="1.8"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
        </div>

        <!-- STATISTIK OVERVIEW -->
        <div class="section-heading">
            <div>
                <h2>Ringkasan Bimbingan & Pengajuan</h2>
                <p>Statistik real-time mahasiswa bimbingan yang telah diploting Gugus TA.</p>
            </div>
        </div>

        <div class="stats-grid">
            <!-- Card 1: Total Mahasiswa -->
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-label">Total Mahasiswa<br>Bimbingan</div>
                    <div class="stat-icon icon-blue">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                </div>
                <div class="stat-bottom">
                    <div class="stat-number">{{ $totalBimbingan ?? 0 }}</div>
                    <span class="stat-sub">Mahasiswa</span>
                </div>
            </div>

            <!-- Card 2: Menunggu Validasi -->
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-label">Menunggu<br>Validasi</div>
                    <div class="stat-icon icon-amber">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="stat-bottom">
                    <div class="stat-number" style="color: #d97706;">{{ $menungguValidasi ?? 0 }}</div>
                    <span class="stat-sub">Pengajuan</span>
                </div>
            </div>

            <!-- Card 3: Disetujui (ACC) -->
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-label">Telah Disetujui<br>(ACC Dospem)</div>
                    <div class="stat-icon icon-emerald">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="stat-bottom">
                    <div class="stat-number" style="color: #059669;">{{ $disetujui ?? 0 }}</div>
                    <span class="stat-sub">Judul ACC</span>
                </div>
            </div>

            <!-- Card 4: Revisi / Ditolak -->
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-label">Perlu Revisi /<br>Ditolak</div>
                    <div class="stat-icon icon-rose">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                </div>
                <div class="stat-bottom">
                    <div class="stat-number" style="color: #e11d48;">{{ $perluRevisi ?? 0 }}</div>
                    <span class="stat-sub">Berkas</span>
                </div>
            </div>
        </div>

        <!-- DAFTAR MAHASISWA BIMBINGAN -->
        <div class="bimbingan-card">
            <div class="bimbingan-header">
                <div>
                    <h2>Daftar Mahasiswa Bimbingan</h2>
                    <p>Mahasiswa yang telah diploting Gugus TA beserta progres pengajuan judulnya.</p>
                </div>
                <span class="workflow-badge">{{ count($mahasiswaBimbingan ?? []) }} Mahasiswa</span>
            </div>

            <div class="bimbingan-table-wrap">
                <table class="bimbingan-table">
                    <thead>
                        <tr>
                            <th>Mahasiswa</th>
                            <th>Topik &amp; Judul TA</th>
                            <th>Status</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mahasiswaBimbingan ?? [] as $mhs)
                            @php
                                $statusJudul = $mhs->status ?? null;
                                $stLow = strtolower($statusJudul ?? '');
                            @endphp
                            <tr>
                                <td>
                                    <div class="mhs-name">{{ $mhs->user_nama ?? ($mhs->nama ?? '-') }}</div>
                                    <div class="mhs-nim">{{ $mhs->user_nim ?? ($mhs->nim ?? '-') }}</div>
                                </td>

                                <td style="max-width: 440px;">
                                    @if (!empty($mhs->nama_topik) || !empty($mhs->kode_topik))
                                        <span class="topic-pill">
                                            {{ ($mhs->kode_topik ? $mhs->kode_topik . ' - ' : '') . ($mhs->nama_topik ?? 'Topik') }}
                                        </span>
                                    @endif

                                    @if (!empty($mhs->judul_ta))
                                        <div class="judul-text">{{ $mhs->judul_ta }}</div>
                                        @if (!empty($mhs->created_at))
                                            <div class="date-meta">
                                                Diajukan:
                                                {{ \Carbon\Carbon::parse($mhs->created_at)->timezone('Asia/Makassar')->locale('id')->translatedFormat('d M Y') }}
                                            </div>
                                        @endif
                                    @else
                                        <div class="judul-empty">Mahasiswa belum mengajukan judul Tugas Akhir.</div>
                                    @endif
                                </td>

                                <td>
                                    @if (empty($statusJudul))
                                        <span class="status-badge st-slate">Belum Mengajukan</span>
                                    @elseif (str_contains($stLow, 'disetujui') || str_contains($stLow, 'acc'))
                                        <span class="status-badge st-emerald">{{ $statusJudul }}</span>
                                    @elseif (str_contains($stLow, 'revisi'))
                                        <span class="status-badge st-amber">{{ $statusJudul }}</span>
                                    @elseif (str_contains($stLow, 'tolak'))
                                        <span class="status-badge st-rose">{{ $statusJudul }}</span>
                                    @else
                                        <span class="status-badge st-blue">{{ $statusJudul }}</span>
                                    @endif
                                </td>

                                <td style="text-align: center;">
                                    @if (!empty($mhs->pengajuan_id))
                                        <a href="{{ route('dosen.validasi', ['review_id' => $mhs->pengajuan_id]) }}"
                                            class="btn-detail-link">
                                            Lihat Detail &rarr;
                                        </a>
                                    @else
                                        <span style="font-size: 11px; color: #94a3b8;">Menunggu Draft</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 36px 20px; color: #94a3b8;">
                                    Belum ada mahasiswa bimbingan yang diploting oleh Gugus TA.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ALUR KERJA DOSEN PEMBIMBING -->
        <div class="workflow-card">
            <div class="workflow-header">
                <div>
                    <h2>Alur Kerja Dosen Pembimbing</h2>
                    <p>Tahapan standar peninjauan hingga validasi pengajuan judul Tugas Akhir mahasiswa bimbingan.</p>
                </div>
                <span class="workflow-badge">3 Tahap Utama</span>
            </div>

            <div class="workflow-grid">
                <div class="workflow-step">
                    <div class="step-title-row">
                        <span class="step-num" style="background: #2563eb;">1</span>
                        <span class="step-title">Periksa &amp; Kunci Pengajuan</span>
                    </div>
                    <p class="step-desc">
                        Buka menu <strong>Verifikasi Judul</strong> dan klik <strong>Periksa &amp; Kunci</strong> agar
                        pengajuan tidak diubah mahasiswa selama peninjauan.
                    </p>
                </div>

                <div class="workflow-step active-step">
                    <div class="step-title-row">
                        <span class="step-num" style="background: #1d4ed8;">2</span>
                        <span class="step-title">Evaluasi Kelayakan Judul</span>
                    </div>
                    <p class="step-desc">
                        Tinjau kesesuaian topik, studi kasus/mitra, teknologi yang digunakan, serta deskripsi latar
                        belakang proposal mahasiswa.
                    </p>
                </div>

                <div class="workflow-step">
                    <div class="step-title-row">
                        <span class="step-num" style="background: #059669;">3</span>
                        <span class="step-title">Keputusan Validasi</span>
                    </div>
                    <p class="step-desc">
                        Pilih <strong>ACC &amp; Teruskan ke Gugus TA</strong>, <strong>Kembalikan untuk Revisi</strong>,
                        atau <strong>Tolak Judul</strong> disertai catatan evaluasi.
                    </p>
                </div>
            </div>

            <div class="workflow-footer">
                <svg width="15" height="15" fill="none" stroke="#2563eb" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Judul yang telah di-ACC oleh Dosen Pembimbing akan otomatis diteruskan ke tahap verifikasi Gugus
                    TA.</span>
            </div>
        </div>

    </div>
@endsection
