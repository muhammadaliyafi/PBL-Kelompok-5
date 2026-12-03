@extends($layout)

@section('title', 'Data Arsip Judul TA')

@section('content')
    @php
        $arsipJson = $arsip
            ->map(function ($item) {
                return [
                    'nama' => $item->nama ?? '-',
                    'nim' => $item->nim ?? '-',
                    'judul' => $item->judul_proposal ?? ($item->judul ?? '-'),
                    'topik' => $item->topik ?? '-',
                    'tahun' => (string) ($item->tahun ?? '-'),
                ];
            })
            ->values();

        $listTopik = $arsip->pluck('topik')->filter()->unique()->values();
        $listTahun = $arsip->pluck('tahun')->filter()->unique()->sortDesc()->values();
    @endphp

    <div class="arsip-wrapper">
        <!-- Banner Header -->
        <div class="arsip-banner">
            <div>
                <h3>Data Arsip Judul TA</h3>
                <p>Bank pencarian referensi judul dan topik proposal Tugas Akhir yang telah terarsip</p>
            </div>
            <span class="arsip-badge-total">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                    </path>
                </svg>
                Total Arsip: {{ $arsip->count() }} Judul
            </span>
        </div>

        <!-- Filter & Search Bar -->
        <div class="arsip-filter-card">
            <div class="arsip-filter-grid">
                <!-- Input Text Search -->
                <div class="arsip-search-wrap">
                    <div class="arsip-search-icon">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" id="filterSearch" value="{{ request('search') }}"
                        placeholder="Cari kata kunci judul, nama, atau NIM..." class="arsip-input">
                </div>

                <!-- Filter Topik -->
                <div>
                    <select id="filterTopik" class="arsip-select">
                        <option value="">-- Semua Topik --</option>
                        @foreach ($listTopik as $t)
                            <option value="{{ $t }}" {{ request('topik') == $t ? 'selected' : '' }}>
                                {{ $t }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Tahun -->
                <div>
                    <select id="filterTahun" class="arsip-select">
                        <option value="">-- Semua Tahun --</option>
                        @foreach ($listTahun as $th)
                            <option value="{{ $th }}"
                                {{ (string) request('tahun') === (string) $th ? 'selected' : '' }}>
                                {{ $th }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Tabel Data Arsip -->
        <div class="arsip-table-card">
            <div class="arsip-table-scroll">
                <table class="arsip-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Mahasiswa</th>
                            <th>NIM</th>
                            <th>Judul Proposal</th>
                            <th>Topik</th>
                            <th style="text-align: center;">Tahun</th>
                        </tr>
                    </thead>
                    <tbody id="arsipTableBody"></tbody>
                </table>
            </div>

            <!-- Pagination Kotak Hitam (Persis Mahasiswa) -->
            <div id="arsipPaginationBar" class="arsip-pagination-bar" style="display: none;">
                <p id="arsipPaginationInfo" class="arsip-pagination-info"></p>
                <div id="arsipPaginationButtons" class="arsip-dark-buttons"></div>
            </div>
        </div>
    </div>

    <style>
        .arsip-wrapper,
        .arsip-wrapper * {
            box-sizing: border-box;
        }

        .arsip-wrapper {
            max-width: 1152px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        /* Banner Header */
        .arsip-banner {
            background: #0F172A;
            border-radius: 16px;
            padding: 24px;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.06);
        }

        .arsip-banner h3 {
            margin: 0 0 4px;
            font-size: 16px;
            font-weight: 700;
            color: #ffffff;
        }

        .arsip-banner p {
            margin: 0;
            font-size: 12px;
            color: #cbd5e1;
        }

        .arsip-badge-total {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            background: #1e293b;
            color: #cbd5e1;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid #334155;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .arsip-badge-total svg {
            color: #60a5fa;
        }

        /* Filter & Search Bar */
        .arsip-filter-card {
            background: #ffffff;
            padding: 20px;
            border-radius: 16px;
            border: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .arsip-filter-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 12px;
        }

        .arsip-search-wrap {
            position: relative;
        }

        .arsip-search-icon {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 14px;
            display: flex;
            align-items: center;
            pointer-events: none;
            color: #94a3b8;
        }

        .arsip-input {
            width: 100%;
            height: 40px;
            padding: 0 16px 0 40px;
            font-size: 12px;
            background: #f8fafc;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            color: #1e293b;
            outline: none;
            transition: all 0.2s;
        }

        .arsip-input:focus,
        .arsip-select:focus {
            background: #ffffff;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        .arsip-select {
            width: 100%;
            height: 40px;
            padding: 0 12px;
            font-size: 12px;
            background: #f8fafc;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            color: #334155;
            font-weight: 500;
            outline: none;
            cursor: pointer;
        }

        /* Tabel */
        .arsip-table-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .arsip-table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        .arsip-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .arsip-table thead tr {
            background: rgba(248, 250, 252, 0.8);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }

        .arsip-table th {
            padding: 14px 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            white-space: nowrap;
        }

        .arsip-table td {
            padding: 16px 20px;
            font-size: 12px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .arsip-table tbody tr:hover {
            background: rgba(248, 250, 252, 0.6);
        }

        .arsip-table tbody tr:last-child td {
            border-bottom: none;
        }

        .td-no {
            color: #94a3b8;
            font-weight: 500;
        }

        .td-nama {
            font-weight: 700;
            color: #1e293b;
        }

        .badge-nim {
            display: inline-flex;
            align-items: center;
            padding: 2px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 500;
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .td-judul {
            max-width: 448px;
            color: #1e293b;
            font-weight: 500;
            line-height: 1.625;
        }

        .badge-topik {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid rgba(191, 219, 254, 0.6);
            white-space: nowrap;
        }

        .td-tahun {
            text-align: center;
            font-weight: 700;
            color: #475569;
            white-space: nowrap;
        }

        /* Pagination Kotak Hitam (Persis Mahasiswa) */
        .arsip-pagination-bar {
            padding: 16px 20px;
            border-top: 1px solid #f1f5f9;
            background: rgba(248, 250, 252, 0.5);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .arsip-pagination-info {
            margin: 0;
            font-size: 13px;
            color: #475569;
        }

        .arsip-pagination-info span {
            font-weight: 600;
            color: #0f172a;
        }

        .arsip-dark-buttons {
            display: inline-flex;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.12);
        }

        .arsip-page-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 12px;
            font-size: 13px;
            font-weight: 500;
            background-color: #1f2937;
            border: 1px solid #374151;
            margin-left: -1px;
            color: #d1d5db;
            cursor: pointer;
            user-select: none;
            transition: background-color 0.15s, color 0.15s;
        }

        .arsip-page-btn:first-child {
            margin-left: 0;
        }

        .arsip-page-btn:hover:not(.disabled):not(.active):not(.dots) {
            background-color: #111827;
            color: #ffffff;
        }

        .arsip-page-btn.active {
            background-color: #374151;
            color: #ffffff;
            font-weight: 700;
        }

        .arsip-page-btn.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .arsip-page-btn.dots {
            cursor: default;
        }

        @media (max-width: 768px) {
            .arsip-banner {
                flex-direction: column;
                align-items: flex-start;
            }

            .arsip-filter-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const rawData = @json($arsipJson);
            const perPage = 10;
            let currentPage = 1;

            const searchInput = document.getElementById('filterSearch');
            const topikSelect = document.getElementById('filterTopik');
            const tahunSelect = document.getElementById('filterTahun');
            const tableBody = document.getElementById('arsipTableBody');
            const paginationBar = document.getElementById('arsipPaginationBar');
            const paginationInfo = document.getElementById('arsipPaginationInfo');
            const paginationButtons = document.getElementById('arsipPaginationButtons');

            function escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = text ?? '';
                return div.innerHTML;
            }

            function getFilteredData() {
                const keyword = (searchInput.value || '').toLowerCase().trim();
                const topik = topikSelect.value;
                const tahun = tahunSelect.value;

                return rawData.filter(item => {
                    const matchKeyword = !keyword ||
                        item.judul.toLowerCase().includes(keyword) ||
                        item.nama.toLowerCase().includes(keyword) ||
                        item.nim.toLowerCase().includes(keyword);

                    const matchTopik = !topik || item.topik === topik;
                    const matchTahun = !tahun || item.tahun === tahun;

                    return matchKeyword && matchTopik && matchTahun;
                });
            }

            function buildPageNumbers(current, total) {
                if (total <= 12) {
                    return Array.from({
                        length: total
                    }, (_, i) => i + 1);
                }

                const pages = [];
                if (current <= 7) {
                    for (let i = 1; i <= 10; i++) pages.push(i);
                    pages.push('...', total - 1, total);
                } else if (current >= total - 6) {
                    pages.push(1, 2, '...');
                    for (let i = total - 9; i <= total; i++) pages.push(i);
                } else {
                    pages.push(1, 2, '...', current - 2, current - 1, current, current + 1, current + 2, '...',
                        total - 1, total);
                }
                return pages;
            }

            function render() {
                const filtered = getFilteredData();
                const totalItems = filtered.length;
                const totalPages = Math.max(1, Math.ceil(totalItems / perPage));

                if (currentPage > totalPages) currentPage = totalPages;

                const startIndex = (currentPage - 1) * perPage;
                const pageItems = filtered.slice(startIndex, startIndex + perPage);

                if (pageItems.length === 0) {
                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="6" style="padding: 48px 20px; text-align: center; color: #94a3b8;">
                                <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    style="margin: 0 auto 12px; color: #cbd5e1; display: block;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                    </path>
                                </svg>
                                <p style="font-weight: 500; color: #475569; margin: 0;">Belum ada data arsip judul yang ditemukan.</p>
                                <p style="font-size: 11px; color: #94a3b8; margin: 4px 0 0;">Coba ubah kata kunci atau pilihan filter Anda.</p>
                            </td>
                        </tr>
                    `;
                    paginationBar.style.display = 'none';
                    return;
                }

                tableBody.innerHTML = pageItems.map((item, idx) => `
                    <tr>
                        <td class="td-no">${startIndex + idx + 1}</td>
                        <td class="td-nama">${escapeHtml(item.nama)}</td>
                        <td><span class="badge-nim">${escapeHtml(item.nim)}</span></td>
                        <td class="td-judul">${escapeHtml(item.judul)}</td>
                        <td><span class="badge-topik">${escapeHtml(item.topik)}</span></td>
                        <td class="td-tahun">${escapeHtml(item.tahun)}</td>
                    </tr>
                `).join('');

                if (totalPages > 1) {
                    paginationBar.style.display = 'flex';
                    const from = startIndex + 1;
                    const to = startIndex + pageItems.length;
                    paginationInfo.innerHTML =
                        `Showing <span>${from}</span> to <span>${to}</span> of <span>${totalItems}</span> results`;

                    let btnsHtml = `
                        <button type="button" class="arsip-page-btn ${currentPage === 1 ? 'disabled' : ''}" data-page="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''}>
                            &lsaquo;
                        </button>
                    `;

                    buildPageNumbers(currentPage, totalPages).forEach(p => {
                        if (p === '...') {
                            btnsHtml += `<span class="arsip-page-btn dots">...</span>`;
                        } else {
                            btnsHtml += `
                                <button type="button" class="arsip-page-btn ${p === currentPage ? 'active' : ''}" data-page="${p}">
                                    ${p}
                                </button>
                            `;
                        }
                    });

                    btnsHtml += `
                        <button type="button" class="arsip-page-btn ${currentPage === totalPages ? 'disabled' : ''}" data-page="${currentPage + 1}" ${currentPage === totalPages ? 'disabled' : ''}>
                            &rsaquo;
                        </button>
                    `;

                    paginationButtons.innerHTML = btnsHtml;
                } else {
                    paginationBar.style.display = 'none';
                }
            }

            paginationButtons.addEventListener('click', function(e) {
                const btn = e.target.closest('button[data-page]');
                if (!btn || btn.disabled) return;
                currentPage = parseInt(btn.dataset.page, 10);
                render();
            });

            searchInput.addEventListener('input', function() {
                currentPage = 1;
                render();
            });

            topikSelect.addEventListener('change', function() {
                currentPage = 1;
                render();
            });

            tahunSelect.addEventListener('change', function() {
                currentPage = 1;
                render();
            });

            render();
        });
    </script>
@endsection
