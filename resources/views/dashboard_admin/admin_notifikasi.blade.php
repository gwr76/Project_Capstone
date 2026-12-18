<!DOCTYPE html>
<html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @include('partials.pwa')
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <title>NEXAKUN - Notifikasi Admin</title>

        <link href="https://fonts.googleapis.com/css?family=Gurajada&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=Funnel+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=42dot+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

        <!-- CSS -->
        <link rel="stylesheet" href="{{ asset('css/admin_notifikasi.css') }}" />
    </head>

    <body>

        @php
        $laporanLoginGagal       = $laporanLoginGagal ?? collect();
        $calonPenjual            = $calonPenjual ?? collect();
        $produkPending           = $produkPending ?? collect();
        $pesananBaru             = $pesananBaru ?? collect();
        $pesananSelesai          = $pesananSelesai ?? collect();
        $penjualTerverifikasi    = $penjualTerverifikasi ?? collect();
        $pesananMenungguTransfer = $pesananMenungguTransfer ?? collect();
        $pesananSudahDiterima    = $pesananSudahDiterima ?? collect();

        // Gabungkan seluruh notifikasi menjadi satu koleksi
        $semuaNotifikasi = collect();

        foreach ($calonPenjual as $item) {
        $semuaNotifikasi->push((object)[
        'jenis' => 'calon_penjual',
        'data' => $item,
        'waktu' => $item->created_at,
        ]);
        }

        foreach ($produkPending as $item) {
        $semuaNotifikasi->push((object)[
        'jenis' => 'produk',
        'data' => $item,
        'waktu' => $item->created_at,
        ]);
        }

        foreach ($pesananBaru as $item) {
        $semuaNotifikasi->push((object)[
        'jenis' => 'pesanan_baru',
        'data' => $item,
        'waktu' => $item->created_at,
        ]);
        }

        foreach ($laporanLoginGagal as $item) {
        $semuaNotifikasi->push((object)[
        'jenis' => 'login_gagal',
        'data' => $item,
        'waktu' => $item->updated_at,
        ]);
        }

        foreach ($pesananSelesai as $item) {
        $semuaNotifikasi->push((object)[
        'jenis' => 'pesanan_selesai',
        'data' => $item,
        'waktu' => $item->updated_at,
        ]);
        }

        foreach ($penjualTerverifikasi as $item) {
        $semuaNotifikasi->push((object)[
        'jenis' => 'penjual_terverifikasi',
        'data' => $item,
        'waktu' => $item->updated_at,
        ]);
        }

        foreach ($pesananMenungguTransfer as $item) {
        $semuaNotifikasi->push((object)[
        'jenis' => 'menunggu_transfer',
        'data' => $item,
        'waktu' => $item->updated_at,
        ]);
        }

        foreach ($pesananSudahDiterima as $item) {
        $semuaNotifikasi->push((object)[
        'jenis' => 'sudah_diterima',
        'data' => $item,
        'waktu' => $item->updated_at,
        ]);
        }

        // Urutkan notifikasi dari waktu terbaru ke terlama
        $semuaNotifikasi = $semuaNotifikasi
        ->sortByDesc(function ($item) {
        return $item->waktu
        ? $item->waktu->timestamp
        : 0;
        })
        ->values();

        $totalNotif = $totalNotif ?? (
        $calonPenjual->count()
        + $produkPending->count()
        + $pesananBaru->count()
        + $laporanLoginGagal->count()
        + $pesananMenungguTransfer->where('status_pencairan', 'Menunggu Transfer')->count()
        );
        @endphp


        <div class="admin-layout">

            <!-- HEADER -->
            <header class="admin-header">
                <a href="/admin/dashboard" class="brand">
                    <img src="{{ asset('images/v341_395.png') }}" alt="NEXAKUN">
                </a>

                <a href="/admin/notifikasi" class="notification-button" aria-label="Notifikasi">
                    <i class="fa-solid fa-bell"></i>

                    @if ($totalNotif > 0)
                    <span class="notification-dot" id="notifDot"></span>
                    @endif
                </a>
            </header>


            <!-- SIDEBAR -->
            <aside class="admin-sidebar">
                <nav class="sidebar-menu">
                    <!-- DASHBOARD -->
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

                <!-- PAGE HEADING -->
                <section class="page-heading">
                    <h1>Notifikasi Sistem</h1>
                    <p>
                        Pantau pengajuan validasi penjual, verifikasi pembayaran transaksi pesanan baru, dan aktivitas penting marketplace NEXAKUN secara langsung.
                    </p>
                </section>


                <!-- NOTIFICATION PANEL -->
                <section class="notif-panel">

                    <div class="notif-toolbar">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-bell" style="color: var(--blue); font-size: 18px;"></i>
                            <span style="font-size: 14px; font-weight: 700; color: #ffffff;">Daftar Pemberitahuan</span>
                        </div>

                        <div class="notif-actions">
                            <button type="button" class="btn-read-all" onclick="markAllAsRead()">
                                <i class="fa-solid fa-check-double"></i> Tandai Semua Dibaca
                            </button>
                        </div>
                    </div>

                    <!-- NOTIFICATION LIST -->
                    <div class="notif-list">

                        @if (session('success'))
                        <div style="padding: 12px 18px; margin-bottom: 12px; border-radius: 10px; background: rgba(34,197,94,0.16); border: 1px solid #22C55E; color: #22C55E; font-weight: 600;">
                            {{ session('success') }}
                        </div>
                        @endif
                        @if (session('error'))
                        <div style="padding: 12px 18px; margin-bottom: 12px; border-radius: 10px; background: rgba(239,68,68,0.16); border: 1px solid #EF4444; color: #EF4444; font-weight: 600;">
                            {{ session('error') }}
                        </div>
                        @endif

                        @forelse ($semuaNotifikasi as $notif)

                        @php
                        $item = $notif->data;
                        @endphp

                        {{-- 1. PENGAJUAN VALIDASI PENJUAL --}}
                        @if ($notif->jenis === 'calon_penjual')

                        @php
                        $namaCalon = $item->nama ?? $item->name ?? ('User #' . $item->id_user);
                        $waktu     = $item->created_at ? $item->created_at->diffForHumans() : 'Baru saja';
                        @endphp

                        <a href="/admin/user?tab=validasi" class="notif-item unread">
                            <div class="notif-icon validation">
                                <i class="fa-solid fa-id-card"></i>
                            </div>
                            <div class="notif-content">
                                <div class="notif-title">
                                    <span>Permohonan Validasi Toko Baru</span>
                                    <span class="unread-dot"></span>
                                </div>
                                <p class="notif-text">
                                    Akun <strong>{{ $namaCalon }}</strong>
                                    ({{ $item->email ?? '-' }}) mengajukan pendaftaran menjadi penjual
                                    dan menunggu verifikasi admin.
                                </p>
                                <span class="notif-time">{{ $waktu }}</span>
                            </div>
                        </a>

                        {{-- 2. PRODUK MENUNGGU VALIDASI --}}
                        @elseif ($notif->jenis === 'produk')

                        @php
                        $judulProd   = $item->nama_produk ?? $item->judul ?? ('Akun Game #' . $item->id_akungame);
                        $penjualProd = $item->penjual->nama ?? 'Penjual NEXAKUN';
                        $gameProd    = $item->kategori->nama_game ?? 'Game';
                        $waktu       = $item->created_at ? $item->created_at->diffForHumans() : 'Baru saja';
                        @endphp

                        <a href="/admin/produk" class="notif-item unread">
                            <div class="notif-icon validation">
                                <i class="fa-solid fa-gamepad"></i>
                            </div>
                            <div class="notif-content">
                                <div class="notif-title">
                                    <span>Validasi Produk Baru ({{ $gameProd }})</span>
                                    <span class="unread-dot"></span>
                                </div>
                                <p class="notif-text">
                                    Penjual <strong>{{ $penjualProd }}</strong>
                                    mengunggah produk <strong>{{ $judulProd }}</strong>
                                    untuk ditinjau sebelum rilis.
                                </p>
                                <span class="notif-time">{{ $waktu }}</span>
                            </div>
                        </a>

                        {{-- 3. PESANAN BARU --}}
                        @elseif ($notif->jenis === 'pesanan_baru')

                        @php
                        $kodeTrx     = 'TRX' . str_pad($item->id_pesanan, 3, '0', STR_PAD_LEFT);
                        $pembeli     = \App\Models\User::where('id_user', $item->id_pembeli)->first();
                        $produkOrder = \App\Models\Produk::where('id_akungame', $item->id_akungame)->first();

                        $namaPembeli = $pembeli->nama ?? $pembeli->name ?? ('User #' . $item->id_pembeli);
                        $namaProduk  = $produkOrder->nama_produk ?? $produkOrder->judul ?? ('Akun Game #' . $item->id_akungame);
                        $nominal     = 'Rp ' . number_format((float) $item->total_harga, 0, ',', '.');
                        $waktu       = $item->created_at ? $item->created_at->diffForHumans() : 'Baru saja';
                        @endphp

                        <a href="{{ url('/admin/pesanan/' . $item->id_pesanan) }}" class="notif-item unread">
                            <div class="notif-icon order">
                                <i class="fa-solid fa-cart-shopping"></i>
                            </div>
                            <div class="notif-content">
                                <div class="notif-title">
                                    <span>Pembayaran Pesanan Masuk ({{ $kodeTrx }})</span>
                                    <span class="unread-dot"></span>
                                </div>
                                <p class="notif-text">
                                    Pembeli <strong>{{ $namaPembeli }}</strong>
                                    memesan <strong>{{ $namaProduk }}</strong>
                                    senilai <strong>{{ $nominal }}</strong>.
                                    Segera verifikasi pesanan.
                                </p>
                                <span class="notif-time">{{ $waktu }}</span>
                            </div>
                        </a>

                        {{-- 4. LAPORAN LOGIN GAGAL --}}
                        @elseif ($notif->jenis === 'login_gagal')

                        @php
                        $kodeLaporan = 'TRX' . str_pad($item->id_pesanan, 3, '0', STR_PAD_LEFT);
                        $namaPembeli = $item->pembeli->nama ?? ('User #' . $item->id_pembeli);
                        $namaProduk  = $item->produk->nama_produk ?? ('Akun Game #' . $item->id_akungame);
                        $waktu       = $item->updated_at ? $item->updated_at->diffForHumans() : 'Baru saja';
                        @endphp

                        <a href="{{ url('/admin/pesanan/' . $item->id_pesanan) }}" class="notif-item unread">
                            <div class="notif-icon validation">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                            </div>
                            <div class="notif-content">
                                <div class="notif-title">
                                    <span>Laporan Login Akun Gagal ({{ $kodeLaporan }})</span>
                                    <span class="unread-dot"></span>
                                </div>
                                <p class="notif-text">
                                    Pembeli <strong>{{ $namaPembeli }}</strong>
                                    melaporkan gagal login pada akun <strong>{{ $namaProduk }}</strong>.
                                    Segera periksa dan tindak lanjuti laporan ini.
                                </p>
                                <span class="notif-time">{{ $waktu }}</span>
                            </div>
                        </a>

                        {{-- 5. PESANAN SELESAI --}}
                        @elseif ($notif->jenis === 'pesanan_selesai')

                        @php
                        $kodeDone   = 'TRX' . str_pad($item->id_pesanan, 3, '0', STR_PAD_LEFT);
                        $produkDone = \App\Models\Produk::where('id_akungame', $item->id_akungame)->first();
                        $namaProduk = $produkDone->nama_produk ?? $produkDone->judul ?? ('Akun Game #' . $item->id_akungame);
                        $waktu      = $item->updated_at ? $item->updated_at->diffForHumans() : 'Selesai';
                        @endphp

                        <a href="{{ url('/admin/pesanan/' . $item->id_pesanan) }}" class="notif-item">
                            <div class="notif-icon success">
                                <i class="fa-solid fa-circle-check"></i>
                            </div>
                            <div class="notif-content">
                                <div class="notif-title">
                                    <span>Pembayaran Berhasil ({{ $kodeDone }})</span>
                                </div>
                                <p class="notif-text">
                                    Pembayaran pesanan <strong>{{ $namaProduk }}</strong>
                                    telah divalidasi. Pembeli sedang mencoba login ke akun.
                                </p>
                                <span class="notif-time">{{ $waktu }}</span>
                            </div>
                        </a>

                        {{-- 6. PENJUAL TERVERIFIKASI --}}
                        @elseif ($notif->jenis === 'penjual_terverifikasi')

                        @php
                        $namaSeller = $item->nama ?? $item->name ?? ('User #' . $item->id_user);
                        $waktu      = $item->updated_at ? $item->updated_at->diffForHumans() : 'Terverifikasi';
                        @endphp

                        <a href="/admin/user" class="notif-item">
                            <div class="notif-icon success">
                                <i class="fa-solid fa-user-check"></i>
                            </div>
                            <div class="notif-content">
                                <div class="notif-title">
                                    <span>Toko Terverifikasi ({{ $namaSeller }})</span>
                                </div>
                                <p class="notif-text">
                                    Akun <strong>{{ $namaSeller }}</strong> telah resmi diverifikasi sebagai penjual di NEXAKUN.
                                </p>
                                <span class="notif-time">{{ $waktu }}</span>
                            </div>
                        </a>

                        {{-- 7. PEMBELI BERHASIL LOGIN: ADMIN TRANSFER DANA KE PENJUAL --}}
                        @elseif ($notif->jenis === 'menunggu_transfer')

                        @php
                        $kodeTf        = 'TRX' . str_pad($item->id_pesanan, 3, '0', STR_PAD_LEFT);
                        $namaPembeli   = $item->pembeli->nama ?? ('User #' . $item->id_pembeli);
                        $namaProduk    = $item->produk->nama_produk ?? ('Akun Game #' . $item->id_akungame);
                        $nominal       = 'Rp ' . number_format((float) $item->total_harga, 0, ',', '.');
                        $dp            = $item->dataPenjual ?? null;
                        $sudahTransfer = $item->status_pencairan === 'Sudah Transfer';
                        $waktu         = $item->updated_at ? $item->updated_at->diffForHumans() : 'Baru saja';
                        @endphp

                        <div class="notif-item {{ $sudahTransfer ? '' : 'unread' }}">
                            <div class="notif-icon {{ $sudahTransfer ? 'success' : 'order' }}">
                                <i class="fa-solid fa-money-bill-transfer"></i>
                            </div>
                            <div class="notif-content">
                                <div class="notif-title">
                                    <span>
                                        {{ $sudahTransfer ? 'Dana Sudah Ditransfer' : 'Transfer Dana ke Penjual' }}
                                        ({{ $kodeTf }})
                                    </span>
                                    @unless ($sudahTransfer)
                                    <span class="unread-dot"></span>
                                    @endunless
                                </div>
                                <p class="notif-text">
                                    Pembeli <strong>{{ $namaPembeli }}</strong> berhasil login ke akun
                                    <strong>{{ $namaProduk }}</strong>.
                                    @if ($sudahTransfer)
                                    Dana <strong>{{ $nominal }}</strong> sudah ditransfer ke penjual dan menunggu konfirmasi penerimaan.
                                    @else
                                    Transfer dana <strong>{{ $nominal }}</strong> ke penjual:
                                    @endif
                                </p>

                                @if ($dp)
                                <p class="notif-text">
                                    <strong>{{ $dp->metode_pencairan }}</strong> &middot;
                                    No. <strong>{{ $dp->no_ewallet }}</strong> &middot;
                                    a.n. <strong>{{ $dp->nama_ewallet }}</strong>
                                </p>
                                @endif

                                @unless ($sudahTransfer)
                                <form method="POST" action="{{ url('/admin/pesanan/' . $item->id_pesanan . '/sudah-transfer') }}"
                                    style="margin-top: 10px;"
                                    onsubmit="return confirm('Pastikan dana sudah benar-benar ditransfer ke penjual. Lanjutkan?')">
                                    @csrf
                                    <button type="submit" class="btn-read-all">
                                        <i class="fa-solid fa-check"></i> Sudah Transfer
                                    </button>
                                </form>
                                @endunless

                                <span class="notif-time">{{ $waktu }}</span>
                            </div>
                        </div>

                        {{-- 8. PENJUAL SUDAH MENGONFIRMASI DANA DITERIMA --}}
                        @elseif ($notif->jenis === 'sudah_diterima')

                        @php
                        $kodeOk     = 'TRX' . str_pad($item->id_pesanan, 3, '0', STR_PAD_LEFT);
                        $namaProduk = $item->produk->nama_produk ?? ('Akun Game #' . $item->id_akungame);
                        $waktu      = $item->updated_at ? $item->updated_at->diffForHumans() : 'Selesai';
                        @endphp

                        <a href="{{ url('/admin/pesanan/' . $item->id_pesanan) }}" class="notif-item">
                            <div class="notif-icon success">
                                <i class="fa-solid fa-circle-check"></i>
                            </div>
                            <div class="notif-content">
                                <div class="notif-title">
                                    <span>Dana Dikonfirmasi Diterima ({{ $kodeOk }})</span>
                                </div>
                                <p class="notif-text">
                                    Penjual telah mengonfirmasi penerimaan dana untuk akun <strong>{{ $namaProduk }}</strong>.
                                    Transaksi ini sudah tuntas.
                                </p>
                                <span class="notif-time">{{ $waktu }}</span>
                            </div>
                        </a>

                        @endif

                        @empty

                        <div class="notif-item">
                            <div class="notif-icon success">
                                <i class="fa-solid fa-bell-slash"></i>
                            </div>
                            <div class="notif-content">
                                <div class="notif-title">
                                    <span>Belum Ada Notifikasi</span>
                                </div>
                                <p class="notif-text">
                                    Semua pengajuan penjual, validasi produk, dan pesanan telah tertangani.
                                </p>
                            </div>
                        </div>

                        @endforelse

                    </div>

                </section>

            </main>

        </div>

        <!-- javascript -->
        <script>
            function markAllAsRead() {
                // Hilangkan tanda notifikasi belum dibaca
                const unreadItems = document.querySelectorAll(".notif-item.unread");

                unreadItems.forEach(item => {
                    item.classList.remove("unread");

                    const dot = item.querySelector(".unread-dot");
                    if (dot) {
                        dot.remove();
                    }
                });

                const badge = document.getElementById("notifBadge");
                if (badge) {
                    badge.style.display = "none";
                }
            }
        </script>


        <footer id="contact">
            © 2026 NEXAKUN. Platform jual beli akun game.
        </footer>
        <script src="{{ asset('js/logout-link.js') }}"></script>
    </body>

</html>