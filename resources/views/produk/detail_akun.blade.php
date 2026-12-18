<!DOCTYPE html>
<html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @include('partials.pwa')
        <title>NEXAKUN - Detail Akun Game</title>

        <link href="https://fonts.googleapis.com/css?family=Alfa+Slab+One&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Gurajada&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Funnel+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <link rel="stylesheet" href="{{ asset('css/detail_akun.css') }}">
    </head>

    <body>


        @php
        // ========================================
        // 1. INFORMASI PRODUK
        // ========================================

        $namaGame = optional(optional($produk)->kategori)->nama_game ?? 'Game';

        $namaProduk = optional($produk)->nama_produk ?? 'Akun Game';

        $namaPenjual = optional($toko)->nama_toko
        ?? optional(optional($produk)->penjual)->nama
        ?? 'Penjual NEXAKUN';

        $hargaAngka = (float) (optional($produk)->harga ?? 0);

        $hargaFormat = 'Rp. ' . number_format($hargaAngka, 0, ',', '.');

        $statusProduk = trim((string) (optional($produk)->status ?? 'Tersedia'));

        $isTersedia = strtolower($statusProduk) === 'tersedia';

        $deskripsiProduk = optional($produk)->deskripsi
        ?? 'Detail akun belum tersedia.';

        // ========================================
        // 2. INFORMASI PENJUAL
        // ========================================

        $bergabungSejak = !empty(optional($toko)->created_at)
        ? \Carbon\Carbon::parse($toko->created_at)->translatedFormat('F Y')
        : (!empty(optional(optional($produk)->penjual)->created_at)
        ? \Carbon\Carbon::parse($produk->penjual->created_at)->translatedFormat('F Y')
        : '-');

        // ========================================
        // 3. BANNER DAN GAMBAR DEFAULT GAME
        // ========================================

        $gameLower = strtolower($namaGame);

        if (str_contains($gameLower, 'mobile legends')) {
        $bannerImg   = asset('images/v273_379.png');
        $defaultImg1 = asset('images/v1_972.png');
        $defaultImg2 = asset('images/v1_983.png');

        } elseif (str_contains($gameLower, 'free fire')) {
        $bannerImg   = asset('images/v270_378.png');
        $defaultImg1 = asset('images/v1_1165.png');
        $defaultImg2 = asset('images/v1_1187.png');

        } elseif (str_contains($gameLower, 'pubg')) {
        $bannerImg   = asset('images/v273_384.png');
        $defaultImg1 = asset('images/v1_672.png');
        $defaultImg2 = asset('images/v1_682.png');

        } else {
        $bannerImg   = asset('images/v1_507.png');
        $defaultImg1 = asset('images/v1_1165.png');
        $defaultImg2 = asset('images/v1_1187.png');
        }

        // ========================================
        // 4. GAMBAR PRODUK DARI DATABASE
        // ========================================

        $img1 = !empty($produk?->gambar)
        ? asset('storage/' . $produk->gambar)
        : $defaultImg1;

        $img2 = !empty($produk?->gambar_2)
        ? asset('storage/' . $produk->gambar_2)
        : (!empty($produk?->gambar) ? $img1 : $defaultImg2);

        $img3 = !empty($produk?->gambar_3)
        ? asset('storage/' . $produk->gambar_3)
        : $defaultImg2;
        @endphp


        <!-- NAVBAR -->
        <header class="navbar">
            <a href="{{ url('/pembeli/dashboard') }}" class="brand">
                <img src="{{ asset('images/v341_395.png') }}" alt="NEXAKUN">
            </a>

            <button type="button" class="btn-back-nav" onclick="window.history.back()">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 14 4 9l5-5" />
                    <path d="M4 9h10.5a5.5 5.5 0 0 1 5.5 5.5v0a5.5 5.5 0 0 1-5.5 5.5H11" />
                </svg>
                <span>Kembali</span>
            </button>
        </header>

        <!-- KONTEN DETAIL -->
        <main class="detail-container">
            @if($produk)
            <!-- Banner Header -->
            <section class="detail-hero-banner">
                <div class="detail-hero-text">
                    <h1>
                        <span class="accent-blue">Detail</span>
                        <span>{{ $namaGame }}</span>
                    </h1>
                    <p>Temukan akun {{ $namaGame }} terbaik dengan transaksi aman melalui rekber admin NEXAKUN.</p>
                </div>
                <img src="{{ $bannerImg }}" alt="Banner {{ $namaGame }}" class="detail-hero-bg">
            </section>



            <!-- Galeri Screenshot -->
            <section class="screenshot-gallery">

                <!-- FOTO PERTAMA -->
                <div class="screenshot-box">
                    <img
                        src="{{ $img1 }}"
                        alt="Gambar pertama {{ $namaProduk }}"
                        onerror="this.onerror=null; this.src='{{ $defaultImg1 }}';"
                    >
                </div>

                <!-- FOTO KEDUA -->
                <div class="screenshot-box">
                    <img
                        src="{{ $img2 }}"
                        alt="Gambar kedua {{ $namaProduk }}"
                        onerror="this.onerror=null; this.src='{{ $defaultImg2 }}';"
                    >
                </div>

                <!-- FOTO KETIGA -->
                @if (!empty($produk->gambar_3))
                <div class="screenshot-box">
                    <img
                        src="{{ $img3 }}"
                        alt="Gambar ketiga {{ $namaProduk }}"
                        onerror="this.onerror=null; this.src='{{ $defaultImg2 }}';"
                    >
                </div>
                @endif

            </section>


            <!-- Status, Judul & Harga -->
            <span class="status-badge">{{ $statusProduk }}</span>
            <h2 class="account-main-title">
                {{ $namaProduk }}
            </h2>
            <div class="account-main-price">{{ $hargaFormat }}</div>

            <!-- Informasi Akun -->
            <section class="detail-section">
                <h2>Informasi Akun</h2>
                <div class="spec-list">
                    <div class="spec-row">
                        <span class="spec-label">ID Akun</span>
                        <span class="spec-value">#{{ $produk->id_akungame }}</span>
                    </div>
                    <div class="spec-row">
                        <span class="spec-label">Kategori Game</span>
                        <span class="spec-value">{{ $namaGame }}</span>
                    </div>
                    <div class="spec-row">
                        <span class="spec-label">Status Ketersediaan</span>
                        <span class="spec-value">{{ $statusProduk }}</span>
                    </div>
                    <div class="spec-row">
                        <span class="spec-label">Sistem Transaksi</span>
                        <span class="spec-value">Rekening Bersama Admin NEXAKUN</span>
                    </div>
                </div>
            </section>

            <!-- Deskripsi Produk -->
            <section class="detail-section">
                <h2>Deskripsi Produk</h2>
                <p class="desc-text">{{ $deskripsiProduk }}</p>
            </section>

            <!-- Informasi Penjual -->
            <section class="detail-section">
                <h2>Informasi Penjual</h2>
                <div class="seller-card">
                    <div class="seller-header">
                        <div class="seller-avatar">🏪</div>
                        <div class="seller-title-group">
                            <h3>{{ $namaPenjual }}</h3>
                            <span>✓ Penjual Terdaftar</span>
                        </div>
                    </div>
                    <div class="spec-row">
                        <span class="spec-label">ID Penjual</span>
                        <span class="spec-value">#{{ $produk->id_penjual }}</span>
                    </div>
                    <div class="spec-row" style="border-bottom:none; padding-bottom:0;">
                        <span class="spec-label">Bergabung Sejak</span>
                        <span class="spec-value">{{ $bergabungSejak }}</span>
                    </div>
                </div>
            </section>

            <!-- Total Harga & Tombol Beli -->
            <div class="checkout-bar">
                <div class="total-price-box">
                    <span>Total Harga</span>
                    <strong>{{ $hargaFormat }}</strong>
                </div>


                @if($isTersedia)

                <a href="{{ route('produk.pembayaran.qris', ['id_produk' => $produk->id_akungame]) }}"
                    class="btn-buy-now"
                    style="text-decoration:none; display:inline-flex; align-items:center; gap:8px;">

                    <svg width="20" height="20" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>

                    <span>Beli</span>
                </a>

                @else

                <button type="button" class="btn-buy-now"
                    disabled style="opacity:0.6; cursor:not-allowed;">
                    <span>{{ $statusProduk }}</span>
                </button>

                @endif

            </div>
            @else
            <section class="detail-section" style="text-align:center; padding:48px 24px;">
                <h2>Data Akun Tidak Ditemukan</h2>
                <p class="desc-text">Akun dengan ID <strong>{{ $id ?? '-' }}</strong>
                    tidak ditemukan di database atau sudah tidak tersedia.
                </p>
                <a href="{{ url('/index') }}" class="btn-buy-now" style="text-decoration:none; display:inline-block; margin-top:16px;">
                    Kembali ke Beranda
                </a>
            </section>
            @endif
        </main>

        <!-- FOOTER -->
        <footer>
            © 2026 NEXAKUN. Platform jual beli akun game.
        </footer>
    </body>

</html>