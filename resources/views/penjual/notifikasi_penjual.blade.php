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


            <a href="/penjual/notifikasi_penjual"
                class="notification-button"
                aria-label="Notifikasi"
                style="position: relative;">

                <i class="fa-solid fa-bell" style="color:var(--blue);"></i>

                <span class="notification-dot"
                    id="notifBadge"
                    style="position: absolute; top: 0; right: 0; width: 9px; height: 9px; background: #FF383C; border: 2px solid var(--bg-panel); border-radius: 50%; display: {{ ($notifCount ?? 0) > 0 ? 'block' : 'none' }};">
                </span>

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
            <div id="notifListContainer"
                style="background: var(--bg-panel); border: 1px solid var(--border); border-radius: 14px; overflow: hidden; display: flex; flex-direction: column; gap: 0; margin-bottom: 30px;">

                @forelse ($semuaNotifikasi as $notif)

<div class="notif-row {{ $notif['jenis'] === 'dana_ditransfer' ? 'unread' : '' }}"
    style="padding: 18px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: flex-start; gap: 16px; background: {{ $notif['jenis'] === 'dana_ditransfer' ? 'rgba(5,140,251,0.04)' : 'transparent' }}; cursor: pointer;">
                    {{-- IKON NOTIFIKASI --}}
                    <div style="width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;
                @if ($notif['jenis'] === 'pesanan_baru')
                    background: rgba(5,140,251,0.15); color: var(--blue);
                @elseif ($notif['jenis'] === 'produk_disetujui' || $notif['jenis'] === 'pesanan_selesai' || $notif['jenis'] === 'dana_diterima')
                    background: rgba(47,171,38,0.15); color: #38ef7d;
                @elseif ($notif['jenis'] === 'produk_ditolak')
                    background: rgba(255,56,60,0.15); color: #FF383C;
                @elseif ($notif['jenis'] === 'produk_menunggu')
                    background: rgba(251,188,5,0.15); color: #FBBC05;
                @else
                    background: rgba(47,171,38,0.15); color: #38ef7d;
                @endif">

                        @if ($notif['jenis'] === 'pesanan_baru')
                        <i class="fa-solid fa-bag-shopping"></i>
                        @elseif ($notif['jenis'] === 'produk_disetujui')
                        <i class="fa-solid fa-circle-check"></i>
                        @elseif ($notif['jenis'] === 'produk_ditolak')
                        <i class="fa-solid fa-circle-xmark"></i>
                        @elseif ($notif['jenis'] === 'produk_menunggu')
                        <i class="fa-solid fa-hourglass-half"></i>
                        @else
                        <i class="fa-solid fa-money-bill-transfer"></i>
                        @endif
                    </div>

                    {{-- ISI NOTIFIKASI --}}
                    <div style="flex: 1;">

                        @if ($notif['jenis'] === 'pesanan_baru')

                        <strong style="color: #FFFFFF; font-size: 15px;">
                            Pesanan Baru Masuk ({{ $notif['kode_trx'] }})
                        </strong>

                        <p style="color: #C5D5E8; font-size: 13px; margin-top: 3px; line-height: 1.4;">
                            Pembeli <strong>{{ $notif['nama_pembeli'] }}</strong>
                            memesan <strong>{{ $notif['nama_produk'] }}</strong>
                            sebesar <strong>{{ $notif['nominal'] }}</strong>.
                            Admin sedang memverifikasi pembayaran.
                        </p>

                        @elseif ($notif['jenis'] === 'produk_disetujui')

                        <strong style="color: #FFFFFF; font-size: 15px;">
                            Produk Akun Lolos Validasi Admin
                        </strong>

                        <p style="color: #C5D5E8; font-size: 13px; margin-top: 3px; line-height: 1.4;">
                            Produk "<strong>{{ $notif['nama_produk'] }}</strong>"
                            telah diperiksa dan disetujui oleh Admin.
                            Produk kini aktif dan tampil di marketplace NEXAKUN.
                        </p>

                        @elseif ($notif['jenis'] === 'produk_ditolak')

                        <strong style="color: #FFFFFF; font-size: 15px;">
                            Pengajuan Produk Ditolak Admin
                        </strong>

                        <p style="color: #C5D5E8; font-size: 13px; margin-top: 3px; line-height: 1.4;">
                            Produk "<strong>{{ $notif['nama_produk'] }}</strong>"
                            belum memenuhi kriteria validasi.
                            Silakan periksa kembali kelengkapan data akun Anda.
                        </p>

                        @elseif ($notif['jenis'] === 'produk_menunggu')

                        <strong style="color: #FFFFFF; font-size: 15px;">
                            Produk Dalam Antrean Validasi
                        </strong>

                        <p style="color: #C5D5E8; font-size: 13px; margin-top: 3px; line-height: 1.4;">
                            Produk "<strong>{{ $notif['nama_produk'] }}</strong>"
                            sedang ditinjau kelengkapan datanya oleh Admin NEXAKUN.
                        </p>

                        @elseif ($notif['jenis'] === 'pesanan_selesai')

                        <strong style="color: #FFFFFF; font-size: 15px;">
                            Transaksi Selesai & Dana Diteruskan ({{ $notif['kode_trx'] }})
                        </strong>

                        <p style="color: #C5D5E8; font-size: 13px; margin-top: 3px; line-height: 1.4;">
                            Pesanan <strong>{{ $notif['kode_trx'] }}</strong>
                            sebesar <strong>{{ $notif['nominal'] }}</strong>
                            telah diverifikasi selesai oleh Admin NEXAKUN.
                        </p>

                        @elseif ($notif['jenis'] === 'dana_ditransfer')

                        <strong style="color: #FFFFFF; font-size: 15px;">
                            Dana Hasil Penjualan Sudah Ditransfer
                        </strong>

                        <p style="color: #C5D5E8; font-size: 13px; margin-top: 3px; line-height: 1.5;">
                            Admin telah mentransfer dana untuk akun
                            <strong>{{ $notif['nama_produk'] }}</strong>
                            (ID Pesanan: <strong>{{ $notif['id_pesanan'] }}</strong>).
                            Silakan periksa rekening atau e-wallet Anda dan konfirmasi penerimaan dana.
                        </p>

                        <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 14px;">

                            <form action="{{ route('penjual.pesanan.sudah-menerima', $notif['id_pesanan']) }}"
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

                        @elseif ($notif['jenis'] === 'dana_diterima')

                        <strong style="color: #38ef7d; font-size: 15px;">
                            Penerimaan Dana Berhasil Dikonfirmasi
                        </strong>

                        <p style="color: #C5D5E8; font-size: 13px; margin-top: 3px; line-height: 1.5;">
                            Anda telah mengonfirmasi penerimaan dana hasil penjualan akun
                            <strong>{{ $notif['nama_produk'] }}</strong>
                            (ID Pesanan: <strong>{{ $notif['id_pesanan'] }}</strong>).
                            Terima kasih telah menggunakan NEXAKUN.
                        </p>

                        @endif

                        <small style="color: var(--text-muted); font-size: 11px; margin-top: 6px; display: block;">
                            {{ $notif['waktu'] }}
                        </small>

                    </div>

{{-- TANDA NOTIFIKASI --}}
@if ($notif['jenis'] === 'dana_ditransfer')
    <span class="unread-dot"
        style="width: 8px; height: 8px; border-radius: 50%; background: var(--blue); margin-top: 6px; flex-shrink: 0;">
    </span>
@endif

                </div>

                @empty

                <div class="notif-row" style="padding: 28px 24px; display: flex; align-items: center; gap: 16px;">
                    <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(5,140,251,0.15); color: var(--blue); display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                        <i class="fa-solid fa-bell-slash"></i>
                    </div>

                    <div style="flex: 1;">
                        <strong style="color: #FFFFFF; font-size: 15px;">
                            Belum Ada Notifikasi
                        </strong>

                        <p style="color: #C5D5E8; font-size: 13px; margin-top: 3px;">
                            Pemberitahuan pesanan baru dan status validasi akun game akan muncul secara otomatis di sini.
                        </p>
                    </div>
                </div>

                @endforelse

            </div>


            <!-- FOOTER -->
            <footer id="contact">
                © 2026 NEXAKUN. Platform jual beli akun game.
            </footer>

        </main>

    </div>

    <script>
        document.querySelectorAll(".notif-row.unread").forEach((row) => {
            row.addEventListener("click", (event) => {

                // Jangan tandai dibaca ketika tombol atau form di dalam notifikasi ditekan
                if (event.target.closest("button, a, form")) {
                    return;
                }

                row.classList.remove("unread");
                row.style.background = "transparent";

                const dot = row.querySelector(".unread-dot");

                if (dot) {
                    dot.remove();
                }

                updateBadgeCount();
            });
        });

        function updateBadgeCount() {
            const unreadTotal = document.querySelectorAll(".notif-row.unread").length;
            const badge = document.getElementById("notifBadge");

            if (!badge) return;

            badge.style.display = unreadTotal > 0 ? "block" : "none";
        }

        function markAllAsRead() {
            document.querySelectorAll(".unread-dot").forEach(dot => {
                dot.remove();
            });

            document.querySelectorAll(".notif-row.unread").forEach(row => {
                row.classList.remove("unread");
                row.style.background = "transparent";
            });

            updateBadgeCount();
        }
    </script>

    <script src="{{ asset('js/logout-link.js') }}"></script>
</body>

</html>