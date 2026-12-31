<!DOCTYPE html>
<html lang="id">
<!-- head lama -->
<!-- <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @include('partials.pwa')
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <title>NEXAKUN - Kelola Pesanan Admin</title>
        <link href="https://fonts.googleapis.com/css?family=Gurajada&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Funnel+Sans:wght@400;600;700&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=42dot+Sans&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
        <link rel="stylesheet" href="{{ asset('css/admin_pesanan.css') }}">
    </head> -->

<!-- head baru -->

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.pwa')
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>NEXAKUN - Kelola Pesanan Admin</title>

    <script>
        const savedAdminTheme = localStorage.getItem("admin-theme") || "dark";
        document.documentElement.setAttribute("data-theme", savedAdminTheme);
    </script>

    <link href="https://fonts.googleapis.com/css?family=Gurajada&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Funnel+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=42dot+Sans&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/admin_pesanan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_tema.css') }}">
</head>

<body>

    <div class="admin-layout">

        <!-- header lama  -->
        <!-- <header class="admin-header">
            <a href="/admin/dashboard" class="brand">
                <img src="{{ asset('images/v341_395.png') }}" alt="NEXAKUN">
            </a>

            <a href="/admin/notifikasi" class="notification-button" aria-label="Notifikasi">
                <i class="fa-solid fa-bell"></i>

                @if (($notifCount ?? 0) > 0)
                <span class="notification-dot"></span>
                @endif
            </a>
        </header> -->

        <!-- header baru -->
        <header class="admin-header">
            <a href="/admin/dashboard" class="brand">
                <img src="{{ asset('images/v341_395.png') }}"
                    class="logo-dark"
                    alt="NEXAKUN">

                <img src="{{ asset('images/v341_395_light.png') }}"
                    class="logo-light"
                    alt="NEXAKUN">
            </a>

            <div class="header-actions">
                <button type="button"
                    class="theme-button"
                    id="themeToggle"
                    aria-label="Ubah tema"
                    title="Ubah tema">
                    <i class="fa-solid fa-sun" id="themeIcon"></i>
                </button>

                <a href="/admin/notifikasi"
                    class="notification-button"
                    aria-label="Notifikasi">
                    <i class="fa-solid fa-bell"></i>

                    @if (($notifCount ?? 0) > 0)
                    <span class="notification-dot"></span>
                    @endif
                </a>
            </div>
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

                <a href="/admin/user" class="menu-link">
                    <i class="fa-solid fa-users"></i>
                    <span>Kelola Akun</span>
                </a>

                <a href="/admin/laporan" class="menu-link">
                    <i class="fa-solid fa-chart-column"></i>
                    <span>Laporan</span>
                </a>

                <a href="/admin/pesanan" class="menu-link active">
                    <i class="fa-solid fa-receipt"></i>
                    <span>Pesanan</span>
                </a>

            </nav>

            <a href="/index" class="logout-link sidebar-logout">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Keluar</span>
            </a>
        </aside>

        <main class="admin-main">

            <div class="page-heading">
                <div>
                    <h1 class="page-title">Kelola <span>Pesanan</span>
                    </h1>
                    <p class="page-sub">Verifikasi dan kelola semua pesanan yang masuk.</p>
                </div>
            </div>

            <div class="toolbar">
                <div class="search-box">
                    <i class="fa fa-search"></i>
                    <input type="search" id="searchInput" placeholder="Cari ID transaksi, pembeli..."
                        oninput="filterOrders()">
                </div>
                <div class="filter-pills">
                    <button class="pill active" data-status="all" onclick="setFilter(this,'all')">Semua</button>
                    <button class="pill" data-status="menunggu" onclick="setFilter(this,'menunggu')">Menunggu</button>
                    <button class="pill" data-status="selesai" onclick="setFilter(this,'selesai')">Selesai</button>
                    <button class="pill" data-status="ditolak" onclick="setFilter(this,'ditolak')">Ditolak</button>
                </div>
            </div>

            <div class="table-card">
                <table class="orders-table" id="ordersTable">
                    <thead>
                        <tr>
                            <th>ID Transaksi</th>
                            <th>Produk</th>
                            <th>Pembeli</th>
                            <th>Total</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="ordersTbody">
                        @forelse ($orders as $order)
                        @php
                        // ID pesanan dari database
                        $pk = $order->id_pesanan;
                        $kode = 'TRX-' . str_pad($order->id_pesanan, 4, '0', STR_PAD_LEFT);
                        $pk = $order->id_pesanan;

                        // Status pesanan dan transaksi
                        $statusPesanan = $order->status_pesanan ?? '';
                        $statusTransaksi = $order->transaksi->status_transaksi ?? '';

                        // Menentukan kelompok status untuk filter
                        if ($statusPesanan === 'Selesai') {
                        $statusFilter = 'selesai';
                        } elseif (in_array($statusPesanan, ['Ditolak', 'Dibatalkan'])) {
                        $statusFilter = 'ditolak';
                        } else {
                        $statusFilter = 'menunggu';
                        }

                        // Nama produk
                        $produkNama = $order->produk->nama_produk ?? 'Produk tidak ditemukan';

                        // Nama pembeli
                        $pembeliNama = $order->pembeli->nama ?? '-';

                        // Total harga pesanan
                        $totalAngka = $order->total_harga ?? 0;

                        // Tanggal pesanan dibuat
                        $tanggal = $order->created_at
                        ? $order->created_at->format('d M Y')
                        : '-';
                        @endphp
                        <tr data-id="{{ $pk }}" data-status="{{ $statusFilter }}">
                            <td>
                                <strong>#{{ $pk }}</strong>
                            </td>
                            <td>{{ $produkNama }}</td>
                            <td>{{ $pembeliNama }}</td>
                            <td>
                                <strong>Rp {{ number_format((float) $totalAngka, 0, ',', '.') }}</strong>
                            </td>
                            <td>{{ $tanggal }}</td>
                            <td class="status-cell">
                                @if ($statusPesanan === 'Selesai')
                                <span class="status-badge badge-done">Selesai</span>

                                @elseif (in_array($statusPesanan, ['Ditolak', 'Dibatalkan']))
                                <span class="status-badge badge-reject">Ditolak</span>

                                @elseif ($statusTransaksi === 'Menunggu Validasi')
                                <span class="status-badge badge-wait">Menunggu Validasi Admin</span>

                                @elseif ($statusPesanan === 'Diproses')
                                <span class="status-badge badge-wait">Diproses</span>

                                @else
                                <span class="status-badge badge-wait">Menunggu Pembayaran</span>
                                @endif
                            </td>
                            <td class="action-cell">
                                <a href="{{ url('/admin/pesanan/' . $pk) }}" class="btn-detail">Detail</a>
                                <button type="button" class="btn-delete-order"
                                    onclick="openDeleteModal('{{ $pk }}', '{{ addslashes($kode) }}', '{{ addslashes($produkNama) }}')">
                                    <i class="fa fa-trash"></i> Hapus
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" style="text-align:center; padding:24px;">Belum ada data pesanan di database.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <footer id="contact">
                © 2026 NEXAKUN. Platform jual beli akun game.
            </footer>

        </main>
    </div>
    <div class="delete-modal-overlay" id="deleteModalOverlay" onclick="closeDeleteModal()">
        <form method="POST" id="deleteOrderForm" action="" class="delete-modal-card" onclick="event.stopPropagation()">
            @csrf
            @method('DELETE')
            <div class="delete-modal-icon">
                <i class="fa fa-trash"></i>
            </div>
            <h3 class="delete-modal-title">Hapus Data Pesanan?</h3>
            <p class="delete-modal-text" id="deleteModalText">
                Pesanan ini akan dihapus permanen dari database.
            </p>
            <div class="delete-modal-actions">
                <button type="button" class="btn-modal-cancel" onclick="closeDeleteModal()">Batal</button>
                <button type="submit" class="btn-modal-confirm-del">Ya, Hapus</button>
            </div>
        </form>
    </div>

    <script>
        function openDeleteModal(orderPk, kodeTrx, productTitle) {
            const form = document.getElementById('deleteOrderForm');
            const textEl = document.getElementById('deleteModalText');

            form.action = `/admin/pesanan/${orderPk}`;
            if (textEl) {
                textEl.innerHTML = `Apakah kamu yakin ingin menghapus pesanan <strong>${kodeTrx}</strong> (${productTitle})? Data yang dihapus tidak akan muncul lagi.`;
            }
            document.getElementById('deleteModalOverlay').classList.add('show');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModalOverlay').classList.remove('show');
        }

        function toggleAdminNotif(event) {
            event.stopPropagation();
            const dropdown = document.getElementById('adminNotifDropdown');
            const dot = document.getElementById('adminBellDot');
            if (dropdown) dropdown.classList.toggle('show');
            if (dot) dot.style.display = 'none';
        }

        document.addEventListener('click', function(e) {
            if (!e.target.closest('.header-right')) {
                const dropdown = document.getElementById('adminNotifDropdown');
                if (dropdown) dropdown.classList.remove('show');
            }
        });

        let activeStatus = 'all';

        function setFilter(btn, status) {
            document.querySelectorAll('.pill').forEach(p => p.classList.remove('active'));
            btn.classList.add('active');
            activeStatus = status;
            filterOrders();
        }

        function filterOrders() {
            const q = document.getElementById('searchInput').value.toLowerCase();
            document.querySelectorAll('#ordersTable tbody tr[data-id]').forEach(row => {
                const matchStatus = activeStatus === 'all' || row.dataset.status === activeStatus;
                const matchText = row.textContent.toLowerCase().includes(q);
                row.style.display = (matchStatus && matchText) ? '' : 'none';
            });
        }
    </script>

    <script src="{{ asset('js/admin_tema.js') }}"></script>
    <script src="{{ asset('js/logout-link.js') }}"></script>
</body>

</html>