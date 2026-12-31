<!DOCTYPE html>
<html lang="id">

    <head>
        <!-- admin_tema -->
        <script>
            const savedAdminTheme = localStorage.getItem("admin-theme") || "dark";
            document.documentElement.setAttribute("data-theme", savedAdminTheme);
        </script> 

        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @include('partials.pwa')
        <meta name="csrf-token" content="{{ csrf_token() }}" />

        <title>NEXAKUN - Admin Dashboard</title>

        <link href="https://fonts.googleapis.com/css?family=Alfa+Slab+One&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Gurajada&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Funnel+Sans&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Coda+Caption&display=swap" rel="stylesheet">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

        <link rel="stylesheet" href="{{ asset('css/admin_dashboard.css') }}">
        <!-- admin_tema -->
        <link rel="stylesheet" href="{{ asset('css/admin_tema.css') }}">
    </head>

    <body>

        <div class="admin-dashboard">

            <header class="admin-header">

<a href="/admin/dashboard" class="brand">
    <img src="{{ asset('images/v341_395.png') }}"
         class="logo-dark" alt="NEXAKUN">

    <img src="{{ asset('images/v341_395_light.png') }}"
         class="logo-light" alt="NEXAKUN">
</a>

<div class="header-actions">

    <!-- TOMBOL UBAH TEMA --> 
    <button
        type="button"
        class="theme-button"
        id="themeToggle"
        aria-label="Ubah tema"
        title="Ubah tema"
    >
        <i class="fa-solid fa-sun" id="themeIcon"></i>
    </button>

    <!-- TOMBOL NOTIFIKASI -->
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

                    <a href="/admin/dashboard" class="menu-link active">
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

                    <a href="/admin/laporan" class="menu-link">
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

                <section class="welcome-section">

                    <div class="welcome-background"></div>

                    <div class="welcome-text">

                        <h1>Selamat Datang, Admin!</h1>

                        <h2>Kelola NEXAKUN, Lebih Mudah.</h2>

                        <p>
                            Pantau transaksi, kelola akun game, dan pastikan
                            setiap aktivitas marketplace berjalan aman,
                            cepat, dan terpercaya.
                        </p>

                    </div>

                </section>

                <section class="dashboard-summary">

                    <div class="summary-card">

                        <h3>Data Penjual</h3>

                        <p class="summary-number">{{ $dataPenjual ?? 0 }}</p>

                        <span class="summary-status warning">
                            Belum validasi
                        </span>

                    </div>

                    <div class="summary-card">

                        <h3>Total Pengguna</h3>

                        <p class="summary-number">{{ $totalPengguna ?? 0 }}</p>

                        <span class="summary-status success">
                            Pengguna aktif NEXAKUN
                        </span>

                    </div>

                    <div class="summary-card">

                        <h3>Total Produk Aktif</h3>

                        <p class="summary-number">{{ $totalProdukAktif ?? 0 }}</p>

                        <span class="summary-status light">
                            Tampil di marketplace
                        </span>

                    </div>

                </section>

                <footer id="contact">
                    © 2026 NEXAKUN. Platform jual beli akun game.
                </footer>

            </main>

        </div>

        <script>
            const menuLinks = document.querySelectorAll(".menu-link");

            const currentPage = window.location.pathname
                .split("/")
                .pop();

            menuLinks.forEach(link => {
                const linkPage = link.getAttribute("href")
                    .split("/")
                    .pop();

                if (linkPage === currentPage) {
                    link.classList.add("active");
                } else {
                    link.classList.remove("active");
                }
            });
        </script>

        <script src="{{ asset('js/admin_tema.js') }}"></script> 
        <script src="{{ asset('js/logout-link.js') }}"></script>
    </body>

</html>