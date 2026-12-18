<!DOCTYPE html>
<html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @include('partials.pwa')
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
                    {{-- Notifikasi berhasil / gagal dari aksi tombol --}}
                    @if (session('success'))
                    <div style="padding: 14px 24px; background: rgba(47,171,38,0.15); color: #38ef7d; font-weight: 600; border-bottom: 1px solid var(--border);">
                        {{ session('success') }}
                    </div>
                    @endif
                    @if (session('error'))
                    <div style="padding: 14px 24px; background: rgba(255,56,60,0.15); color: #FF383C; font-weight: 600; border-bottom: 1px solid var(--border);">
                        {{ session('error') }}
                    </div>
                    @endif

                    @forelse ($semuaNotifikasi as $notif)

                    {{-- 1. PESANAN BARU --}}
                    @if ($notif['jenis'] === 'pesanan_baru')
                    <div class="notif-row unread" style="padding: 18px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: flex-start; gap: 16px; background: rgba(5,140,251,0.04); cursor: pointer;">
                        <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(5,140,251,0.15); color: var(--blue); display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                            <i class="fa-solid fa-bag-shopping"></i>
                        </div>
                        <div style="flex: 1;">
                            <strong style="color: #FFFFFF; font-size: 15px;">Pesanan Baru Masuk ({{ $notif['kode_trx'] }})</strong>
                            <p style="color: #C5D5E8; font-size: 13px; margin-top: 3px; line-height: 1.5;">Pembeli <strong>{{ $notif['nama_pembeli'] }}</strong> memesan <strong>{{ $notif['nama_produk'] }}</strong> sebesar <strong>{{ $notif['nominal'] }}</strong>. Admin sedang memverifikasi pembayaran.</p>
                            <small style="color: var(--text-muted); font-size: 11px; margin-top: 6px; display: block;">{{ $notif['waktu'] }}</small>
                        </div>
                        <span class="unread-dot" style="width: 8px; height: 8px; border-radius: 50%; background: var(--blue); margin-top: 6px;"></span>
                    </div>

                    {{-- 2. PRODUK DISETUJUI --}}
                    @elseif ($notif['jenis'] === 'produk_disetujui')
                    <div class="notif-row" style="padding: 18px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: flex-start; gap: 16px;">
                        <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(47,171,38,0.15); color: #38ef7d; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <div style="flex: 1;">
                            <strong style="color: #FFFFFF; font-size: 15px;">Produk Akun Lolos Validasi Admin</strong>
                            <p style="color: #C5D5E8; font-size: 13px; margin-top: 3px; line-height: 1.5;">Produk "<strong>{{ $notif['nama_produk'] }}</strong>" telah disetujui (ACC) oleh Admin. Produk kini aktif dan tampil di marketplace NEXAKUN.</p>
                            <small style="color: var(--text-muted); font-size: 11px; margin-top: 6px; display: block;">{{ $notif['waktu'] }}</small>
                        </div>
                    </div>

                    {{-- 3. PRODUK DITOLAK --}}
                    @elseif ($notif['jenis'] === 'produk_ditolak')
                    <div class="notif-row" style="padding: 18px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: flex-start; gap: 16px;">
                        <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(255,56,60,0.15); color: #FF383C; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                            <i class="fa-solid fa-circle-xmark"></i>
                        </div>
                        <div style="flex: 1;">
                            <strong style="color: #FFFFFF; font-size: 15px;">Pengajuan Produk Ditolak Admin</strong>
                            <p style="color: #C5D5E8; font-size: 13px; margin-top: 3px; line-height: 1.5;">Maaf, produk "<strong>{{ $notif['nama_produk'] }}</strong>" belum memenuhi kriteria validasi. Silakan periksa kembali kelengkapan data akun Anda.</p>
                            <small style="color: var(--text-muted); font-size: 11px; margin-top: 6px; display: block;">{{ $notif['waktu'] }}</small>
                        </div>
                    </div>

                    {{-- 4. PRODUK MENUNGGU VALIDASI --}}
                    @elseif ($notif['jenis'] === 'produk_menunggu')
                    <div class="notif-row unread" style="padding: 18px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: flex-start; gap: 16px; background: rgba(5,140,251,0.04); cursor: pointer;">
                        <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(251,188,5,0.15); color: #FBBC05; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                            <i class="fa-solid fa-hourglass-half"></i>
                        </div>
                        <div style="flex: 1;">
                            <strong style="color: #FFFFFF; font-size: 15px;">Produk Dalam Antrean Validasi</strong>
                            <p style="color: #C5D5E8; font-size: 13px; margin-top: 3px; line-height: 1.5;">Produk "<strong>{{ $notif['nama_produk'] }}</strong>" sedang ditinjau kelengkapan datanya oleh Admin NEXAKUN.</p>
                            <small style="color: var(--text-muted); font-size: 11px; margin-top: 6px; display: block;">{{ $notif['waktu'] }}</small>
                        </div>
                        <span class="unread-dot" style="width: 8px; height: 8px; border-radius: 50%; background: var(--blue); margin-top: 6px;"></span>
                    </div>

                    {{-- 5. PESANAN SELESAI --}}
                    @elseif ($notif['jenis'] === 'pesanan_selesai')
                    <div class="notif-row" style="padding: 18px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: flex-start; gap: 16px;">
                        <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(47,171,38,0.15); color: #38ef7d; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                            <i class="fa-solid fa-money-bill-transfer"></i>
                        </div>
                        <div style="flex: 1;">
                            <strong style="color: #FFFFFF; font-size: 15px;">Pembayaran Pembeli Terverifikasi ({{ $notif['kode_trx'] }})</strong>
                            <p style="color: #C5D5E8; font-size: 13px; margin-top: 3px; line-height: 1.5;">Pembayaran pesanan <strong>{{ $notif['kode_trx'] }}</strong> sebesar <strong>{{ $notif['nominal'] }}</strong>
                                telah diverifikasi Admin. Dana akan ditransfer setelah pembeli berhasil login ke akun.
                            </p>
                            <small style="color: var(--text-muted); font-size: 11px; margin-top: 6px; display: block;">{{ $notif['waktu'] }}</small>
                        </div>
                    </div>

                    {{-- 6. DANA SUDAH DITRANSFER (butuh konfirmasi penjual) --}}
                    @elseif ($notif['jenis'] === 'dana_ditransfer')
                    <div class="notif-row unread" style="padding: 18px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: flex-start; gap: 16px; background: rgba(5,140,251,0.04); cursor: pointer;">
                        <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(47,171,38,0.15); color: #38ef7d; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                            <i class="fa-solid fa-wallet"></i>
                        </div>
                        <div style="flex: 1;">
                            <strong style="color: #38ef7d; font-size: 15px;">Dana Penjualan Telah Ditransfer</strong>
                            <p style="color: #C5D5E8; font-size: 13px; margin-top: 3px; line-height: 1.5;">Admin telah mentransfer dana hasil penjualan akun <strong>{{ $notif['nama_produk'] }}</strong> (ID Pesanan: <strong>{{ $notif['id_pesanan'] }}</strong>) ke rekening/e-wallet Anda. Mohon cek lalu konfirmasi bahwa dana sudah diterima.</p>
                            <form method="POST" action="{{ url('/penjual/pesanan/' . $notif['id_pesanan'] . '/sudah-menerima') }}" style="margin-top: 10px;"
                                onsubmit="return confirm('Konfirmasi bahwa dana sudah Anda terima?')">
                                @csrf
                                <button type="submit" class="btn-posting" style="padding: 8px 16px; font-size: 13px;">
                                    <i class="fa-solid fa-check"></i> Sudah Menerima Dana
                                </button>
                            </form>
                            <small style="color: var(--text-muted); font-size: 11px; margin-top: 6px; display: block;">{{ $notif['waktu'] }}</small>
                        </div>
                        <span class="unread-dot" style="width: 8px; height: 8px; border-radius: 50%; background: var(--blue); margin-top: 6px;"></span>
                    </div>

                    {{-- 7. DANA SUDAH DITERIMA --}}
                    @elseif ($notif['jenis'] === 'dana_diterima')
                    <div class="notif-row" style="padding: 18px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: flex-start; gap: 16px;">
                        <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(47,171,38,0.15); color: #38ef7d; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <div style="flex: 1;">
                            <strong style="color: #38ef7d; font-size: 15px;">Penerimaan Dana Berhasil Dikonfirmasi</strong>
                            <p style="color: #C5D5E8; font-size: 13px; margin-top: 3px; line-height: 1.5;">Anda telah mengonfirmasi penerimaan dana hasil penjualan akun <strong>{{ $notif['nama_produk'] }}</strong> (ID Pesanan: <strong>{{ $notif['id_pesanan'] }}</strong>). Terima kasih telah menggunakan NEXAKUN.</p>
                            <small style="color: var(--text-muted); font-size: 11px; margin-top: 6px; display: block;">{{ $notif['waktu'] }}</small>
                        </div>
                    </div>

                    {{-- 8. AKUN PENJUAL DIVALIDASI ADMIN --}}
                    @elseif ($notif['jenis'] === 'penjual_disetujui')
                    <div class="notif-row" style="padding: 18px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: flex-start; gap: 16px;">
                        <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(47,171,38,0.15); color: #38ef7d; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                            <i class="fa-solid fa-user-check"></i>
                        </div>
                        <div style="flex: 1;">
                            <strong style="color: #38ef7d; font-size: 15px;">Akun Penjual Telah Divalidasi Admin</strong>
                            <p style="color: #C5D5E8; font-size: 13px; margin-top: 3px; line-height: 1.5;">
                                Selamat! Pendaftaran toko <strong>{{ $notif['nama_toko'] }}</strong> telah disetujui oleh Admin NEXAKUN. Anda sekarang dapat mengunggah akun game dan mulai berjualan.
                            </p>
                            <small style="color: var(--text-muted); font-size: 11px; margin-top: 6px; display: block;">{{ $notif['waktu'] }}</small>
                        </div>
                    </div>
                    @endif



                    @empty
                    <div class="notif-row" style="padding: 28px 24px; display: flex; align-items: center; gap: 16px;">
                        <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(5,140,251,0.15); color: var(--blue); display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                            <i class="fa-solid fa-bell-slash"></i>
                        </div>
                        <div style="flex: 1;">
                            <strong style="color: #FFFFFF; font-size: 15px;">Belum Ada Notifikasi</strong>
                            <p style="color: #C5D5E8; font-size: 13px; margin-top: 3px;">
                                Pemberitahuan pesanan baru, validasi produk, dan pencairan dana akan muncul otomatis di sini.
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
                const badge       = document.getElementById("notifBadge");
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