
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @include('partials.pwa')

        <title>NEXAKUN - Tentang Kami</title>

        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Gurajada&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Alfa+Slab+One&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Instrument+Sans&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Kokoro&display=swap" rel="stylesheet">

        <!-- CSS -->
        <link rel="stylesheet" href="./css/about.css">
    </head>

    <body>

        <div class="about-page">

            <!-- Navbar -->
            <header class="navbar">

                <div class="navbar-logo">
                    <!-- Logo NEXAKUN -->
                </div>

                <nav class="navbar-menu">
                    <a href="/index">Beranda</a>
                    <a href="/#game">Game</a>
                    <a href="/about" class="active">Tentang Kami</a>
                    <a href="/contact">Kontak</a>
                </nav>

            </header>

            <!-- About Section -->
            <main class="about-content">

                <section class="about-introduction">

                    <h1 class="about-title">Tentang Kami</h1>

                    <p class="about-description">
                        NEXAKUN hadir sebagai solusi utama bagi para gamers
                        di Indonesia untuk bertransaksi akun, item, dan aset
                        digital secara aman, cepat, dan dilindungi oleh sistem
                        Rekber bergaransi penuh.
                    </p>

                </section>

                <!-- Vision and Mission -->
                <section class="vision-mission">

                    <div class="vision-card">

                        <h2 class="section-title">Visi Kami</h2>

                        <p class="section-description">
                            Menyediakan platform jual beli akun game yang aman
                            dan terpercaya.
                        </p>

                    </div>

                    <div class="mission-card">

                        <h2 class="section-title">Misi Kami</h2>

                        <p class="section-description">
                            Memberikan perlindungan maksimal bagi pembeli dan
                            penjual melalui verifikasi identitas yang ketat.
                        </p>

                    </div>

                </section>

                <!-- Why Choose Us -->
                <section class="advantages-section">

                    <h2 class="advantages-title">
                        Mengapa Memilih NEXAKUN?
                    </h2>

                    <div class="advantages-container">

                        <!-- Advantage 1 -->
                        <div class="advantage-card">

                            <div class="advantage-icon"></div>

                            <h3 class="advantage-heading">
                                Garansi Rekber 100%
                            </h3>

                            <p class="advantage-description">
                                Dana pembeli aman tersimpan di sistem Rekber
                                NEXAKUN dan baru diteruskan ke penjual setelah
                                akun diverifikasi sukses oleh pembeli.
                            </p>

                        </div>

                        <!-- Advantage 2 -->
                        <div class="advantage-card">

                            <div class="advantage-icon"></div>

                            <h3 class="advantage-heading">
                                Penjual Terverifikasi KTP
                            </h3>

                            <p class="advantage-description">
                                Semua penjual wajib melewati proses otorisasi
                                dan verifikasi identitas resmi (KTP dan foto
                                selfie) oleh Admin sebelum dapat memasarkan
                                produk.
                            </p>

                        </div>

                        <!-- Advantage 3 -->
                        <div class="advantage-card">

                            <div class="advantage-icon"></div>

                            <h3 class="advantage-heading">
                                Serah Terima Otomatis
                            </h3>

                            <p class="advantage-description">
                                Kredensial akun game dikirim secara instan
                                setelah pembayaran terkonfirmasi, mengurangi
                                waktu tunggu bagi pembeli.
                            </p>

                        </div>

                    </div>

                </section>

            </main>

            <!-- Decorative Elements -->
            <div class="about-decoration decoration-one"></div>
            <div class="about-decoration decoration-two"></div>
            <div class="about-decoration decoration-three"></div>

        </div>


        <!-- FOOTER -->
        <footer id="contact">
            © 2026 NEXAKUN. Platform jual beli akun game.
        </footer>
    </body>
</html>