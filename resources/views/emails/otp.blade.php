<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="color-scheme" content="light">
        <title>Kode Verifikasi NEXAKUN</title>
    </head>
    <body style="margin:0; padding:0; background-color:#eaf3ff; font-family:Arial, Helvetica, sans-serif; color:#111827;">

        {{-- Teks pratinjau di daftar inbox --}}
        <div style="display:none; max-height:0; overflow:hidden; opacity:0; color:transparent;">
            Kode verifikasi NEXAKUN Anda: {{ $otp }}. Berlaku 5 menit.
        </div>

        @php $logoEmail = public_path('images/v1_506.png'); @endphp

        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#eaf3ff;">
            <tr>
                <td align="center" style="padding:32px 12px;">

                    {{-- KARTU UTAMA --}}
                    <table role="presentation" width="560" cellpadding="0" cellspacing="0"
                        style="width:100%; max-width:560px; background-color:#ffffff; border-radius:16px; overflow:hidden;">

                        {{-- HEADER GELAP + LOGO --}}
                        <tr>
                            <td align="center" bgcolor="#0d1320" style="padding:30px 24px; background-color:#0d1320;">
                                @if (file_exists($logoEmail))
                                <img src="{{ $message->embed($logoEmail) }}" alt="NEXAKUN" width="170"
                                    style="display:block; width:170px; max-width:100%; height:auto; border:0;">
                                @else
                                <span style="font-size:30px; font-weight:800; letter-spacing:1px; color:#ffffff;">NEXA</span>
                                <span style="font-size:30px; font-weight:800; letter-spacing:1px; color:#058cfb;">KUN</span>
                                @endif
                            </td>
                        </tr>

                        {{-- JUDUL --}}
                        <tr>
                            <td align="center" style="padding:36px 32px 8px; background-color:#f5faff;">
                                <h1 style="margin:0; font-size:30px; line-height:1.25; font-weight:800; color:#0b1220;">
                                    Verifikasi Reset Password
                                </h1>
                            </td>
                        </tr>

                        {{-- PENGANTAR --}}
                        <tr>
                            <td align="center" style="padding:8px 40px 28px; background-color:#f5faff;">
                                <p style="margin:0 0 8px; font-size:15px; line-height:1.6; color:#374151;">
                                    Halo <strong>{{ $nama }}</strong>,
                                </p>
                                <p style="margin:0; font-size:15px; line-height:1.6; color:#374151;">
                                    Kami menerima permintaan reset password untuk akun NEXAKUN Anda.
                                    Gunakan kode verifikasi (OTP) di bawah ini untuk melanjutkan.
                                </p>
                            </td>
                        </tr>

                        {{-- KODE OTP: satu kotak per digit --}}
                        <tr>
                            <td align="center" style="padding:8px 24px 8px; background-color:#ffffff;">
                                <table role="presentation" cellpadding="0" cellspacing="0">
                                    <tr>
                                        @foreach (str_split((string) $otp) as $digit)
                                        <td align="center" valign="middle" width="48" height="58"
                                            style="width:48px; height:58px; background-color:#eaf1fb; border-radius:10px; font-size:30px; font-weight:800; color:#0b1220;">
                                            {{ $digit }}
                                        </td>
                                        @if (!$loop->last)
                                        <td width="8" style="width:8px; font-size:0; line-height:0;">&nbsp;</td>
                                        @endif
                                        @endforeach
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        {{-- MASA BERLAKU --}}
                        <tr>
                            <td align="center" style="padding:24px 24px 28px; background-color:#ffffff;">
                                <p style="margin:0; font-size:16px; color:#4b5563;">
                                    Kode OTP ini berlaku selama <strong>5 menit</strong>.
                                </p>
                                <p style="margin:6px 0 0; font-size:13px; color:#6b7280;">
                                    Jangan bagikan kode ini kepada siapa pun, termasuk pihak yang mengaku dari NEXAKUN.
                                </p>
                            </td>
                        </tr>

                        {{-- GARIS --}}
                        <tr>
                            <td style="padding:0 40px; background-color:#ffffff;">
                                <div style="height:1px; background-color:#e5e7eb; line-height:1px; font-size:1px;">&nbsp;</div>
                            </td>
                        </tr>

                        {{-- CATATAN KEAMANAN --}}
                        <tr>
                            <td align="center" style="padding:24px 40px 30px; background-color:#ffffff;">
                                <p style="margin:0; font-size:14px; line-height:1.6; color:#6b7280;">
                                    Jika Anda tidak meminta kode verifikasi ini,
                                    abaikan saja email ini. Akun Anda tetap aman.
                                </p>
                            </td>
                        </tr>

                        {{-- FOOTER GELAP --}}
                        <tr>
                            <td bgcolor="#0d1320" style="padding:24px 32px; background-color:#0d1320;">
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td align="left" valign="middle">
                                            @if (file_exists($logoEmail))
                                            <img src="{{ $message->embed($logoEmail) }}" alt="NEXAKUN" width="120"
                                                style="display:block; width:120px; max-width:100%; height:auto; border:0;">
                                            @else
                                            <span style="font-size:20px; font-weight:800; letter-spacing:1px; color:#ffffff;">NEXA</span>
                                            <span style="font-size:20px; font-weight:800; letter-spacing:1px; color:#058cfb;">KUN</span>
                                            @endif
                                        </td>
                                        <td align="right" valign="middle" style="font-size:12px; color:#9fb0c7; line-height:1.8;">
                                            <a href="{{ url('/about') }}" style="color:#9fb0c7; text-decoration:none;">Tentang</a>
                                            &nbsp;|&nbsp;
                                            <a href="{{ url('/contact') }}" style="color:#9fb0c7; text-decoration:none;">Pusat Bantuan</a>
                                            <br>
                                            &copy; {{ date('Y') }} NEXAKUN. Platform jual beli akun game.
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                    </table>

                    <p style="margin:16px 0 0; font-size:11px; color:#8a96a8;">
                        Email ini dikirim otomatis, mohon tidak membalas.
                    </p>

                </td>
            </tr>
        </table>

    </body>
</html>