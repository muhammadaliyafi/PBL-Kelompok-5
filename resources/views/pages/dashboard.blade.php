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

        /* Table Card */
        .table-card {
            overflow: hidden;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .dashboard table {
            width: 100%;
            border-collapse: collapse;
            min-width: 720px;
        }

        .dashboard th {
            padding: 14px 20px;
            text-align: left;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            color: #475569;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            white-space: nowrap;
        }

        .dashboard td {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
            color: #334155;
            vertical-align: middle;
        }

        .dashboard tbody tr:last-child td {
            border-bottom: none;
        }

        .dashboard tbody tr:hover {
            background: #f8fafc;
        }

        /* Student Cell */
        .student-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .student-avatar {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #dbeafe;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .student-name {
            font-weight: 700;
            color: #0f172a;
            font-size: 13px;
        }

        .student-nim {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 11.5px;
            color: #64748b;
            margin-top: 2px;
        }

        .topic-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-top: 6px;
            padding: 3px 8px;
            border-radius: 6px;
            background: #f1f5f9;
            color: #475569;
            font-size: 11px;
            font-weight: 600;
        }

        /* Status Badges with Dot */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }

        .status-unsubmitted {
            background: #f8fafc;
            color: #64748b;
            border: 1px dashed #cbd5e1;
        }

        .status-waiting {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .status-approved {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .status-revision {
            background: #fefce8;
            color: #a16207;
            border: 1px solid #fef08a;
        }

        .status-rejected {
            background: #fff1f2;
            color: #be123c;
            border: 1px solid #fecdd3;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 14px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.15s ease;
            white-space: nowrap;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-blue {
            background: #2563eb;
            color: #ffffff !important;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.25);
        }

        .btn-blue:hover {
            background: #1d4ed8;
        }

        .btn-gray {
            background: #ffffff;
            color: #334155 !important;
            border-color: #cbd5e1;
        }

        .btn-gray:hover {
            background: #f8fafc;
            border-color: #94a3b8;
        }

        .btn-disabled {
            background: #f8fafc;
            color: #94a3b8 !important;
            border-color: #e2e8f0;
            cursor: not-allowed;
            pointer-events: none;
        }

        .empty-row {
            padding: 40px 20px !important;
            text-align: center;
            color: #64748b !important;
        }

        .dashboard-note {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 14px;
            color: #64748b;
            font-size: 12px;
        }

        @media (max-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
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
                    Pantau daftar mahasiswa bimbingan hasil plotting Gugus TA dan kelola proses validasi pengajuan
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

        <!-- TABEL MAHASISWA BIMBINGAN -->
        <div class="section-heading">
            <div>
                <h2>Daftar Mahasiswa Bimbingan & Pengajuan Judul</h2>
                <p>Mahasiswa yang telah diploting ke Anda beserta status pengajuan judul terbarunya.</p>
            </div>

            <a href="{{ route('dosen.validasi') }}" class="btn btn-blue">
                <span>Buka Halaman Verifikasi</span>
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </a>
        </div>

        <div class="table-card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 56px;">No.</th>
                            <th>Mahasiswa</th>
                            <th>Topik & Judul Pengajuan</th>
                            <th>Status Validasi</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($bimbingan ?? [] as $index => $mhs)
                            @php
                                $status = $mhs->status;
                                $badgeClass = 'status-unsubmitted';
                                $dotColor = '#94a3b8';
                                $statusLabel = 'Belum Ajukan Judul';

                                if (in_array($status, ['Menunggu Dospem', 'Sedang Diperiksa Dospem'])) {
                                    $badgeClass = 'status-waiting';
                                    $dotColor = '#f59e0b';
                                    $statusLabel =
                                        $status === 'Sedang Diperiksa Dospem'
                                            ? 'Sedang Diperiksa'
                                            : 'Menunggu Validasi';
                                } elseif (in_array($status, ['Disetujui Dospem', 'ACC Final', 'Disetujui'])) {
                                    $badgeClass = 'status-approved';
                                    $dotColor = '#10b981';
                                    $statusLabel = $status;
                                } elseif ($status === 'Revisi') {
                                    $badgeClass = 'status-revision';
                                    $dotColor = '#eab308';
                                    $statusLabel = 'Perlu Revisi';
                                } elseif (in_array($status, ['Ditolak', 'Ditolak Gugus TA'])) {
                                    $badgeClass = 'status-rejected';
                                    $dotColor = '#f43f5e';
                                    $statusLabel = $status;
                                }

                                $inisial = strtoupper(substr($mhs->nama ?? 'M', 0, 2));
                            @endphp
                            <tr>
                                <td style="font-weight: 600; color: #64748b;">{{ $index + 1 }}</td>
                                <td>
                                    <div class="student-info">
                                        <div class="student-avatar">{{ $inisial }}</div>
                                        <div>
                                            <div class="student-name">{{ $mhs->nama }}</div>
                                            <div class="student-nim">{{ $mhs->nim ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="max-width: 440px;">
                                    @if ($mhs->judul_ta)
                                        <div style="font-weight: 700; color: #0f172a; line-height: 1.45;">
                                            "{{ $mhs->judul_ta }}"
                                        </div>
                                        <div class="topic-pill">
                                            <svg width="12" height="12" fill="none" stroke="currentColor"
                                                stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                            </svg>
                                            <span>{{ $mhs->nama_topik ?? 'Topik Terpilih' }}</span>
                                        </div>
                                    @else
                                        <div style="font-size: 12.5px; color: #64748b;">
                                            Baru memilih topik:
                                            <span
                                                style="font-weight: 600; color: #334155;">{{ $mhs->nama_topik ?? '-' }}</span>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="status-badge {{ $badgeClass }}">
                                        <span class="status-dot" style="background: {{ $dotColor }};"></span>
                                        <span>{{ $statusLabel }}</span>
                                    </span>
                                </td>
                                <td style="text-align: center;">
                                    @if ($mhs->judul_id)
                                        @php
                                            $perluAksi = in_array($status, [
                                                'Menunggu Dospem',
                                                'Sedang Diperiksa Dospem',
                                            ]);
                                        @endphp
                                        <a class="btn {{ $perluAksi ? 'btn-blue' : 'btn-gray' }}"
                                            href="{{ route('dosen.validasi') }}">
                                            @if ($perluAksi)
                                                <svg width="14" height="14" fill="none" stroke="currentColor"
                                                    stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                                </svg>
                                                <span>Periksa</span>
                                            @else
                                                <svg width="14" height="14" fill="none" stroke="currentColor"
                                                    stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                                <span>Detail</span>
                                            @endif
                                        </a>
                                    @else
                                        <span class="btn btn-disabled">Menunggu Mahasiswa</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-row">
                                    <svg width="36" height="36" fill="none" stroke="#cbd5e1"
                                        stroke-width="1.5" viewBox="0 0 24 24"
                                        style="margin: 0 auto 8px; display: block;">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <div style="font-weight: 600; color: #475569;">Belum ada mahasiswa bimbingan</div>
                                    <div style="font-size: 11.5px; color: #94a3b8; margin-top: 2px;">Data mahasiswa akan
                                        muncul otomatis setelah Gugus TA melakukan plotting.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="dashboard-note">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Data disinkronkan secara otomatis dari hasil plotting Gugus TA dan pengajuan judul mahasiswa.</span>
        </div>

    </div>
@endsection
