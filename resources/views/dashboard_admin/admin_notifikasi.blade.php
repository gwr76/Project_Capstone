<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>NEXAKUN - Notifikasi Admin</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Gurajada&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Funnel+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=42dot+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin_notifikasi.css') }}" />
</head>

<body>
    @php
        $laporanLoginGagal = $laporanLoginGagal ?? collect();
        $calonPenjual = $calonPenjual ?? collect();
        $produkPending = $produkPending ?? collect();
        $pesananBaru = $pesananBaru ?? collect();
        $pesananSelesai = $pesananSelesai ?? collect();
        $penjualTerverifikasi = $penjualTerverifikasi ?? collect();

            $pesananMenungguTransfer = $pesananMenungguTransfer ?? collect();
$pesananSudahDiterima = $pesananSudahDiterima ?? collect();

$totalNotif = $totalNotif ?? (
    $calonPenjual->count()
    + $produkPending->count()
    + $pesananBaru->count()
    + $laporanLoginGagal->count()
    + $pesananMenungguTransfer->count()
    + $pesananSudahDiterima->count()
);
    @endphp

    <div class="admin-layout">

        <!-- ==========================================
             HEADER
             ========================================== -->
        <header class="admin-header">
            <a href="/admin/dashboard" class="brand">
                <img src="{{ asset('images/v341_395.png') }}" alt="NEXAKUN">
            </a>

            <a href="/admin/notifikasi" class="notification-button" aria-label="Notifikasi">
                <i class="fa-solid fa-bell"></i>
                @if ($totalNotif > 0)
                    <span class="notification-count" id="notifBadge">{{ $totalNotif }}</span>
                @endif
            </a>
        </header>


        <!-- ==========================================
             SIDEBAR
             ========================================== -->
        <aside class="admin-sidebar">
            <nav class="sidebar-menu">
                <!-- DASHBOARD -->
                <a href="/admin/dashboard" class="menu-link">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>

                <!-- KELOLA PRODUK -->
                <a href="/admin/produk" class="menu-link">
                    <i class="fa-solid fa-gamepad"></i>
                    <span>Kelola Produk</span>
                </a>

                <!-- KELOLA AKUN -->
                <a href="/admin/user" class="menu-link">
                    <i class="fa-solid fa-users"></i>
                    <span>Kelola Akun</span>
                </a>

                <!-- LAPORAN -->
                <a href="/admin/laporan" class="menu-link">
                    <i class="fa-solid fa-chart-column"></i>
                    <span>Laporan</span>
                </a>

                <!-- PESANAN -->
                <a href="/admin/pesanan" class="menu-link">
                    <i class="fa-solid fa-receipt"></i>
                    <span>Pesanan</span>
                </a>
            </nav>

            <!-- LOGOUT -->
            <a href="/index" class="logout-link sidebar-logout">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Keluar</span>
            </a>
        </aside>


        <!-- ==========================================
             MAIN CONTENT
             ========================================== -->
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

                    {{-- 1. PENGAJUAN VALIDASI PENJUAL BARU (UNREAD) --}}
                    @foreach ($calonPenjual as $calon)
                        @php
                            $namaCalon = $calon->nama ?? $calon->name ?? ('User #' . $calon->id_user);
                            $waktuCalon = $calon->created_at ? $calon->created_at->diffForHumans() : 'Baru saja';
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
                                    Akun <strong>{{ $namaCalon }}</strong> ({{ $calon->email ?? '-' }}) mengajukan pendaftaran menjadi penjual dan menunggu verifikasi admin.
                                </p>
                                <span class="notif-time">{{ $waktuCalon }}</span>
                            </div>
                        </a>
                    @endforeach

                    {{-- 2. PRODUK BARU MENUNGGU VALIDASI (UNREAD) --}}
                    @foreach ($produkPending as $prod)
                        @php
                            $judulProd = $prod->nama_produk ?? $prod->judul ?? ('Akun Game #' . $prod->id_akungame);
                            $penjualProd = $prod->penjual->nama ?? 'Penjual NEXAKUN';
                            $gameProd = $prod->kategori->nama_game ?? 'Game';
                            $waktuProd = $prod->created_at ? $prod->created_at->diffForHumans() : 'Baru saja';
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
                                    Penjual <strong>{{ $penjualProd }}</strong> mengunggah produk <strong>{{ $judulProd }}</strong> untuk ditinjau sebelum rilis.
                                </p>
                                <span class="notif-time">{{ $waktuProd }}</span>
                            </div>
                        </a>
                    @endforeach

                    {{-- 3. PESANAN BARU MENUNGGU VERIFIKASI (UNREAD) --}}
                    @foreach ($pesananBaru as $order)
                        @php
                            $kodeTrx = 'TRX' . str_pad($order->id_pesanan, 3, '0', STR_PAD_LEFT);
                            $pembeli = \App\Models\User::where('id_user', $order->id_pembeli)->first();
                            $produkOrder = \App\Models\Produk::where('id_akungame', $order->id_akungame)->first();
                            $namaPembeli = $pembeli->nama ?? $pembeli->name ?? ('User #' . $order->id_pembeli);
                            $namaProduk = $produkOrder->nama_produk ?? $produkOrder->judul ?? ('Akun Game #' . $order->id_akungame);
                            $nominal = 'Rp ' . number_format((float) $order->total_harga, 0, ',', '.');
                            $waktuOrder = $order->created_at ? $order->created_at->diffForHumans() : 'Baru saja';
                        @endphp
                        <a href="{{ url('/admin/pesanan/' . $order->id_pesanan) }}" class="notif-item unread">
                            <div class="notif-icon order">
                                <i class="fa-solid fa-cart-shopping"></i>
                            </div>
                            <div class="notif-content">
                                <div class="notif-title">
                                    <span>Pembayaran Pesanan Masuk ({{ $kodeTrx }})</span>
                                    <span class="unread-dot"></span>
                                </div>
                                <p class="notif-text">
                                    Pembeli <strong>{{ $namaPembeli }}</strong> memesan <strong>{{ $namaProduk }}</strong> senilai <strong>{{ $nominal }}</strong>. Segera verifikasi pesanan.
                                </p>
                                <span class="notif-time">{{ $waktuOrder }}</span>
                            </div>
                        </a>
                    @endforeach

{{-- 4. LAPORAN LOGIN AKUN GAGAL (UNREAD) --}}
@foreach ($laporanLoginGagal as $laporan)
    @php
        $kodeLaporan = 'TRX' . str_pad($laporan->id_pesanan, 3, '0', STR_PAD_LEFT);

        $namaPembeliLaporan = $laporan->pembeli->nama
            ?? ('User #' . $laporan->id_pembeli);

        $namaProdukLaporan = $laporan->produk->nama_produk
            ?? ('Akun Game #' . $laporan->id_akungame);

        $waktuLaporan = $laporan->updated_at
            ? $laporan->updated_at->diffForHumans()
            : 'Baru saja';
    @endphp

    <a href="{{ url('/admin/pesanan/' . $laporan->id_pesanan) }}"
        class="notif-item unread">

        <div class="notif-icon validation">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>

        <div class="notif-content">
            <div class="notif-title">
                <span>Laporan Login Akun Gagal ({{ $kodeLaporan }})</span>
                <span class="unread-dot"></span>
            </div>

            <p class="notif-text">
                Pembeli <strong>{{ $namaPembeliLaporan }}</strong>
                melaporkan gagal login pada akun
                <strong>{{ $namaProdukLaporan }}</strong>.
                Segera periksa dan tindak lanjuti laporan ini.
            </p>

            <span class="notif-time">{{ $waktuLaporan }}</span>
        </div>
    </a>
@endforeach


                    {{-- 4. RIWAYAT PESANAN SELESAI (SUDAH DIBACA) --}}
                    @foreach ($pesananSelesai as $doneOrder)
                        @php
                            $kodeDone = 'TRX' . str_pad($doneOrder->id_pesanan, 3, '0', STR_PAD_LEFT);
                            $produkDone = \App\Models\Produk::where('id_akungame', $doneOrder->id_akungame)->first();
                            $namaProdukDone = $produkDone->nama_produk ?? $produkDone->judul ?? ('Akun Game #' . $doneOrder->id_akungame);
                            $waktuDone = $doneOrder->updated_at ? $doneOrder->updated_at->diffForHumans() : 'Selesai';
                        @endphp
                        <a href="{{ url('/admin/pesanan/' . $doneOrder->id_pesanan) }}" class="notif-item">
                            <div class="notif-icon success">
                                <i class="fa-solid fa-circle-check"></i>
                            </div>
                            <div class="notif-content">
                                <div class="notif-title">
                                    <span>Pembayaran Berhasil ({{ $kodeDone }})</span>
                                </div>
                                <p class="notif-text">
    Pembayaran pesanan <strong>{{ $namaProdukDone }}</strong>
    telah divalidasi. Pembeli sedang mencoba login ke akun.
</p>
                                <span class="notif-time">{{ $waktuDone }}</span>
                            </div>
                        </a>
                    @endforeach

                    {{-- 5. RIWAYAT PENJUAL TERVERIFIKASI (SUDAH DIBACA) --}}
                    @foreach ($penjualTerverifikasi as $seller)
                        @php
                            $namaSeller = $seller->nama ?? $seller->name ?? ('User #' . $seller->id_user);
                            $waktuSeller = $seller->updated_at ? $seller->updated_at->diffForHumans() : 'Terverifikasi';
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
                                <span class="notif-time">{{ $waktuSeller }}</span>
                            </div>
                        </a>
                    @endforeach


{{-- 6. PEMBELI BERHASIL LOGIN, MENUNGGU TRANSFER PENJUAL --}}
@foreach ($pesananMenungguTransfer as $transfer)
    @php
        $kodeTransfer = 'TRX' . str_pad($transfer->id_pesanan, 3, '0', STR_PAD_LEFT);

        $namaProdukTransfer = $transfer->produk->nama_produk
            ?? ('Akun Game #' . $transfer->id_akungame);

        $idAkunTransfer = $transfer->id_akungame;

        $dataPenjual = $transfer->dataPenjual;

        $namaToko = $dataPenjual->nama_toko ?? 'Penjual NEXAKUN';
        $metodePencairan = $dataPenjual->metode_pencairan ?? '-';
        $nomorPencairan = $dataPenjual->no_ewallet ?? '-';
        $namaPemilik = $dataPenjual->nama_ewallet ?? '-';

        $waktuTransfer = $transfer->updated_at
            ? $transfer->updated_at->diffForHumans()
            : 'Baru saja';
    @endphp

    <div class="notif-item {{ $transfer->status_pencairan === 'Menunggu Transfer' ? 'unread' : '' }}">
        <div class="notif-icon validation">
            <i class="fa-solid fa-money-bill-transfer"></i>
        </div>

        <div class="notif-content">
            <div class="notif-title">
                <span>
                    {{ $transfer->status_pencairan === 'Menunggu Transfer'
                        ? 'Menunggu Transfer Dana'
                        : 'Transfer Dana Sudah Dilakukan'
                    }}
                    ({{ $kodeTransfer }})
                </span>

                @if ($transfer->status_pencairan === 'Menunggu Transfer')
                    <span class="unread-dot"></span>
                @endif
            </div>

            <p class="notif-text">
                Pembeli berhasil login ke akun
                <strong>{{ $namaProdukTransfer }}</strong>.
                Admin perlu melakukan transfer dana kepada penjual.
            </p>

            <p class="notif-text">
                <strong>ID Akun:</strong> {{ $idAkunTransfer }}<br>
                <strong>Nama Toko:</strong> {{ $namaToko }}<br>
                <strong>Metode Pencairan:</strong> {{ $metodePencairan }}<br>
                <strong>Nomor Rekening/E-Wallet:</strong> {{ $nomorPencairan }}<br>
                <strong>Nama Pemilik:</strong> {{ $namaPemilik }}
            </p>

            <span class="notif-time">{{ $waktuTransfer }}</span>

            <div style="margin-top: 12px;">
                @if ($transfer->status_pencairan === 'Menunggu Transfer')
                    <form
                        action="{{ url('/admin/pesanan/' . $transfer->id_pesanan . '/sudah-transfer') }}"
                        method="POST"
                        onsubmit="return confirm('Apakah Anda yakin sudah melakukan transfer dana kepada penjual?');"
                    >
                        @csrf

                        <button
                            type="submit"
                            style="padding: 9px 16px; background: #16a34a; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;"
                        >
                            <i class="fa-solid fa-check"></i>
                            Sudah Transfer
                        </button>
                    </form>
                @elseif ($transfer->status_pencairan === 'Sudah Transfer')
                    <p style="color: #16a34a; font-weight: 600;">
                        <i class="fa-solid fa-check-circle"></i>
                        Transfer sudah dilakukan. Menunggu konfirmasi penerimaan dari penjual.
                    </p>
                @endif
            </div>
        </div>
    </div>
@endforeach



{{-- 7. PENJUAL SUDAH MENERIMA DANA --}}
@foreach ($pesananSudahDiterima as $diterima)
    @php
        $kodeDiterima = 'TRX' . str_pad($diterima->id_pesanan, 3, '0', STR_PAD_LEFT);

        $namaProdukDiterima = $diterima->produk->nama_produk
            ?? ('Akun Game #' . $diterima->id_akungame);

        $waktuDiterima = $diterima->updated_at
            ? $diterima->updated_at->diffForHumans()
            : 'Baru saja';
    @endphp

    <a href="{{ url('/admin/pesanan/' . $diterima->id_pesanan) }}"
        class="notif-item">
        <div class="notif-icon success">
            <i class="fa-solid fa-circle-check"></i>
        </div>

        <div class="notif-content">
            <div class="notif-title">
                <span>Penjual Telah Menerima Dana ({{ $kodeDiterima }})</span>
            </div>

            <p class="notif-text">
                Penjual telah mengonfirmasi penerimaan dana
                untuk akun <strong>{{ $namaProdukDiterima }}</strong>
                dengan ID akun <strong>{{ $diterima->id_akungame }}</strong>.
            </p>

            <span class="notif-time">{{ $waktuDiterima }}</span>
        </div>
    </a>
@endforeach

                    {{-- JIKA SEMUA KOSONG --}}
                  @if (
    $calonPenjual->isEmpty() &&
    $produkPending->isEmpty() &&
    $pesananBaru->isEmpty() &&
    $laporanLoginGagal->isEmpty() &&
 $pesananSelesai->isEmpty() &&
$penjualTerverifikasi->isEmpty() &&
$pesananMenungguTransfer->isEmpty() &&
$pesananSudahDiterima->isEmpty()
)
                        <div class="notif-item">
                            <div class="notif-icon success">
                                <i class="fa-solid fa-bell-slash"></i>
                            </div>
                            <div class="notif-content">
                                <div class="notif-title">
                                    <span>Belum Ada Notifikasi</span>
                                </div>
                                <p class="notif-text">
    Semua pengajuan penjual, validasi produk, pembayaran,
    dan laporan kendala akun telah tertangani.
</p>
                            </div>
                        </div>
                    @endif

                </div>

            </section>

        </main>

    </div>


    <!-- JAVASCRIPT -->
    <script>
        function markAllAsRead() {
            const unreadItems = document.querySelectorAll(".notif-item.unread");
            unreadItems.forEach(item => {
                item.classList.remove("unread");
                const dot = item.querySelector(".unread-dot");
                if (dot) dot.remove();
            });

            const badge = document.getElementById("notifBadge");
            if (badge) {
                badge.style.display = "none";
            }
        }
    </script>


    <!-- FOOTER -->
    <footer id="contact">
        © 2026 NEXAKUN. Platform jual beli akun game.
    </footer>
    <script src="{{ asset('js/logout-link.js') }}"></script>
</body>

</html>