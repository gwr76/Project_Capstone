<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.pwa')
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>NEXAKUN - Laporan Aktivitas</title>

    <script>
        const savedAdminTheme = localStorage.getItem("admin-theme") || "dark";
        document.documentElement.setAttribute("data-theme", savedAdminTheme);
    </script>

    <link href="https://fonts.googleapis.com/css?family=Gurajada&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Funnel+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=42dot+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

    <link rel="stylesheet" href="{{ asset('css/admin_laporan.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/admin_tema.css') }}" />
</head>

    <body>
        @php
        $pendapatanFormatted = 'Rp ' . number_format((float) ($totalPendapatan ?? 0), 0, ',', '.');
        $jmlTransaksi        = $totalTransaksi ?? 0;
        $jmlTransaksiSelesai = $transaksiSelesai ?? 0;
        $jmlPengguna         = $totalPengguna ?? 0;
        $jmlPenjual          = $totalPenjualAktif ?? 0;
        $jmlProduk           = $totalProduk ?? 0;
        $jmlProdukTerjual    = $produkTerjual ?? 0;
        $tanggalCetak        = !empty($tanggalFilter)
        ? \Carbon\Carbon::parse($tanggalFilter)->translatedFormat('d M Y')
        : now()->translatedFormat('d M Y');
        @endphp

        <div class="admin-layout">
            <!-- header lama -->
            <!-- <header class="admin-header">
                <a href="/admin/dashboard" class="brand">
                    <img src="{{ asset('images/v341_395.png') }}" alt="NEXAKUN">
                </a>

                <a href="/admin/notifikasi" class="notification-button" aria-label="Notifikasi">
                    <i class="fa-solid fa-bell"></i>

                    @if (($notifCount ?? 0) > 0)
                    <span class="notification-dot"></span>
                    @endif
                </a>
            </header> -->

            <!-- header baru -->
             <header class="admin-header">
    <a href="/admin/dashboard" class="brand">
        <img src="{{ asset('images/v341_395.png') }}" class="logo-dark" alt="NEXAKUN">
        <img src="{{ asset('images/v341_395_light.png') }}" class="logo-light" alt="NEXAKUN">
    </a>

    <div class="header-actions">
        <button type="button" class="theme-button" id="themeToggle"
            aria-label="Ubah tema" title="Ubah tema">
            <i class="fa-solid fa-sun" id="themeIcon"></i>
        </button>

        <a href="/admin/notifikasi" class="notification-button" aria-label="Notifikasi">
            <i class="fa-solid fa-bell"></i>

            @if (($notifCount ?? 0) > 0)
                <span class="notification-dot"></span>
            @endif
        </a>
    </div>
</header>

            <aside class="admin-sidebar">
                <nav class="sidebar-menu">
                    <!-- DASHBOARD -->
                    <a href="/admin/dashboard" class="menu-link">
                        <i class="fa-solid fa-house"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="/admin/produk" class="menu-link">
                        <i class="fa-solid fa-gamepad"></i>
                        <span>Kelola Produk</span>
                    </a>

                    <a href="/admin/user" class="menu-link">
                        <i class="fa-solid fa-users"></i>
                        <span>Kelola Akun</span>
                    </a>

                    <a href="/admin/laporan" class="menu-link active">
                        <i class="fa-solid fa-chart-column"></i>
                        <span>Laporan</span>
                    </a>

                    <a href="/admin/pesanan" class="menu-link">
                        <i class="fa-solid fa-receipt"></i>
                        <span>Pesanan</span>
                    </a>
                </nav>

                <a href="/index" class="logout-link sidebar-logout">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Keluar</span>
                </a>
            </aside>

            <main class="admin-content">
                <section class="page-heading">
                    <h1>Laporan Aktivitas</h1>
                    <p>
                        Kelola, lihat, dan unduh laporan aktivitas NEXAKUN mulai dari pendapatan, riwayat transaksi,
                        pertumbuhan pengguna, hingga perputaran produk akun game.
                    </p>
                </section>

                <section class="section-header">
                    <h2 class="section-title">
                        <i class="fa-solid fa-folder-open"></i> Pilih Jenis Laporan
                        @if (!empty($tanggalFilter))
                        <small style="font-size: 13px; color: #058CFB; margin-left: 8px;">(Filter: {{ $tanggalCetak }})</small>
                        @endif
                    </h2>

                    <div class="toolbar-actions">
                        @if (!empty($tanggalFilter))
                        <a href="/admin/laporan" class="btn-today inactive" title="Tampilkan Semua Waktu" style="text-decoration:none;">
                            <i class="fa-solid fa-rotate-left"></i>
                            <span>Semua</span>
                        </a>
                        @endif

                        <button type="button" class="btn-today {{ ($tanggalFilter ?? '') === now()->toDateString() ? '' : 'inactive' }}"
                            id="btnToday" title="Lihat Laporan Hari Ini">
                            <i class="fa-regular fa-calendar-check"></i>
                            <span>Hari Ini</span>
                        </button>

                        <label class="date-picker-box" title="Pilih Tanggal Spesifik">
                            <i class="fa-regular fa-calendar"></i>
                            <input type="date" id="reportDatePicker" value="{{ $tanggalFilter ?? '' }}">
                        </label>

                        <button type="button" class="btn-print" onclick="window.print()" title="Cetak Rekap Laporan">
                            <i class="fa-solid fa-print"></i>
                            <span>Cetak</span>
                        </button>

                        <label class="search-box">
                            <input type="search" id="reportSearch" placeholder="Cari Aktivitas Laporan...">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </label>
                    </div>
                </section>

                <section class="report-grid" id="reportGrid">
                    <div class="report-card">
                        <div class="report-card-top">
                            <div class="report-icon-box icon-revenue">
                                <i class="fa-solid fa-money-bill-trend-up"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="report-card-title">Laporan Pendapatan</h3>
                            <div class="report-stat-value">{{ $pendapatanFormatted }}</div>
                        </div>
                        <div class="report-card-footer">
                            <button type="button" class="btn-card-view"
                                onclick="openReportModal('Laporan Pendapatan', 'Rekap pemasukan dan komisi transaksi marketplace', '{{ $pendapatanFormatted }}', '{{ $jmlTransaksiSelesai }} Transaksi Berhasil', '{{ $tanggalCetak }}')">
                                Lihat Laporan <i class="fa-solid fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>

                    <div class="report-card">
                        <div class="report-card-top">
                            <div class="report-icon-box icon-transactions">
                                <i class="fa-solid fa-receipt"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="report-card-title">Laporan Transaksi</h3>
                            <div class="report-stat-value">{{ $jmlTransaksi }} Transaksi</div>
                        </div>
                        <div class="report-card-footer">
                            <button type="button" class="btn-card-view"
                                onclick="openReportModal('Laporan Transaksi', 'Data volume dan status seluruh pesanan marketplace', '{{ $jmlTransaksi }} Total Transaksi', '{{ $jmlTransaksiSelesai }} Selesai', '{{ $tanggalCetak }}')">
                                Lihat Laporan <i class="fa-solid fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>

                    <div class="report-card">
                        <div class="report-card-top">
                            <div class="report-icon-box icon-users">
                                <i class="fa-solid fa-users"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="report-card-title">Laporan Pengguna</h3>
                            <div class="report-stat-value">{{ $jmlPengguna }} Pengguna</div>
                        </div>
                        <div class="report-card-footer">
                            <button type="button" class="btn-card-view"
                                onclick="openReportModal('Laporan Pengguna', 'Data demografi pengguna aktif, pembeli, dan penjual', '{{ $jmlPengguna }} Pengguna Terdaftar', '{{ $jmlPenjual }} Toko Terverifikasi', '{{ $tanggalCetak }}')">
                                Lihat Laporan <i class="fa-solid fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>

                    <div class="report-card">
                        <div class="report-card-top">
                            <div class="report-icon-box icon-products">
                                <i class="fa-solid fa-gamepad"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="report-card-title">Laporan Produk</h3>
                            <div class="report-stat-value">{{ $jmlProduk }} Akun Game</div>
                        </div>
                        <div class="report-card-footer">
                            <button type="button" class="btn-card-view"
                                onclick="openReportModal('Laporan Produk', 'Statistik inventaris akun game (Free Fire, Mobile Legends, PUBG)', '{{ $jmlProduk }} Akun Terdaftar', '{{ $jmlProdukTerjual }} Terjual', '{{ $tanggalCetak }}')">
                                Lihat Laporan <i class="fa-solid fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>

                </section>

                <div class="table-footer">
                    <span class="table-info" id="reportInfo">Menampilkan 4 berkas laporan rekap</span>
                    <div class="pagination">
                        <button class="page-button current">1</button>
                        <button class="page-button">
                            <i class="fa-solid fa-angles-right"></i>
                        </button>
                    </div>
                </div>

                <footer id="contact">
                    © 2026 NEXAKUN. Platform jual beli akun game.
                </footer>

            </main>

        </div>
        <div class="modal-overlay" id="reportModalOverlay">
            <div class="modal-box">
                <div class="modal-header">
                    <h3 id="modalReportTitle">Detail Ringkasan Laporan</h3>
                    <button type="button" class="modal-close-btn" onclick="closeReportModal()">
                        <i
                            class="fa-solid fa-xmark">
                        </i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="modal-detail-card">
                        <div class="modal-detail-row">
                            <span>Deskripsi:</span>
                            <strong id="modalReportDesc">-</strong>
                        </div>
                        <div class="modal-detail-row">
                            <span>Metrik Utama:</span>
                            <strong id="modalReportMetric" style="color: var(--blue);">-</strong>
                        </div>
                        <div class="modal-detail-row">
                            <span>Statistik Pendukung:</span>
                            <strong id="modalReportSub">-</strong>
                        </div>
                        <div class="modal-detail-row">
                            <span>Tanggal Pembuatan:</span>
                            <strong id="modalReportDate">-</strong>
                        </div>
                        <div class="modal-detail-row">
                            <span>Format Dokumen:</span>
                            <strong>PDF, XLSX, CSV</strong>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="modal-btn secondary" onclick="closeReportModal()">Tutup</button>
                    <button type="button" class="modal-btn primary" onclick="window.print()">
                        <i class="fa-solid fa-print"></i> Cetak Dokumen
                    </button>
                </div>
            </div>
        </div>

        <script>
            // Search Filter Kartu Laporan
            const reportSearch = document.getElementById("reportSearch");
            const reportCards  = [...document.querySelectorAll("#reportGrid .report-card")];
            const reportInfo   = document.getElementById("reportInfo");

            function filterReports() {
                const keyword = reportSearch.value.toLowerCase().trim();
                let count = 0;

                reportCards.forEach(card => {
                    const match = card.textContent.toLowerCase().includes(keyword);
                    card.style.display = match ? "" : "none";
                    if (match) count++;
                });

                if (reportInfo) {
                    reportInfo.textContent = `Menampilkan ${count} berkas laporan rekap`;
                }
            }

            if (reportSearch) {
                reportSearch.addEventListener("input", filterReports);
            }

            const btnToday         = document.getElementById("btnToday");
            const reportDatePicker = document.getElementById("reportDatePicker");

            const now      = new Date();
            const yyyy     = now.getFullYear();
            const mm       = String(now.getMonth() + 1).padStart(2, '0');
            const dd       = String(now.getDate()).padStart(2, '0');
            const todayStr = `${yyyy}-${mm}-${dd}`;

            if (btnToday) {
                btnToday.addEventListener("click", () => {
                    window.location.href = `/admin/laporan?tanggal=${todayStr}`;
                });
            }

            if (reportDatePicker) {
                reportDatePicker.addEventListener("change", (e) => {
                    const selectedDate = e.target.value;
                    if (selectedDate) {
                        window.location.href = `/admin/laporan?tanggal=${selectedDate}`;
                    } else {
                        window.location.href = `/admin/laporan`;
                    }
                });
            }

            const reportModalOverlay = document.getElementById("reportModalOverlay");
            const modalReportTitle   = document.getElementById("modalReportTitle");
            const modalReportDesc    = document.getElementById("modalReportDesc");
            const modalReportMetric  = document.getElementById("modalReportMetric");
            const modalReportSub     = document.getElementById("modalReportSub");
            const modalReportDate    = document.getElementById("modalReportDate");

            function openReportModal(title, desc, metric, sub, date) {
                modalReportTitle.textContent = title;
                modalReportDesc.textContent = desc;
                modalReportMetric.textContent = metric;
                modalReportSub.textContent = sub;
                modalReportDate.textContent = date;
                reportModalOverlay.classList.add("active");
            }

            function closeReportModal() {
                reportModalOverlay.classList.remove("active");
            }

            if (reportModalOverlay) {
                reportModalOverlay.addEventListener("click", (e) => {
                    if (e.target === reportModalOverlay) {
                        closeReportModal();
                    }
                });
            }
        </script>
        <script src="{{ asset('js/admin_tema.js') }}"></script>
        <script src="{{ asset('js/logout-link.js') }}"></script>
    </body>

</html>
