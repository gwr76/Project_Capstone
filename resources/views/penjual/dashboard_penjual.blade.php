<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>NEXAKUN - Beranda Penjual</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Alfa+Slab+One&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Gurajada&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Funnel+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Coda+Caption:wght@800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=42dot+Sans&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/penjual_layout.css') }}">
</head>

<body>
    @php
        $namaToko = $namaToko ?? 'Aldonesia TZY';
        $pendingValidasiCount = $pendingValidasiCount ?? 0;
        $akunAktifCount = $akunAktifCount ?? 0;
        $akunTerjualCount = $akunTerjualCount ?? 0;
        $pendapatanBulanIni = $pendapatanBulanIni ?? 0;
        $notifCount = $notifCount ?? 0;
        $bulanLabel = now()->translatedFormat('F Y');
    @endphp

    <div class="penjual-dashboard">

        <!-- HEADER -->
        <header class="penjual-header">

            <!-- LOGO -->
            <a href="/penjual/dashboard" class="header-logo" aria-label="NEXAKUN"></a>

            <!-- NOTIFICATION -->
            <a href="/penjual/notifikasi_penjual" class="notification-button" aria-label="Notifikasi">
    <i class="fa-solid fa-bell" style="color:var(--blue);"></i>

    @if (($notifCount ?? 0) > 0)
        <span class="notification-dot"></span>
    @endif
</a>

        </header>

        <!-- SIDEBAR -->
        <aside class="penjual-sidebar">

            <nav class="sidebar-menu">

                <!-- DASHBOARD -->
                <a href="/penjual/dashboard" class="menu-link active">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>

                <!-- KELOLA PRODUK -->
                <a href="/penjual/daftar_produk" class="menu-link">
                    <i class="fa-solid fa-gamepad"></i>
                    <span>Kelola Produk</span>
                </a>

                <!-- LAPORAN -->
                <a href="/penjual/laporan" class="menu-link">
                    <i class="fa-solid fa-receipt"></i>
                    <span>Laporan</span>
                </a>

                <!-- PROFIL SAYA -->
                <a href="/penjual/profile_penjual" class="menu-link">
                    <i class="fa-solid fa-user-circle"></i>
                    <span>Profil Saya</span>
                </a>

            </nav>

            <!-- KELUAR -->
            <a href="/index" class="logout-link sidebar-logout">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Keluar</span>
            </a>

        </aside>

        <!-- MAIN CONTENT -->
        <main class="penjual-content">

            <!-- WELCOME SECTION -->
            <section class="welcome-section">

                <div class="welcome-background"></div>

                <div class="welcome-text">

                    <h1>Selamat Datang,<br>{{ $namaToko }}</h1>

                    <h2>Kelola NEXAKUN, Lebih Mudah.</h2>

                    <p>
                        Pantau transaksi, kelola akun game, dan pastikan setiap
                        aktivitas marketplace berjalan aman, cepat, dan terpercaya.
                    </p>

                </div>

            </section>

            <!-- TOMBOL POSTING AKUN GAME BARU -->
            <div class="action-posting-wrap">
                <a href="/penjual/upload_produk" class="btn-posting">
                    <i class="fa-solid fa-plus"></i>
                    <span>Posting Akun Game Baru</span>
                </a>
            </div>

            <!-- SUMMARY STATS -->
            <section class="dashboard-summary">

                <!-- PENDING VALIDASI ADMIN -->
                <div class="summary-card">
                    <h3>Pending Validasi Admin</h3>
                    <p class="summary-number" id="dashPendingCount">{{ $pendingValidasiCount }}</p>
                    <span class="summary-status warning">
                        Menunggu otorisasi admin
                    </span>
                </div>

                <!-- AKUN AKTIF -->
                <div class="summary-card">
                    <h3>Akun Aktif</h3>
                    <p class="summary-number" id="dashActiveCount">{{ $akunAktifCount }}</p>
                    <span class="summary-status primary">
                        Tampil di marketplace
                    </span>
                </div>

                <!-- TOTAL AKUN TERJUAL -->
                <div class="summary-card">
                    <h3>Total Akun Terjual</h3>
                    <p class="summary-number" id="dashSoldCount">{{ $akunTerjualCount }}</p>
                    <span class="summary-status success">
                        Transaksi sukses
                    </span>
                </div>

                <!-- PENDAPATAN -->
                <div class="summary-card">
                    <h3>Pendapatan</h3>
                    <p class="summary-number" id="dashRevenueValue" style="font-size: 28px; color: #2FAB26;">
                        Rp {{ number_format((float) $pendapatanBulanIni, 0, ',', '.') }}
                    </p>
                    <span class="summary-status muted" id="dashRevenueNote">
                        Pendapatan {{ $bulanLabel }}
                    </span>
                </div>

            </section>

            <!-- FOOTER -->
            <footer id="contact">
                © 2026 NEXAKUN. Platform jual beli akun game.
            </footer>

        </main>

    </div>

    <script src="{{ asset('js/logout-link.js') }}"></script>
</body>

</html>