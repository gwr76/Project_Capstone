<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @include('partials.pwa')
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>NEXAKUN - Pendaftaran Terkirim</title>
        <link href="https://fonts.googleapis.com/css?family=Gurajada&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Funnel+Sans&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=42dot+Sans&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
        <link rel="stylesheet" href="{{ asset('css/daftar_penjual.css') }}">
    </head>
    <body>

        <div class="reg-page">

            <header class="reg-navbar">
                <a href="/index">
                    <img src="{{ asset('images/v341_395.png') }}" alt="NEXAKUN" class="nav-logo">
                </a>
            </header>

            <main class="reg-main">
                <div class="reg-card success-card">
                    <div class="success-icon">
                        <i class="fa fa-check-circle"></i>
                    </div>
                    <h2>Pendaftaran Terkirim!</h2>
                    <p class="success-desc">
                        Terima kasih telah mendaftar sebagai penjual di <strong>NEXAKUN</strong>.
                        Admin kami akan meninjau dokumen Anda dalam <strong>1–2 hari kerja</strong>.
                    </p>

                    <div class="success-info">
                        <div class="success-info-item">
                            <i class="fa fa-clock"></i>
                            <span>Proses verifikasi 1–2 hari kerja</span>
                        </div>
                        <div class="success-info-item">
                            <i class="fa fa-right-to-bracket"></i>
                            <span>Setelah disetujui, login ulang agar akses penjual aktif</span>
                        </div>
                    </div>

                    <div class="success-actions">
                        <a href="/index" class="btn-home">Kembali ke Beranda</a>
                        <a href="/penjual/daftar" class="btn-login">Lihat Status Pengajuan</a>
                    </div>
                </div>
            </main>

        </div>

    </body>
</html>