<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.pwa')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NEXAKUN - Simpan Password Baru</title>

    <!-- GOOGLE FONTS -->
    <link href="https://fonts.googleapis.com/css?family=Alfa+Slab+One&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Gurajada&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Funnel+Sans&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Braah+One&display=swap" rel="stylesheet">

    <!-- CSS TERPISAH -->
<link href="{{ asset('css/main.css') }}" rel="stylesheet">
<link href="{{ asset('css/simpan-password-baru.css') }}" rel="stylesheet">
</head>
<body>

    <!-- =================================
         BACKGROUND HALAMAN UTAMA
    ================================== -->
    <main class="home-page" aria-hidden="true">
        <span class="hero-tagline">
            Skin First.<br>
            Skill Latter
        </span>

        <nav class="navbar">
            <div class="navbar-background"></div>
            <span class="nav-games">Games</span>
            <span class="nav-about">About</span>
            <span class="nav-contact">Contact</span>
            <span class="nav-home">Home</span>
            <div class="navbar-logo"></div>
        </nav>

        <div class="login-button">
            <div class="login-button-container">
                <div class="login-button-background"></div>
                <span class="login-text">Login</span>
            </div>
        </div>

        <div class="register-button">
            <div class="register-button-container">
                <div class="register-button-background"></div>
                <span class="register-text">Register</span>
            </div>
        </div>

        <div class="hero-image"></div>

        <span class="hero-description">
            Temukan akun game, skin, dan item game favorit,
            dengan aman, cepat, dan terpercaya di NEXAKUN
        </span>

        <div class="search-container">
            <div class="search-background"></div>
            <div class="search-button-background"></div>
            <span class="search-button-text">Cari</span>
            <span class="search-placeholder">
                Cari game, skin, atau akun idaman ....
            </span>
        </div>

        <span class="website-description">
            Look good, die stylish. Trade accounts,
            items, and more at Nexakun.
        </span>

        <span class="games-section-title">
            Pilih Game Favoritmu
        </span>

        <div class="games-section-icon"></div>
        <div class="game-card-one"></div>
        <div class="game-card-two"></div>
        <div class="game-card-three"></div>
        <div class="game-navigation-arrow-one"></div>
        <div class="game-navigation-arrow-two"></div>
        <div class="game-navigation-arrow-three"></div>
    </main>

    <!-- =================================
         CARD SIMPAN PASSWORD BARU
    ================================== -->
    <div class="newpass-page-overlay">
        <section class="newpass-card" aria-labelledby="newpassTitle">

            <!-- LOGO NEXAKUN -->
            <div class="newpass-logo"></div>

            <!-- JUDUL & SUBJUDUL -->
            <h1 class="newpass-title" id="newpassTitle">Reset Password</h1>
            <p class="newpass-description">Perbarui Password anda!</p>

            <!-- FORM PASSWORD BARU -->
            <form id="savePasswordForm"
      method="POST"
      action="{{ route('otp.password.update') }}">
    @csrf

                <!-- PASSWORD BARU -->
                <label class="newpass-label-one" for="newPassword">
                    Password Baru
                </label>

                <div class="newpass-input-container one">
<input
    type="password"
    id="newPassword"
    name="password"
    class="newpass-input"
    placeholder="••••••••"
    minlength="8"
    autocomplete="new-password"
    required>
                    <button
                        type="button"
                        class="toggle-pass-btn"
                        data-target="newPassword"
                        aria-label="Tampilkan atau sembunyikan password baru">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </button>
                </div>

                <!-- ULANGI PASSWORD BARU -->
                <label class="newpass-label-two" for="confirmNewPassword">
                    Ulangi Password Baru
                </label>

                <div class="newpass-input-container two">
<input
    type="password"
    id="confirmNewPassword"
    name="password_confirmation"
    class="newpass-input"
    placeholder="••••••••"
    minlength="8"
    autocomplete="new-password"
    required>
                    <button
                        type="button"
                        class="toggle-pass-btn"
                        data-target="confirmNewPassword"
                        aria-label="Tampilkan atau sembunyikan ulangi password">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </button>
                </div>

                <!-- TOMBOL SIMPAN -->
                <button type="submit" class="save-password-button">
                    Simpan
                </button>

            </form>

            <!-- LINK KEMBALI KE BERANDA -->
            <a href="{{ url('/index') }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                <span>Kembali ke Beranda</span>
            </a>

        </section>
    </div>

    <!-- SCRIPT SHOW/HIDE PASSWORD & VALIDASI SIMPAN -->
    <script>
        document.querySelectorAll(".toggle-pass-btn").forEach((btn) => {
            btn.addEventListener("click", () => {
                const targetInput = document.getElementById(btn.dataset.target);
                if (!targetInput) return;

                const isHidden = targetInput.type === "password";
                targetInput.type = isHidden ? "text" : "password";

                btn.innerHTML = isHidden
                    ? `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                           <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                           <circle cx="12" cy="12" r="3"/>
                       </svg>`
                    : `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                           <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                           <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                           <line x1="1" y1="1" x2="23" y2="23"/>
                       </svg>`;
            });
        });
    </script>

</body>
</html>