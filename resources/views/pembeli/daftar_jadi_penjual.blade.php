<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @include('partials.pwa')
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>NEXAKUN - Daftar sebagai Penjual</title>
        <link href="https://fonts.googleapis.com/css?family=Gurajada&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Funnel+Sans&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=42dot+Sans&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
        <link rel="stylesheet" href="{{ asset('css/daftar_penjual.css') }}">
    </head>
    <body>

        <div class="reg-page">

            <!-- Navbar -->
            <header class="reg-navbar">
                <a href="/pembeli/dashboard">
                    <img src="{{ asset('images/v341_395.png') }}" alt="NEXAKUN" class="nav-logo">
                </a>
                <div class="nav-steps">
                    <div class="step active" id="step-dot-1">
                        <div class="step-dot">1</div>
                        <span>Data Diri</span>
                    </div>
                    <div class="step-line"></div>
                    <div class="step" id="step-dot-2">
                        <div class="step-dot">2</div>
                        <span>Toko</span>
                    </div>
                    <div class="step-line"></div>
                    <div class="step" id="step-dot-3">
                        <div class="step-dot">3</div>
                        <span>Dokumen</span>
                    </div>
                </div>
                <span class="nav-login-link">Masuk sebagai <strong>{{ $user->email }}</strong>
                </span>
            </header>

            <main class="reg-main">

                @if ($pengajuan && $pengajuan->status_pengajuan === 'Ditolak')
                <div class="info-box" style="margin-bottom:16px">
                    <i class="fa fa-triangle-exclamation"></i>
                    <p>Pengajuan sebelumnya <strong>ditolak</strong>
                        oleh admin. Silakan perbaiki data dan kirim ulang.
                    </p>
                </div>
                @endif

                @if (session('error'))
                <div class="info-box" style="margin-bottom:16px">
                    <i class="fa fa-triangle-exclamation"></i>
                    <p>{{ session('error') }}</p>
                </div>
                @endif

                <form id="formPenjual" method="POST" action="{{ route('penjual.pendaftaran.store') }}"
                    enctype="multipart/form-data" novalidate>
                    @csrf

                    <!-- STEP 1: Data Diri -->
                    <div class="reg-step" id="step1">
                        <div class="reg-card">
                            <div class="reg-card-header">
                                <div class="step-icon">
                                    <i class="fa fa-user"></i>
                                </div>
                                <div>
                                    <h2>Data Diri</h2>
                                    <p>Lengkapi informasi akun Anda</p>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>Nama Lengkap</label>
                                    <input type="text" value="{{ $user->nama }}" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" value="{{ $user->email }}" readonly>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>Username <span class="req">*</span>
                                    </label>
                                    <input type="text" id="username" name="username"
                                        value="{{ old('username', $user->username) }}" placeholder="username unik">
                                    <span class="err" id="usernameErr">{{ $errors->first('username') }}</span>
                                </div>
                                <div class="form-group">
                                    <label>No. WhatsApp <span class="req">*</span>
                                    </label>
                                    <input type="tel" id="whatsapp" name="no_telp_wa"
                                        value="{{ old('no_telp_wa') }}" placeholder="08xxxxxxxxxx" maxlength="15">
                                    <span class="err" id="waErr">{{ $errors->first('no_telp_wa') }}</span>
                                </div>
                            </div>

                            <div class="form-group full">
                                <label>NIK (16 digit) <span class="req">*</span>
                                </label>
                                <input type="text" id="nik" name="nik" value="{{ old('nik') }}"
                                    placeholder="Nomor Induk Kependudukan" maxlength="16" inputmode="numeric">
                                <span class="err" id="nikErr">{{ $errors->first('nik') }}</span>
                            </div>

                            <div class="form-actions">
                                <a href="/pembeli/dashboard" class="btn-back">
                                    <i class="fa fa-arrow-left"></i>
                                    Kembali
                                </a>
                                <button type="button" class="btn-next" onclick="nextStep(1)">
                                    Lanjut <i class="fa fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 2: Info Toko -->
                    <div class="reg-step hidden" id="step2">
                        <div class="reg-card">
                            <div class="reg-card-header">
                                <div class="step-icon">
                                    <i class="fa fa-store"></i>
                                </div>
                                <div>
                                    <h2>Informasi Toko</h2>
                                    <p>Lengkapi profil toko Anda di NEXAKUN</p>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>Nama Toko <span class="req">*</span>
                                    </label>
                                    <input type="text" id="namaToko" name="nama_toko"
                                        value="{{ old('nama_toko') }}" placeholder="Nama toko Anda">
                                    <span class="err" id="tokoErr">{{ $errors->first('nama_toko') }}</span>
                                </div>
                                <div class="form-group">
                                    <label>Kategori Game <span class="req">*</span>
                                    </label>
                                    <select id="kategori" name="kategori_game">
                                        <option value="">Pilih kategori...</option>
                                        @foreach (['PUBG Mobile', 'Mobile Legends', 'Free Fire'] as $k)
                                        <option value="{{ $k }}" @selected(old('kategori_game') === $k)>{{ $k }}</option>
                                        @endforeach
                                    </select>
                                    <span class="err" id="katErr">{{ $errors->first('kategori_game') }}</span>
                                </div>
                            </div>

                            <div class="form-group full">
                                <label>Deskripsi Toko</label>
                                <textarea id="deskToko" name="deskripsi" rows="3"
                                    placeholder="Ceritakan tentang toko dan produk yang Anda jual...">{{ old('deskripsi') }}
                                </textarea>
                                <span class="err">{{ $errors->first('deskripsi') }}</span>
                            </div>

                            <div class="form-group full">
                                <label>Logo Toko (opsional)</label>
                                <input type="file" name="logo_toko" accept=".jpg,.jpeg,.png,.webp">
                                <span class="err">{{ $errors->first('logo_toko') }}</span>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>Metode Pencairan Dana <span class="req">*</span>
                                    </label>
                                    <select id="metodePay" name="metode_pencairan">
                                        <option value="">Pilih metode...</option>
                                        @foreach (['Dana'] as $m)
                                        <option value="{{ $m }}" @selected(old('metode_pencairan') === $m)>{{ $m }}</option>
                                        @endforeach
                                    </select>
                                    <span class="err" id="payErr">{{ $errors->first('metode_pencairan') }}</span>
                                </div>
                                <div class="form-group">
                                    <label>No. Rekening / Dompet <span class="req">*</span>
                                    </label>
                                    <input type="text" id="noRek" name="no_ewallet" value="{{ old('no_ewallet') }}"
                                        placeholder="Nomor rekening atau dompet digital" maxlength="30">
                                    <span class="err" id="rekErr">{{ $errors->first('no_ewallet') }}</span>
                                </div>
                            </div>

                            <div class="form-group full">
                                <label>Nama Pemilik Rekening / Dompet <span class="req">*</span>
                                </label>
                                <input type="text" id="namaRek" name="nama_ewallet" value="{{ old('nama_ewallet') }}"
                                    placeholder="Nama sesuai rekening / dompet">
                                <span class="err" id="namaRekErr">{{ $errors->first('nama_ewallet') }}</span>
                            </div>

                            <div class="form-actions">
                                <button type="button" class="btn-back" onclick="prevStep(2)">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </button>
                                <button type="button" class="btn-next" onclick="nextStep(2)">
                                    Lanjut <i class="fa fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 3: Upload Dokumen -->
                    <div class="reg-step hidden" id="step3">
                        <div class="reg-card">
                            <div class="reg-card-header">
                                <div class="step-icon">
                                    <i class="fa fa-file-upload"></i>
                                </div>
                                <div>
                                    <h2>Verifikasi Dokumen</h2>
                                    <p>Upload dokumen untuk verifikasi admin</p>
                                </div>
                            </div>

                            <!-- Foto KTP -->
                            <div class="form-group full">
                                <label>Foto KTP <span class="req">*</span>
                                </label>
                                <div class="upload-area" id="ktpArea" onclick="document.getElementById('ktpFile').click()">
                                    <i class="fa fa-id-card"></i>
                                    <p>Klik untuk upload foto KTP</p>
                                    <small>Format: JPG, PNG. Maks 5MB</small>
                                    <input type="file" id="ktpFile" name="foto_ktp" accept=".jpg,.jpeg,.png"
                                        style="display:none" onclick="event.stopPropagation()"
                                        onchange="previewUpload('ktpFile','ktpArea','ktpPreview')">
                                </div>
                                <img id="ktpPreview" class="upload-preview hidden" alt="Preview KTP">
                                <span class="err" id="ktpErr">{{ $errors->first('foto_ktp') }}</span>
                            </div>

                            <!-- Selfie dengan KTP -->
                            <div class="form-group full">
                                <label>Selfie dengan KTP <span class="req">*</span>
                                </label>
                                <div class="upload-area" id="selfieArea" onclick="document.getElementById('selfieFile').click()">
                                    <i class="fa fa-camera"></i>
                                    <p>Klik untuk upload foto selfie bersama KTP</p>
                                    <small>Format: JPG, PNG. Maks 5MB</small>
                                    <input type="file" id="selfieFile" name="foto_selfie_ktp" accept=".jpg,.jpeg,.png"
                                        style="display:none" onclick="event.stopPropagation()"
                                        onchange="previewUpload('selfieFile','selfieArea','selfiePreview')">
                                </div>
                                <img id="selfiePreview" class="upload-preview hidden" alt="Preview Selfie">
                                <span class="err" id="selfieErr">{{ $errors->first('foto_selfie_ktp') }}</span>
                            </div>

                            <!-- Kartu Keluarga -->
                            <div class="form-group full">
                                <label>Foto Kartu Keluarga <span class="req">*</span>
                                </label>
                                <div class="upload-area" id="kkArea" onclick="document.getElementById('kkFile').click()">
                                    <i class="fa fa-users"></i>
                                    <p>Klik untuk upload foto Kartu Keluarga</p>
                                    <small>Format: JPG, PNG. Maks 5MB</small>
                                    <input type="file" id="kkFile" name="foto_kk" accept=".jpg,.jpeg,.png"
                                        style="display:none" onclick="event.stopPropagation()"
                                        onchange="previewUpload('kkFile','kkArea','kkPreview')">
                                </div>
                                <img id="kkPreview" class="upload-preview hidden" alt="Preview KK">
                                <span class="err" id="kkErr">{{ $errors->first('foto_kk') }}</span>
                            </div>

                            <label class="checkbox-label">
                                <input type="checkbox" id="agreeTerms" name="agree_terms" value="1" @checked(old('agree_terms'))>
                                <span>Saya menyetujui <a href="#" class="link-blue">Syarat & Ketentuan</a>
                                    dan <a href="#" class="link-blue">Kebijakan Privasi</a>
                                    NEXAKUN.
                                </span>
                            </label>
                            <span class="err" id="termsErr">{{ $errors->first('agree_terms') }}</span>

                            <div class="info-box">
                                <i class="fa fa-info-circle"></i>
                                <p>Pendaftaran Anda akan ditinjau oleh Admin NEXAKUN. Proses verifikasi
                                    biasanya memakan waktu 1–2 hari kerja.
                                </p>
                            </div>

                            <div class="form-actions">
                                <button type="button" class="btn-back" onclick="prevStep(3)">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </button>
                                <button type="button" class="btn-next btn-submit-final" id="btnSubmit" onclick="submitForm()">
                                    <i class="fa fa-paper-plane"></i> Kirim Pendaftaran
                                </button>
                            </div>
                        </div>
                    </div>

                </form>
            </main>
        </div>

        <script>
            let currentStep = 1;

            function goToStep(n) {
                document.querySelectorAll('.reg-step').forEach(el => el.classList.add('hidden'));
                document.getElementById('step' + n).classList.remove('hidden');

                document.querySelectorAll('.step').forEach((el, i) => {
                    el.classList.toggle('active', i + 1 <= n);
                    el.classList.toggle('done',   i + 1 < n);
                });

                currentStep = n;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            function nextStep(from) {
                if (from === 1 && !validateStep1()) return;
                if (from === 2 && !validateStep2()) return;
                goToStep(from + 1);
            }

            function prevStep(from) { goToStep(from - 1); }

            // Jalankan daftar pengecekan; kembalikan true kalau semua lolos
            function runChecks(checks) {
                let valid = true;
                checks.forEach(([id, errId, fn, msg]) => {
                    const val   = document.getElementById(id).value.trim();
                    const errEl = document.getElementById(errId);
                    if (!fn(val)) { errEl.textContent = msg; valid = false; }
                    else errEl.textContent = '';
                });
                return valid;
            }

            // ─── Validasi Step 1 ───
            function validateStep1() {
                return runChecks([
                    ['username', 'usernameErr', v => /^[a-z0-9_]{3,50}$/.test(v), 'Username min 3 karakter (huruf kecil/angka/_)'],
                    ['whatsapp', 'waErr',       v => /^08\d{8,11}$/.test(v),      'Format nomor tidak valid (08xx...)'],
                    ['nik',      'nikErr',      v => /^\d{16}$/.test(v),          'NIK harus 16 digit angka'],
                ]);
            }

            // ─── Validasi Step 2 ───
            function validateStep2() {
                return runChecks([
                    ['namaToko', 'tokoErr',    v => v.length >= 3, 'Nama toko minimal 3 karakter'],
                    ['kategori', 'katErr',     v => v !== '',      'Pilih kategori game'],
                    ['metodePay','payErr',     v => v !== '',      'Pilih metode pencairan'],
                    ['noRek',    'rekErr',     v => v.length >= 5, 'Nomor rekening tidak valid'],
                    ['namaRek',  'namaRekErr', v => v.length >= 3, 'Nama pemilik rekening wajib diisi'],
                ]);
            }

            // ─── Validasi Step 3 + kirim ke server ───
            function submitForm() {
                let valid = true;

                const cekFile = (inputId, errId, msg) => {
                    const f     = document.getElementById(inputId).files[0];
                    const errEl = document.getElementById(errId);
                    if (!f) { errEl.textContent = msg; valid = false; }
                    else if (f.size > 5 * 1024 * 1024) { errEl.textContent = 'Ukuran file maksimal 5 MB'; valid = false; }
                    else errEl.textContent = '';
                };

                cekFile('ktpFile', 'ktpErr', 'Upload foto KTP');
                cekFile('selfieFile', 'selfieErr', 'Upload foto selfie dengan KTP');
                cekFile('kkFile', 'kkErr', 'Upload foto Kartu Keluarga');

                const termsErr = document.getElementById('termsErr');
                if (!document.getElementById('agreeTerms').checked) {
                    termsErr.textContent = 'Anda harus menyetujui syarat & ketentuan';
                    valid = false;
                } else termsErr.textContent = '';

                if (!valid) return;

                const btn = document.getElementById('btnSubmit');
                btn.disabled = true;
                btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Mengirim...';
                document.getElementById('formPenjual').submit();
            }

            // ─── Preview Upload ───
            function previewUpload(inputId, areaId, previewId) {
                const file    = document.getElementById(inputId).files[0];
                const preview = document.getElementById(previewId);
                const area    = document.getElementById(areaId);
                if (!file) return;
                const reader = new FileReader();
                reader.onload = e => {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    area.style.borderColor = '#058cfb';
                };
                reader.readAsDataURL(file);
            }

            // Kalau server mengembalikan error validasi, buka step yang berisi error pertama
            document.addEventListener('DOMContentLoaded', () => {
                const errPertama = Array.from(document.querySelectorAll('.err'))
                    .find(el => el.textContent.trim() !== '');
                if (errPertama) {
                    const step = errPertama.closest('.reg-step');
                    if (step) goToStep(parseInt(step.id.replace('step', ''), 10));
                }
            });
        </script>

    </body>
</html>