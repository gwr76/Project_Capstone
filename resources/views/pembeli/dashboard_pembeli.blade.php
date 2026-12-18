<!DOCTYPE html>
<html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @include('partials.pwa')
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <title>NEXAKUN - Halaman Pembeli</title>

        @include('partials.pembeli-assets')
    </head>

    <body>

        <!-- NAVBAR -->
        <header class="navbar">

            <a href="/pembeli/dashboard" class="brand">
                <img src="{{ asset('images/nexakun.f7192c7104.webp') }}" alt="NEXAKUN" />
            </a>

            <nav class="nav-links">
                <a href="/pembeli/dashboard" class="active">Home</a>
                <a href="#games">Games</a>
                <a href="/about">About</a>
                <a href="/contact">Contact</a>
            </nav>

            <div class="nav-actions" style="position:relative;">


                <button type="button"
                    class="icon-button"
                    id="notificationButton"
                    aria-label="Notifikasi"
                    onclick="toggleNotifMenu(event)"
                    style="position:relative;">

                    <svg viewBox="0 0 24 24">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4" />
                    </svg>

                    <span id="notificationDot"
                        style="display:none; position:absolute; top:5px; right:5px;
                        width:9px; height:9px; background:#FF383C;
                        border:2px solid white; border-radius:50%;">
                        </span>
                    </button>

                    <!-- POPUP NOTIFIKASI -->
                    <div class="notif-dropdown" id="notifDropdown"
                        role="region" aria-label="Notifikasi">

                        <div class="notif-header">
                            <svg class="notif-header-icon" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
                                <path d="M10 21h4"></path>
                            </svg>
                            <h3>Notifikasi</h3>
                        </div>

                        <div class="notif-list" id="notifList"
                            style="max-height:320px; overflow-y:auto;
                            overflow-x:hidden; scrollbar-width:thin;">

                            <div class="notif-item">
                            <p>Memuat notifikasi...</p>
                        </div>
                    </div>

                    <div class="notif-divider"></div>

                    <button type="button" class="notif-logout-btn"
                        onclick="logout(true)">
                        <span>Keluar</span>
                    </button>
                </div>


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
                <img src="{{ asset('images/nexakun.f7192c7104.webp') }}" alt="NEXAKUN" class="welcome-toast-logo">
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
                    @include('partials.install-app')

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
                        <img src="{{ asset('images/free-fire.1e76fae7d3.webp') }}" alt="" loading="lazy" />
                        <span class="game-name">FREE FIRE</span>
                        <span class="arrow">➜</span>
                    </a>

                    <!-- MOBILE LEGENDS -->
                    <a href="{{ url('/produk/ML') }}" class="game-card mobilelegends">
                        <img src="{{ asset('images/mobile-legends.98dcbffb98.webp') }}" alt="" loading="lazy" />
                        <span class="game-name">MOBILE LEGENDS</span>
                        <span class="arrow">➜</span>
                    </a>

                    <!-- PUBG -->
                    <a href="{{ url('/produk/PUBG') }}" class="game-card pubg">
                        <img src="{{ asset('images/pubg.d8d2938ea2.webp') }}" alt="" loading="lazy" />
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
        <script src="{{ asset('js/auth.js') }}?v={{ filemtime(public_path('js/auth.js')) }}"></script>

        <!-- JAVASCRIPT DASHBOARD -->
        <script>
            // NOTIFIKASI SELAMAT DATANG PEMBELI
            document.addEventListener("DOMContentLoaded", function () {
                const welcomeToast      = document.getElementById("welcomeToast");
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
            const profileMenu   = document.getElementById("profileMenu");

            profileButton.addEventListener("click", function (event) {
                event.stopPropagation();

                const notif = document.getElementById("notifDropdown");

                if (notif) {
                    notif.classList.remove("show");
                }

                profileMenu.classList.toggle("show");
            });

            document.addEventListener("click", function (event) {
                if (!event.target.closest(".nav-actions")) {
                    profileMenu.classList.remove("show");

                    const notif = document.getElementById("notifDropdown");
                    if (notif) {
                        notif.classList.remove("show");
                    }
                }
            });

            // LOGOUT
            // LOGOUT
            document.getElementById("logoutButton").addEventListener("click", async function () {

                await logout(true);

            });



            // ======================================
            // NOTIFIKASI PEMBELI
            // Sama dengan halaman Pesanan Saya
            // ======================================

            function kunciNotifikasiDibaca() {
                const user   = ambilUser() || {};
                const idUser = user.id_user || user.id || 'umum';

                return 'nexakun_notif_dibaca_' + idUser;
            }

            function ambilNotifikasiDibaca() {
                try {
                    return JSON.parse(
                        localStorage.getItem(kunciNotifikasiDibaca()) || '[]'
                    );
                } catch (error) {
                    return [];
                }
            }

            function simpanNotifikasiDibaca(data) {
                localStorage.setItem(
                    kunciNotifikasiDibaca(),
                    JSON.stringify(data)
                );
            }

            function kunciNotifikasi(item) {
                return [
                    item.id_pesanan,
                    item.status_pesanan,
                    item.status_login,
                    new Date(item.tanggal).getTime()
                ].join('-');
            }
            function esc(teks) {
                const d = document.createElement('div');
                d.textContent = teks ?? '';
                return d.innerHTML;
            }

            async function muatNotifikasi(tandaiDibaca = false) {
                const list = document.getElementById('notifList');
                const dot  = document.getElementById('notificationDot');

                if (!list || !dot) return;

                try {
                    const res   = await apiAuth('/pesanan/notifikasi');
                    const hasil = await res.json();

                    if (!res.ok) {
                        list.innerHTML = `
                        <div class="notif-item">
                        <p>Notifikasi tidak dapat dimuat.</p>
                        </div>`;
                        return;
                    }

                    const data        = hasil.data || [];
                    const sudahDibaca = ambilNotifikasiDibaca();

                    if (data.length === 0) {
                        list.innerHTML = `
                        <div class="notif-item">
                        <p>Belum ada notifikasi.</p>
                        </div>`;
                        dot.style.display = 'none';
                        return;
                    }

                    const belumDibaca = data.filter(item =>
                        !sudahDibaca.includes(kunciNotifikasi(item))
                    );

                    dot.style.display =
                    belumDibaca.length > 0 ? 'block' : 'none';

                    list.innerHTML = data.map(item => {
                        const kunci     = kunciNotifikasi(item);
                        const belumBaca = !sudahDibaca.includes(kunci);

                        return `
                        <a href="/pembeli/pesanan"
                        class="notif-item"
                        style="
                        display:block;
                        text-decoration:none;
                        color:inherit;
                        padding:12px;
                        border-bottom:1px solid rgba(255,255,255,.08);
                        ${belumBaca ? 'background:rgba(47,171,38,.10);' : ''}
                        ">

                        <strong style="display:block; color:#FFFFFF;">
                        ${esc(item.judul)}
                        ${belumBaca
                        ? '<span style="color:#FF383C;"> ●</span>'
                        : ''}
                        </strong>

                        <p style="font-size:12px; margin-top:5px;">
                        ${esc(item.pesan)}
                        </p>

                        <small style="font-size:11px; color:#999;">
                        ${esc(item.kode)}
                        </small>

                        </a>
                        `;
                    }).join('');

                    if (tandaiDibaca) {
                        simpanNotifikasiDibaca(
                            data.map(item => kunciNotifikasi(item))
                        );

                        dot.style.display = 'none';
                    }

                } catch (error) {
                    list.innerHTML = `
                    <div class="notif-item">
                    <p>Gagal terhubung ke server.</p>
                    </div>`;
                }
            }

            // Membuka dan menutup popup notifikasi.
            async function toggleNotifMenu(event) {
                event.stopPropagation();

                const notif   = document.getElementById('notifDropdown');
                const profile = document.getElementById('profileMenu');

                if (profile) profile.classList.remove('show');

                if (notif) {
                    notif.classList.toggle('show');

                    if (notif.classList.contains('show')) {
                        await muatNotifikasi(true);
                    }
                }
            }

            // Muat notifikasi ketika Dashboard dibuka atau ditampilkan kembali.
            window.addEventListener('pageshow', function () {
                if (typeof sudahLogin === 'function' && sudahLogin()) {
                    muatNotifikasi();
                }
            });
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
                } else if (query.includes("mobile legends") || query === "ml") {
                    window.location.href = "/produk/ML";
                } else if (query.includes("pubg")) {
                    window.location.href = "/produk/PUBG";
                } else {
                    alert("Game tidak ditemukan. Silakan cari Free Fire, Mobile Legends, atau PUBG.");
                }

            });
        </script>

    </body>

</html>
