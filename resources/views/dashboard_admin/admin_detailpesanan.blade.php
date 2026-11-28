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
    <link rel="stylesheet" href="{{ asset('css/admin_wait.css') }}">

    <title>Detail Pesanan - NEXAKUN</title>
</head>

<body>
    @php
        $orderId = $order->kode_transaksi ?? $order->id_pesanan ?? $order->id;
        $statusRaw = strtolower($order->status ?? 'menunggu');
        $buyerName = $order->user->nama ?? $order->user->name ?? $order->nama_pembeli ?? '-';
        $buyerEmail = $order->user->email ?? $order->email_pembeli ?? '-';
        $buyerPhone = $order->user->no_hp ?? $order->no_hp ?? '-';
        $payMethod = $order->transaksi->metode_pembayaran ?? $order->metode_pembayaran ?? 'QRIS / E-Wallet';
        $totalAngka = $order->transaksi->total_bayar ?? $order->total_harga ?? $order->harga ?? 0;
        $payTotal = 'Rp ' . number_format((float) $totalAngka, 0, ',', '.');
        $proofPath = !empty($order->bukti_pembayaran)
            ? asset('storage/' . $order->bukti_pembayaran)
            : asset('images/v273_379.png');

        $productTitle = $order->produk->nama_produk ?? $order->nama_produk ?? 'Akun Game NEXAKUN';
        $productDesc = $order->produk->deskripsi ?? 'Akun game terverifikasi Rekber NEXAKUN.';
        $gameLabel = $order->produk->kategori->nama_game ?? 'Game Pilihan';
        $sellerName = $order->produk->penjual->nama ?? 'NEXAKUN Official Store';
        $img1 = !empty($order->produk->gambar) ? asset('storage/' . $order->produk->gambar) : asset('images/v1_994.png');
        $img2 = !empty($order->produk->gambar_2) ? asset('storage/' . $order->produk->gambar_2) : asset('images/v1_1005.png');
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

                    @if ($statusRaw === 'selesai')
                        <span class="status-badge badge-done" id="statusBadge">Selesai</span>
                    @elseif ($statusRaw === 'ditolak')
                        <span class="status-badge badge-rejected" id="statusBadge">Ditolak</span>
                    @else
                        <span class="status-badge badge-waiting" id="statusBadge">Menunggu Verifikasi</span>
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

                    <div class="payment-proof-thumb">
                        <img src="{{ $proofPath }}" alt="Bukti Pembayaran" id="proofImg">
                    </div>

                    <button type="button" class="btn-proof" onclick="openProofModal()">
                        Lihat Bukti <i class="fa fa-check"></i>
                    </button>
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
                        <p>Harga Pembayaran: {{ $payTotal }}</p>
                        <p>Email Penerima Akun: {{ $buyerEmail }}</p>
                    </div>

                    <div class="product-imgs">
                        <img src="{{ $img1 }}" alt="Preview akun 1" id="productPreviewImg1">
                        <img src="{{ $img2 }}" alt="Preview akun 2" id="productPreviewImg2">
                    </div>
                </div>
            </section>

            <div class="order-footer">
                @if ($statusRaw === 'selesai')
                    <p class="footer-note" id="footerNote">
                        Data akun telah dikirim secara manual lewat email oleh Admin.
                    </p>
                @elseif ($statusRaw === 'ditolak')
                    <p class="footer-note" id="footerNote">
                        Pesanan telah ditolak oleh Admin.
                    </p>
                @else
                    <p class="footer-note" id="footerNote">
                        Pastikan semua informasi dan dokumen sudah diperiksa sebelum mengambil keputusan.
                    </p>

                    <div class="action-row" id="actionButtons">
                        <button type="button" class="btn-send" onclick="openConfirmModal('selesai')">
                            <i class="fa fa-check"></i> Kirim Akun
                        </button>
                        <button type="button" class="btn-reject" onclick="openConfirmModal('ditolak')">
                            <i class="fa fa-times"></i> Tolak
                        </button>
                    </div>
                @endif
            </div>

        </div>

    </div>

    <div class="confirm-modal-overlay" id="confirmOverlay" onclick="closeConfirmModal()">
        <form method="POST" action="{{ url('/admin/pesanan/' . ($order->id_pesanan ?? $order->id) . '/status') }}"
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

    <div class="proof-modal-overlay" id="proofOverlay" onclick="closeProofModal()">
        <div class="proof-modal-box" onclick="event.stopPropagation()">
            <button type="button" class="proof-modal-close" onclick="closeProofModal()"><i class="fa fa-times"></i></button>
            <img src="{{ $proofPath }}" alt="Bukti Pembayaran" class="proof-modal-img" id="proofModalImg">
        </div>
    </div>

    <script>
        function openConfirmModal(decision) {
            const titleEl = document.getElementById('confirmTitle');
            const textEl = document.getElementById('confirmText');
            const okBtn = document.getElementById('confirmOkBtn');
            const decisionInput = document.getElementById('decisionInput');

            decisionInput.value = decision;

            if (decision === 'selesai') {
                titleEl.textContent = 'Konfirmasi Pengiriman';
                textEl.textContent = 'Kirim akun ke pembeli sekarang?';
                okBtn.textContent = 'Oke';
                okBtn.classList.remove('reject-mode');
            } else {
                titleEl.textContent = 'Konfirmasi Penolakan';
                textEl.textContent = 'Tolak pesanan ini?';
                okBtn.textContent = 'Tolak';
                okBtn.classList.add('reject-mode');
            }

            document.getElementById('confirmOverlay').classList.add('active');
        }

        function closeConfirmModal() {
            document.getElementById('confirmOverlay').classList.remove('active');
        }

        function openProofModal() {
            document.getElementById('proofOverlay').classList.add('active');
        }

        function closeProofModal() {
            document.getElementById('proofOverlay').classList.remove('active');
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
