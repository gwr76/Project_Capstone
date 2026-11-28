<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>NEXAKUN - Halaman Pembeli</title>

    <link href="https://fonts.googleapis.com/css?family=Alfa+Slab+One&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Gurajada&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Funnel+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

   <link rel="stylesheet" href="{{ asset('css/pembeli.css') }}" />
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">

        <a href="pembeli.html" class="brand">
            <img src="{{ asset('images/v341_395.png') }}" alt="NEXAKUN" />
        </a>

        <nav class="nav-links">
            <a href="/index" class="active">Home</a>
            <a href="#games">Games</a>
            <a href="/about">About</a>
            <a href="/contact">Contact</a>
        </nav>

        <div class="nav-actions">

            <button class="icon-button" id="notificationButton" aria-label="Notifikasi">
                <svg viewBox="0 0 24 24">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4" />
                </svg>
            </button>

            <button class="icon-button" id="profileButton" aria-label="Profil">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="7" r="4" />
                    <path d="M4 22v-2a8 8 0 0 1 16 0v2" />
                </svg>
            </button>

            <div class="profile-menu" id="profileMenu">
                <strong>Akun Pembeli</strong>
                <a href="/pembeli/profile">Profil Saya</a>
                <a href="/pembeli/pesanan">Pesanan Saya</a>
                <a href="/penjual/daftar">Daftar Jadi Penjual</a>
                <button id="logoutButton">Keluar</button>
            </div>

        </div>
    </header>

    <!-- NOTIFIKASI SELAMAT DATANG PEMBELI -->
    <div class="welcome-toast" id="welcomeToast" role="status" aria-live="polite">
        <div class="welcome-toast-content">
            <span class="welcome-toast-text">SELAMAT DATANG DI</span>
            <img src="{{ asset('images/v341_395.png') }}" alt="NEXAKUN" class="welcome-toast-logo">
        </div>
        <button type="button" class="welcome-toast-close" id="closeWelcomeToast" aria-label="Tutup notifikasi">
            X
        </button>
    </div>

    <!-- KONTEN UTAMA -->
    <main id="home">

        <!-- HERO SECTION -->
        <section class="hero">

            <div class="hero-copy">

                <h1>
                    Skin Dulu<br>
                    Skill Kemudian
                </h1>

                <p class="description">
                    Temukan akun game, skin, dan item favorit, dengan aman,
                    cepat, dan terpercaya di NEXAKUN
                </p>

                <p class="tagline">
                    Tampil keren, dengan penuh gaya. Perjual belikan akun, di NEXAKUN.
                </p>

                <!-- KOLOM PENCARIAN -->
                <form class="search-box" id="searchForm">

                    <span class="search-icon">
                        <svg viewBox="0 0 24 24">
                            <circle cx="10.8" cy="10.8" r="7.2" />
                            <path d="m16.2 16.2 5 5" />
                        </svg>
                    </span>

                    <input type="search" id="gameSearch" placeholder="Cari game, atau akun idaman ....">

                    <button type="submit">Cari</button>

                </form>

            </div>

            <div class="hero-art"></div>

        </section>

        <!-- PILIH GAME -->
        <section class="games-section" id="games">

            <h2>
                <div class="games-section-icon"></div>
                Pilih Game <span>Favoritmu</span>
            </h2>

            <div class="game-grid">

                <!-- FREE FIRE -->
                <a href="{{ url('/produk/FF') }}" class="game-card freefire">
                    <span class="game-name">FREE FIRE</span>
                    <span class="arrow">➜</span>
                </a>

                <!-- MOBILE LEGENDS -->
                <a href="{{ url('/produk/ML') }}" class="game-card mobilelegends">
                    <span class="game-name">MOBILE LEGENDS</span>
                    <span class="arrow">➜</span>
                </a>

                <!-- PUBG -->
                <a href="{{ url('/produk/PUBG') }}" class="game-card pubg">
    <span class="game-name">PUBG BATTLEGROUNDS</span>
    <span class="arrow">➜</span>
</a>

            </div>
        </section>

        <!-- FOOTER -->
        <footer id="contact">
            © 2026 NEXAKUN. Platform jual beli akun game.
        </footer>

    </main>

    <!-- JAVASCRIPT AUTENTIKASI -->
<script src="{{ asset('js/auth.js') }}"></script>

<!-- JAVASCRIPT DASHBOARD -->
<script>
        // NOTIFIKASI SELAMAT DATANG PEMBELI
        document.addEventListener("DOMContentLoaded", function () {
            const welcomeToast = document.getElementById("welcomeToast");
            const closeWelcomeToast = document.getElementById("closeWelcomeToast");

            if (welcomeToast) {
                setTimeout(function () {
                    welcomeToast.classList.add("show");
                }, 200);

                const autoHideTimer = setTimeout(function () {
                    welcomeToast.classList.remove("show");
                }, 5000);

                closeWelcomeToast.addEventListener("click", function () {
                    clearTimeout(autoHideTimer);
                    welcomeToast.classList.remove("show");
                });
            }
        });

        // PROFILE MENU
        const profileButton = document.getElementById("profileButton");
        const profileMenu = document.getElementById("profileMenu");

        profileButton.addEventListener("click", function (event) {
            event.stopPropagation();
            profileMenu.classList.toggle("show");
        });

        document.addEventListener("click", function (event) {
            if (!event.target.closest(".nav-actions")) {
                profileMenu.classList.remove("show");
            }
        });

        // LOGOUT
        // LOGOUT
document.getElementById("logoutButton").addEventListener("click", async function () {

    await logout(true);

});

        // NOTIFIKASI LONCENG
        document.getElementById("notificationButton").addEventListener("click", function () {
            alert("Belum ada notifikasi baru.");
        });

        // PENCARIAN GAME
        // PENCARIAN GAME
document.getElementById("searchForm").addEventListener("submit", function (event) {

    event.preventDefault();

    const query = document.getElementById("gameSearch").value.trim().toLowerCase();

    if (!query) {
        alert("Masukkan nama game atau item yang ingin dicari.");
        return;
    }

    if (query.includes("free fire") || query === "ff") {
        window.location.href = "/produk/FF";
    }
    else if (query.includes("mobile legends") || query === "ml") {
        window.location.href = "/produk/ML";
    }
    else if (query.includes("pubg")) {
        window.location.href = "/produk/PUBG";
    }
    else {
        alert("Game tidak ditemukan. Silakan cari Free Fire, Mobile Legends, atau PUBG.");
    }

});
    </script>

</body>

</html>