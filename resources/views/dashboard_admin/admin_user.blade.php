<!DOCTYPE html>
<html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @include('partials.pwa')
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <title>NEXAKUN - Kelola Akun</title>
        <link rel="icon" type="image/png" href="{{ asset('images/v341_395.png') }}">
        <link href="https://fonts.googleapis.com/css?family=Gurajada&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=Funnel+Sans:wght@400;500;600;700&display=swap"  rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=42dot+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
        <link rel="stylesheet" href="{{ asset('css/admin_user.css') }}" />

        <style>
            .modal-box { max-height: 90vh; overflow-y: auto; }
            .doc-images { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 14px; }
            .doc-images:empty { display: none; }
            .doc-images a { display: block; text-align: center; color: #CBD5E1; font-size: 12px; text-decoration: none; }
            .doc-images img {
                height: 120px; max-width: 100%; object-fit: cover;
                border-radius: 8px; border: 1px solid #334155; display: block; margin-bottom: 4px;
            }
        </style>
    </head>

    <body>
        @php
        $users      = $users ?? collect();
        $penjuals   = $penjuals ?? collect();
        $notifCount = $notifCount ?? 0;
        @endphp

        <div class="admin-layout">

            <header class="admin-header">
                <a href="/admin/dashboard" class="brand">
                    <img src="{{ asset('images/v341_395.png') }}" alt="NEXAKUN">
                </a>

                <a href="/admin/notifikasi" class="notification-button" aria-label="Notifikasi">
                    <i class="fa-solid fa-bell"></i>

                    @if ($notifCount > 0)
                    <span class="notification-dot"></span>
                    @endif
                </a>
            </header>


            <!-- SIDEBAR -->
            <aside class="admin-sidebar">
                <nav class="sidebar-menu">
                    <a href="/admin/dashboard" class="menu-link">
                        <i class="fa-solid fa-house"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="/admin/produk" class="menu-link">
                        <i class="fa-solid fa-gamepad"></i>
                        <span>Kelola Produk</span>
                    </a>

                    <a href="/admin/user" class="menu-link active">
                        <i class="fa-solid fa-users"></i>
                        <span>Kelola Akun</span>
                    </a>

                    <a href="/admin/laporan" class="menu-link">
                        <i class="fa-solid fa-chart-column"></i>
                        <span>Laporan</span>
                    </a>

                    <a href="/admin/pesanan" class="menu-link">
                        <i class="fa-solid fa-receipt"></i>
                        <span>Pesanan</span>
                    </a>
                </nav>

                <a href="/index" class="logout-link sidebar-logout">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Keluar</span>
                </a>
            </aside>


            <!-- MAIN CONTENT -->
            <main class="admin-content">

                <section class="page-heading">
                    <h1>Kelola Pengguna</h1>
                    <p>
                        Pantau transaksi, kelola akun pengguna marketplace, dan validasi berkas penjual untuk memastikan
                        ekosistem perdagangan akun game yang aman dan terpercaya.
                    </p>
                </section>

                @if (session('success'))
                <div style="background: rgba(34,197,94,0.16); border: 1px solid #22C55E; color: #22C55E; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-weight: 600;">
                    {{ session('success') }}
                </div>
                @endif

                <section class="account-tabs" role="tablist">
                    <button type="button" class="tab-button active" id="tabSemua" data-tab="semua" role="tab"
                        aria-selected="true" aria-controls="panelSemua">
                        Semua Pengguna
                    </button>
                    <button type="button" class="tab-button" id="tabValidasi" data-tab="validasi" role="tab"
                        aria-selected="false" aria-controls="panelValidasi">
                        Validasi Penjual
                    </button>
                </section>

                <section class="account-panel" id="panelSemua" role="tabpanel" aria-labelledby="tabSemua">

                    <div class="table-toolbar">
                        <div class="pill-group" id="rolePillGroup" role="group" aria-label="Filter Role Pengguna">
                            <button type="button" class="pill-btn active" data-role="semua">SEMUA</button>
                            <button type="button" class="pill-btn" data-role="pembeli">PEMBELI</button>
                            <button type="button" class="pill-btn" data-role="penjual">PENJUAL</button>
                        </div>

                        <div class="toolbar-actions">
                            <button type="button" class="btn-print" onclick="window.print()" title="Cetak Data Pengguna">
                                <i class="fa-solid fa-print"></i>
                                <span>Cetak</span>
                            </button>

                            <label class="search-box">
                                <input type="search" id="userSearch" placeholder="Cari Pengguna...">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </label>
                        </div>
                    </div>

                    <div class="table-scroll">
                        <table class="account-table" id="userTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Username / Nama</th>
                                    <th>Email</th>
                                    <th>No Telepon</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($users as $index => $u)
                                @php
                                $uPk         = $u->id_user ?? $u->id;
                                $uName       = $u->nama ?? $u->name ?? ('User #' . $uPk);
                                $uEmail      = $u->email ?? '-';
                                $uPhone      = $u->no_telp ?? '-';
                                $uRoleRaw    = strtolower($u->role ?? 'pembeli');
                                $uRoleFilter = $uRoleRaw === 'penjual' ? 'penjual' : ($uRoleRaw === 'admin' ? 'admin' : 'pembeli');
                                @endphp
                                <tr data-role="{{ $uRoleFilter }}" data-status="aktif">
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $uName }}</td>
                                    <td>{{ $uEmail }}</td>
                                    <td>{{ $uPhone }}</td>
                                    <td>
                                        @if ($uRoleRaw === 'penjual')
                                        <span class="role-badge penjual">Penjual</span>
                                        @elseif ($uRoleRaw === 'calon_penjual')
                                        <span class="role-badge">Calon Penjual</span>
                                        @elseif ($uRoleRaw === 'admin')
                                        <span class="role-badge penjual">Admin</span>
                                        @else
                                        <span class="role-badge">Pembeli</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="status-badge status-active">Aktif</span>
                                    </td>
                                    <td class="action-cell">
                                        <button type="button" class="action-button" title="Lihat Profil"
                                            data-nama="{{ $uName }}"
                                            data-email="{{ $uEmail }}"
                                            data-telp="{{ $uPhone }}"
                                            data-role="{{ ucfirst(str_replace('_', ' ', $uRoleRaw)) }}"
                                            onclick="showUserDetailModal(this)">
                                            <i class="fa-regular fa-eye"></i>
                                        </button>

                                        @if ($uRoleRaw !== 'admin')
                                        <form method="POST" action="{{ url('/admin/user/' . $uPk) }}" style="display:inline;"
                                            onsubmit="return confirm('Hapus akun pengguna ini secara permanen?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-button delete" title="Hapus Pengguna">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </button>
                                        </form>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr id="userDbEmpty">
                                    <td colspan="7" style="text-align:center; padding:24px;">Belum ada data pengguna di database.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <p class="empty-message" id="userEmptyMessage" hidden>Pengguna tidak ditemukan.</p>
                    </div>

                    <div class="table-footer">
                        <span class="table-info" id="userInfo">Menampilkan {{ $users->count() }} pengguna</span>
                        <div class="pagination">
                            <button class="page-button current">1</button>
                            <button class="page-button">
                                <i class="fa-solid fa-angles-right"></i>
                            </button>
                        </div>
                    </div>

                </section>

                <section class="account-panel hidden" id="panelValidasi" role="tabpanel" aria-labelledby="tabValidasi">

                    <div class="table-toolbar">
                        <div class="pill-group" id="statusPillGroup" role="group" aria-label="Filter Status Validasi">
                            <button type="button" class="pill-btn active" data-vstatus="semua">SEMUA</button>
                            <button type="button" class="pill-btn" data-vstatus="menunggu">MENUNGGU</button>
                            <button type="button" class="pill-btn" data-vstatus="disetujui">DISETUJUI</button>
                            <button type="button" class="pill-btn" data-vstatus="ditolak">DITOLAK</button>
                        </div>

                        <div class="toolbar-actions">
                            <button type="button" class="btn-print" onclick="window.print()"
                                title="Cetak Data Validasi Penjual">
                                <i class="fa-solid fa-print"></i>
                                <span>Cetak</span>
                            </button>

                            <label class="search-box">
                                <input type="search" id="validationSearch" placeholder="Cari Toko / Nama / No HP...">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </label>
                        </div>
                    </div>

                    <div class="table-scroll">
                        <table class="account-table" id="validationTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Toko</th>
                                    <th>Nama</th>
                                    <th>No HP</th>
                                    <th>Dokumen</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $valNo = 0; @endphp

                                @foreach ($penjuals as $p)
                                @php
                                $valNo++;
                                $pPk          = $p->id_penjual;
                                $owner        = $p->user;
                                $tokoNama     = $p->nama_toko ?? ('Toko #' . $pPk);
                                $pemilikNama  = $owner->nama ?? '-';
                                $pemilikEmail = $owner->email ?? '-';
                                $pemilikHp    = $p->no_telp_wa ?? ($owner->no_telp ?? '-');
                                $statusRaw    = strtolower($p->status_pengajuan ?? 'menunggu');

                                if (in_array($statusRaw, ['disetujui', 'diterima', 'approved'])) {
                                $vStatus = 'disetujui';
                                } elseif (in_array($statusRaw, ['ditolak', 'rejected'])) {
                                $vStatus = 'ditolak';
                                } else {
                                $vStatus = 'menunggu';
                                }

                                $waktuPengajuan = $p->created_at ? $p->created_at->format('d M Y, H:i') . ' WIB' : '-';
                                @endphp
                                <tr data-vstatus="{{ $vStatus }}">
                                    <td>{{ $valNo }}</td>
                                    <td>
                                        <strong>{{ $tokoNama }}</strong>
                                    </td>
                                    <td>{{ $pemilikNama }}</td>
                                    <td>{{ $pemilikHp }}</td>
                                    <td>
                                        <button type="button" class="doc-button"
                                            data-toko="{{ $tokoNama }}"
                                            data-pemilik="{{ $pemilikNama }}"
                                            data-email="{{ $pemilikEmail }}"
                                            data-nik="{{ $p->nik }}"
                                            data-kategori="{{ $p->kategori_game }}"
                                            data-wa="{{ $pemilikHp }}"
                                            data-pencairan="{{ $p->metode_pencairan }} - {{ $p->no_ewallet }} a.n. {{ $p->nama_ewallet }}"
                                            data-deskripsi="{{ $p->deskripsi }}"
                                            data-status="{{ $p->status_pengajuan }}"
                                            data-waktu="{{ $waktuPengajuan }}"
                                            data-ktp="{{ $p->foto_ktp ? asset('storage/' . $p->foto_ktp) : '' }}"
                                            data-selfie="{{ $p->foto_selfie_ktp ? asset('storage/' . $p->foto_selfie_ktp) : '' }}"
                                            data-kk="{{ $p->foto_kk ? asset('storage/' . $p->foto_kk) : '' }}"
                                            onclick="showDocModal(this)">
                                            <i class="fa-solid fa-file-lines"></i> Dokumen
                                        </button>
                                    </td>
                                    <td>
                                        @if ($vStatus === 'disetujui')
                                        <span class="status-badge status-approved">Disetujui</span>
                                        @elseif ($vStatus === 'ditolak')
                                        <span class="status-badge status-rejected">Ditolak</span>
                                        @else
                                        <span class="status-badge status-waiting">Menunggu</span>
                                        @endif
                                    </td>
                                    <td class="action-cell">
                                        @if ($vStatus === 'menunggu')
                                        <form method="POST" action="{{ url('/admin/penjual/' . $pPk . '/setujui') }}" style="display:inline;"
                                            onsubmit="return confirm('Setujui pengajuan penjual ini?')">
                                            @csrf
                                            <button type="submit" class="action-button approve" title="Setujui Validasi">
                                                <i class="fa-solid fa-check"></i>
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ url('/admin/penjual/' . $pPk . '/reject') }}" style="display:inline;"
                                            onsubmit="return confirm('Tolak pengajuan penjual ini?')">
                                            @csrf
                                            <button type="submit" class="action-button reject" title="Tolak Validasi">
                                                <i class="fa-solid fa-xmark"></i>
                                            </button>
                                        </form>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach

                                @if ($valNo === 0)
                                <tr id="valDbEmpty">
                                    <td colspan="7" style="text-align:center; padding:24px;">Belum ada data pengajuan validasi penjual di database.</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>

                        <p class="empty-message" id="validationEmptyMessage" hidden>Data validasi penjual tidak ditemukan.</p>
                    </div>

                    <div class="table-footer">
                        <span class="table-info" id="validationInfo">Menampilkan {{ $valNo }} permohonan validasi</span>
                        <div class="pagination">
                            <button class="page-button current">1</button>
                            <button class="page-button">
                                <i class="fa-solid fa-angles-right"></i>
                            </button>
                        </div>
                    </div>

                </section>

                <footer id="contact">
                    © 2026 NEXAKUN. Platform jual beli akun game.
                </footer>

            </main>

        </div>

        <div class="modal-overlay" id="docModalOverlay">
            <div class="modal-box">
                <div class="modal-header">
                    <h3 id="modalTitle">Verifikasi Dokumen Toko</h3>
                    <button type="button" class="modal-close-btn" onclick="closeDocModal()">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="doc-images" id="modalImages"></div>
                    <ul class="doc-detail-list" id="modalDetailList"></ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="modal-action-btn secondary" onclick="closeDocModal()">Tutup</button>
                </div>
            </div>
        </div>


        <!--JAVASCRIPT -->
        <script>
            // Tab elements
            const tabButtons    = document.querySelectorAll(".tab-button");
            const panelSemua    = document.getElementById("panelSemua");
            const panelValidasi = document.getElementById("panelValidasi");

            const userSearch       = document.getElementById("userSearch");
            const roleButtons      = document.querySelectorAll("#rolePillGroup .pill-btn");
            const userRows         = [...document.querySelectorAll("#userTable tbody tr[data-role]")];
            const userEmptyMessage = document.getElementById("userEmptyMessage");
            const userInfo         = document.getElementById("userInfo");
            let activeRole = "semua";

            const validationSearch       = document.getElementById("validationSearch");
            const vstatusButtons         = document.querySelectorAll("#statusPillGroup .pill-btn");
            const validationRows         = [...document.querySelectorAll("#validationTable tbody tr[data-vstatus]")];
            const validationEmptyMessage = document.getElementById("validationEmptyMessage");
            const validationInfo         = document.getElementById("validationInfo");
            let activeVStatus = "semua";

            function switchTab(targetTab) {
                tabButtons.forEach(btn => {
                    const isActive = btn.dataset.tab === targetTab;
                    btn.classList.toggle("active", isActive);
                    btn.setAttribute("aria-selected", isActive);
                });

                if (targetTab === "semua") {
                    panelSemua.classList.remove("hidden");
                    panelValidasi.classList.add("hidden");
                    filterUsers();
                } else if (targetTab === "validasi") {
                    panelSemua.classList.add("hidden");
                    panelValidasi.classList.remove("hidden");
                    filterValidations();
                }
            }

            tabButtons.forEach(btn => {
                btn.addEventListener("click", () => switchTab(btn.dataset.tab));
            });

            function filterUsers() {
                const keyword = userSearch.value.toLowerCase().trim();
                let count = 0;

                userRows.forEach(row => {
                    const matchSearch = row.textContent.toLowerCase().includes(keyword);
                    const matchRole   = activeRole === "semua" || row.dataset.role === activeRole;
                    const show        = matchSearch && matchRole;
                    row.hidden = !show;
                    if (show) count++;
                });

                if (userRows.length > 0) {
                    userEmptyMessage.hidden = count !== 0;
                }
                userInfo.textContent = `Menampilkan ${count} pengguna`;
            }

            userSearch.addEventListener("input", filterUsers);

            roleButtons.forEach(btn => {
                btn.addEventListener("click", () => {
                    roleButtons.forEach(b => b.classList.remove("active"));
                    btn.classList.add("active");
                    activeRole = btn.dataset.role;
                    filterUsers();
                });
            });

            function filterValidations() {
                const keyword = validationSearch.value.toLowerCase().trim();
                let count = 0;

                validationRows.forEach(row => {
                    const matchSearch = row.textContent.toLowerCase().includes(keyword);
                    const matchStatus = activeVStatus === "semua" || row.dataset.vstatus === activeVStatus;
                    const show        = matchSearch && matchStatus;
                    row.hidden = !show;
                    if (show) count++;
                });

                if (validationRows.length > 0) {
                    validationEmptyMessage.hidden = count !== 0;
                }
                validationInfo.textContent = `Menampilkan ${count} permohonan validasi`;
            }

            validationSearch.addEventListener("input", filterValidations);

            vstatusButtons.forEach(btn => {
                btn.addEventListener("click", () => {
                    vstatusButtons.forEach(b => b.classList.remove("active"));
                    btn.classList.add("active");
                    activeVStatus = btn.dataset.vstatus;
                    filterValidations();
                });
            });

            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get("tab") === "validasi" || window.location.hash === "#validasi") {
                switchTab("validasi");
            }

            const docModalOverlay = document.getElementById("docModalOverlay");
            const modalTitle      = document.getElementById("modalTitle");
            const modalImages     = document.getElementById("modalImages");
            const modalDetailList = document.getElementById("modalDetailList");

            function renderDetail(rows) {
                modalDetailList.innerHTML = "";
                rows.forEach(([label, value]) => {
                    if (!value) return;
                    const li = document.createElement("li");
                    li.append(label + ": ");
                    const strong = document.createElement("strong");
                    strong.textContent = value;
                    li.appendChild(strong);
                    modalDetailList.appendChild(li);
                });
            }

            function renderImages(items) {
                modalImages.innerHTML = "";
                items.forEach(([label, url]) => {
                    if (!url) return;
                    const a = document.createElement("a");
                    a.href = url;
                    a.target = "_blank";
                    a.rel = "noopener";
                    const img = document.createElement("img");
                    img.src = url;
                    img.alt = label;
                    const cap = document.createElement("div");
                    cap.textContent = label;
                    a.append(img, cap);
                    modalImages.appendChild(a);
                });
            }

            function showDocModal(btn) {
                const d = btn.dataset;
                modalTitle.textContent = `Dokumen: ${d.toko}`;

                renderImages([
                    ["KTP", d.ktp],
                    ["Selfie KTP", d.selfie],
                    ["Kartu Keluarga", d.kk],
                ]);

                renderDetail([
                    ["Nama Toko", d.toko],
                    ["Pemilik", d.pemilik],
                    ["Email", d.email],
                    ["NIK", d.nik],
                    ["Kategori Game", d.kategori],
                    ["WhatsApp", d.wa],
                    ["Pencairan", d.pencairan],
                    ["Deskripsi", d.deskripsi],
                    ["Status", d.status],
                    ["Waktu Pengajuan", d.waktu],
                ]);

                docModalOverlay.classList.add("active");
            }

            function showUserDetailModal(btn) {
                const d = btn.dataset;
                modalTitle.textContent = "Detail Pengguna";
                renderImages([]);
                renderDetail([
                    ["Nama", d.nama],
                    ["Email", d.email],
                    ["No Telepon", d.telp],
                    ["Role", d.role],
                ]);
                docModalOverlay.classList.add("active");
            }

            function closeDocModal() {
                docModalOverlay.classList.remove("active");
            }

            docModalOverlay.addEventListener("click", (e) => {
                if (e.target === docModalOverlay) closeDocModal();
            });
        </script>
        <script src="{{ asset('js/logout-link.js') }}"></script>
    </body>

</html>