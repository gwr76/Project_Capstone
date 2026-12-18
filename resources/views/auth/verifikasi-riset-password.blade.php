<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.pwa')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NEXAKUN - Verifikasi Reset Password</title>

    <!-- GOOGLE FONTS -->
    <link href="https://fonts.googleapis.com/css?family=Alfa+Slab+One&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Gurajada&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Funnel+Sans&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Braah+One&display=swap" rel="stylesheet">

    <!-- CSS UTAMA -->
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
    <link href="{{ asset('css/verifikasi-riset-password.css') }}" rel="stylesheet">
</head>

<body>

    <!-- =================================
         BACKGROUND HALAMAN UTAMA
    ================================== -->
    <main class="home-page" aria-hidden="true">
        <span class="hero-tagline">
            Skin Dulu<br>
            Skill Kemudian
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
           Tampil keren, dengan penuh gaya. Perjual belikan akun, di NEXAKUN.
        </span>

        <span class="games-section-title">
            Pilih Game Favoritmu
        </span>

        <!-- <div class="games-section-icon"></div> -->
        <div class="game-card-one"></div>
        <div class="game-card-two"></div>
        <div class="game-card-three"></div>
        <div class="game-navigation-arrow-one"></div>
        <div class="game-navigation-arrow-two"></div>
        <div class="game-navigation-arrow-three"></div>
    </main>

    <!-- =================================
         CARD VERIFIKASI RESET PASSWORD
    ================================== -->
    <div class="reset-page-overlay">
        <section class="reset-card" aria-labelledby="resetTitle">

            <!-- JUDUL & SUBJUDUL -->
            <h1 class="reset-title" id="resetTitle">Reset Password</h1>
            <p class="reset-description">Perbarui Password anda!</p>

            <!-- FORM VERIFIKASI -->
            <form id="resetPasswordForm">

                <!-- INPUT EMAIL + TOMBOL DAPATKAN KODE -->
                <label class="reset-email-label" for="resetEmail">
                    Masukan Email
                </label>

                <div class="reset-email-row">
                    <div class="reset-email-container">
                        <input
                            type="email"
                            id="resetEmail"
                            name="email"
                            class="reset-email-input"
                            placeholder="nama@gmail.com"
                            autocomplete="email"
                            required>
                    </div>

                    <button
                        type="button"
                        class="get-code-button"
                        id="getCodeButton">
                        Dapatkan kode
                    </button>
                </div>

                <!-- INPUT KODE VERIFIKASI -->
                <label class="reset-code-label" for="verificationCode">
                    Masukan Kode Verifikasi
                </label>

                <div class="reset-code-container">
                    <input
                        type="text"
                        id="verificationCode"
                        name="otp"
                        class="reset-code-input"
                        placeholder="Kode Verifikasi"
                        maxlength="6"
                        inputmode="numeric"
                        pattern="[0-9]{6}"
                        required>
                </div>

                <!-- TOMBOL VERIFIKASI -->
                <button type="submit" class="verify-reset-button" id="verifyResetBtn">
                    Verifikasi
                </button>

            </form>

            <!-- LINK KEMBALI KE BERANDA -->
            <a href="{{ url('/index') }}" class="reset-back-home">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                    <polyline points="16 17 21 12 16 7" />
                    <line x1="21" y1="12" x2="9" y2="12" />
                </svg>
                <span>Kembali ke Beranda</span>
            </a>

        </section>
    </div>

    <!-- SCRIPT INTERAKSI -->
    <script>
        const getCodeButton = document.getElementById("getCodeButton");
        const resetEmailInput = document.getElementById("resetEmail");
        const resetPasswordForm = document.getElementById("resetPasswordForm");
        const verifyButton = document.getElementById("verifyResetBtn");
        const otpInput = document.getElementById("verificationCode");

        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        ).content;

        let countdownTimer = null;

        // ===================================
        // KIRIM OTP KE EMAIL
        // ===================================
        getCodeButton.addEventListener("click", async () => {
            if (!resetEmailInput.value || !resetEmailInput.checkValidity()) {
                resetEmailInput.reportValidity();
                return;
            }

            if (countdownTimer) {
                clearInterval(countdownTimer);
            }

            getCodeButton.disabled = true;
            getCodeButton.textContent = "Mengirim...";

            try {
                const response = await fetch(
                    "{{ route('otp.password.send') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": csrfToken
                        },
                        body: JSON.stringify({
                            email: resetEmailInput.value.trim()
                        })
                    }
                );

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || "Gagal mengirim OTP.");
                }

                alert(data.message);

                // Hitung mundur 60 detik untuk mengirim ulang OTP.
                let countdown = 60;

                getCodeButton.textContent = `Kirim ulang (${countdown}s)`;

                countdownTimer = setInterval(() => {
                    countdown--;

                    if (countdown > 0) {
                        getCodeButton.textContent = `Kirim ulang (${countdown}s)`;
                    } else {
                        clearInterval(countdownTimer);
                        countdownTimer = null;

                        getCodeButton.disabled = false;
                        getCodeButton.textContent = "Dapatkan kode";
                    }
                }, 1000);

            } catch (error) {
                alert(error.message);

                getCodeButton.disabled = false;
                getCodeButton.textContent = "Dapatkan kode";
            }
        });

        // ===================================
        // VERIFIKASI OTP
        // ===================================
        resetPasswordForm.addEventListener("submit", async (event) => {
            event.preventDefault();

            if (!resetEmailInput.checkValidity()) {
                resetEmailInput.reportValidity();
                return;
            }

            if (!otpInput.checkValidity()) {
                otpInput.reportValidity();
                return;
            }

            verifyButton.disabled = true;
            verifyButton.textContent = "Memverifikasi...";

            try {
                const response = await fetch(
                    "{{ route('otp.password.verify') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": csrfToken
                        },
                        body: JSON.stringify({
                            email: resetEmailInput.value.trim(),
                            otp: otpInput.value.trim()
                        })
                    }
                );

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || "Verifikasi OTP gagal.");
                }

                alert(data.message);

                window.location.href = data.redirect;

            } catch (error) {
                alert(error.message);

                verifyButton.disabled = false;
                verifyButton.textContent = "Verifikasi";
            }
        });
    </script>

</body>

</html>