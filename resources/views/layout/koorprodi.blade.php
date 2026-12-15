<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Koorprodi - SIPETA')</title>

    <!-- CDN Tailwind CSS & Chart.js -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            min-height: 100%;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f8fafc;
            color: #1e293b;
        }

        a {
            text-decoration: none;
        }

        button,
        input,
        select,
        textarea {
            font-family: inherit;
        }

        /* LAYOUT UTAMA */
        .koor-layout {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* BACKDROP GELAP MOBILE */
        .koor-sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .55);
            backdrop-filter: blur(2px);
            z-index: 95;
        }

        .koor-sidebar-backdrop.is-open {
            display: block;
        }

        /* SIDEBAR */
        .koor-sidebar {
            width: 245px;
            min-width: 245px;
            height: 100vh;
            position: sticky;
            top: 0;
            background: #0f172a;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex-shrink: 0;
            box-shadow: 3px 0 12px rgba(0, 0, 0, .08);
            z-index: 100;
            transition: transform .25s ease;
        }

        /* BRAND SIPETA */
        .koor-brand {
            min-height: 100px;
            padding: 18px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }

        .koor-brand-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .koor-brand-icon {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            color: #fff;
        }

        .koor-brand-text {
            display: flex;
            flex-direction: column;
        }

        .koor-brand-text h1 {
            margin: 0;
            font-size: 20px;
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: .3px;
            color: #fff;
        }

        .koor-brand-text p {
            margin: 3px 0 0;
            font-size: 11px;
            font-weight: 500;
            color: #cbd5e1;
            white-space: nowrap;
        }

        /* TOMBOL CLOSE SIDEBAR MOBILE */
        .koor-sidebar-close {
            display: none;
            background: rgba(255, 255, 255, .08);
            border: none;
            color: #cbd5e1;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            font-size: 20px;
            line-height: 1;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .koor-sidebar-close:hover {
            background: rgba(255, 255, 255, .16);
            color: #fff;
        }

        /* MENU SIDEBAR */
        .koor-menu {
            padding: 14px 11px;
            flex: 1;
        }

        .koor-menu a {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 15px;
            margin-bottom: 5px;
            border-radius: 12px;
            color: #cbd5e1;
            font-size: 13px;
            font-weight: 700;
            transition: all .2s ease;
        }

        .koor-menu a svg {
            width: 19px;
            height: 19px;
            min-width: 19px;
            stroke: currentColor;
        }

        .koor-menu a:hover {
            background: rgba(51, 65, 85, .7);
            color: #fff;
        }

        .koor-menu a.active {
            background: #2864e8;
            color: #fff;
            box-shadow: 0 4px 10px rgba(37, 99, 235, .15);
        }

        /* FOOTER SIDEBAR */
        .koor-sidebar-footer {
            padding: 14px 10px;
            border-top: 1px solid rgba(255, 255, 255, .08);
            text-align: center;
        }

        .koor-sidebar-footer p {
            margin: 0;
            font-size: 10px;
            font-weight: 600;
            color: #94a3b8;
            letter-spacing: .3px;
        }

        /* AREA KONTEN */
        .koor-main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* NAVBAR ATAS */
        .koor-navbar {
            height: 70px;
            min-height: 70px;
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .koor-navbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .koor-hamburger-btn {
            display: none;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #0f172a;
            cursor: pointer;
            flex-shrink: 0;
        }

        .koor-hamburger-btn:hover {
            background: #eff6ff;
            border-color: #bfdbfe;
            color: #2563eb;
        }

        .koor-navbar-title {
            font-size: 15px;
            font-weight: 600;
            color: #334155;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* PROFIL KOORPRODI */
        .koor-profile {
            position: relative;
            flex-shrink: 0;
        }

        .koor-profile-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px;
            border: none;
            background: transparent;
            cursor: pointer;
            border-radius: 10px;
        }

        .koor-profile-btn:hover {
            background: #f1f5f9;
        }

        .koor-role-label {
            padding: 9px 13px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            color: #475569;
        }

        .koor-avatar {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #2864e8;
            color: #fff;
            font-size: 13px;
            font-weight: 800;
        }

        /* DROPDOWN PROFIL */
        .koor-dropdown {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 220px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .12);
            overflow: hidden;
            z-index: 200;
        }

        .koor-dropdown.is-hidden {
            display: none;
        }

        .koor-dropdown-header {
            padding: 13px 16px;
            border-bottom: 1px solid #e2e8f0;
        }

        .koor-dropdown-header strong {
            display: block;
            font-size: 13px;
            color: #1e293b;
        }

        .koor-dropdown-header small {
            display: block;
            margin-top: 4px;
            font-size: 11px;
            color: #64748b;
        }

        .koor-dropdown-item {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            background: #fff;
            border: none;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            cursor: pointer;
        }

        .koor-dropdown-item:hover {
            background: #eff6ff;
            color: #2563eb;
        }

        .koor-dropdown-item.danger {
            color: #dc2626;
        }

        .koor-dropdown-item.danger:hover {
            background: #fef2f2;
        }

        .koor-dropdown-item svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        /* KONTEN HALAMAN */
        .koor-content {
            flex: 1;
            min-width: 0;
            padding: 28px;
        }

        /* MODAL GANTI ROLE */
        .koor-modal {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .6);
            backdrop-filter: blur(3px);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            z-index: 9999;
        }

        .koor-modal.is-hidden {
            display: none;
        }

        .koor-modal-overlay {
            position: absolute;
            inset: 0;
        }

        .koor-modal-card {
            position: relative;
            width: 100%;
            max-width: 400px;
            padding: 25px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, .2);
        }

        .koor-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .koor-modal-header h3 {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
            color: #1e293b;
        }

        .koor-modal-close {
            background: none;
            border: none;
            font-size: 25px;
            color: #94a3b8;
            cursor: pointer;
        }

        .koor-modal-close:hover {
            color: #dc2626;
        }

        .koor-role-list {
            display: flex;
            flex-direction: column;
            gap: 11px;
        }

        .koor-role-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 13px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            color: inherit;
            transition: .2s;
        }

        .koor-role-item:hover {
            background: #f8fafc;
            border-color: #93c5fd;
        }

        .koor-role-item.current {
            background: #eff6ff;
            border: 2px solid #2563eb;
        }

        .koor-role-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .koor-role-avatar {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #e2e8f0;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
        }

        .koor-role-item.current .koor-role-avatar {
            background: #2563eb;
            color: #fff;
        }

        .koor-role-name {
            font-size: 13px;
            font-weight: 700;
            color: #334155;
        }

        .koor-role-desc {
            margin-top: 4px;
            font-size: 10px;
            color: #94a3b8;
        }

        .koor-role-item.current .koor-role-name {
            color: #1e40af;
        }

        .koor-role-item.current .koor-role-desc {
            color: #2563eb;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: #ffffff !important;
            }
        }

        /* RESPONSIVE DRAWER HP & TABLET */
        @media (max-width: 900px) {
            .koor-sidebar {
                position: fixed;
                inset: 0 auto 0 0;
                width: 255px;
                min-width: 255px;
                height: 100vh;
                transform: translateX(-100%);
            }

            .koor-sidebar.is-open {
                transform: translateX(0);
            }

            .koor-sidebar-close {
                display: flex;
            }

            .koor-hamburger-btn {
                display: flex;
            }

            .koor-navbar {
                padding: 0 16px;
                height: 64px;
                min-height: 64px;
            }

            .koor-navbar-title {
                font-size: 13px;
            }

            .koor-content {
                padding: 16px;
            }
        }

        @media (max-width: 600px) {
            .koor-navbar-title {
                font-size: 12px;
            }

            .koor-role-label {
                display: none;
            }
        }
    </style>

    @yield('styles')
    @stack('styles')
</head>

<body>

    @php
        $userLogin = Auth::user();
        $namaKoor = $userLogin->nama ?? ($userLogin->name ?? 'Koordinator Prodi');
        $emailKoor = $userLogin->email ?? 'koorprodi@politala.ac.id';
        $inisialKoor = strtoupper(substr($namaKoor, 0, 2));
        $roleKoor = $userLogin->role ?? 'dosen';
        $peranAkses = $userLogin->keahlian ?? '';

        $punyaGugusTA = in_array($roleKoor, ['admin', 'gugus_ta']) || $peranAkses === 'Dosen Pembimbing & Gugus TA';

        $punyaDospem = in_array($roleKoor, ['dosen', 'dospem']) || str_contains($peranAkses, 'Dosen Pembimbing');
    @endphp

    <div class="koor-layout">

        <!-- BACKDROP GELAP SAAT SIDEBAR DIBUKA DI HP -->
        <div id="koorSidebarBackdrop" class="koor-sidebar-backdrop no-print"></div>

        <!-- SIDEBAR -->
        <aside id="koorSidebar" class="koor-sidebar no-print">

            <div>
                <!-- LOGO SIPETA -->
                <div class="koor-brand">
                    <div class="koor-brand-left">
                        <svg class="koor-brand-icon" fill="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2L1 7.5L12 13L21 8.5V15H23V7.5L12 2Z" />
                            <path d="M4 11.2V16C4 17.8 7.6 20.2 12 20.2C16.4 20.2 20 17.8 20 16V11.2L12 15.5L4 11.2Z" />
                        </svg>

                        <div class="koor-brand-text">
                            <h1>SIPETA</h1>
                            <p>Tugas Akhir Politala</p>
                        </div>
                    </div>

                    <button type="button" id="closeKoorSidebar" class="koor-sidebar-close" aria-label="Tutup Menu">
                        &times;
                    </button>
                </div>

                <!-- MENU SIDEBAR KOORPRODI -->
                <nav class="koor-menu">
                    <!-- DASHBOARD EKSEKUTIF -->
                    <a href="{{ route('koorprodi.dashboard') }}"
                        class="{{ request()->routeIs('koorprodi.dashboard') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 10.5L12 3L21 10.5" />
                            <path d="M5 9.5V21H19V9.5" />
                            <path d="M9 21V14H15V21" />
                        </svg>
                        <span>Dashboard Eksekutif</span>
                    </a>

                    <!-- REKAPITULASI & LAPORAN -->
                    <a href="{{ route('koorprodi.rekapitulasi') }}"
                        class="{{ request()->routeIs('koorprodi.rekapitulasi*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2z" />
                            <path d="M15 19V9a2 2 0 012-2h2a2 2 0 012 2v10a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            <path d="M9 19V5a2 2 0 012-2h2a2 2 0 012 2v14" />
                        </svg>
                        <span>Rekapitulasi &amp; Laporan</span>
                    </a>

                    <!-- ARSIP JUDUL -->
                    <a href="{{ route('koorprodi.arsip') }}"
                        class="{{ request()->routeIs('koorprodi.arsip*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4H20V8H4Z" />
                            <path d="M5 8V20H19V8" />
                            <path d="M9 12H15" />
                        </svg>
                        <span>Arsip Judul</span>
                    </a>
                </nav>
            </div>

            <!-- FOOTER SIDEBAR -->
            <div class="koor-sidebar-footer">
                <p>Koorprodi POV &copy; 2026</p>
            </div>

        </aside>

        <!-- MAIN CONTENT -->
        <div class="koor-main">

            <!-- NAVBAR ATAS -->
            <header class="koor-navbar no-print">

                <div class="koor-navbar-left">
                    <button type="button" id="openKoorSidebar" class="koor-hamburger-btn" aria-label="Buka Menu">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <div class="koor-navbar-title">
                        Sistem Informasi Proposal dan Tugas Akhir
                    </div>
                </div>

                <!-- PROFIL KOORDINATOR PRODI -->
                <div class="koor-profile">

                    <button type="button" id="profileBtn" class="koor-profile-btn">
                        <span class="koor-role-label">
                            {{ $namaKoor }}
                        </span>
                        <span class="koor-avatar">
                            {{ $inisialKoor }}
                        </span>
                    </button>

                    <!-- DROPDOWN -->
                    <div id="profileDropdown" class="koor-dropdown is-hidden">

                        <div class="koor-dropdown-header">
                            <strong>{{ $namaKoor }}</strong>
                            <small>{{ $emailKoor }}</small>
                        </div>

                        <!-- GANTI ROLE -->
                        <button type="button" id="btnGantiRole" class="koor-dropdown-item">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path d="M8 7H20M20 7L16 3M20 7L16 11" />
                                <path d="M16 17H4M4 17L8 13M4 17L8 21" />
                            </svg>
                            Ganti Role
                        </button>

                        <!-- KELUAR SISTEM -->
                        <form action="/logout" method="POST">
                            @csrf
                            <button type="submit" class="koor-dropdown-item danger">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path d="M9 21H5A2 2 0 013 19V5A2 2 0 015 3H9" />
                                    <path d="M16 17L21 12L16 7" />
                                    <path d="M21 12H9" />
                                </svg>
                                Keluar Sistem
                            </button>
                        </form>

                    </div>

                </div>

            </header>

            <!-- KONTEN HALAMAN -->
            <main class="koor-content">
                @yield('content')
            </main>

        </div>

    </div>

    <!-- MODAL GANTI ROLE -->
    <div id="modalRole" class="koor-modal is-hidden no-print">

        <div id="modalOverlay" class="koor-modal-overlay"></div>

        <div class="koor-modal-card">

            <div class="koor-modal-header">
                <h3>Pilih Hak Akses</h3>
                <button type="button" id="closeModalRole" class="koor-modal-close">&times;</button>
            </div>

            <div class="koor-role-list">

                @if ($punyaGugusTA)
                    <!-- ADMIN GUGUS TA -->
                    <a href="{{ url('/gugus-ta/dashboard') }}" class="koor-role-item">
                        <div class="koor-role-info">
                            <div class="koor-role-avatar">AG</div>
                            <div>
                                <div class="koor-role-name">Admin Gugus TA</div>
                                <div class="koor-role-desc">Pusat Kendali Sistem</div>
                            </div>
                        </div>
                    </a>
                @endif

                @if ($punyaDospem)
                    <!-- DOSEN PEMBIMBING -->
                    <a href="{{ url('/dosen/dashboard') }}" class="koor-role-item">
                        <div class="koor-role-info">
                            <div class="koor-role-avatar">DP</div>
                            <div>
                                <div class="koor-role-name">Dosen Pembimbing</div>
                                <div class="koor-role-desc">Verifikasi &amp; Pengajuan</div>
                            </div>
                        </div>
                    </a>
                @endif

                <!-- KOORDINATOR PRODI (AKTIF) -->
                <div class="koor-role-item current">
                    <div class="koor-role-info">
                        <div class="koor-role-avatar">KP</div>
                        <div>
                            <div class="koor-role-name">Koordinator Prodi</div>
                            <div class="koor-role-desc">Sedang Aktif</div>
                        </div>
                    </div>

                    <svg width="22" height="22" fill="none" stroke="#2563eb" viewBox="0 0 24 24"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>

            </div>

        </div>

    </div>

    <!-- JAVASCRIPT -->
    <script>
        // DRAWER SIDEBAR MOBILE
        const koorSidebar = document.getElementById('koorSidebar');
        const koorSidebarBackdrop = document.getElementById('koorSidebarBackdrop');
        const openKoorSidebar = document.getElementById('openKoorSidebar');
        const closeKoorSidebar = document.getElementById('closeKoorSidebar');

        function bukaSidebarKoor() {
            if (koorSidebar) koorSidebar.classList.add('is-open');
            if (koorSidebarBackdrop) koorSidebarBackdrop.classList.add('is-open');
        }

        function tutupSidebarKoor() {
            if (koorSidebar) koorSidebar.classList.remove('is-open');
            if (koorSidebarBackdrop) koorSidebarBackdrop.classList.remove('is-open');
        }

        if (openKoorSidebar) openKoorSidebar.addEventListener('click', bukaSidebarKoor);
        if (closeKoorSidebar) closeKoorSidebar.addEventListener('click', tutupSidebarKoor);
        if (koorSidebarBackdrop) koorSidebarBackdrop.addEventListener('click', tutupSidebarKoor);

        // DROPDOWN PROFIL
        const profileBtn = document.getElementById('profileBtn');
        const profileDropdown = document.getElementById('profileDropdown');

        if (profileBtn && profileDropdown) {
            profileBtn.addEventListener('click', function(event) {
                event.stopPropagation();
                profileDropdown.classList.toggle('is-hidden');
            });
        }

        document.addEventListener('click', function(event) {
            if (
                profileDropdown &&
                profileBtn &&
                !profileDropdown.contains(event.target) &&
                !profileBtn.contains(event.target)
            ) {
                profileDropdown.classList.add('is-hidden');
            }
        });

        // MODAL GANTI ROLE
        const btnGantiRole = document.getElementById('btnGantiRole');
        const modalRole = document.getElementById('modalRole');
        const closeModalRole = document.getElementById('closeModalRole');
        const modalOverlay = document.getElementById('modalOverlay');

        if (btnGantiRole && modalRole) {
            btnGantiRole.addEventListener('click', function() {
                profileDropdown.classList.add('is-hidden');
                modalRole.classList.remove('is-hidden');
            });
        }

        function tutupModalRole() {
            if (modalRole) {
                modalRole.classList.add('is-hidden');
            }
        }

        if (closeModalRole) {
            closeModalRole.addEventListener('click', tutupModalRole);
        }

        if (modalOverlay) {
            modalOverlay.addEventListener('click', tutupModalRole);
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                tutupModalRole();
                tutupSidebarKoor();
                if (profileDropdown) {
                    profileDropdown.classList.add('is-hidden');
                }
            }
        });
    </script>

    @yield('script')
    @stack('scripts')

</body>

</html>
