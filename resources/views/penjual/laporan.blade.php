<!DOCTYPE html>
<html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @include('partials.pwa')
        <meta name="csrf-token" content="{{ csrf_token() }}" />

        <title>NEXAKUN - Laporan Penjual</title>

        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Gurajada&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Funnel+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Coda+Caption:wght@800&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=42dot+Sans&display=swap" rel="stylesheet">

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

        <!-- CSS -->
        <link rel="stylesheet" href="{{ asset('css/penjual_layout.css') }}">
    </head>

    <body>
        @php
        $transaksiList   = $transaksiList ?? collect();
        $totalPendapatan = $totalPendapatan ?? 0;
        $totalTransaksi  = $totalTransaksi ?? 0;
        $produkTerjual   = $produkTerjual ?? 0;
        $notifCount      = $notifCount ?? 0;
        $tanggalFilter   = $tanggalFilter ?? '';
        $periodeLabel    = !empty($tanggalFilter)
        ? 'Tanggal ' . \Carbon\Carbon::parse($tanggalFilter)->translatedFormat('d M Y')
        : 'Seluruh Riwayat Penjualan';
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
                    <a href="/penjual/daftar_produk" class="menu-link">
                        <i class="fa-solid fa-gamepad"></i>
                        <span>Kelola Produk</span>
                    </a>

                    <!-- LAPORAN -->
                    <a href="/penjual/laporan" class="menu-link active">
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

                <!-- PAGE HEADER & ACTION -->
                <div class="seller-header-bar" style="margin-bottom: 20px;">
                    <div class="seller-title-area">
                        <h1 class="seller-store-name">Laporan Penjualan Toko</h1>
                        <p style="color: var(--text-muted); font-size: 14px;">
                            Pantau riwayat transaksi masuk, pendapatan, dan unduh laporan aktivitas toko Anda.
                        </p>
                    </div>

                    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                        @if (!empty($tanggalFilter))
                        <a href="/penjual/laporan" class="btn-posting"
                            style="background: #0E1626; border: 1px solid rgba(255,255,255,0.15); text-decoration: none;">
                            <i class="fa-solid fa-rotate-left"></i> Semua
                        </a>
                        @endif
                        <button type="button" class="btn-posting"
                            style="background: #0E1626; border: 1px solid rgba(255,255,255,0.15);" onclick="setToday()">
                            <i class="fa-solid fa-calendar-day"></i> Hari Ini
                        </button>
                        <input type="date" id="filterDate" value="{{ $tanggalFilter }}" class="btn-posting"
                            style="background: #0E1626; border: 1px solid rgba(255,255,255,0.15); color: #fff; cursor: pointer; color-scheme: dark;"
                            onchange="filterByDate(this.value)">
                        <button type="button" class="btn-posting" onclick="window.print()">
                            <i class="fa-solid fa-print"></i> Cetak Laporan
                        </button>
                    </div>
                </div>

                <!-- SUMMARY STATS LAPORAN -->
                <section class="dashboard-summary" style="margin-bottom: 28px;">
                    <div class="summary-card">
                        <h3>Total Pendapatan</h3>
                        <p class="summary-number" id="statTotalPendapatan" style="font-size: 28px; color: #2FAB26;">
                            Rp {{ number_format((float) $totalPendapatan, 0, ',', '.') }}
                        </p>
                        <span class="summary-status success" id="statPendapatanNote">{{ $periodeLabel }}</span>
                    </div>
                    <div class="summary-card">
                        <h3>Total Transaksi</h3>
                        <p class="summary-number" id="statTotalTransaksi">{{ $totalTransaksi }}</p>
                        <span class="summary-status primary">Transaksi sukses</span>
                    </div>
                    <div class="summary-card">
                        <h3>Produk Terjual</h3>
                        <p class="summary-number" id="statProdukTerjual">{{ $produkTerjual }}</p>
                        <span class="summary-status warning">Item akun game</span>
                    </div>
                </section>

                <!-- RIWAYAT TRANSAKSI TABLE -->
                <div style="background: var(--bg-panel); border: 1px solid var(--border); border-radius: 14px; overflow: hidden; margin-bottom: 30px;">
                    <div style="padding: 16px 22px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                        <h2 style="font-size: 18px; font-weight: 700; color: #FFFFFF;">Riwayat Transaksi Masuk</h2>
                        <span id="transactionCounterLabel" style="font-size: 13px; color: var(--text-muted);">
                            Menampilkan {{ $transaksiList->count() }} transaksi
                        </span>
                    </div>

                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                            <thead>
                                <tr style="background: rgba(255,255,255,0.02); border-bottom: 1px solid var(--border); text-align: left; color: var(--text-muted); font-size: 12px;">
                                    <th style="padding: 14px 18px;">ID Transaksi</th>
                                    <th style="padding: 14px 18px;">Produk Game</th>
                                    <th style="padding: 14px 18px;">Pembeli</th>
                                    <th style="padding: 14px 18px;">Harga Jual</th>
                                    <th style="padding: 14px 18px;">Tanggal</th>
                                    <th style="padding: 14px 18px;">Status</th>
                                </tr>
                            </thead>
                            <tbody id="laporanTransactionBody">
                                @forelse ($transaksiList as $trx)
                                @php
                                $kodeTrx     = 'TRX' . str_pad($trx->id_pesanan, 3, '0', STR_PAD_LEFT);
                                $produkItem  = \App\Models\Produk::where('id_akungame', $trx->id_akungame)->first();
                                $pembeliUser = \App\Models\User::where('id_user', $trx->id_pembeli)->first();

                                $namaProduk  = $produkItem->nama_produk ?? $produkItem->judul ?? ('Akun Game #' . $trx->id_akungame);
                                $namaPembeli = $pembeliUser->nama ?? $pembeliUser->name ?? ('User #' . $trx->id_pembeli);
                                $tanggal     = $trx->created_at ? $trx->created_at->format('d M Y') : '-';
                                $statusDb    = $trx->status_pesanan ?? 'Menunggu Pembayaran';
                                @endphp
                                <tr style="border-bottom: 1px solid rgba(255,255,255,0.04);">
                                    <td style="padding: 14px 18px; font-weight: 700; color: var(--blue);">{{ $kodeTrx }}</td>
                                    <td style="padding: 14px 18px;">{{ $namaProduk }}</td>
                                    <td style="padding: 14px 18px;">{{ $namaPembeli }}</td>
                                    <td style="padding: 14px 18px; font-weight: 700;">
                                        Rp {{ number_format((float) $trx->total_harga, 0, ',', '.') }}
                                    </td>
                                    <td style="padding: 14px 18px;">{{ $tanggal }}</td>
                                    <td style="padding: 14px 18px;">
                                        @if ($statusDb === 'Selesai')
                                        <span class="card-status-pill aktif" style="position:static;">
                                            Selesai
                                        </span>

                                        @elseif ($statusDb === 'Diproses')
                                        <span class="card-status-pill aktif" style="position:static;">
                                            Diproses
                                        </span>

                                        @elseif ($statusDb === 'Dibatalkan')
                                        <span class="card-status-pill terjual" style="position:static;">
                                            Dibatalkan
                                        </span>

                                        @else
                                        <span class="card-status-pill nonaktif" style="position:static;">
                                            {{ $statusDb }}
                                        </span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" style="padding: 28px; text-align: center; color: var(--text-muted);">
                                        Belum ada riwayat transaksi untuk toko ini.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- FOOTER -->
                <footer id="contact">
                    © 2026 NEXAKUN. Platform jual beli akun game.
                </footer>

            </main>

        </div>

        <!-- JAVASCRIPT LOGIC -->
        <script>
            function setToday() {
                const now   = new Date();
                const pad   = n => String(n).padStart(2, '0');
                const today = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}`;
                window.location.href = `/penjual/laporan?tanggal=${today}`;
            }

            function filterByDate(date) {
                if (date) {
                    window.location.href = `/penjual/laporan?tanggal=${date}`;
                } else {
                    window.location.href = `/penjual/laporan`;
                }
            }
        </script>

        <script src="{{ asset('js/logout-link.js') }}"></script>
    </body>

</html>