<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @include('partials.pwa')
        <title>NEXAKUN - Pembayaran QRIS</title>

        <link href="https://fonts.googleapis.com/css2?family=42dot+Sans:wght@700;800&family=Alexandria:wght@400;600;700&family=Alfa+Slab+One&family=Funnel+Sans:wght@400;600;700&family=Instrument+Sans:wght@400;600;700&display=swap" rel="stylesheet">
        <link href="{{ asset('css/pembayaran_qris.css') }}" rel="stylesheet">
    </head>
    <body>


        @php
        // ========================================
        // PERHITUNGAN PEMBAYARAN
        // ========================================

        $harga        = (int) $produk->harga;
        $biayaLayanan = 10000;
        $kodeUnik     = 120;
        $totalBayar   = $harga + $biayaLayanan + $kodeUnik;

        // ========================================
        // DATA PRODUK UNTUK JAVASCRIPT
        // ========================================

        $dataProduk = [
        'id' => $produk->id_akungame,
        'game' => optional($produk->kategori)->nama_game ?? 'Game',
        'akun' => $produk->nama_produk ?? 'Akun Game',
        'desc' => $produk->deskripsi ?? '',
        'harga' => $harga,

        'penjual' => optional($toko)->nama_toko
        ?? optional($produk->penjual)->nama
        ?? 'Penjual NEXAKUN',

        'img' => $produk->gambar
        ? asset('storage/' . $produk->gambar)
        : asset('images/v1_507.png'),

        'img2' => $produk->gambar_2
        ? asset('storage/' . $produk->gambar_2)
        : ($produk->gambar
        ? asset('storage/' . $produk->gambar)
        : asset('images/v1_507.png')),
        ];
        @endphp



        <header class="navbar">
            <div class="nav-container">
                <div class="logo">
                    <a href="{{ url('/pembeli/dashboard') }}">
                        <img src="{{ asset('images/v341_395.png') }}" alt="NEXAKUN">
                    </a>
                </div>

                <nav class="nav-links">
                    <a href="{{ url('/pembeli/dashboard') }}">Home</a>
                    <a href="{{ url('/pembeli/dashboard') }}#games" class="active">Games</a>
                    <a href="{{ url('/about') }}">About</a>
                    <a href="{{ url('/contact') }}">Contact</a>
                </nav>

                <div class="nav-icons">
                    <button type="button" class="icon-btn" aria-label="Notifikasi" onclick="alert('Belum ada notifikasi baru.')">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#9aa3b2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                        </svg>
                    </button>

                    <button type="button" class="icon-btn" aria-label="Profil User" onclick="window.location.href='/pembeli/profil'"'">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#9aa3b2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="7" r="4"></circle>
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <main class="main-container">

        <section class="header-card">
            <div class="header-badge">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
                <span>Pembayaran Terproteksi Sistem Rekber</span>
            </div>
            <div class="header-title-row">
                <div>
                    <h1>Selesaikan Pembayaran Pesanan</h1>
                    <p class="header-subtitle">Lakukan transfer sesuai invoice dan unggah bukti pembayaran agar kredensial akun segera diproses.</p>
                </div>
                <div class="order-code">
                    <span class="code-label">Kode Pesanan</span>
                    <span class="code-value" id="orderCodeDisplay">#INV-NX89420</span>
                </div>
            </div>
        </section>

        <div class="content-grid">

            <div class="left-column">

                <section class="card-box payment-methods-card">
                    <div class="card-header">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                            <line x1="2" y1="10" x2="22" y2="10"></line>
                        </svg>
                        <h2>Pilih Metode Pembayaran</h2>
                    </div>

                    <div class="method-tabs">
                        <div class="tab-item active" id="tabQris">
                            <div class="tab-info">
                                <h3>QRIS Instant</h3>
                                <p>All E-Wallet & Mobile Banking</p>
                            </div>
                            <img src="{{ asset('images/v1_283.png') }}" alt="Check" class="tab-icon">
                        </div>
                        <div class="tab-item" id="tabEwallet">
                            <div class="tab-info">
                                <h3>E-Wallet</h3>
                                <p>DANA / GOPAY / OVO</p>
                            </div>
                        </div>
                    </div>

                    <div class="qris-container">
                        <div class="qr-code-wrapper">
                            <img src="{{ asset('images/qris.jpeg') }}" alt="QRIS Code" class="qr-image">
                        </div>
                        <div class="qris-info">
                            <span class="badge-qris">Scan QRIS Instant</span>
                            <h4>Scan Menggunakan Aplikasi Bank / E-Wallet</h4>
                            <p>Buka GoPay, DANA, OVO, ShopeePay, atau Mobile Banking pilihan Anda lalu pindai kode QR di samping.</p>
                            <div class="total-qris" id="totalQrisText">
                                Total: Rp {{ number_format($totalBayar, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </section>

                <section class="card-box upload-card">
                    <div class="card-header">
                        <h2>Unggah Bukti Pembayaran</h2>
                    </div>
                    <p class="upload-desc">Harap unggah tangkapan layar/struk transfer resmi Anda untuk mempercepat verifikasi Rekber.</p>

                    <form class="upload-form" id="uploadPaymentForm">
                        <div class="form-group">
                            <label for="senderName">Nama Pemilik Rekening / Pengirim</label>
                            <input type="text" id="senderName" placeholder="Contoh : Winda Hilwan" required>
                        </div>

                        <div class="form-group">
                            <label for="receiverEmail">Email Yang Akan Digunakan Untuk Menerima Akun Game</label>
                            <input type="email" id="receiverEmail" placeholder="Contoh : windahilwan@gmail.com"
                                autocomplete="email" required>
                            <small id="receiverEmailErr" style="display:none; color:#f87171; font-size:12px; margin-top:6px;"></small>
                        </div>

                        <div class="form-group">
                            <label>File Bukti Transfer (Max 5MB)</label>
                            <div class="dropzone" id="dropzoneArea">
                                <input type="file" id="proofFile" accept="image/png, image/jpeg, image/webp" hidden required>
                                <p class="drop-title" id="dropTitle">Klik atau seret file gambar struk di sini</p>
                                <p class="drop-subtitle">Format yang didukung: JPG, PNG, WEBP</p>
                            </div>
                        </div>

                        <button type="submit" class="btn-submit">
                            <img src="{{ asset('images/v1_294.png') }}" alt="Send" class="btn-icon">
                            <span>Kirim Bukti & Minta Verifikasi</span>
                        </button>
                    </form>
                </section>

            </div>

            <div class="right-column">

                <section class="card-box summary-card">
                    <h2>Ringkasan Pesanan</h2>

                    <span class="game-tag" id="summaryGameTag">
                        {{ optional($produk->kategori)->nama_game ?? 'Game' }}
                    </span>

                    <p class="order-item-title" id="summaryAccountTitle">
                        {{ $produk->nama_produk }}
                    </p>

                    <div class="seller-row">
                        <span class="seller-label">Penjual:</span>
                        <span class="seller-name" id="summarySellerName">
                            {{ optional($toko)->nama_toko
                            ?? optional($produk->penjual)->nama
                            ?? 'Penjual NEXAKUN' }}
                        </span>
                    </div>

                </section>

                <section class="card-box invoice-card">
                    <h2>Rincian Invoice</h2>


                    <div class="invoice-list">

                        {{-- Harga Produk --}}
                        <div class="invoice-row">
                            <span>Harga Akun:</span>
                            <span class="val-white" id="invoicePrice">
                                Rp {{ number_format($harga, 0, ',', '.') }}
                            </span>
                        </div>

                        {{-- Biaya Layanan --}}
                        <div class="invoice-row">
                            <span>Biaya Layanan Rekber:</span>
                            <span class="val-green">
                                Rp {{ number_format($biayaLayanan, 0, ',', '.') }}
                            </span>
                        </div>

                        {{-- Kode Unik --}}
                        <div class="invoice-row">
                            <span>Kode Unik Verifikasi:</span>
                            <span class="val-yellow">
                                +{{ number_format($kodeUnik, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="invoice-divider"></div>

                        {{-- Total Pembayaran --}}
                        <div class="invoice-row total-row">
                            <span class="total-label">Total Transfer:</span>
                            <span class="total-val" id="invoiceTotal">
                                Rp {{ number_format($totalBayar, 0, ',', '.') }}
                            </span>
                        </div>

                    </div>

                    <div class="warning-box">
                        <p>Transfer nominal persis sampai 3 digit terakhir untuk verifikasi otomatis!</p>
                    </div>
                </section>

            </div>

        </div>

        <div class="back-button-wrapper">
            <a href="{{ url('/index') }}" class="btn-back" id="btnBack">
                <svg width="20" height="20" viewBox="0 0 24 24"
                    fill="none" stroke="#ffffff" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                <span>Kembali</span>
            </a>
        </div>

    </main>

    <div class="confirm-modal-overlay" id="confirmUploadModal" role="dialog" aria-modal="true" aria-labelledby="confirmModalTitle">
        <div class="confirm-modal-box">
            <h2 class="confirm-modal-title" id="confirmModalTitle">Konfirmasi Upload Bukti Bayar</h2>
            <p class="confirm-modal-subtitle">Pastikan Anda Mengirim Foto Bukti Pembayaran Yang Benar!</p>
            <div class="confirm-modal-actions">
                <button type="button" class="btn-modal-cancel" id="btnCancelUpload">Batal</button>
                <button type="button" class="btn-modal-confirm" id="btnConfirmUpload">Ya, Sudah Benar</button>
            </div>
        </div>
    </div>
    <script type="application/json" id="dataProduk">
        {!! json_encode($dataProduk, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const produk = JSON.parse(document.getElementById("dataProduk").textContent);
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content || "";

            document.title = `NEXAKUN - Pembayaran QRIS Akun ${produk.game}`;
            document.getElementById("orderCodeDisplay").textContent = "Dibuat otomatis";

            document.getElementById("tabEwallet").addEventListener("click", () => {
                window.location.href = `/pembayaran_ewallet${window.location.search}`;
            });

            // ---------- Upload bukti ----------
            const dropzone = document.getElementById("dropzoneArea");
            const proofFile = document.getElementById("proofFile");
            const dropTitle = document.getElementById("dropTitle");

            dropzone.addEventListener("click", () => proofFile.click());
            proofFile.addEventListener("change", () => {
                if (proofFile.files.length > 0) {
                    dropTitle.textContent = `File terpilih: ${proofFile.files[0].name}`;
                    dropTitle.style.color = "#42ef5c";
                }
            });

            // ---------- Modal konfirmasi ----------
            const confirmModal = document.getElementById("confirmUploadModal");
            const btnCancelUpload = document.getElementById("btnCancelUpload");
            const btnConfirmUpload = document.getElementById("btnConfirmUpload");
            const uploadForm = document.getElementById("uploadPaymentForm");
            const gmailRegex = /^[a-zA-Z0-9._%+-]+@gmail\.com$/i;
            const receiverEmail = document.getElementById("receiverEmail");
            const receiverEmailErr = document.getElementById("receiverEmailErr");

            function tampilkanErrorEmail(pesan) {
                receiverEmailErr.textContent = pesan;
                receiverEmailErr.style.display = "block";
                receiverEmail.style.borderColor = "#f87171";
                receiverEmail.focus();
            }

            function bersihkanErrorEmail() {
                receiverEmailErr.style.display = "none";
                receiverEmail.style.borderColor = "";
            }

            receiverEmail.addEventListener("input", bersihkanErrorEmail);

            uploadForm.addEventListener("submit", (e) => {
                e.preventDefault();

                const email = receiverEmail.value.trim();

                if (!gmailRegex.test(email)) {
                    tampilkanErrorEmail("Email harus menggunakan format lengkap @gmail.com (contoh: nama@gmail.com).");
                    return;
                }

                bersihkanErrorEmail();
                confirmModal.classList.add("show");
            });

            uploadForm.addEventListener("submit", (e) => {
                e.preventDefault();
                confirmModal.classList.add("show");
            });

            btnCancelUpload.addEventListener("click", () => confirmModal.classList.remove("show"));
            confirmModal.addEventListener("click", (e) => {
                if (e.target === confirmModal) confirmModal.classList.remove("show");
            });

            // ---------- Kirim ke server ----------
            btnConfirmUpload.addEventListener("click", async () => {
                if (proofFile.files.length === 0) {
                    alert("Silakan unggah bukti pembayaran terlebih dahulu.");
                    confirmModal.classList.remove("show");
                    return;
                }

                const file = proofFile.files[0];
                if (file.size > 5 * 1024 * 1024) {
                    alert("Ukuran file maksimal 5MB.");
                    confirmModal.classList.remove("show");
                    return;
                }

                const fd = new FormData();
                fd.append("id_akungame", produk.id);
                fd.append("nama_pengirim", document.getElementById("senderName").value.trim());
                fd.append("email_penerima", document.getElementById("receiverEmail").value.trim());
                fd.append("bukti_pembayaran", file);

                btnConfirmUpload.disabled = true;
                btnConfirmUpload.textContent = "Mengirim...";

                try {
                    const res = await fetch("/pembayaran", {
                        method: "POST",
                        headers: { Accept: "application/json", "X-CSRF-TOKEN": csrf },
                        body: fd,
                    });

                    let data = {};
                    try { data = await res.json(); } catch (e) {}

                    if (res.status === 401) {
                        alert("Silakan login terlebih dahulu.");
                        window.location.href = "/index?login=1";
                        return;
                    }
                    if (res.status === 419) {
                        alert("Sesi halaman kedaluwarsa. Muat ulang halaman lalu coba lagi.");
                        return;
                    }
                    if (!res.ok) {
                        const first = data.errors ? Object.values(data.errors)[0][0] : null;
                        alert(first || data.message || "Gagal mengirim pembayaran.");
                        confirmModal.classList.remove("show");
                        return;
                    }

                    window.location.href = data.redirect;
                } catch (err) {
                    alert("Tidak bisa terhubung ke server.");
                } finally {
                    btnConfirmUpload.disabled = false;
                    btnConfirmUpload.textContent = "Ya, Sudah Benar";
                }
            });

            document.getElementById("btnBack").addEventListener("click", (e) => {
                e.preventDefault();
                window.history.back();
            });
        });
    </script>

</body>
</html>