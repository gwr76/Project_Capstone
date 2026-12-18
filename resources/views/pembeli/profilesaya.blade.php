<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @include('partials.pwa')
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <title>NEXAKUN - Profile Pembeli</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Alfa+Slab+One&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Gurajada&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Funnel+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- CSS -->
        <link rel="stylesheet" href="{{ asset('css/profile_pembeli.css') }}">
    </head>
    <body>


        <!-- NAVBAR HEADER -->
        <header class="navbar">

            <a href="/index" class="brand">
                <img src="{{ asset('images/v341_395.png') }}" alt="NEXAKUN">
            </a>

            <nav class="nav-links">
                <a href="/pembeli/dashboard">Home</a>
                <a href="/index#games">Games</a>
                <a href="/about">About</a>
                <a href="/contact">Contact</a>
            </nav>

            <div class="nav-actions">

                <button type="button" class="icon-button"
                    id="notificationButton" aria-label="Notifikasi">
                    <svg viewBox="0 0 24 24">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>
                    </svg>
                </button>

                <button type="button" class="icon-button"
                    id="profileButton" aria-label="Profil">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="7" r="4"/>
                        <path d="M4 22v-2a8 8 0 0 1 16 0v2"/>
                    </svg>
                </button>

                <div class="profile-menu" id="profileMenu">
                    <strong>Akun Pembeli</strong>
                    <a href="/pembeli/profile">Profil Saya</a>
                    <a href="/pembeli/pesanan">Pesanan Saya</a>
                    <a href="/penjual/daftar">Daftar Jadi Penjual</a>
                    <button type="button" id="logoutButton">Keluar</button>
                </div>

            </div>
        </header>


        <!-- KONTEN UTAMA -->
        <main class="profile-main">
            <div class="profile-grid">

                <!-- KOLOM KIRI -->
                <div class="left-column">

                    <!-- INFO PROFIL USER -->
                    <section class="profile-card user-info-card">
                        <div class="user-header-row">
                            <div class="avatar-wrapper">
                                <div class="avatar-circle" id="avatarPreview">
                                    <svg viewBox="0 0 24 24" fill="#A3A3A3">
                                        <circle cx="12" cy="8.2" r="4.4"></circle>
                                        <path d="M4.2 21c0-4.2 3.5-7.2 7.8-7.2s7.8 3 7.8 7.2"></path>
                                    </svg>
                                </div>

                                <label for="avatarUpload" class="avatar-plus-btn" title="Ganti Foto Profil">
                                    <svg viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round">
                                        <path d="M12 5v14"></path>
                                        <path d="M5 12h14"></path>
                                    </svg>
                                </label>

                                <input
                                    type="file"
                                    id="avatarUpload"
                                    accept="image/jpeg,image/png,image/webp"
                                    hidden
                                >
                            </div>

                            <div class="user-identity">
                                <div class="name-edit-row">
                                    <div>
                                        <h1 id="displayName">Memuat...</h1>
                                    </div>
                                    <button type="button" class="btn-edit-profile" id="openEditModal">
                                        <span>Edit Profil</span>
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="#FFFFFF">
                                            <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1.003 1.003 0 0 0 0-1.42l-2.34-2.34a1.003 1.003 0 0 0-1.42 0l-1.83 1.83 3.75 3.75 1.84-1.82z"/>
                                        </svg>
                                    </button>
                                </div>

                                <span class="role-badge" id="roleBadge">Pembeli</span>

                                <ul class="contact-details">
                                    <li>
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="#FFFFFF">
                                            <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/>
                                        </svg>
                                        <span id="displayEmail">-</span>
                                    </li>
                                    <li>
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="#FFFFFF">
                                            <path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                                        </svg>
                                        <span id="displayPhone">-</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </section>

                    <!-- LENGKAPI AKUN KAMU -->
                    <section class="profile-card complete-account-card">
                        <div class="section-title-with-icon">
                            <svg class="title-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                                <rect x="8" y="2" width="8" height="4" rx="1.5" ry="1.5"></rect>
                            </svg>
                            <div>
                                <h2>Lengkapi Akun Kamu</h2>
                                <p class="section-sub">Lengkapi Informasi berikut untuk pengalaman yang lebih aman dan nyaman di NEXAKUN</p>
                            </div>
                        </div>

                        <div class="checklist-stack">
                            <div class="checklist-item">
                                <div class="check-icon verified">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="9.5"></circle>
                                        <polyline points="8.5 12.2 10.8 14.5 15.5 9.8"></polyline>
                                    </svg>
                                </div>
                                <div class="check-text">
                                    <h3>Email</h3>
                                    <p class="status-green">Terdaftar</p>
                                </div>
                            </div>
                            <div class="checklist-item clickable" id="phoneItem">
                                <div class="check-icon pending" id="phoneIcon"></div>
                                <div class="check-text">
                                    <h3>Nomor Telepon</h3>
                                    <p class="status-muted" id="phoneStatus">Memuat...</p>
                                </div>
                            </div>
                            <div class="session-section">
                                <div class="session-section">
                                <div class="session-header">
                                    <span class="session-label">Sesi Aktif</span>
                                    <span class="session-online">
                                        <span class="online-dot"></span>
                                        <span id="sessionCount">Online</span>
                                    </span>
                                </div>

                                <div id="sessionList">
                                    <div class="session-box">
                                        <div class="session-info">
                                            <p class="session-device">Memuat sesi...</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                </div>

                <!-- KOLOM KANAN  -->
                <div class="right-column">

                    <!-- KARTU 3: ROLE AKUN -->
                    <section class="profile-card role-card">
                        <h2>Role Akun</h2>

                        <div class="role-box">
                            <div class="role-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <circle cx="9" cy="20" r="1.2"></circle>
                                    <circle cx="19" cy="20" r="1.2"></circle>
                                    <path d="M2 3h3l2.4 11.5a2 2 0 0 0 2 1.5h8.8a2 2 0 0 0 1.9-1.4L22 7H6"></path>
                                </svg>
                            </div>
                            <div class="role-info">
                                <h3>Pembeli</h3>
                                <p>Kamu dapat membeli akun game di NEXAKUN</p>
                            </div>
                        </div>

                        <div class="role-box seller-box">
                            <div class="seller-top">
                                <div class="role-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                                        <line x1="3" y1="6" x2="21" y2="6"></line>
                                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                                    </svg>
                                </div>
                                <div class="role-info">
                                    <h3>Penjual</h3>
                                    <p>Aktifkan role penjual untuk mulai menjual akun game kamu</p>
                                </div>
                            </div>

                            <a href="#" id="btnAktifPenjual" class="btn-activate-seller">
                                Aktivasi Sebagai Penjual
                            </a>
                        </div>
                    </section>

                    <!-- KARTU 4: KEAMANAN AKUN -->
                    <section class="profile-card security-card">
                        <h2>Keamanan Akun</h2>
                        <div class="security-row">
                            <div class="security-left">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.8">
                                    <rect x="4" y="11" width="16" height="10" rx="2" ry="2"></rect>
                                    <path d="M8 11V7a4 4 0 0 1 8 0v4"></path>
                                </svg>
                                <span>Password</span>
                            </div>

                            <a href="#" id="btnUbahPassword" class="btn-change-pass">
                                <span>Ubah</span>
                                <svg class="corner-pencil" width="13" height="13" viewBox="0 0 24 24" fill="#FFFFFF">
                                    <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1.003 1.003 0 0 0 0-1.42l-2.34-2.34a1.003 1.003 0 0 0-1.42 0l-1.83 1.83 3.75 3.75 1.84-1.82z"/>
                                </svg>
                            </a>
                        </div>
                    </section>

                    <!-- KARTU 5: INSIGHT -->
                    <section class="profile-card insight-card">
                        <h2>Insight</h2>
                        <div class="insight-grid">
                            <div class="stat-box">
                                <span class="stat-label">Akun dibeli</span>
                                <strong class="stat-value" id="statDibeli">0</strong>
                            </div>
                            <div class="stat-box">
                                <span class="stat-label">Total Transaksi</span>
                                <strong class="stat-value" id="statTransaksi">0</strong>
                            </div>
                        </div>
                    </section>

                </div>

            </div>
        </main>
        <footer id="contact">
            © 2026 NEXAKUN. Platform jual beli akun game.
        </footer>

        <!-- MODAL EDIT PROFIL -->
        <div class="modal-backdrop" id="editProfileModal">
            <div class="modal-box">
                <h3>Edit Profil</h3>
                <form id="editProfileForm">
                    <label>Nama Lengkap</label>
                    <input type="text" id="inputName" maxlength="255" required>

                    <label>Nomor Telepon</label>
                    <input type="text" id="inputPhone" placeholder="Contoh: 081234567890" maxlength="20">

                    <p id="editError" style="display:none;color:#f87171;font-size:13px;margin-top:8px;"></p>

                    <div class="modal-actions">
                        <button type="button" class="btn-cancel" id="closeEditModal">Batal</button>
                        <button type="submit" class="btn-save">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
        <!-- MODAL UBAH PASSWORD -->
        <div class="modal-backdrop" id="passwordModal">
            <div class="modal-box">
                <h3>Ubah Password</h3>

                <form id="passwordForm">

                    <label>Password Lama</label>
                    <input
                        type="password"
                        id="passwordLama"
                        placeholder="Masukkan password lama"
                        required
                    >

                    <label>Password Baru</label>
                    <input
                        type="password"
                        id="passwordBaru"
                        placeholder="Minimal 8 karakter"
                        required
                    >

                    <label>Konfirmasi Password Baru</label>
                    <input
                        type="password"
                        id="passwordKonfirmasi"
                        placeholder="Ulangi password baru"
                        required
                    >

                    <p id="passwordError"
                        style="display:none;color:#f87171;font-size:13px;margin-top:8px;">
                    </p>

                    <div class="modal-actions">
                        <button type="button" class="btn-cancel" id="closePasswordModal">
                            Batal
                        </button>

                        <button type="submit" class="btn-save">
                            Simpan
                        </button>
                    </div>

                </form>
            </div>
        </div>

        <script src="{{ asset('js/auth.js') }}"></script>

        <script>
            (async function () {
                // Halaman ini khusus pembeli yang sudah login
                if (!sudahLogin() || !adalahPembeli(ambilUser())) {
                    window.location.href = "/index";
                    return;
                }

                const $ = (id) => document.getElementById(id);

                // DROPDOWN MENU PROFIL
                const profileButton = $("profileButton");
                const profileMenu   = $("profileMenu");

                // Buka atau tutup dropdown ketika ikon profil diklik
                profileButton.addEventListener("click", function (event) {
                    event.stopPropagation();
                    profileMenu.classList.toggle("show");
                });

                // Tutup dropdown ketika pengguna klik di luar menu
                document.addEventListener("click", function (event) {
                    if (!event.target.closest(".nav-actions")) {
                        profileMenu.classList.remove("show");
                    }
                });

                // LOGOUT

                $("logoutButton").addEventListener("click", async function () {

                    // Mencegah tombol ditekan berulang kali
                    const tombolLogout = $("logoutButton");
                    tombolLogout.disabled = true;
                    tombolLogout.textContent = "Keluar...";

                    await logout(true);

                });


                // Modal
                const modal         = $("editProfileModal");
                const passwordModal = $("passwordModal");

                // Pesan error
                const errorBox      = $("editError");
                const passwordError = $("passwordError");

                // Elemen foto profil
                const avatarPreview = $("avatarPreview");
                const avatarUpload  = $("avatarUpload");

                const IKON_CENTANG =
                '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9.5"></circle><polyline points="8.5 12.2 10.8 14.5 15.5 9.8"></polyline></svg>';

                const IKON_PENSIL =
                '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>';

                const IKON_AVATAR_DEFAULT =
                '<svg viewBox="0 0 24 24" fill="#A3A3A3"><circle cx="12" cy="8.2" r="4.4"></circle><path d="M4.2 21c0-4.2 3.5-7.2 7.8-7.2s7.8 3 7.8 7.2"></path></svg>';

                let userSaatIni = ambilUser();

                // MENAMPILKAN FOTO PROFIL

                function tampilkanFotoProfil(u) {
                    avatarPreview.innerHTML = "";

                    if (u.foto_profil) {
                        const img = document.createElement("img");

                        img.src = "/storage/" + u.foto_profil;
                        img.alt = "Foto Profil";

                        img.onerror = function () {
                            avatarPreview.innerHTML = IKON_AVATAR_DEFAULT;
                        };

                        avatarPreview.appendChild(img);
                    } else {
                        avatarPreview.innerHTML = IKON_AVATAR_DEFAULT;
                    }
                }

                // MENAMPILKAN DATA PROFIL

                function isiProfil(u, insight) {
                    userSaatIni = u;

                    $("displayName").textContent  = u.nama || "-";
                    $("displayEmail").textContent = u.email || "-";
                    $("displayPhone").textContent = u.no_telp || "Belum diisi";

                    // Tampilkan foto profil
                    tampilkanFotoProfil(u);

                    // Status nomor telepon
                    const adaTelp = !!u.no_telp;

                    $("phoneIcon").className =
                    "check-icon " + (adaTelp ? "verified" : "pending");

                    $("phoneIcon").innerHTML =
                    adaTelp ? IKON_CENTANG : IKON_PENSIL;

                    $("phoneStatus").className =
                    adaTelp ? "status-green" : "status-muted";

                    $("phoneStatus").textContent =
                    adaTelp ? "Sudah diisi" : "Tambahkan nomor telepon";

                    // Role dan tombol aktivasi penjual
                    const tombol = $("btnAktifPenjual");

                    if (u.role === "calon_penjual") {
                        $("roleBadge").textContent = "Calon Penjual";
                        tombol.textContent = "Pengajuan Sedang Diproses";
                        tombol.style.opacity = "0.6";
                        tombol.style.pointerEvents = "none";
                    } else {
                        $("roleBadge").textContent = "Pembeli";
                    }

                    // Insight
                    if (insight) {
                        $("statDibeli").textContent    = insight.akun_dibeli ?? 0;
                        $("statTransaksi").textContent = insight.total_transaksi ?? 0;
                    }
                }

               const IKON_PERANGKAT =
    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="3" width="20" height="14" rx="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>';

async function muatSesiAktif() {
    const daftar = $("sessionList");

    try {
        const res = await fetch("/pembeli/sesi", {
            headers: { Accept: "application/json" },
        });
        if (!res.ok) throw new Error();

        const json = await res.json();
        const sesi = json.data || [];

        $("sessionCount").textContent = sesi.length + " sesi aktif";
        daftar.innerHTML = "";

        sesi.forEach(function (s) {
            const box = document.createElement("div");
            box.className = "session-box";
            box.style.marginBottom = "8px";

            const icon = document.createElement("div");
            icon.className = "session-icon";
            icon.innerHTML = IKON_PERANGKAT;

            const info = document.createElement("div");
            info.className = "session-info";

            const device = document.createElement("p");
            device.className = "session-device";
            device.textContent = s.device + (s.ini ? " (Perangkat ini)" : "");

            const meta = document.createElement("p");
            meta.className = "session-meta";
            meta.textContent = s.ip + " • " + (s.ini ? "Aktif sekarang" : s.relatif);

            info.append(device, meta);
            box.append(icon, info);
            daftar.appendChild(box);
        });
    } catch (e) {
        daftar.innerHTML = "";
        const p = document.createElement("p");
        p.className = "session-meta";
        p.textContent = "Tidak bisa memuat data sesi.";
        daftar.appendChild(p);
    }
}

muatSesiAktif();

                // EDIT PROFIL

                function bukaModal() {
                    $("inputName").value  = userSaatIni?.nama || "";
                    $("inputPhone").value = userSaatIni?.no_telp || "";

                    errorBox.style.display = "none";
                    modal.classList.add("show");
                }

                $("openEditModal").addEventListener("click", bukaModal);

                $("phoneItem").addEventListener("click", bukaModal);

                $("closeEditModal").addEventListener("click", () => {
                    modal.classList.remove("show");
                });

                $("editProfileForm").addEventListener("submit", async (e) => {
                    e.preventDefault();

                    errorBox.style.display = "none";

                    const tombolSimpan = e.target.querySelector(".btn-save");
                    tombolSimpan.disabled = true;

                    try {
                        const res = await apiAuth("/profil", {
                            method: "PUT",
                            headers: {
                                "Content-Type": "application/json"
                            },
                            body: JSON.stringify({
                                nama: $("inputName").value.trim(),
                                no_telp: $("inputPhone").value.trim() || null,
                            }),
                        });

                        const data = await res.json();

                        if (!res.ok) {
                            errorBox.textContent = pesanError(data);
                            errorBox.style.display = "block";
                            return;
                        }

                        const userBaru = {
                            ...userSaatIni,
                            ...data.data
                        };

                        localStorage.setItem("user", JSON.stringify(userBaru));

                        isiProfil(userBaru);

                        modal.classList.remove("show");

                        alert("Profil berhasil diperbarui!");

                    } catch (err) {
                        errorBox.textContent = "Tidak bisa terhubung ke server.";
                        errorBox.style.display = "block";

                    } finally {
                        tombolSimpan.disabled = false;
                    }
                });

                // UPLOAD FOTO PROFIL

                avatarUpload.addEventListener("change", async function () {
                    const file = this.files[0];

                    if (!file) return;

                    // Validasi ukuran maksimal 2 MB
                    if (file.size > 2 * 1024 * 1024) {
                        alert("Ukuran foto maksimal 2 MB.");
                        this.value = "";
                        return;
                    }

                    // Validasi format gambar
                    const formatDiizinkan = [
                        "image/jpeg",
                        "image/png",
                        "image/webp"
                    ];

                    if (!formatDiizinkan.includes(file.type)) {
                        alert("Format foto harus JPG, PNG, atau WEBP.");
                        this.value = "";
                        return;
                    }

                    // Preview sementara sebelum upload
                    const previewSebelumnya = avatarPreview.innerHTML;

                    const previewUrl = URL.createObjectURL(file);

                    const imgPreview = document.createElement("img");
                    imgPreview.src = previewUrl;
                    imgPreview.alt = "Preview Foto Profil";

                    avatarPreview.innerHTML = "";
                    avatarPreview.appendChild(imgPreview);

                    // Siapkan file untuk dikirim ke Laravel
                    const formData = new FormData();
                    formData.append("foto_profil", file);

                    try {
                        const res = await apiAuth("/profil/foto", {
                            method: "POST",
                            body: formData
                        });

                        const data = await res.json();

                        if (!res.ok) {
                            avatarPreview.innerHTML = previewSebelumnya;
                            alert(pesanError(data));
                            return;
                        }

                        // Perbarui data user
                        const userBaru = {
                            ...userSaatIni,
                            ...data.data
                        };

                        localStorage.setItem("user", JSON.stringify(userBaru));

                        isiProfil(userBaru);

                        alert("Foto profil berhasil diperbarui!");

                    } catch (err) {
                        avatarPreview.innerHTML = previewSebelumnya;
                        alert("Tidak bisa terhubung ke server.");

                    } finally {
                        URL.revokeObjectURL(previewUrl);
                        this.value = "";
                    }
                });

                // MODAL UBAH PASSWORD

                $("btnUbahPassword").addEventListener("click", (e) => {
                    e.preventDefault();

                    $("passwordForm").reset();
                    passwordError.style.display = "none";

                    passwordModal.classList.add("show");
                });

                $("closePasswordModal").addEventListener("click", () => {
                    passwordModal.classList.remove("show");
                    $("passwordForm").reset();
                    passwordError.style.display = "none";
                });

                // PROSES UBAH PASSWORD

                $("passwordForm").addEventListener("submit", async (e) => {
                    e.preventDefault();

                    passwordError.style.display = "none";

                    const passwordLama       = $("passwordLama").value;
                    const passwordBaru       = $("passwordBaru").value;
                    const passwordKonfirmasi = $("passwordKonfirmasi").value;

                    const tombolSimpan = e.target.querySelector(".btn-save");

                    // Validasi password baru
                    if (passwordBaru.length < 8) {
                        passwordError.textContent =
                        "Password baru minimal 8 karakter.";

                        passwordError.style.display = "block";
                        return;
                    }

                    if (passwordBaru !== passwordKonfirmasi) {
                        passwordError.textContent =
                        "Konfirmasi password baru tidak cocok.";

                        passwordError.style.display = "block";
                        return;
                    }

                    tombolSimpan.disabled = true;

                    try {
                        const res = await apiAuth("/profil/password", {
                            method: "PUT",
                            headers: {
                                "Content-Type": "application/json"
                            },
                            body: JSON.stringify({
                                password_lama: passwordLama,
                                password_baru: passwordBaru,
                                password_baru_confirmation: passwordKonfirmasi
                            }),
                        });

                        const data = await res.json();

                        if (!res.ok) {
                            passwordError.textContent = pesanError(data);
                            passwordError.style.display = "block";
                            return;
                        }

                        passwordModal.classList.remove("show");
                        $("passwordForm").reset();

                        alert("Password berhasil diperbarui!");

                    } catch (err) {
                        passwordError.textContent =
                        "Tidak bisa terhubung ke server.";

                        passwordError.style.display = "block";

                    } finally {
                        tombolSimpan.disabled = false;
                    }
                });

                // AKTIVASI PENJUAL


                $("btnAktifPenjual").addEventListener("click", (e) => {
                    e.preventDefault();

                    if (HALAMAN_MENU.penjual) {
                        window.location.href = HALAMAN_MENU.penjual;
                    } else {
                        alert("Halaman Daftar Jadi Penjual belum tersedia.");
                    }
                });

                // AMBIL DATA PROFIL

                isiProfil(userSaatIni);

                try {
                    const res  = await apiAuth("/profil");
                    const data = await res.json();

                    if (!res.ok) return;

                    if (!adalahPembeli(data.data)) {
                        window.location.href = "/index";
                        return;
                    }
                    const userBaru = {
                        ...userSaatIni,
                        ...data.data
                    };

                    localStorage.setItem("user", JSON.stringify(userBaru));

                    isiProfil(userBaru, data.insight);

                } catch (err) {
                }

            })();
        </script>

    </body>
</html>