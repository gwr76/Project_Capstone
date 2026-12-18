<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @include('partials.pwa')
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>NEXAKUN - Home</title>

    @include('partials.pembeli-assets')
    @php($loginCss = asset('css/login.css') . '?v=' . filemtime(public_path('css/login.css')))
    <link rel="preload" as="style" href="{{ $loginCss }}" onload="this.onload=null;this.rel='stylesheet'" />
    <noscript><link rel="stylesheet" href="{{ $loginCss }}" /></noscript>

    <style>
      /* Keep modal content hidden until login.css is applied. */
      .login-overlay, .register-overlay, .success-overlay {
        display: none;
      }

      footer#contact {
        padding: 20px 4%;
        background: #080D17;
        border-top: 1px solid rgba(255, 255, 255, 0.07);
        text-align: center;
        color: #918F8F;
        font-size: 13px;
        font-family: '42dot Sans', sans-serif;
        margin-top: auto;
      }

      .auth-nav-buttons {
        display: flex;
        align-items: center;
        gap: 12px;
      }

      .btn-nav-auth {
        height: 36px;
        padding: 0 20px;
        border: none;
        border-radius: 8px;
        background: #058cfb;
        color: #ffffff;
        font-family: "Gurajada", "Funnel Sans", sans-serif;
        font-size: 24px;
        line-height: 1;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition:
        background 0.2s ease,
        transform 0.15s ease;
      }

      .btn-nav-auth:hover {
        background: #006dc5;
        transform: translateY(-1px);
      }

      #games {
        scroll-margin-top: 80px;
      }

      .games-section-icon {
        width: 34px;
        height: 34px;
        background-image: url("../public/assets/v270_374.png");
        background-repeat: no-repeat;
        background-position: center;
        background-size: contain;
        flex-shrink: 0;
      }
    </style>
  </head>

  <body>
    <header class="navbar">
      <a href="/index" class="brand">
        <img src="{{ asset('images/nexakun.f7192c7104.webp') }}" alt="NEXAKUN" />
      </a>

      <nav class="nav-links">
        <a href="/index" class="active">Beranda</a>
        <a href="#games">Game</a>
        <a href="/about">Tentang Kami</a>
        <a href="/contact">Kontak</a>
      </nav>

      <div class="auth-nav-buttons">
        <button type="button" class="btn-nav-auth" id="openLogin">Login</button>
        <button type="button" class="btn-nav-auth" id="openRegister">
          Register
        </button>
      </div>

      <div class="nav-actions" id="navActions" style="display: none">
        <button type="button" class="icon-button" id="btnNotif" aria-label="Notifikasi">
          <svg viewBox="0 0 24 24">
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/>
            <path d="M13.7 21a2 2 0 0 1-3.4 0"/>
          </svg>
        </button>

        <button type="button" class="icon-button" id="btnProfil" aria-label="Profil">
          <svg viewBox="0 0 24 24">
            <circle cx="12" cy="8" r="4"/>
            <path d="M4 21a8 8 0 0 1 16 0"/>
          </svg>
        </button>

        <div class="profile-menu" id="notifMenu">
          <strong>Notifikasi</strong>
          <span style="color: #918f8f; font-size: 14px; padding: 8px 10px">Belum ada notifikasi</span>
        </div>

        <div class="profile-menu" id="profilMenu">
          <strong id="profilEmail" style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap">Akun Pembeli</strong>
          <a href="/pembeli/profil" data-menu="profil">Profil Saya</a>
          <a href="/pembeli/pesanan" data-menu="pesanan">Pesanan Saya</a>
          <a href="/pembeli/daftarjadipenjual" data-menu="penjual" id="menuDaftarPenjual">Daftar Jadi Penjual</a>
          <button type="button" id="btnLogout">Keluar</button>
        </div>
      </div>
    </header>

    <main id="home">
      <section class="hero">
        <div class="hero-copy">
          <h1>
            Skin Dulu<br />
            Skill Kemudian
          </h1>

          <p class="description">
            Temukan akun game, skin, dan item favorit, dengan aman, cepat, dan
            terpercaya di NEXAKUN
          </p>

          <p class="tagline">
            Tampil keren, dengan penuh gaya. Perjual belikan akun, di NEXAKUN.
          </p>

          <form class="search-box" id="searchForm">
            <span class="search-icon">
              <svg viewBox="0 0 24 24">
                <circle cx="10.8" cy="10.8" r="7.2" />
                <path d="m16.2 16.2 5 5" />
              </svg>
            </span>

            <input
              type="search"
              id="gameSearch"
              placeholder="Cari game, atau akun idaman ...."
            />

            <button type="submit">Cari</button>
          </form>
          @include('partials.install-app')
        </div>

        <div class="hero-art"></div>
      </section>

      <section class="games-section" id="games">
        <h2>
          <div class="games-section-icon"></div>
          Pilih Game <span>Favoritmu</span>
        </h2>

        <div class="game-grid">
          <a href="/produk/FF"
            class="game-card freefire"
            data-login-required>
            <img src="{{ asset('images/free-fire.1e76fae7d3.webp') }}" alt="" loading="lazy" />
            <span class="game-name">FREE FIRE</span>
            <span class="arrow">➜</span>
          </a>

          <a href="/produk/ML"
            class="game-card mobilelegends"
            data-login-required>
            <img src="{{ asset('images/mobile-legends.98dcbffb98.webp') }}" alt="" loading="lazy" />
            <span class="game-name">MOBILE LEGENDS</span>
            <span class="arrow">➜</span>
          </a>

          <a href="/produk/PUBG"
            class="game-card pubg"
            data-login-required>
            <img src="{{ asset('images/pubg.d8d2938ea2.webp') }}" alt="" loading="lazy" />
            <span class="game-name">PUBG BATTLEGROUNDS</span>
            <span class="arrow">➜</span>
          </a>
        </div>

        <footer id="contact">
          © 2026 NEXAKUN. Platform jual beli akun game.
        </footer>
      </main>

      <div class="login-overlay" id="loginOverlay" aria-hidden="true">
        <section
          class="login-modal"
          id="loginModal"
          role="dialog"
          aria-modal="true"
          aria-labelledby="loginTitle"
        >
          <button
            type="button"
            class="close-login"
            id="closeLogin"
            aria-label="Tutup Login"
          >
            &times;
          </button>

          <div class="login-logo"></div>
          <h2 class="login-title" id="loginTitle">Masuk</h2>
          <p class="login-description">
            Silakan masukkan akun Anda untuk melanjutkan
          </p>

          <!-- LOGIN FORM -->
          <form id="loginForm">
            <label class="email-label" for="loginEmail"> Email </label>

            <div class="email-input-container">
              <input
                type="email"
                id="loginEmail"
                class="email-input"
                placeholder="nama@gmail.com"
                autocomplete="email"
                required
              />
            </div>

            <label class="password-label" for="loginPassword"> Password </label>

            <div class="password-input-container">
              <input
                type="password"
                id="loginPassword"
                class="password-input"
                placeholder="Masukkan password"
                autocomplete="current-password"
                required
              />
            </div>

            <a
              href="./verifikasi-riset-password.html"
              class="forgot-password-link"
              id="forgotPassword"
            >
              Lupa kata sandi?
            </a>

            <button type="submit" class="submit-login-button">
              <span class="submit-login-text"> ➜ Masuk </span>
            </button>
          </form>

          <p class="register-login-text">
            Belum punya akun?
            <a href="#" class="register-login-link" id="openRegisterFromLogin">
              Daftar Sekarang
            </a>
          </p>

          <button type="button" class="back-home-button" id="backHome">
            Kembali ke Beranda
          </button>
        </section>
      </div>

      <div class="register-overlay" id="registerOverlay" aria-hidden="true">
        <section
          class="register-modal"
          role="dialog"
          aria-modal="true"
          aria-labelledby="registerTitle"
        >
          <button
            type="button"
            class="close-register"
            id="closeRegister"
            aria-label="Tutup Register"
          >
            &times;
          </button>

          <div class="register-logo"></div>

          <h2 class="register-title" id="registerTitle">Daftar</h2>

          <p class="register-description">
            Mulai jual beli akun dan item game sekarang
          </p>

          <form id="registerForm">
            <label class="register-email-label" for="registerEmail">
              Email
            </label>

            <div class="register-email-container">
              <input
                type="email"
                id="registerEmail"
                class="register-email-input"
                placeholder="nama@gmail.com"
                autocomplete="email"
                required
              />
            </div>

            <label class="register-password-label" for="registerPassword">
              Password
            </label>

            <div class="register-password-container">
              <input
                type="password"
                id="registerPassword"
                class="register-password-input"
                placeholder="Masukkan password"
                minlength="6"
                autocomplete="new-password"
                required
              />

              <button
                type="button"
                class="toggle-register-password"
                id="toggleRegisterPassword"
                aria-label="Tampilkan password"
              >
                ◎
              </button>
            </div>

            <label class="register-terms-container">
              <input type="checkbox" id="agreeTerms" required />
              <span>
                Saya menyetujui
                <a href="#" id="openTerms" class="terms-link">Syarat &amp; Ketentuan</a>
                NEXAKUN
              </span>
            </label>

            <!-- POP UP SYARAT & KETENTUAN -->
            <div class="terms-overlay" id="termsOverlay" aria-hidden="true">
              <div class="terms-modal" role="dialog" aria-modal="true" aria-labelledby="termsTitle">
                <div class="terms-header">
                  <h2 id="termsTitle">Syarat &amp; Ketentuan NEXAKUN</h2>
                  <button type="button" class="terms-close" id="closeTerms" aria-label="Tutup">&times;</button>
                </div>

                <div class="terms-body">
                  <p class="terms-intro">
                    Selamat datang di NEXAKUN, platform marketplace berbasis web yang menyediakan
                    layanan jual beli akun game. Dengan melakukan registrasi dan menggunakan layanan
                    NEXAKUN, Anda dianggap telah membaca, memahami, dan menyetujui seluruh syarat
                    dan ketentuan berikut.
                  </p>

                  <h3>1. Ketentuan Umum</h3>
                  <ol>
                    <li>Pengguna wajib memberikan informasi yang benar, lengkap, dan sesuai dengan identitas saat melakukan registrasi.</li>
                    <li>Setiap pengguna bertanggung jawab atas keamanan akun dan informasi login miliknya.</li>
                    <li>Pengguna dilarang menggunakan NEXAKUN untuk kegiatan yang melanggar hukum.</li>
                  </ol>

                  <h3>2. Ketentuan Akun Pengguna</h3>
                  <ol>
                    <li>Pengguna wajib menjaga kerahasiaan email dan kata sandi akun.</li>
                    <li>Pengguna bertanggung jawab atas seluruh aktivitas yang dilakukan melalui akunnya.</li>
                    <li>Pengguna dilarang membuat akun dengan informasi palsu atau menggunakan identitas orang lain tanpa izin.</li>
                    <li>NEXAKUN berhak membatasi atau menangguhkan akun yang terbukti melakukan pelanggaran terhadap ketentuan platform.</li>
                  </ol>

                  <h3>3. Ketentuan Pembeli</h3>
                  <ol>
                    <li>Pembeli wajib membaca informasi produk dan detail akun game sebelum melakukan pembelian.</li>
                    <li>Pembeli wajib melakukan pembayaran sesuai dengan nominal yang tertera pada halaman transaksi.</li>
                    <li>Pembeli wajib memastikan bahwa informasi pembayaran yang diberikan sudah benar.</li>
                    <li>Pembeli diharapkan melakukan pemeriksaan terhadap akun yang diterima setelah proses pengiriman selesai.</li>
                    <li>Pembeli dapat menghubungi admin apabila mengalami kendala dalam proses transaksi atau penerimaan akun.</li>
                  </ol>

                  <h3>4. Ketentuan Penjual</h3>
                  <ol>
                    <li>Penjual wajib melengkapi informasi yang diperlukan untuk mengajukan akun sebagai penjual.</li>
                    <li>Penjual wajib memberikan informasi produk dan detail akun game secara benar dan sesuai kondisi sebenarnya.</li>
                    <li>Penjual harus memiliki hak atau izin untuk menjual akun game yang ditawarkan.</li>
                    <li>Penjual dilarang menjual akun hasil penipuan, pencurian, atau aktivitas ilegal lainnya.</li>
                    <li>Produk yang diunggah akan melalui proses pemeriksaan dan verifikasi oleh admin sebelum ditampilkan kepada pembeli.</li>
                    <li>Penjual bertanggung jawab atas keakuratan informasi akun yang diberikan untuk proses transaksi.</li>
                  </ol>

                  <h3>5. Ketentuan Transaksi dan Pembayaran</h3>
                  <ol>
                    <li>Setiap transaksi wajib dilakukan melalui sistem pembayaran yang disediakan oleh NEXAKUN.</li>
                    <li>Pembeli wajib memastikan nominal pembayaran sesuai dengan total transaksi.</li>
                    <li>Transaksi akan diproses setelah pembayaran berhasil diverifikasi oleh admin.</li>
                    <li>NEXAKUN berhak menunda atau membatalkan transaksi apabila ditemukan ketidaksesuaian data pembayaran atau indikasi kecurangan.</li>
                    <li>Pengiriman informasi akun kepada pembeli dilakukan setelah pembayaran dan data akun berhasil diverifikasi.</li>
                  </ol>

                  <h3>6. Keamanan dan Privasi</h3>
                  <ol>
                    <li>NEXAKUN berupaya menjaga keamanan informasi pribadi pengguna yang tersimpan dalam sistem.</li>
                    <li>Informasi pribadi pengguna tidak diperbolehkan digunakan untuk tujuan yang merugikan pengguna.</li>
                    <li>Pengguna bertanggung jawab menjaga keamanan informasi akun dan tidak membagikannya kepada pihak yang tidak berkepentingan.</li>
                    <li>Data pengguna dapat digunakan untuk keperluan pengelolaan akun, pemrosesan transaksi, dan peningkatan layanan NEXAKUN.</li>
                  </ol>

                  <h3>7. Larangan Penggunaan</h3>
                  <p>Pengguna dilarang:</p>
                  <ol>
                    <li>Melakukan penipuan atau manipulasi transaksi.</li>
                    <li>Mengunggah produk dengan informasi palsu atau menyesatkan.</li>
                    <li>Menggunakan NEXAKUN untuk aktivitas ilegal.</li>
                    <li>Mengakses atau mencoba merusak sistem tanpa izin.</li>
                    <li>Mengganggu aktivitas pengguna lain atau operasional platform.</li>
                  </ol>

                  <h3>8. Perubahan Syarat dan Ketentuan</h3>
                  <p>
                    NEXAKUN berhak memperbarui syarat dan ketentuan sewaktu-waktu sesuai kebutuhan
                    pengembangan platform. Perubahan akan diinformasikan melalui platform NEXAKUN.
                  </p>

                  <h3>9. Persetujuan Pengguna</h3>
                  <p>Dengan mencentang kotak persetujuan saat melakukan registrasi, pengguna menyatakan bahwa:</p>
                  <ol>
                    <li>Saya telah membaca dan memahami seluruh syarat dan ketentuan NEXAKUN.</li>
                    <li>Saya bersedia mematuhi seluruh aturan yang berlaku selama menggunakan layanan NEXAKUN.</li>
                    <li>Saya memahami bahwa pelanggaran terhadap ketentuan dapat mengakibatkan pembatasan atau penangguhan akun.</li>
                  </ol>
                </div>

                <div class="terms-footer">
                  <button type="button" class="terms-btn terms-btn-secondary" id="termsCloseBtn">Tutup</button>
                  <button type="button" class="terms-btn terms-btn-primary" id="termsAgreeBtn">Saya Setuju</button>
                </div>
              </div>
            </div>
            <button type="submit" class="register-submit-button">
              ♙ Daftar Sekarang
            </button>
          </form>

          <p class="register-login-text">
            Sudah punya akun?
            <a href="#" class="register-login-link" id="loginFromRegister">
              Masuk
            </a>
          </p>

          <button type="button" class="register-back-home" id="backHomeRegister">
            ↩ Kembali ke Beranda
          </button>
        </section>
      </div>

      <div class="success-overlay" id="successOverlay" aria-hidden="true">
        <div class="success-modal">
          <div class="success-icon">✓</div>

          <h2>Pendaftaran Berhasil!</h2>

          <p>Akun NEXAKUN kamu berhasil dibuat. Silakan login untuk melanjutkan.</p>

          <button type="button" class="continue-dashboard" id="continueDashboard">
            Login Sekarang
          </button>
        </div>
      </div>

      <script defer src="{{ asset('js/auth.js') }}?v={{ filemtime(public_path('js/auth.js')) }}"></script>
      <script defer src="{{ asset('js/login.js') }}?v={{ filemtime(public_path('js/login.js')) }}"></script>
      <script defer src="{{ asset('js/register.js') }}?v={{ filemtime(public_path('js/register.js')) }}"></script>

      <script>
        document.addEventListener("DOMContentLoaded", function () {
          const HALAMAN_GAME = {
            ff: "/produk/FF",
            ml: "/produk/ML",
            pubg: "/produk/PUBG",
          };

          function cariGame(query) {
            if (query.includes("free fire") || query === "ff") return HALAMAN_GAME.ff;
            if (query.includes("mobile legends") || query === "ml") return HALAMAN_GAME.ml;
            if (query.includes("pubg")) return HALAMAN_GAME.pubg;
            return null;
          }

          document.querySelectorAll("[data-login-required]").forEach(function (card) {
            card.addEventListener("click", function (event) {
              if (typeof sudahLogin === "function" && sudahLogin()) return;

              event.preventDefault();
              alert("Silakan login terlebih dahulu untuk mengakses fitur ini.");
              if (typeof showLogin === "function") showLogin();
            });
          });

          document.getElementById("searchForm").addEventListener("submit", function (event) {
            event.preventDefault();

            const query = document.getElementById("gameSearch").value.trim().toLowerCase();

            if (!query) {
              alert("Masukkan nama game atau item yang ingin dicari.");
              return;
            }

            const tujuan = cariGame(query);

            if (!tujuan) {
              alert("Game tidak ditemukan. Silakan cari Free Fire, Mobile Legends, atau PUBG.");
              return;
            }

            if (typeof sudahLogin === "function" && sudahLogin()) {
              window.location.href = tujuan;
            } else {
              alert("Silakan login terlebih dahulu untuk mengakses fitur ini.");
              if (typeof showLogin === "function") showLogin();
            }
          });

          const navLinks = document.querySelectorAll(".nav-links a");
          navLinks.forEach(function (link) {
            link.addEventListener("click", function () {
              navLinks.forEach(function (item) {
                item.classList.remove("active");
              });
              this.classList.add("active");
            });
          });

        });
      </script>
    </body>
  </html>
