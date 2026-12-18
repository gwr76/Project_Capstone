<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.pwa')
    <title>NEXAKUN - Reset Password</title>

    <link href="https://fonts.googleapis.com/css?family=Funnel+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Funnel Sans', sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #03070E;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            color: #FFFFFF;
            overflow-x: hidden;
            position: relative;
        }

        .bg-backdrop {
            position: fixed;
            inset: 0;
            background:
                radial-gradient(circle at 50% 35%, rgba(5, 140, 251, 0.16), transparent 55%),
                linear-gradient(180deg, rgba(3, 7, 14, 0.88) 0%, rgba(3, 7, 14, 0.96) 100%);
            z-index: 0;
        }

        .modal-card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 440px;
            background: #020915;
            border: 1.5px solid #058CFB;
            border-radius: 26px;
            padding: 28px 34px 26px;
            box-shadow: 0 0 38px rgba(5, 140, 251, 0.22);
        }

        .btn-close-x {
            position: absolute;
            top: 20px;
            right: 22px;
            background: transparent;
            border: none;
            color: #E2E8F0;
            font-size: 20px;
            cursor: pointer;
            line-height: 1;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .btn-close-x:hover {
            color: #058CFB;
            transform: scale(1.08);
        }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            margin-bottom: 14px;
        }

        .brand-logo-icon {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: linear-gradient(135deg, #058CFB 0%, #3B28CC 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            font-size: 14px;
        }

        .brand-logo-text {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 0.4px;
            color: #FFFFFF;
        }

        .brand-logo-text span {
            color: #058CFB;
        }

        .modal-title {
            margin: 0;
            font-size: 32px;
            font-weight: 700;
            color: #058CFB;
            line-height: 1.15;
            text-align: center;
        }

        .modal-subtitle {
            margin: 6px 0 22px;
            font-size: 13px;
            color: #94A3B8;
            text-align: center;
        }

        .form-group {
            margin-bottom: 16px;
            text-align: left;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: #FFFFFF;
            margin-bottom: 7px;
        }

        .form-input {
            width: 100%;
            height: 46px;
            padding: 0 14px;
            border-radius: 9px;
            border: 1px solid #475569;
            background: #1B2230;
            color: #FFFFFF;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-input::placeholder {
            color: #94A3B8;
        }

        .form-input:focus {
            border-color: #058CFB;
            box-shadow: 0 0 0 2px rgba(5, 140, 251, 0.2);
        }

        .btn-submit-primary {
            width: 100%;
            height: 48px;
            margin-top: 8px;
            border: none;
            border-radius: 10px;
            background: #058CFB;
            color: #FFFFFF;
            font-size: 16px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.15s ease;
        }

        .btn-submit-primary:hover {
            background: #0476D4;
        }

        .btn-submit-primary:active {
            transform: scale(0.99);
        }

        .bottom-links {
            margin-top: 16px;
            text-align: center;
            font-size: 13px;
            color: #94A3B8;
        }

        .bottom-links a {
            color: #058CFB;
            font-weight: 700;
            text-decoration: none;
        }

        .bottom-links a:hover {
            text-decoration: underline;
        }

        .back-home-link {
            display: block;
            margin-top: 10px;
            text-align: center;
            font-size: 13px;
            font-weight: 600;
            color: #058CFB;
            text-decoration: none;
        }

        .back-home-link:hover {
            text-decoration: underline;
        }

        .error-text {
            color: #F87171;
            font-size: 12px;
            margin-top: 5px;
        }
    </style>
</head>

<body>
    <div class="bg-backdrop"></div>

    <div class="modal-card">
        <a href="{{ url('/') }}" class="btn-close-x" title="Tutup" aria-label="Tutup">
            <i class="fa-solid fa-xmark"></i>
        </a>

        <div style="text-align: center;">
            <a href="{{ url('/index') }}" class="brand-logo">
                <span class="brand-logo-icon">
                    <i class="fa-solid fa-gamepad"></i>
                </span>
                <span class="brand-logo-text">NEX<span>AKUN</span></span>
            </a>
        </div>

        <h1 class="modal-title">Reset Password</h1>
        <p class="modal-subtitle">Masukkan email dan password baru untuk akun Anda</p>

        <form method="POST" action="{{ route('password.store') }}">
            @csrf

            <input type="hidden" name="token" value="{{ request()->route('token') }}">

            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input
                    id="email"
                    class="form-input"
                    type="email"
                    name="email"
                    value="{{ old('email', request('email')) }}"
                    placeholder="user234@gmail.com"
                    required
                    autofocus
                    autocomplete="username"
                >
                @error('email')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password Baru</label>
                <input
                    id="password"
                    class="form-input"
                    type="password"
                    name="password"
                    placeholder="••••••••"
                    required
                    autocomplete="new-password"
                >
                @error('password')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input
                    id="password_confirmation"
                    class="form-input"
                    type="password"
                    name="password_confirmation"
                    placeholder="••••••••"
                    required
                    autocomplete="new-password"
                >
                @error('password_confirmation')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn-submit-primary">
                <i class="fa-solid fa-arrow-right-to-bracket"></i>
                <span>Simpan Password</span>
            </button>
        </form>

        @if (Route::has('login'))
            <div class="bottom-links">
                Sudah ingat password? <a href="{{ route('login') }}">Masuk Sekarang</a>
            </div>
        @endif

        <a href="{{ url('/index') }}" class="back-home-link">Kembali ke Beranda</a>
    </div>
</body>

</html>