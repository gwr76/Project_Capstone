<!DOCTYPE html>
<html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @include('partials.pwa')
        <title>NEXAKUN - Invoice Transaksi</title>
        <link href="https://fonts.googleapis.com/css2?family=Funnel+Sans:wght@400;600;700;800&family=Instrument+Sans:wght@400;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/invoice_transaksi.css') }}">
    </head>

    <body>
        @php
        $produk = $pesanan->produk;

        $statusMap = [
        'Menunggu Pembayaran' => ['Menunggu Verifikasi', 'Pembayaran sedang diperiksa oleh admin. Pesanan akan diproses setelah pembayaran berhasil divalidasi.'],
        'Diproses'            => ['Diproses', 'Pesanan kamu sedang diproses oleh admin.'],
        'Selesai'             => ['Berhasil', 'Pembayaran berhasil divalidasi. Silakan cek halaman Pesanan untuk melihat data akun.'],
        'Dibatalkan'          => ['Ditolak', 'Pesanan dibatalkan atau bukti pembayaran ditolak. Hubungi admin jika ada kendala.'],
        ];
        [$labelStatus, $catatan] = $statusMap[$pesanan->status_pesanan] ?? [$pesanan->status_pesanan, ''];

        $namaToko = $toko->nama_toko ?? ($produk->penjual->nama ?? 'Penjual NEXAKUN');
        $gambar   = ($produk && $produk->gambar)
        ? asset('storage/' . $produk->gambar)
        : asset('images/v1_507.png');
        $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ', ', '.');
        @endphp

        <header class="invoice-navbar">
            <a href="/pembeli/dashboard" class="invoice-brand">
                <img src="{{ asset('images/v341_395.png') }}" alt="NEXAKUN">
            </a>
        </header>

        <main class="invoice-wrapper">
            <div class="invoice-header">
                <h1>Invoice Transaksi</h1>
                <p>Detail pembayaran dan pesanan kamu</p>
            </div>

            <section class="invoice-card">
                <div class="invoice-code-box">
                    <span class="invoice-code-label">NOMOR TRANSAKSI</span>
                    <strong class="invoice-code-value">#{{ $kode }}</strong>
                </div>

                <div class="invoice-row">
                    <span class="invoice-row-label">Tanggal Transaksi</span>
                    <span class="invoice-row-value">{{ $pesanan->created_at?->format('d M Y, H:i') ?? '-' }}</span>
                </div>
                <div class="invoice-row">
                    <span class="invoice-row-label">Metode Pembayaran</span>
                    <span class="invoice-row-value">QRIS Instant</span>
                </div>
                <div class="invoice-row">
                    <span class="invoice-row-label">Status Pembayaran</span>
                    <span class="status-success">{{ $labelStatus }}</span>
                </div>
            </section>

            <h2 class="invoice-section-title">Informasi Pembeli</h2>
            <section class="invoice-card">
                <div class="buyer-field">
                    <span>Nama Pengirim</span>
                    <strong>{{ $pesanan->nama_pengirim ?? '-' }}</strong>
                </div>
                <div class="buyer-field">
                    <span>Email Penerima</span>
                    <strong>{{ $pesanan->email_penerima ?? '-' }}</strong>
                </div>
            </section>

            <h2 class="invoice-section-title">Detail Produk</h2>
            <section class="invoice-card">
                <div class="product-box">
                    <img src="{{ $gambar }}" alt="Produk Akun Game" class="product-thumb"
                        onerror="this.onerror=null;this.src='{{ asset('images/v1_507.png') }}'">
                    <div class="product-meta">
                        <h3>{{ $produk->nama_produk ?? 'Produk sudah tidak tersedia' }}</h3>
                        <p>
                            Game : {{ $produk->kategori->nama_game ?? '-' }}<br>
                            ID Produk : {{ $pesanan->id_akungame }}<br>
                            Penjual : {{ $namaToko }}
                        </p>
                        <div class="product-price">{{ $rp($hargaProduk) }}</div>
                    </div>
                </div>
            </section>

            <h2 class="invoice-section-title">Rincian Pembayaran</h2>
            <section class="invoice-card">
                <div class="invoice-row">
                    <span class="invoice-row-label">Harga Produk</span>
                    <span class="invoice-row-value">{{ $rp($hargaProduk) }}</span>
                </div>
                <div class="invoice-row">
                    <span class="invoice-row-label">Biaya Layanan</span>
                    <span class="invoice-row-value">{{ $rp($biayaLayanan) }}</span>
                </div>
                <div class="invoice-row total-row">
                    <span>Total Pembayaran</span>
                    <span>{{ $rp($totalBayar) }}</span>
                </div>
            </section>

            @if ($catatan)
            <p class="invoice-note">{{ $catatan }}</p>
            @endif

            <a href="/pembeli/pesanan" class="btn-invoice-back">
                <span>↩ Kembali</span>
            </a>
        </main>

    </body>

</html>