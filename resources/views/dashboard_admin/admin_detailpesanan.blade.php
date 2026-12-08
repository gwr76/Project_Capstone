<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css?family=Gurajada&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=42dot+Sans&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Instrument+Sans&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Funnel+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin_detailpesanan.css') }}">

    <title>Detail Pesanan - NEXAKUN</title>
</head>

<body>
    @php
        $produk = $order->produk;
        $transaksi = $order->transaksi;

        // Kode & status
        $orderId = 'TRX-' . str_pad($order->id_pesanan, 4, '0', STR_PAD_LEFT);
        $statusPesanan = $order->status_pesanan;

        // Pembeli
        $buyerName = $order->nama_pengirim ?: ($order->pembeli->nama ?? '-');
        $buyerEmail = $order->email_penerima ?: ($order->pembeli->email ?? '-');
        $buyerPhone = $order->pembeli->no_telp ?? '-';

        // Pembayaran (harga + biaya layanan 10.000 + kode unik 120)
        $payMethod = 'QRIS Instant';
        $totalAngka = (float) $order->total_harga + 10000 + 120;
        $payTotal = 'Rp ' . number_format($totalAngka, 0, ',', '.');
        $hargaProduk = 'Rp ' . number_format((float) $order->total_harga, 0, ',', '.');

        $bukti = $transaksi->bukti_pembayaran ?? null;
        $proofPath = $bukti ? asset($bukti) : null;

        // Produk
        $productTitle = $produk->nama_produk ?? 'Produk sudah tidak tersedia';
        $productDesc = $produk->deskripsi ?? '-';
        $detailAkun = $produk->detail_akun ?? null;
        $gameLabel = $produk->kategori->nama_game ?? 'Game';
        $sellerName = ($toko->nama_toko ?? null) ?: ($produk->penjual->nama ?? '-');
        $img1 = !empty($produk->gambar) ? asset('storage/' . $produk->gambar) : asset('images/v1_994.png');
        $img2 = !empty($produk->gambar_2) ? asset('storage/' . $produk->gambar_2) : asset('images/v1_1005.png');
    @endphp

    <div class="page-overlay"></div>

    <div class="modal-wrapper" id="orderModal">

        <header class="modal-navbar">
            <img src="{{ asset('images/v341_395.png') }}" alt="NEXAKUN" class="modal-logo">
            <a href="/admin/pesanan" class="modal-close" aria-label="Tutup">
                <i class="fa fa-times"></i>
            </a>
        </header>

        <div class="modal-body">

            @if (session('success'))
    <p class="footer-note">{{ session('success') }}</p>
@endif

@if (session('error'))
    <p class="footer-note">{{ session('error') }}</p>
@endif

            <div class="order-header">
                <h1 class="order-title"><span class="text-blue">Detail</span> Pesanan</h1>

                <div class="customer-row">
                    <div class="customer-avatar">
                        <i class="fa fa-user"></i>
                    </div>

                    <div class="customer-info">
                        <strong id="customerName">{{ $buyerName }}</strong>
                        <small id="transactionId">ID Transaksi: {{ $orderId }}</small>
                    </div>

@if ($statusPesanan === 'Selesai')
    <span class="status-badge badge-done">Selesai</span>
@elseif ($statusPesanan === 'Dibatalkan')
    <span class="status-badge badge-rejected">Ditolak</span>
@elseif ($statusPesanan === 'Diproses')
    <span class="status-badge badge-waiting">Menunggu Pengiriman Akun</span>
@else
    <span class="status-badge badge-waiting">Menunggu Verifikasi</span>
@endif
                </div>
            </div>

            <section class="detail-section">
                <h2 class="section-heading">
                    <span class="sec-icon"><i class="fa fa-clipboard-list"></i></span>
                    Informasi Pembeli
                </h2>

                <div class="fields-grid">
                    <div class="field-box">
                        <span class="field-label">Nama Pembeli</span>
                        <strong id="buyerName">{{ $buyerName }}</strong>
                    </div>

                    <div class="field-box">
                        <span class="field-label">Email Tujuan</span>
                        <strong id="buyerEmail">{{ $buyerEmail }}</strong>
                    </div>

                    <div class="field-box full-width">
                        <span class="field-label">No WhatsApp</span>
                        <strong id="buyerPhone">{{ $buyerPhone }}</strong>
                    </div>
                </div>
            </section>

            <section class="detail-section">
                <h2 class="section-heading">
                    <span class="sec-icon"><i class="fa fa-credit-card"></i></span>
                    Informasi Pembayaran
                </h2>

                <div class="payment-box">
                    <div class="payment-left">
                        <div class="payment-field">
                            <span class="field-label">Metode Pembayaran</span>
                            <strong id="paymentMethod">{{ $payMethod }}</strong>
                        </div>
                        <div class="payment-field">
                            <span class="field-label">Total Pembayaran</span>
                            <strong id="paymentTotal">{{ $payTotal }}</strong>
                        </div>
                    </div>

                    @if ($proofPath)
                        <div class="payment-proof-thumb">
                            <img src="{{ $proofPath }}" alt="Bukti Pembayaran" id="proofImg">
                        </div>

                        <button type="button" class="btn-proof" onclick="openProofModal()">
                            Lihat Bukti <i class="fa fa-check"></i>
                        </button>
                    @else
                        <div class="payment-field">
                            <span class="field-label">Bukti Pembayaran</span>
                            <strong>Belum ada bukti</strong>
                        </div>
                    @endif
                </div>
            </section>

            <section class="detail-section">
                <h2 class="section-heading">
                    <span class="sec-icon"><i class="fa fa-gamepad"></i></span>
                    Informasi Data Akun
                </h2>

                <div class="product-box">
                    <div class="product-desc" id="productDesc">
                        <strong>Deskripsi Produk ({{ $gameLabel }})</strong>
                        <p>{{ $productDesc }}</p>
                        <p>Nama Produk: {{ $productTitle }}</p>
                        <p>Penjual: {{ $sellerName }}</p>
                        <p>Harga Produk: {{ $hargaProduk }}</p>
                        <p>Email Penerima Akun: {{ $buyerEmail }}</p>
                        @if ($detailAkun)
                            <p>Data Login Akun: {{ $detailAkun }}</p>
                        @endif
                    </div>

                    <div class="product-imgs">
                        <img src="{{ $img1 }}" alt="Preview akun 1" id="productPreviewImg1">
                        <img src="{{ $img2 }}" alt="Preview akun 2" id="productPreviewImg2">
                    </div>
                </div>
            </section>
            {{-- STATUS LOGIN PEMBELI --}}
            @if ($statusPesanan === 'Diproses' || $statusPesanan === 'Selesai')
                <section class="detail-section">
                    <h2 class="section-heading">
                        <span class="sec-icon">
                            <i class="fa fa-user-check"></i>
                        </span>
                        Status Login Pembeli
                    </h2>

                    <div class="payment-box">

                        @if ($order->status_login === 'Gagal')

                            <div>
                                <strong style="color: #dc2626;">
                                    <i class="fa fa-circle-exclamation"></i>
                                    Pembeli Melaporkan Login Gagal
                                </strong>

                                <p>
                                    Pembeli mengalami kendala ketika mencoba
                                    masuk ke akun game.
                                </p>

                                <form method="POST"
                                    action="{{ url('/admin/pesanan/' . $order->id_pesanan . '/izinkan-login-ulang') }}"
                                    style="margin-top: 15px;">

                                    @csrf

                                    <button type="submit" class="btn-send">
                                        <i class="fa fa-rotate-right"></i>
                                        Izinkan Login Ulang
                                    </button>

                                </form>
                            </div>

                        @elseif ($order->status_login === 'Berhasil')

                            <strong style="color: #16a34a;">
                                <i class="fa fa-circle-check"></i>
                                Pembeli Berhasil Login
                            </strong>

                        @else

                            <strong>
                                <i class="fa fa-clock"></i>
                                Menunggu Konfirmasi Login Pembeli
                            </strong>

                        @endif

                    </div>
                </section>
            @endif
            <div class="order-footer">

    @if ($statusPesanan === 'Selesai')

        <p class="footer-note">
            Pembeli telah mengonfirmasi bahwa akun berhasil digunakan.
            Pesanan telah selesai.
        </p>

    @elseif ($statusPesanan === 'Dibatalkan')

        <p class="footer-note">
            Pesanan telah ditolak atau dibatalkan.
        </p>

    @elseif ($statusPesanan === 'Diproses')

        @if ($order->status_login === 'Gagal')
            <p class="footer-note">
                Pembeli melaporkan bahwa login akun gagal.
                Silakan tindak lanjuti kendala sebelum mengizinkan
                percobaan login kembali.
            </p>
        @else
            <p class="footer-note">
                Pembayaran sudah divalidasi.
                Pembeli sedang mencoba login ke akun.
            </p>
        @endif

    @else

        <p class="footer-note">
            Pastikan semua informasi dan bukti pembayaran sudah diperiksa.
        </p>

        <div class="action-row" id="actionButtons">

            <button type="button" class="btn-send"
                onclick="openConfirmModal('validasi')">
                <i class="fa fa-check"></i>
                Validasi Pembayaran
            </button>

            <button type="button" class="btn-reject"
                onclick="openConfirmModal('ditolak')">
                <i class="fa fa-times"></i>
                Tolak
            </button>

        </div>

    @endif

</div>

        </div>

    </div>

    <div class="confirm-modal-overlay" id="confirmOverlay" onclick="closeConfirmModal()">
        <form method="POST" action="{{ url('/admin/pesanan/' . $order->id_pesanan . '/status') }}"
              class="confirm-modal-card" onclick="event.stopPropagation()">
            @csrf
            <input type="hidden" name="status" id="decisionInput" value="selesai">
            <h3 class="confirm-modal-title" id="confirmTitle">Konfirmasi Pengiriman</h3>
            <p class="confirm-modal-text" id="confirmText">Kirim akun ke pembeli sekarang?</p>
            <div class="confirm-modal-actions">
                <button type="button" class="btn-confirm-cancel" onclick="closeConfirmModal()">Cancel</button>
                <button type="submit" class="btn-confirm-ok" id="confirmOkBtn">Oke</button>
            </div>
        </form>
    </div>

    @if ($proofPath)
        <div class="proof-modal-overlay" id="proofOverlay" onclick="closeProofModal()">
            <div class="proof-modal-box" onclick="event.stopPropagation()">
                <button type="button" class="proof-modal-close" onclick="closeProofModal()"><i class="fa fa-times"></i></button>
                <img src="{{ $proofPath }}" alt="Bukti Pembayaran" class="proof-modal-img" id="proofModalImg">
            </div>
        </div>
    @endif

    <script>
        function openConfirmModal(decision) {
            const titleEl = document.getElementById('confirmTitle');
            const textEl = document.getElementById('confirmText');
            const okBtn = document.getElementById('confirmOkBtn');
            const decisionInput = document.getElementById('decisionInput');

            decisionInput.value = decision;

if (decision === 'validasi') {
    titleEl.textContent = 'Konfirmasi Validasi Pembayaran';
    textEl.textContent = 'Apakah bukti pembayaran sudah benar dan ingin memvalidasi pembayaran ini?';
    okBtn.textContent = 'Validasi';
    okBtn.classList.remove('reject-mode');
} else {
    titleEl.textContent = 'Konfirmasi Penolakan';
    textEl.textContent = 'Tolak pembayaran ini? Produk akan tersedia kembali di katalog.';
    okBtn.textContent = 'Tolak';
    okBtn.classList.add('reject-mode');
}

            document.getElementById('confirmOverlay').classList.add('active');
        }

        function closeConfirmModal() {
            document.getElementById('confirmOverlay').classList.remove('active');
        }

        function openProofModal() {
            document.getElementById('proofOverlay')?.classList.add('active');
        }

        function closeProofModal() {
            document.getElementById('proofOverlay')?.classList.remove('active');
        }

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                closeProofModal();
                closeConfirmModal();
            }
        });
    </script>

</body>

</html>