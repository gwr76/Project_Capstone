<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXAKUN - Pembayaran E-Wallet</title>

    <link href="https://fonts.googleapis.com/css2?family=42dot+Sans:wght@700;800&family=Alexandria:wght@400;600;700&family=Alfa+Slab+One&family=Funnel+Sans:wght@400;600;700&family=Instrument+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="./css/pembayaran_ewallet.css" rel="stylesheet">
</head>
<body>

    <header class="navbar">
        <div class="nav-container">
            <div class="logo">
                <a href="pembeli.html">
                    <img src="images/v341_395.png" alt="NEXAKUN">
                </a>
            </div>

            <nav class="nav-links">
                <a href="index.html">Home</a>
                <a href="pembeli.html" class="active">Games</a>
                <a href="about.html">About</a>
                <a href="contact.html">Contact</a>
            </nav>

            <div class="nav-icons">
                <button type="button" class="icon-btn" aria-label="Notifikasi" onclick="alert('Belum ada notifikasi baru.')">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#9aa3b2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    </svg>
                </button>

                <button type="button" class="icon-btn" aria-label="Profil User" onclick="window.location.href='profil.html'">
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
                        <div class="tab-item" id="tabQris">
                            <div class="tab-info">
                                <h3>QRIS Instant</h3>
                                <p>All E-Wallet & Mobile Banking</p>
                            </div>
                        </div>
                        <div class="tab-item active" id="tabEwallet">
                            <div class="tab-info">
                                <h3>E-Wallet</h3>
                                <p>DANA / GOPAY / OVO</p>
                            </div>
                            <img src="./images/v1_371.png" alt="Check" class="tab-icon">
                        </div>
                    </div>

                    <div class="ewallet-details-container">
                        <div class="detail-row">
                            <span class="detail-label">Tujuan Transfer:</span>
                            <span class="detail-val-white">DANA / GoPay Official Rekber</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Nomor HP E-Wallet:</span>
                            <span class="detail-val-green">081299887766</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Atas Nama:</span>
                            <span class="detail-val-white">NEXAKUN OFFICIAL REKBER</span>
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
                            <label for="receiverEmail">Email Yang Akan Digunakan Untuk Menerima Akun</label>
                            <input type="email" id="receiverEmail" placeholder="Contoh : windahilwan@gmail.com" required>
                        </div>

                        <div class="form-group">
                            <label>File Bukti Transfer (Max 5MB)</label>
                            <div class="dropzone" id="dropzoneArea">
                                <input type="file" id="proofFile" accept="image/png, image/jpeg, image/webp" hidden>
                                <p class="drop-title" id="dropTitle">Klik atau seret file gambar struk di sini</p>
                                <p class="drop-subtitle">Format yang didukung: JPG, PNG, WEBP</p>
                            </div>
                        </div>

                        <button type="submit" class="btn-submit">
                            <img src="./images/v1_294.png" alt="Send" class="btn-icon">
                            <span>Kirim Bukti & Minta Verifikasi</span>
                        </button>
                    </form>
                </section>

            </div>

            <div class="right-column">

                <section class="card-box summary-card">
                    <h2>Ringkasan Pesanan</h2>
                    <span class="game-tag" id="summaryGameTag">Game</span>
                    <p class="order-item-title" id="summaryAccountTitle">Akun Game Pilihan</p>
                    <div class="seller-row">
                        <span class="seller-label">Penjual:</span>
                        <span class="seller-name" id="summarySellerName">NEXAKUN Official Store</span>
                    </div>
                </section>

                <section class="card-box invoice-card">
                    <h2>Rincian Invoice</h2>

                    <div class="invoice-list">
                        <div class="invoice-row">
                            <span>Harga Akun:</span>
                            <span class="val-white" id="invoicePrice">Rp 150.000</span>
                        </div>
                        <div class="invoice-row">
                            <span>Biaya Layanan Rekber:</span>
                            <span class="val-green">Rp 10.000</span>
                        </div>
                        <div class="invoice-divider"></div>
                        <div class="invoice-row total-row">
                            <span class="total-label">Total Transfer:</span>
                            <span class="total-val" id="invoiceTotal">Rp 160.000</span>
                        </div>
                    </div>

                    <div class="warning-box">
                        <p>Transfer nominal persis sampai 3 digit terakhir untuk verifikasi otomatis!</p>
                    </div>
                </section>

            </div>

        </div>

        <div class="back-button-wrapper">
            <a href="pembeli.html" class="btn-back" id="btnBack">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const params = new URLSearchParams(window.location.search);
            const game = params.get("game") || "Game";
            const akun = params.get("akun") || "Akun Game Pilihan";
            const desc = params.get("desc") || "";
            const harga = parseInt(params.get("harga"), 10) || 150000;
            const penjual = params.get("penjual") || "NEXAKUN Official Store";
            const imgParam = params.get("img") || params.get("foto") || "";
            const img2Param = params.get("img2") || imgParam;

            function defaultImgByGame(g, title) {
                const lower = ((g || "") + " " + (title || "")).toLowerCase();
                if (lower.includes("mobile legends") || lower.includes("mlbb") || lower.includes("mythic") || lower.includes("ml")) {
                    return "./images/v273_379.png";
                }
                if (lower.includes("free fire") || lower.includes("ff") || lower.includes("evo gun") || lower.includes("m1014")) {
                    return "./images/v270_378.png";
                }
                if (lower.includes("pubg")) {
                    return "./images/v273_384.png";
                }
                return "./images/v1_507.png";
            }

            const finalProductImg = imgParam || defaultImgByGame(game, akun);
            const finalProductImg2 = img2Param || finalProductImg;

            const adminFee = 10000;
            const total = harga + adminFee;
            const formatRp = (angka) => "Rp " + angka.toLocaleString("id-ID");

            const generatedOrderCode = "#INV-NX" + Math.floor(10000 + Math.random() * 90000);
            document.getElementById("orderCodeDisplay").textContent = generatedOrderCode;

            document.title = `NEXAKUN - Pembayaran E-Wallet Akun ${game}`;
            document.getElementById("summaryGameTag").textContent = game;
            document.getElementById("summaryAccountTitle").textContent = akun;
            document.getElementById("summarySellerName").textContent = penjual;
            document.getElementById("invoicePrice").textContent = formatRp(harga);
            document.getElementById("invoiceTotal").textContent = formatRp(total);

            document.getElementById("tabQris").addEventListener("click", () => {
                window.location.href = `pembayaran_qris.html${window.location.search}`;
            });

            const dropzone = document.getElementById("dropzoneArea");
            const proofFile = document.getElementById("proofFile");
            const dropTitle = document.getElementById("dropTitle");
            let uploadedProofDataUrl = "";

            function compressImageToDataUrl(file, callback) {
                const reader = new FileReader();
                reader.onload = function (ev) {
                    const img = new Image();
                    img.onload = function () {
                        const maxW = 650;
                        const scale = img.width > maxW ? maxW / img.width : 1;
                        const canvas = document.createElement("canvas");
                        canvas.width = Math.round(img.width * scale);
                        canvas.height = Math.round(img.height * scale);
                        const ctx = canvas.getContext("2d");
                        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                        callback(canvas.toDataURL("image/jpeg", 0.72));
                    };
                    img.onerror = function () { callback(ev.target.result); };
                    img.src = ev.target.result;
                };
                reader.readAsDataURL(file);
            }

            dropzone.addEventListener("click", () => proofFile.click());
            proofFile.addEventListener("change", () => {
                if (proofFile.files.length > 0) {
                    const file = proofFile.files[0];
                    dropTitle.textContent = `File terpilih: ${file.name}`;
                    dropTitle.style.color = "#42ef5c";
                    compressImageToDataUrl(file, (dataUrl) => {
                        uploadedProofDataUrl = dataUrl;
                    });
                }
            });

            const confirmModal = document.getElementById("confirmUploadModal");
            const btnCancelUpload = document.getElementById("btnCancelUpload");
            const btnConfirmUpload = document.getElementById("btnConfirmUpload");
            const uploadForm = document.getElementById("uploadPaymentForm");

            uploadForm.addEventListener("submit", (e) => {
                e.preventDefault();
                confirmModal.classList.add("show");
            });

            btnCancelUpload.addEventListener("click", () => confirmModal.classList.remove("show"));
            confirmModal.addEventListener("click", (e) => {
                if (e.target === confirmModal) confirmModal.classList.remove("show");
            });

            btnConfirmUpload.addEventListener("click", () => {
                const senderName = document.getElementById("senderName").value.trim() || "Pembeli NEXAKUN";
                const receiverEmail = document.getElementById("receiverEmail").value.trim() || "pembeli@gmail.com";
                const fileName = proofFile.files.length > 0 ? proofFile.files[0].name : "bukti-ewallet.jpg";

                const invoiceData = {
                    kodeOrder: generatedOrderCode,
                    idProduk: params.get("id") || "PRD001",
                    tanggal: new Date().toLocaleDateString("id-ID", {
                        day: "numeric",
                        month: "long",
                        year: "numeric"
                    }),
                    metode: "E-Wallet (DANA / GoPay / OVO)",
                    status: "menunggu",
                    namaPembeli: senderName,
                    emailPembeli: receiverEmail,
                    waPembeli: "081234567890",
                    namaProduk: akun,
                    deskripsiProduk: desc,
                    game: game,
                    penjual: penjual,
                    hargaProduk: harga,
                    biayaLayanan: adminFee,
                    totalBayar: total,
                    fotoProduk: finalProductImg,
                    fotoProduk2: finalProductImg2,
                    buktiFile: fileName,
                    buktiFoto: uploadedProofDataUrl || "./images/v273_379.png"
                };

                try {
                    localStorage.setItem("nexakun_last_invoice", JSON.stringify(invoiceData));
                    const historyList = JSON.parse(localStorage.getItem("nexakun_order_history") || "[]");
                    historyList.unshift(invoiceData);
                    localStorage.setItem("nexakun_order_history", JSON.stringify(historyList));
                } catch (err) {
                    invoiceData.buktiFoto = "./images/v273_379.png";
                    localStorage.setItem("nexakun_last_invoice", JSON.stringify(invoiceData));
                    const historyList = JSON.parse(localStorage.getItem("nexakun_order_history") || "[]");
                    historyList.unshift(invoiceData);
                    localStorage.setItem("nexakun_order_history", JSON.stringify(historyList));
                }

                window.location.href = "invoice_transaksi.html";
            });

            document.getElementById("btnBack").addEventListener("click", (e) => {
                e.preventDefault();
                window.history.back();
            });
        });
    </script>

</body>
</html>