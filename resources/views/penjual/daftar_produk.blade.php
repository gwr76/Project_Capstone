<!DOCTYPE html>
<html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @include('partials.pwa')
        <meta name="csrf-token" content="{{ csrf_token() }}" />

        <title>NEXAKUN - Kelola Produk Penjual</title>

        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Gurajada&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Funnel+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=42dot+Sans&display=swap" rel="stylesheet">

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

        <!-- CSS -->
        <link rel="stylesheet" href="{{ asset('css/penjual_layout.css') }}">
    </head>

    <body>
        @php
        $produkList  = $produkList ?? collect();
        $activeCount = $activeCount ?? $produkList->where('status', 'Tersedia')->count();
        $namaToko    = $namaToko ?? 'ALDONESIA HENGKER TZY';
        $notifCount  = $notifCount ?? 0;
        @endphp

        <div class="penjual-dashboard">

            <!-- HEADER -->
            <header class="penjual-header">

                <!-- LOGO -->
                <a href="/penjual/dashboard" class="header-logo" aria-label="NEXAKUN"></a>

                <!-- NOTIFICATION -->
                <a href="/penjual/notifikasi_penjual" class="notification-button" aria-label="Notifikasi">
                    <i class="fa-solid fa-bell" style="color:var(--blue);"></i>

                    @if (($notifCount ?? 0) > 0)
                    <span class="notification-dot"></span>
                    @endif
                </a>

            </header>

            <!-- SIDEBAR -->
            <aside class="penjual-sidebar">

                <nav class="sidebar-menu">

                    <!-- DASHBOARD -->
                    <a href="/penjual/dashboard" class="menu-link">
                        <i class="fa-solid fa-house"></i>
                        <span>Dashboard</span>
                    </a>

                    <!-- KELOLA PRODUK -->
                    <a href="/penjual/daftar_produk" class="menu-link active">
                        <i class="fa-solid fa-gamepad"></i>
                        <span>Kelola Produk</span>
                    </a>

                    <!-- LAPORAN -->
                    <a href="/penjual/laporan" class="menu-link">
                        <i class="fa-solid fa-receipt"></i>
                        <span>Laporan</span>
                    </a>

                    <!-- PROFIL SAYA -->
                    <a href="/penjual/profile_penjual" class="menu-link">
                        <i class="fa-solid fa-user-circle"></i>
                        <span>Profil Saya</span>
                    </a>

                </nav>

                <!-- KELUAR -->
                <a href="/index" class="logout-link sidebar-logout">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Keluar</span>
                </a>

            </aside>

            <!-- MAIN CONTENT -->
            <main class="penjual-content">

                <!-- SELLER HEADER BAR -->
                <div class="seller-header-bar">

                    <!-- Title & Verified Badge -->
                    <div class="seller-title-area">
                        <span class="badge-verified">
                            Penjual Terverifikasi <i class="fa-solid fa-check"></i>
                        </span>
                        <h1 class="seller-store-name">{{ $namaToko }}</h1>
                        <p style="color: var(--text-muted); font-size: 13px; margin-top: 6px;">
                            Akun Aktif saat ini: <strong id="produkActiveCounter" style="color: #058CFB;">{{ $activeCount }}</strong>
                        </p>
                    </div>

                    <!-- Search & Game Category Pills -->
                    <div class="seller-controls">

                        <div class="search-game-input">
                            <input type="text" id="searchInput" placeholder="Cari game..." oninput="filterProducts()">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>

                        <div class="game-filter-pills">
                            <button type="button" class="game-pill" data-game="pubg" onclick="setGameFilter(this, 'pubg')">PUBG</button>
                            <button type="button" class="game-pill" data-game="ml" onclick="setGameFilter(this, 'ml')">Mobile Legend</button>
                            <button type="button" class="game-pill" data-game="ff" onclick="setGameFilter(this, 'ff')">Free Fire</button>
                        </div>

                    </div>

                </div>

                @if (session('success'))
                <div style="background: rgba(34,197,94,0.16); border: 1px solid #22C55E; color: #22C55E; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-weight: 600;">
                    {{ session('success') }}
                </div>
                @endif

                <!-- GRID PRODUK -->
                <div class="products-grid" id="productsGrid">
                    @foreach ($produkList as $item)
                    @php
                    $pk           = $item->id_akungame ?? $item->id;
                    $kodeProduk   = 'PRD-' . str_pad($pk, 3, '0', STR_PAD_LEFT);
                    $namaProduk   = $item->nama_produk ?? $item->judul ?? ('Akun Game #' . $pk);
                    $deskripsi    = $item->deskripsi ?? $namaProduk;
                    $kategoriNama = $item->kategori->nama_game ?? 'PUBG Mobile';
                    $katLower     = strtolower($kategoriNama . ' ' . $namaProduk);

                    if (str_contains($katLower, 'mobile legend') || str_contains($katLower, 'mlbb') || preg_match('/\bml\b/', $katLower)) {
                    $catKey = 'ml';
                    } elseif (str_contains($katLower, 'free fire') || preg_match('/\bff\b/', $katLower)) {
                    $catKey = 'ff';
                    } else {
                    $catKey = 'pubg';
                    }

                    $statusDb = $item->status ?? 'Menunggu Validasi';
                    if ($statusDb === 'Tersedia') {
                    $statusLabel = 'Aktif';
                    $statusClass = 'aktif';
                    $statusNote  = 'Tampil di Marketplace';
                    } elseif ($statusDb === 'Terjual') {
                    $statusLabel = 'Terjual';
                    $statusClass = 'terjual';
                    $statusNote  = 'Sudah Terjual';
                    } elseif ($statusDb === 'Ditolak') {
                    $statusLabel = 'Ditolak';
                    $statusClass = 'nonaktif';
                    $statusNote  = 'Ditolak Admin';
                    } else {
                    $statusLabel = 'Nonaktif';
                    $statusClass = 'nonaktif';
                    $statusNote  = 'Menunggu Validasi Admin';
                    }

                    $hargaFormatted = 'Rp ' . number_format((float) ($item->harga ?? 0), 0, ',', '.');
                    $tanggalUpload  = $item->created_at ? $item->created_at->translatedFormat('d F Y') : '-';
                    $bindInfo       = $item->login_via ?? $item->bind_akun ?? 'Email Bersih (Unbind)';
                    $gambarUrl      = !empty($item->gambar) ? asset('storage/' . $item->gambar) : asset('images/v270_366.png');
                    @endphp

                    <div class="product-card-item"
                        data-id="{{ $pk }}"
                        data-kode="{{ $kodeProduk }}"
                        data-category="{{ $catKey }}"
                        data-title="{{ $namaProduk }}"
                        data-catlabel="{{ $kategoriNama }}"
                        data-price="{{ $hargaFormatted }}"
                        data-status="{{ $statusLabel }}"
                        data-statusclass="{{ $statusClass }}"
                        data-statusnote="{{ $statusNote }}"
                        data-date="{{ $tanggalUpload }}"
                        data-bind="{{ $bindInfo }}"
                        data-desc="{{ $deskripsi }}"
                        data-img="{{ $gambarUrl }}"
                        onclick="openDetailModal(this)">
                        <div class="card-thumbnail-wrap">
                            <span class="card-status-pill {{ $statusClass }}">{{ $statusLabel }}</span>
                            <img src="{{ $gambarUrl }}" alt="{{ $namaProduk }}">
                        </div>
                        <p class="card-desc-text">
                            {{ $deskripsi }}
                        </p>
                        <div class="card-footer-action">
                            <span class="card-price">{{ $hargaFormatted }}</span>
                            <div class="card-action-btns">
                                <button type="button" class="btn-icon-action edit" title="Edit Produk"
                                    onclick="event.stopPropagation(); editProduct('{{ $pk }}')">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <form method="POST" action="{{ url('/penjual/produk/' . $pk) }}" style="display:inline;"
                                    onclick="event.stopPropagation();"
                                    onsubmit="return confirm('Yakin ingin menghapus produk ini dari database?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon-action delete" title="Hapus Produk">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- PESAN JIKA KOSONG / TIDAK DITEMUKAN -->
                <div id="emptyStateMsg" style="display: {{ $produkList->isEmpty() ? 'block' : 'none' }}; text-align: center; padding: 60px 20px; color: #94A3B8;">
                    <i class="fa-solid fa-box-open" style="font-size: 40px; margin-bottom: 12px; color: #058CFB;"></i>
                    <p style="font-size: 16px; font-weight: 600; color: #FFFFFF;">Belum ada produk tersedia</p>
                    <p style="font-size: 13px; margin-top: 4px;">Silakan unggah akun game baru atau ubah kata kunci pencarian.</p>
                    <a href="/penjual/upload_produk" style="display:inline-block; margin-top: 16px; padding: 8px 18px; border-radius: 8px; border: 1px solid #058CFB; color: #058CFB; text-decoration: none; font-weight: 600;">
                        + Upload Produk Baru
                    </a>
                </div>

                <!-- PAGINATION -->
                <div class="pagination-wrap">
                    <button type="button" class="page-btn active">1</button>
                    <button type="button" class="page-btn">&gt;&gt;</button>
                </div>

                <!-- FOOTER -->
                <footer id="contact">
                    © 2026 NEXAKUN. Platform jual beli akun game.
                </footer>

            </main>

        </div>

        <!-- MODAL DETAIL PRODUK INTERAKTIF -->
        <div class="modal-product-overlay" id="detailModalOverlay" onclick="closeDetailModal()">
            <div class="modal-product-card" onclick="event.stopPropagation()">

                <button type="button" class="modal-close-btn" onclick="closeDetailModal()" aria-label="Tutup Modal">&times;</button>

                <div class="modal-product-header">
                    <span class="card-status-pill aktif" id="modalStatusBadge">Aktif</span>
                    <h2 id="modalTitle">-</h2>
                </div>

                <div class="modal-image-preview">
                    <img id="modalImg" src="{{ asset('images/v270_366.png') }}" alt="Preview Akun Game">
                </div>

                <div class="modal-info-grid">
                    <div class="modal-info-item">
                        <span>ID Produk</span>
                        <strong id="modalId">-</strong>
                    </div>
                    <div class="modal-info-item">
                        <span>Kategori Game</span>
                        <strong id="modalCategory">-</strong>
                    </div>
                    <div class="modal-info-item">
                        <span>Harga Jual</span>
                        <strong id="modalPrice" style="color: #058CFB;">-</strong>
                    </div>
                    <div class="modal-info-item">
                        <span>Tanggal Upload</span>
                        <strong id="modalDate">-</strong>
                    </div>
                    <div class="modal-info-item">
                        <span>Metode Login</span>
                        <strong id="modalBind">-</strong>
                    </div>
                    <div class="modal-info-item">
                        <span>Status Penjualan</span>
                        <strong id="modalStatusText" style="color: #2FAB26;">-</strong>
                    </div>
                </div>

                <div class="modal-description-box">
                    <h4>Deskripsi & Spesifikasi Akun:</h4>
                    <p id="modalDesc">-</p>
                </div>

                <div class="modal-actions-row">
                    <button type="button" class="btn-posting" style="background: transparent; border: 1px solid rgba(255,255,255,0.2); color: #fff;" onclick="closeDetailModal()">
                        Tutup
                    </button>
                    <button type="button" class="btn-posting" onclick="editProduct(currentProductId)">
                        <i class="fa-solid fa-pen"></i> Edit Produk
                    </button>
                </div>

            </div>
        </div>

        <!-- JAVASCRIPT LOGIC -->
        <script>
            let currentProductId = null;
            let activeGameFilter = 'all';

            function openDetailModal(card) {
                currentProductId = card.dataset.id;

                document.getElementById('modalId').textContent = card.dataset.kode;
                document.getElementById('modalTitle').textContent = card.dataset.title;
                document.getElementById('modalCategory').textContent = card.dataset.catlabel;
                document.getElementById('modalPrice').textContent = card.dataset.price;
                document.getElementById('modalDate').textContent = card.dataset.date;
                document.getElementById('modalBind').textContent = card.dataset.bind;
                document.getElementById('modalDesc').textContent = card.dataset.desc;
                document.getElementById('modalImg').src = card.dataset.img;

                const badge = document.getElementById('modalStatusBadge');
                badge.textContent = card.dataset.status;
                badge.className = 'card-status-pill ' + card.dataset.statusclass;

                const statusText = document.getElementById('modalStatusText');
                statusText.textContent = card.dataset.statusnote;
                statusText.style.color = card.dataset.statusclass === 'aktif'
                ? '#2FAB26'
                : (card.dataset.statusclass === 'terjual' ? '#FF383C' : '#FBBC05');

                document.getElementById('detailModalOverlay').classList.add('show');
            }

            function closeDetailModal() {
                document.getElementById('detailModalOverlay').classList.remove('show');
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeDetailModal();
            });

            function editProduct(id) {
                window.location.href = `/penjual/upload_produk?edit=${id}`;
            }

            function setGameFilter(btn, category) {
                if (activeGameFilter === category && btn.classList.contains('active')) {
                    activeGameFilter = 'all';
                    document.querySelectorAll('.game-pill').forEach(p => p.classList.remove('active'));
                } else {
                    activeGameFilter = category;
                    document.querySelectorAll('.game-pill').forEach(p => p.classList.remove('active'));
                    btn.classList.add('active');
                }
                filterProducts();
            }

            function filterProducts() {
                const q     = (document.getElementById('searchInput')?.value || '').toLowerCase().trim();
                const cards = document.querySelectorAll('.product-card-item');
                let visibleCount = 0;

                cards.forEach(card => {
                    const text         = (card.textContent || '').toLowerCase();
                    const title        = (card.dataset.title || '').toLowerCase();
                    const catLabel     = (card.dataset.catlabel || '').toLowerCase();
                    const combinedText = `${text} ${title} ${catLabel}`;

                    const matchGame   = activeGameFilter === 'all' || card.dataset.category === activeGameFilter;
                    const matchSearch = !q || combinedText.includes(q);

                    if (matchGame && matchSearch) {
                        card.style.display = '';
                        visibleCount += 1;
                    } else {
                        card.style.display = 'none';
                    }
                });

                const emptyMsg = document.getElementById('emptyStateMsg');
                if (emptyMsg) {
                    emptyMsg.style.display = visibleCount === 0 ? 'block' : 'none';
                }
            }
        </script>

        <script src="{{ asset('js/logout-link.js') }}"></script>
    </body>

</html>
