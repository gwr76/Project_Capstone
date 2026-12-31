<!DOCTYPE html>
<html lang="id">

    <head>
         <!-- admin_tema -->
        <script>
            const savedAdminTheme = localStorage.getItem("admin-theme") || "dark";
            document.documentElement.setAttribute("data-theme", savedAdminTheme);
        </script> 

        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @include('partials.pwa')
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>NEXAKUN - Kelola Produk</title>
        <link href="https://fonts.googleapis.com/css2?family=Gurajada&family=Funnel+Sans:wght@400;500;600;700&family=42dot+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
        <link rel="stylesheet" href="{{ asset('css/admin_produk.css') }}">
         <!-- admin_tema -->
        <link rel="stylesheet" href="{{ asset('css/admin_tema.css') }}"> 

        <style>
            .status-badge.status-pending {
                background-color: rgba(251, 188, 5, 0.16);
                color: #FBBC05;
                border: 1px solid rgba(251, 188, 5, 0.45);
            }

            .status-badge.status-rejected {
                background-color: rgba(239, 68, 68, 0.16);
                color: #EF4444;
                border: 1px solid rgba(239, 68, 68, 0.45);
            }

            .action-button.approve {
                background-color: rgba(34, 197, 94, 0.16);
                color: #22C55E;
                border: 1px solid rgba(34, 197, 94, 0.45);
            }

            .action-button.approve:hover {
                background-color: #22C55E;
                color: #FFFFFF;
            }

            .action-button.reject {
                background-color: rgba(239, 68, 68, 0.16);
                color: #EF4444;
                border: 1px solid rgba(239, 68, 68, 0.45);
            }

            .action-button.reject:hover {
                background-color: #EF4444;
                color: #FFFFFF;
            }

            .pending-badge-count {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                min-width: 20px;
                height: 20px;
                padding: 0 6px;
                margin-left: 6px;
                border-radius: 999px;
                background-color: #EF4444;
                color: #FFFFFF;
                font-size: 11px;
                font-weight: 700;
            }

            .admin-modal-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.72);
                z-index: 9999;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }

            .admin-modal-overlay.show {
                display: flex;
            }

            .admin-modal-box {
                width: 100%;
                max-width: 500px;
                background: #0F172A;
                border: 1px solid #058CFB;
                border-radius: 16px;
                padding: 24px;
                color: #FFFFFF;
                box-shadow: 0 20px 50px rgba(0, 0, 0, 0.65);
            }

            .admin-modal-box h3 {
                font-size: 19px;
                margin-bottom: 12px;
            }

            .admin-modal-box img {
                width: 100%;
                height: 180px;
                object-fit: cover;
                border-radius: 10px;
                margin-bottom: 14px;
                border: 1px solid #334155;
            }

            .admin-modal-meta {
                font-size: 13.5px;
                color: #CBD5E1;
                display: flex;
                flex-direction: column;
                gap: 6px;
                margin-bottom: 16px;
            }

            .admin-modal-actions {
                display: flex;
                justify-content: flex-end;
                gap: 10px;
            }

            .btn-modal {
                padding: 8px 16px;
                border-radius: 8px;
                border: none;
                font-weight: 700;
                font-size: 13px;
                cursor: pointer;
            }

            .btn-modal.close {
                background: #334155;
                color: #FFFFFF;
            }

            .btn-modal.acc {
                background: #22C55E;
                color: #FFFFFF;
            }
        </style>
    </head>

    <body>
        @php
        $produkList   = $produkList ?? collect();
        $pendingCount = $pendingCount ?? $produkList->where('status', 'Menunggu Validasi')->count();
        $notifCount   = $notifCount ?? $pendingCount;
        @endphp

        <header class="admin-header">

            <a href="/admin/dashboard" class="brand">
                <img src="{{ asset('images/v341_395.png') }}"
                    class="logo-dark" alt="NEXAKUN">

                <img src="{{ asset('images/v341_395_light.png') }}"
                    class="logo-light" alt="NEXAKUN">
            </a>

            <div class="header-actions">

                <!-- TOMBOL UBAH TEMA -->
                <button
                    type="button"
                    class="theme-button"
                    id="themeToggle"
                    aria-label="Ubah tema"
                    title="Ubah tema"
                >
                    <i class="fa-solid fa-sun" id="themeIcon"></i>
                </button>

                <!-- TOMBOL NOTIFIKASI -->
                <a href="/admin/notifikasi" class="notification-button" aria-label="Notifikasi">
                    <i class="fa-solid fa-bell"></i>

                    @if (($notifCount ?? 0) > 0)
                        <span class="notification-dot"></span>
                    @endif
                </a>

            </div>

        </header>  <!-- admin_tema -->
        
        <!-- SIDEBAR -->
        <aside class="admin-sidebar">

            <nav class="sidebar-menu">

                <a href="/admin/dashboard" class="menu-link">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>

                <a href="/admin/produk" class="menu-link active">
                    <i class="fa-solid fa-gamepad"></i>
                    <span>Kelola Produk</span>
                </a>

                <a href="/admin/user" class="menu-link">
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

        <main class="admin-content">

            <section class="page-heading">

                <h1>Kelola Produk</h1>

                <p>
                    Pantau transaksi, kelola akun game, dan pastikan setiap
                    aktivitas marketplace berjalan aman, cepat, dan terpercaya.
                </p>

            </section>

            @if (session('success'))
            <div style="background: rgba(34,197,94,0.16); border: 1px solid #22C55E; color: #22C55E; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-weight: 600;">
                {{ session('success') }}
            </div>
            @endif

            <section class="product-tabs">

                <button class="tab-button active" data-filter="semua">
                    Semua Produk
                </button>

                <button class="tab-button" data-filter="validasi" id="tabValidasiBtn">
                    Validasi Produk
                    @if ($pendingCount > 0)
                    <span class="pending-badge-count" id="pendingBadgeCount">{{ $pendingCount }}</span>
                    @endif
                </button>

            </section>

            <section class="product-panel">

                <div class="table-toolbar">

                    <div class="status-pill-group" id="statusPillGroup" role="group" aria-label="Filter Status Produk">
                        <button type="button" class="status-pill-btn" data-subfilter="terjual">TERJUAL</button>
                        <button type="button" class="status-pill-btn active" data-subfilter="tersedia">TERSEDIA</button>
                    </div>

                    <div class="toolbar-actions">
                        <button type="button" class="btn-print" onclick="window.print()" title="Cetak Data Produk">
                            <i class="fa-solid fa-print"></i>
                            <span>Cetak</span>
                        </button>

                        <label class="search-box">
                            <input type="search" id="productSearch" placeholder="Cari Produk...">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </label>
                    </div>

                </div>


                <div class="table-scroll">

                    <table class="product-table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Toko</th>
                                <th>Kategori</th>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="productTableBody">
                            @forelse ($produkList as $index => $item)
                            @php
                            $pk       = $item->id_akungame ?? $item->id;
                            $statusDb = $item->status ?? 'Menunggu Validasi';

                            // Mapping ke kategori filter JS: validasi / aktif / terjual / ditolak
                            if ($statusDb === 'Menunggu Validasi') {
                            $rowStatus = 'validasi';
                            } elseif ($statusDb === 'Terjual') {
                            $rowStatus = 'terjual';
                            } elseif ($statusDb === 'Ditolak') {
                            $rowStatus = 'ditolak';
                            } else {
                            $rowStatus = 'aktif';
                            }

                            $namaToko       = $item->penjual->nama ?? $item->penjual->name ?? ('Penjual #' . ($item->id_user ?? '-'));
                            $namaKategori   = $item->kategori->nama_game ?? 'Game';
                            $namaProduk     = $item->nama_produk ?? $item->judul ?? ('Akun Game #' . $pk);
                            $hargaFormatted = 'Rp' . number_format((float) ($item->harga ?? 0), 0, ',', '.');
                            $deskripsi      = $item->deskripsi ?? '-';
                            $gambarUrl      = !empty($item->gambar) ? asset('storage/' . $item->gambar) : asset('images/v270_378.png');
                            @endphp
                            <tr data-status="{{ $rowStatus }}" data-id="{{ $pk }}">
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $namaToko }}</td>
                                <td>{{ $namaKategori }}</td>
                                <td class="product-name">{{ $namaProduk }}</td>
                                <td>{{ $hargaFormatted }}</td>
                                <td>
                                    @if ($rowStatus === 'validasi')
                                    <span class="status-badge status-pending">Menunggu Validasi</span>
                                    @elseif ($rowStatus === 'terjual')
                                    <span class="status-badge status-sold">Terjual</span>
                                    @elseif ($rowStatus === 'ditolak')
                                    <span class="status-badge status-rejected">Ditolak</span>
                                    @else
                                    <span class="status-badge status-active">Aktif</span>
                                    @endif
                                </td>
                                <td class="action-cell">
                                    <button type="button" class="action-button view" title="Cek Detail Akun"
                                        data-id="{{ $pk }}"
                                        data-nama="{{ $namaProduk }}"
                                        data-toko="{{ $namaToko }}"
                                        data-kategori="{{ $namaKategori }}"
                                        data-harga="{{ $hargaFormatted }}"
                                        data-deskripsi="{{ $deskripsi }}"
                                        data-gambar="{{ $gambarUrl }}"
                                        data-status="{{ $rowStatus }}"
                                        onclick="openValidationModal(this)">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>

                                    @if ($rowStatus === 'validasi')
                                    <form method="POST" action="{{ url('/admin/produk/' . $pk . '/approve') }}" style="display:inline;"
                                        onsubmit="return confirm('ACC dan tayangkan akun ini ke marketplace?')">
                                        @csrf
                                        <button type="submit" class="action-button approve" title="ACC / Setujui Produk">
                                            <i class="fa-solid fa-check"></i>
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ url('/admin/produk/' . $pk . '/reject') }}" style="display:inline;"
                                        onsubmit="return confirm('Tolak pengajuan produk ini?')">
                                        @csrf
                                        <button type="submit" class="action-button reject" title="Tolak Produk">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr id="dbEmptyRow">
                                <td colspan="7" style="text-align:center; padding:24px;">Belum ada data produk di database.</td>
                            </tr>
                            @endforelse
                        </tbody>

                    </table>

                    <p class="empty-message" id="emptyMessage" hidden>
                        Produk tidak ditemukan.
                    </p>

                </div>

                <div class="table-footer">

                    <span class="table-info" id="tableInfo">
                        Menampilkan {{ $produkList->count() }} produk
                    </span>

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

        <div class="admin-modal-overlay" id="detailValidationModal" onclick="closeValidationModal()">
            <div class="admin-modal-box" onclick="event.stopPropagation()">
                <h3 id="valModalTitle">Detail Pengajuan Produk</h3>
                <img id="valModalImg" src="{{ asset('images/v270_378.png') }}" alt="Screenshot Akun">
                <div class="admin-modal-meta">
                    <div>
                        <strong>Toko Penjual:</strong>
                        <span id="valModalToko">-</span>
                    </div>
                    <div>
                        <strong>Kategori Game:</strong>
                        <span id="valModalKategori">-</span>
                    </div>
                    <div>
                        <strong>Harga Jual:</strong>
                        <span id="valModalHarga" style="color:#058CFB;">-</span>
                    </div>
                    <div>
                        <strong>Spesifikasi Akun:</strong>
                        <span id="valModalDesc">-</span>
                    </div>
                </div>
                <div class="admin-modal-actions">
                    <button type="button" class="btn-modal close" onclick="closeValidationModal()">Tutup</button>
                    <form method="POST" id="valModalAccForm" action="" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-modal acc" id="valModalAccBtn">
                            <i class="fa-solid fa-check"></i> ACC & Tayangkan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- JAVASCRIPT -->
        <script>
            const searchInput      = document.getElementById("productSearch");
            const tabs             = document.querySelectorAll(".tab-button");
            const statusPillGroup  = document.getElementById("statusPillGroup");
            const subFilterButtons = document.querySelectorAll(".status-pill-btn");
            const emptyMessage     = document.getElementById("emptyMessage");
            const tableInfo        = document.getElementById("tableInfo");

            let activeFilter = "semua";
            let activeSubFilter = "tersedia";

            function openValidationModal(btn) {
                const id     = btn.dataset.id;
                const status = btn.dataset.status;

                document.getElementById("valModalTitle").textContent = btn.dataset.nama;
                document.getElementById("valModalImg").src = btn.dataset.gambar;
                document.getElementById("valModalToko").textContent = btn.dataset.toko;
                document.getElementById("valModalKategori").textContent = btn.dataset.kategori;
                document.getElementById("valModalHarga").textContent = btn.dataset.harga;
                document.getElementById("valModalDesc").textContent = btn.dataset.deskripsi || "-";

                const accForm = document.getElementById("valModalAccForm");
                if (status === "validasi") {
                    accForm.action = `/admin/produk/${id}/approve`;
                    accForm.style.display = "inline";
                } else {
                    accForm.style.display = "none";
                }

                document.getElementById("detailValidationModal").classList.add("show");
            }

            function closeValidationModal() {
                document.getElementById("detailValidationModal").classList.remove("show");
            }

            function filterProducts() {
                const rows       = [...document.querySelectorAll(".product-table tbody tr[data-status]")];
                const dbEmptyRow = document.getElementById("dbEmptyRow");
                const keyword    = searchInput.value.toLowerCase().trim();
                let visibleCount = 0;

                rows.forEach((row) => {
                    const matchesText = row.textContent.toLowerCase().includes(keyword);
                    let matchesFilter = true;

                    if (activeFilter === "validasi") {
                        matchesFilter = row.dataset.status === "validasi";
                    } else {
                        if (activeSubFilter === "tersedia") {
                            matchesFilter = row.dataset.status === "aktif";
                        } else if (activeSubFilter === "terjual") {
                            matchesFilter = row.dataset.status === "terjual";
                        } else {
                            matchesFilter = row.dataset.status !== "validasi";
                        }
                    }

                    const showRow = matchesText && matchesFilter;
                    row.hidden = !showRow;

                    if (showRow) {
                        visibleCount++;
                        row.cells[0].textContent = visibleCount;
                    }
                });

                if (dbEmptyRow) {
                    dbEmptyRow.hidden = rows.length > 0;
                }

                emptyMessage.hidden = (rows.length === 0) || (visibleCount !== 0);
                tableInfo.textContent = `Menampilkan ${visibleCount} produk`;
            }

            searchInput.addEventListener("input", filterProducts);

            subFilterButtons.forEach((btn) => {
                btn.addEventListener("click", () => {
                    if (btn.classList.contains("active")) {
                        btn.classList.remove("active");
                        activeSubFilter = "semua";
                    } else {
                        subFilterButtons.forEach((b) => b.classList.remove("active"));
                        btn.classList.add("active");
                        activeSubFilter = btn.dataset.subfilter;
                    }
                    filterProducts();
                });
            });

            tabs.forEach((tab) => {
                tab.addEventListener("click", () => {
                    tabs.forEach((item) => item.classList.remove("active"));
                    tab.classList.add("active");
                    activeFilter = tab.dataset.filter;

                    if (statusPillGroup) {
                        statusPillGroup.style.display = activeFilter === "semua" ? "inline-flex" : "none";
                    }

                    filterProducts();
                });
            });

            filterProducts();
        </script>
        <script src="{{ asset('js/admin_tema.js') }}"></script> <!-- admin_tema -->
        <script src="{{ asset('js/logout-link.js') }}"></script>

    </body>

</html>
