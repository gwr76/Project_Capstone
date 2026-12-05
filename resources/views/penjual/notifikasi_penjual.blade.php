<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>NEXAKUN - Notifikasi Penjual</title>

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

            <div class="seller-header-bar" style="margin-bottom: 20px;">
                <div class="seller-title-area">
                    <h1 class="seller-store-name">Pusat Notifikasi Toko</h1>
                    <p style="color: var(--text-muted); font-size: 14px;">
                        Pemberitahuan aktivitas pesanan, status validasi produk akun game, dan pengiriman pembayaran.
                    </p>
                </div>

                <button type="button" class="btn-posting" style="background:#0E1626; border: 1px solid rgba(255,255,255,0.15);" onclick="markAllAsRead()">
                    <i class="fa-solid fa-check-double"></i> Tandai Semua Dibaca
                </button>
            </div>

            <!-- NOTIFICATION LIST -->
            <div id="notifListContainer" style="background: var(--bg-panel); border: 1px solid var(--border); border-radius: 14px; overflow: hidden; display: flex; flex-direction: column; gap: 0; margin-bottom: 30px;">

                {{-- 1. PESANAN BARU MASUK (UNREAD) --}}
                @foreach ($pesananBaru as $order)
                    @php
                        $kodeTrx = 'TRX' . str_pad($order->id_pesanan, 3, '0', STR_PAD_LEFT);
                        $pembeli = \App\Models\User::where('id_user', $order->id_pembeli)->first();
                        $produkOrder = \App\Models\Produk::where('id_akungame', $order->id_akungame)->first();
                        $namaPembeli = $pembeli->nama ?? $pembeli->name ?? ('User #' . $order->id_pembeli);
                        $namaProduk = $produkOrder->nama_produk ?? $produkOrder->judul ?? ('Akun Game #' . $order->id_akungame);
                        $nominal = 'Rp ' . number_format((float) ($order->total_harga ?? $order->total ?? $order->harga ?? 0), 0, ',', '.');
                        $waktu = $order->created_at ? $order->created_at->format('d M Y · H:i') . ' WIB' : 'Baru saja';
                    @endphp
                    <div class="notif-row unread" style="padding: 18px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: flex-start; gap: 16px; background: rgba(5,140,251,0.04); cursor: pointer;">
                        <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(5,140,251,0.15); color: var(--blue); display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                            <i class="fa-solid fa-bag-shopping"></i>
                        </div>
                        <div style="flex: 1;">
                            <strong style="color: #FFFFFF; font-size: 15px;">Pesanan Baru Masuk ({{ $kodeTrx }})</strong>
                            <p style="color: #C5D5E8; font-size: 13px; margin-top: 3px; line-height: 1.4;">
                                Pembeli <strong>{{ $namaPembeli }}</strong> memesan <strong>{{ $namaProduk }}</strong> sebesar <strong>{{ $nominal }}</strong>. Admin sedang memverifikasi pembayaran.
                            </p>
                            <small style="color: var(--text-muted); font-size: 11px; margin-top: 4px; display: block;">{{ $waktu }}</small>
                        </div>
                        <span class="unread-dot" style="width: 8px; height: 8px; border-radius: 50%; background: var(--blue); margin-top: 6px;"></span>
                    </div>
                @endforeach

                {{-- 2. PRODUK LOLOS / DITOLAK VALIDASI ADMIN (UNREAD) --}}
                @foreach ($produkReviewed as $prodRev)
                    @php
                        $judulRev = $prodRev->nama_produk ?? $prodRev->judul ?? ('Akun Game #' . $prodRev->id_akungame);
                        $statusRev = strtolower(trim((string) ($prodRev->status ?? '')));
                        $isApproved = in_array($statusRev, ['tersedia', 'aktif', 'disetujui', 'diterima', 'approved', 'acc', 'available'], true);
                        $waktuRev = $prodRev->updated_at ? $prodRev->updated_at->format('d M Y · H:i') . ' WIB' : 'Baru saja';
                    @endphp
                    <div class="notif-row unread" style="padding: 18px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: flex-start; gap: 16px; background: rgba(5,140,251,0.04); cursor: pointer;">
                        @if ($isApproved)
                            <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(47,171,38,0.15); color: #38ef7d; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                                <i class="fa-solid fa-circle-check"></i>
                            </div>
                            <div style="flex: 1;">
                                <strong style="color: #FFFFFF; font-size: 15px;">Produk Akun Lolos Validasi Admin</strong>
                                <p style="color: #C5D5E8; font-size: 13px; margin-top: 3px; line-height: 1.4;">
                                    Produk "<strong>{{ $judulRev }}</strong>" telah diperiksa dan disetujui (ACC) oleh Admin. Produk kini aktif dan tampil di marketplace NEXAKUN.
                                </p>
                                <small style="color: var(--text-muted); font-size: 11px; margin-top: 4px; display: block;">{{ $waktuRev }}</small>
                            </div>
                        @else
                            <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(255,56,60,0.15); color: #FF383C; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                                <i class="fa-solid fa-circle-xmark"></i>
                            </div>
                            <div style="flex: 1;">
                                <strong style="color: #FFFFFF; font-size: 15px;">Pengajuan Produk Ditolak Admin</strong>
                                <p style="color: #C5D5E8; font-size: 13px; margin-top: 3px; line-height: 1.4;">
                                    Maaf, produk "<strong>{{ $judulRev }}</strong>" belum memenuhi kriteria validasi. Silakan periksa kembali kelengkapan data akun Anda.
                                </p>
                                <small style="color: var(--text-muted); font-size: 11px; margin-top: 4px; display: block;">{{ $waktuRev }}</small>
                            </div>
                        @endif
                        <span class="unread-dot" style="width: 8px; height: 8px; border-radius: 50%; background: var(--blue); margin-top: 6px;"></span>
                    </div>
                @endforeach

                {{-- 3. PRODUK DALAM ANTREAN VALIDASI (UNREAD) --}}
                @foreach ($produkMenunggu as $prodWait)
                    @php
                        $judulWait = $prodWait->nama_produk ?? $prodWait->judul ?? ('Akun Game #' . $prodWait->id_akungame);
                        $waktuWait = $prodWait->created_at ? $prodWait->created_at->format('d M Y · H:i') . ' WIB' : 'Menunggu';
                    @endphp
                    <div class="notif-row unread" style="padding: 18px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: flex-start; gap: 16px; background: rgba(5,140,251,0.04); cursor: pointer;">
                        <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(251,188,5,0.15); color: #FBBC05; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                            <i class="fa-solid fa-hourglass-half"></i>
                        </div>
                        <div style="flex: 1;">
                            <strong style="color: #FFFFFF; font-size: 15px;">Produk Dalam Antrean Validasi</strong>
                            <p style="color: #C5D5E8; font-size: 13px; margin-top: 3px; line-height: 1.4;">
                                Produk "<strong>{{ $judulWait }}</strong>" sedang ditinjau kelengkapan data oleh Admin NEXAKUN.
                            </p>
                            <small style="color: var(--text-muted); font-size: 11px; margin-top: 4px; display: block;">{{ $waktuWait }}</small>
                        </div>
                        <span class="unread-dot" style="width: 8px; height: 8px; border-radius: 50%; background: var(--blue); margin-top: 6px;"></span>
                    </div>
                @endforeach

                {{-- 4. PESANAN SELESAI / DANA DITERUSKAN --}}
                @foreach ($pesananSelesai as $doneOrder)
                    @php
                        $kodeDone = 'TRX' . str_pad($doneOrder->id_pesanan, 3, '0', STR_PAD_LEFT);
                        $nominalDone = 'Rp ' . number_format((float) ($doneOrder->total_harga ?? $doneOrder->total ?? $doneOrder->harga ?? 0), 0, ',', '.');
                        $waktuDone = $doneOrder->updated_at ? $doneOrder->updated_at->format('d M Y · H:i') . ' WIB' : '-';
                    @endphp
                    <div class="notif-row" style="padding: 18px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: flex-start; gap: 16px;">
                        <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(47,171,38,0.15); color: #38ef7d; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                            <i class="fa-solid fa-money-bill-transfer"></i>
                        </div>
                        <div style="flex: 1;">
                            <strong style="color: #FFFFFF; font-size: 15px;">Transaksi Selesai & Dana Diteruskan ({{ $kodeDone }})</strong>
                            <p style="color: #C5D5E8; font-size: 13px; margin-top: 3px; line-height: 1.4;">
                                Pesanan <strong>{{ $kodeDone }}</strong> sebesar <strong>{{ $nominalDone }}</strong> telah diverifikasi selesai oleh Admin NEXAKUN.
                            </p>
                            <small style="color: var(--text-muted); font-size: 11px; margin-top: 4px; display: block;">{{ $waktuDone }}</small>
                        </div>
                    </div>
                @endforeach


{{-- 5. NOTIFIKASI PENCAIRAN DANA PENJUAL --}}
@foreach (($pesananPencairan ?? collect()) as $pencairan)
    @php
        $kodePencairan = 'TRX' . str_pad($pencairan->id_pesanan, 3, '0', STR_PAD_LEFT);
        $produkPencairan = \App\Models\Produk::where(
            'id_akungame',
            $pencairan->id_akungame
        )->first();
        
$namaAkun = $produkPencairan->nama_produk
    ?? ($produkPencairan->judul ?? 'Akun Game');

        $statusPencairan = $pencairan->status_pencairan ?? '';
        $waktuPencairan = $pencairan->updated_at
            ? $pencairan->updated_at->format('d M Y · H:i') . ' WIB'
            : '-';
    @endphp

    <div class="notif-row"
         style="padding: 18px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: flex-start; gap: 16px;">

        <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(47,171,38,0.15); color: #38ef7d; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
            <i class="fa-solid fa-money-bill-transfer"></i>
        </div>

        <div style="flex: 1;">
            @if ($statusPencairan === 'Sudah Transfer')
                <strong style="color: #FFFFFF; font-size: 15px;">
                    Dana Hasil Penjualan Sudah Ditransfer
                </strong>

                <p style="color: #C5D5E8; font-size: 13px; margin-top: 3px; line-height: 1.5;">
                    Admin telah mentransfer dana untuk akun
                    <strong>{{ $namaAkun }}</strong>
                    (ID Pesanan: <strong>{{ $pencairan->id_pesanan }}</strong>).
                    Silakan periksa rekening atau e-wallet Anda dan konfirmasi penerimaan dana.
                </p>

                <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 14px;">
                    <form action="{{ route('penjual.pesanan.sudah-menerima', $pencairan->id_pesanan) }}"
                          method="POST"
                          onsubmit="return confirm('Apakah Anda yakin sudah menerima dana dari Admin?');">
                        @csrf
                        <button type="submit"
                                class="btn-posting"
                                style="background: #16803c; border: none; cursor: pointer;">
                            <i class="fa-solid fa-check"></i> Sudah Menerima
                        </button>
                    </form>

                    <a href="/contact"
                       class="btn-posting"
                       style="background: #8b2525; border: none; text-decoration: none;">
                        <i class="fa-solid fa-circle-exclamation"></i> Belum Menerima
                    </a>
                </div>

            @elseif ($statusPencairan === 'Sudah Diterima')
                <strong style="color: #38ef7d; font-size: 15px;">
                    Penerimaan Dana Berhasil Dikonfirmasi
                </strong>

                <p style="color: #C5D5E8; font-size: 13px; margin-top: 3px; line-height: 1.5;">
                    Anda telah mengonfirmasi penerimaan dana hasil penjualan akun
                    <strong>{{ $namaAkun }}</strong>
                    (ID Pesanan: <strong>{{ $pencairan->id_pesanan }}</strong>).
                    Terima kasih telah menggunakan NEXAKUN.
                </p>
            @endif

            <small style="color: var(--text-muted); font-size: 11px; margin-top: 6px; display: block;">
                {{ $waktuPencairan }}
            </small>
        </div>
    </div>
@endforeach


                {{-- JIKA BELUM ADA NOTIFIKASI SAMA SEKALI --}}
@if (
    $pesananBaru->isEmpty() &&
    $produkMenunggu->isEmpty() &&
    $produkReviewed->isEmpty() &&
    $pesananSelesai->isEmpty() &&
    ($pesananPencairan ?? collect())->isEmpty()
)
                    <div class="notif-row" style="padding: 28px 24px; display: flex; align-items: center; gap: 16px;">
                        <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(5,140,251,0.15); color: var(--blue); display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                            <i class="fa-solid fa-bell-slash"></i>
                        </div>
                        <div style="flex: 1;">
                            <strong style="color: #FFFFFF; font-size: 15px;">Belum Ada Notifikasi</strong>
                            <p style="color: #C5D5E8; font-size: 13px; margin-top: 3px;">
                                Pemberitahuan pesanan baru dan status validasi akun game akan muncul secara otomatis di sini.
                            </p>
                        </div>
                    </div>
                @endif

            </div>

            <!-- FOOTER -->
            <footer id="contact">
                © 2026 NEXAKUN. Platform jual beli akun game.
            </footer>

        </main>

    </div>

    <script>
        document.querySelectorAll(".notif-row.unread").forEach((row) => {
            row.addEventListener("click", () => {
                row.classList.remove("unread");
                row.style.background = "transparent";
                const dot = row.querySelector(".unread-dot");
                if (dot) dot.remove();
                updateBadgeCount();
            });
        });

        function updateBadgeCount() {
            const unreadTotal = document.querySelectorAll(".notif-row.unread").length;
            const badge = document.getElementById("notifBadge");
            if (!badge) return;

            if (unreadTotal > 0) {
                badge.textContent = unreadTotal;
                badge.style.display = "inline-flex";
            } else {
                badge.style.display = "none";
            }
        }

        function markAllAsRead() {
            document.querySelectorAll(".unread-dot").forEach(d => d.remove());
            document.querySelectorAll(".notif-row.unread").forEach(r => {
                r.classList.remove("unread");
                r.style.background = "transparent";
            });
            updateBadgeCount();
        }
    </script>

    <script src="{{ asset('js/logout-link.js') }}"></script>
</body>

</html>