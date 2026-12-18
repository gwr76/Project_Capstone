<!DOCTYPE html>
<html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @include('partials.pwa')
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <title>NEXAKUN - {{ isset($editProduk) && $editProduk ? 'Edit Akun Game' : 'Upload Akun Game Baru' }}</title>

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
        $notifCount = $notifCount ?? 0;
        $editProduk = $editProduk ?? null;
        $isEdit     = (bool) $editProduk;

        $valNama      = old('nama_produk', $editProduk->nama_produk ?? $editProduk->judul ?? '');
        $valKategori  = old('kategori', $editProduk?->kategori?->nama_game ?? '');
        $valHarga     = old('harga', $editProduk->harga ?? '');
        $valDeskripsi = old('deskripsi', preg_replace('/\s*\(Login:.*\)\s*$/', '', $editProduk->deskripsi ?? ''));
        $valEmailAkun = old('email_akun', $editProduk->email_akun ?? '');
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

                <div class="seller-header-bar" style="margin-bottom: 20px;">
                    <div class="seller-title-area">
                        <h1 class="seller-store-name">{{ $isEdit ? 'Edit Data Akun Game' : 'Posting Akun Game Baru' }}</h1>
                        <p style="color: var(--text-muted); font-size: 14px;">
                            Lengkapi detail spesifikasi akun game yang akan Anda jual di marketplace NEXAKUN.
                        </p>
                    </div>

                    <a href="/penjual/daftar_produk" class="btn-posting" style="background:#0E1626; border: 1px solid rgba(255,255,255,0.15);">
                        <i class="fa-solid fa-arrow-left"></i> Kembali ke Produk
                    </a>
                </div>

                <div style="background: var(--bg-panel); border: 1px solid var(--border); border-radius: 14px; padding: 26px; max-width: 860px;">

                    @if ($errors->any())
                    <div style="padding:12px 14px; background:rgba(255,56,60,0.12); border:1px solid rgba(255,56,60,0.4); border-radius:8px; color:#ff7070; font-size:13px; margin-bottom:16px;">
                        <ul style="margin:0; padding-left:18px;">
                            @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form id="uploadForm" method="POST" action="{{ url('/penjual/upload_produk') }}" enctype="multipart/form-data">
                        @csrf
                        @if ($isEdit)
                        <input type="hidden" name="edit_id" value="{{ $editProduk->id_akungame }}">
                        @endif

                        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px; margin-bottom:16px;">
                            <div>
                                <label style="display:block; font-size:12px; font-weight:600; margin-bottom:6px; color:#C5D5E8;">
                                    Nama Produk Akun <span style="color:#FF383C;">*</span>
                                </label>
                                <input type="text" name="nama_produk" id="namaProduk" value="{{ $valNama }}"
                                    placeholder="Contoh: Akun PUBG Level 75 Sultan Glacier M416"
                                    style="width:100%; padding:10px 14px; background:#080D17; border:1px solid rgba(255,255,255,0.12); border-radius:8px; color:#fff; font-size:13px; outline:none;" required>
                            </div>

                            <div>
                                <label style="display:block; font-size:12px; font-weight:600; margin-bottom:6px; color:#C5D5E8;">
                                    Kategori Game <span style="color:#FF383C;">*</span>
                                </label>
                                <select name="kategori" id="kategori" style="width:100%; padding:10px 14px; background:#080D17; border:1px solid rgba(255,255,255,0.12); border-radius:8px; color:#fff; font-size:13px; outline:none;" required>
                                    <option value="">Pilih game...</option>
                                    <option value="PUBG Mobile" {{ str_contains(strtolower($valKategori), 'pubg') ? 'selected' : '' }}>PUBG Mobile</option>
                                    <option value="Mobile Legends" {{ str_contains(strtolower($valKategori), 'mobile') ? 'selected' : '' }}>Mobile Legends</option>
                                    <option value="Free Fire" {{ str_contains(strtolower($valKategori), 'free') ? 'selected' : '' }}>Free Fire</option>
                                </select>
                            </div>
                        </div>

                        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px; margin-bottom:16px;">
                            <div>
                                <label style="display:block; font-size:12px; font-weight:600; margin-bottom:6px; color:#C5D5E8;">
                                    Harga Jual (Rp) <span style="color:#FF383C;">*</span>
                                </label>
                                <input type="number" name="harga" id="harga" value="{{ $valHarga }}" placeholder="Contoh: 800000" min="1000"
                                    style="width:100%; padding:10px 14px; background:#080D17; border:1px solid rgba(255,255,255,0.12); border-radius:8px; color:#fff; font-size:13px; outline:none;" required>
                            </div>

                            <div>
                                <label style="display:block; font-size:12px; font-weight:600; margin-bottom:6px; color:#C5D5E8;">
                                    Tipe Bind / Login Akun <span style="color:#FF383C;">*</span>
                                </label>
                                <select name="bind_type" id="bindType" style="width:100%; padding:10px 14px; background:#080D17; border:1px solid rgba(255,255,255,0.12); border-radius:8px; color:#fff; font-size:13px; outline:none;" required>
                                    <option value="Email Bersih (Unbind)">Email Bersih (Unbind)</option>
                                    <option value="Moonton / Facebook Kosong">Moonton / Facebook Kosong</option>
                                    <option value="Google Play">Google Play</option>
                                </select>
                            </div>
                        </div>

                        <div style="margin-bottom:16px;">
                            <label style="display:block; font-size:12px; font-weight:600; margin-bottom:6px; color:#C5D5E8;">
                                Deskripsi Lengkap & Spesifikasi Akun <span style="color:#FF383C;">*</span>
                            </label>
                            <textarea name="deskripsi" id="deskripsi" rows="4"
                                placeholder="Sebutkan rank, level, jumlah skin, koleksi item langka, senjata kill message, emote, dll..."
                                style="width:100%; padding:12px 14px; background:#080D17; border:1px solid rgba(255,255,255,0.12); border-radius:8px; color:#fff; font-size:13px; outline:none; resize:vertical;" required>{{ trim($valDeskripsi) }}
                            </textarea>
                        </div>

                        <!-- EMAIL LOGIN AKUN -->
                        <div style="margin-bottom:16px;">
                            <label style="display:block; font-size:12px; font-weight:600; margin-bottom:6px; color:#C5D5E8;">
                                Email Login Akun <span style="color:#FF383C;">*</span>
                            </label>

                            <input
                                type="email"
                                name="email_akun"
                                value="{{ $valEmailAkun }}"
                                placeholder="Masukkan email login akun game"
                                style="width:100%; padding:10px 14px; background:#080D17; border:1px solid rgba(255,255,255,0.12); border-radius:8px; color:#fff; font-size:13px; outline:none;"
                                required>
                        </div>

                        <!-- PASSWORD LOGIN AKUN -->
                        <div style="margin-bottom:16px;">
                            <label style="display:block; font-size:12px; font-weight:600; margin-bottom:6px; color:#C5D5E8;">
                                Password Login Akun <span style="color:#FF383C;">*</span>
                            </label>

                            <input
                                type="password"
                                name="password_akun"
                                placeholder="{{ $isEdit ? 'Kosongkan jika tidak ingin mengganti password' : 'Masukkan password akun game' }}"
                                autocomplete="new-password"
                                style="width:100%; padding:10px 14px; background:#080D17; border:1px solid rgba(255,255,255,0.12); border-radius:8px; color:#fff; font-size:13px; outline:none;"
                                {{ $isEdit ? '' : 'required' }}>
                        </div>

                        <p style="color:var(--text-muted); font-size:11px; margin-bottom:16px;">
                            Email dan password digunakan untuk proses penyerahan akun kepada pembeli.
                            Data login tidak ditampilkan pada halaman publik maupun halaman admin.
                        </p>


                        <!-- Upload Screenshot -->
                        <div style="margin-bottom:20px;">
                            <label style="display:block; font-size:12px; font-weight:600; margin-bottom:6px; color:#C5D5E8;">
                                Upload Screenshot Akun (Maksimal 3 foto)
                            </label>
                            <div onclick="document.getElementById('fotoInput').click()"
                                style="border: 2px dashed rgba(255,255,255,0.2); border-radius: 10px; padding: 26px; text-align: center; cursor: pointer; background: rgba(5,140,251,0.02); transition: 0.2s;">
                                <i class="fa-solid fa-images" style="font-size: 32px; color: var(--blue); margin-bottom: 8px;"></i>
                                <p style="font-size: 13px; color: #fff;">Klik di sini untuk memilih gambar screenshot akun game</p>
                                <small style="color: var(--text-muted);">Format JPG, PNG, WEBP · Maksimal 5MB per file</small>
                                <input
                                    type="file"
                                    name="gambar[]"
                                    id="fotoInput"
                                    accept="image/jpeg,image/png,image/webp"
                                    multiple
                                    style="display:none;"
                                    onchange="previewImages(this)">
                            </div>

                            <div id="imagePreviewGrid" style="display:grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-top: 12px;">

                                @if ($isEdit && $editProduk->gambar)
                                <img src="{{ asset('storage/' . $editProduk->gambar) }}"
                                    alt="Preview 1"
                                    style="width:100%; height:90px; object-fit:cover; border-radius:8px; border:1px solid var(--border);">
                                @endif

                                @if ($isEdit && $editProduk->gambar_2)
                                <img src="{{ asset('storage/' . $editProduk->gambar_2) }}"
                                    alt="Preview 2"
                                    style="width:100%; height:90px; object-fit:cover; border-radius:8px; border:1px solid var(--border);">
                                @endif

                                @if ($isEdit && $editProduk->gambar_3)
                                <img src="{{ asset('storage/' . $editProduk->gambar_3) }}"
                                    alt="Preview 3"
                                    style="width:100%; height:90px; object-fit:cover; border-radius:8px; border:1px solid var(--border);">
                                @endif

                            </div>

                        </div>

                        <div style="display:flex; justify-content:flex-end; gap:12px;">
                            <a href="/penjual/daftar_produk" class="btn-posting" style="background:transparent; border:1px solid rgba(255,255,255,0.2); color:#fff;">
                                Batal
                            </a>
                            <button type="submit" class="btn-posting">
                                <i class="fa-solid fa-cloud-arrow-up"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan & Posting Sekarang' }}
                            </button>
                        </div>

                    </form>

                </div>

                <!-- FOOTER -->
                <footer id="contact">
                    © 2026 NEXAKUN. Platform jual beli akun game.
                </footer>

            </main>

        </div>

        <!-- JAVASCRIPT PREVIEW -->
        <script>

            function previewImages(input) {
                const grid = document.getElementById('imagePreviewGrid');

                // Maksimal 3 gambar
                const files = Array.from(input.files);

                if (files.length > 3) {
                    alert('Maksimal hanya boleh memilih 3 gambar.');

                    input.value = '';
                    return;
                }

                grid.innerHTML = '';

                files.forEach((file) => {
                    const reader = new FileReader();

                    reader.onload = function (ev) {
                        const img = document.createElement('img');

                        img.src = ev.target.result;

                        img.style.cssText =
                        'width:100%; height:90px; object-fit:cover; border-radius:8px; border:1px solid var(--border);';

                        grid.appendChild(img);
                    };

                    reader.readAsDataURL(file);
                });
            }

        </script>

        <script src="{{ asset('js/logout-link.js') }}"></script>
    </body>

</html>
