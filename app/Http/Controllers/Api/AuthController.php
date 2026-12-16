<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Models\Penjual;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
public function register(Request $request)
    {
        $request->merge([
            'email' => Str::lower(trim((string) $request->email)),
        ]);

        $validator = Validator::make($request->all(), [
            'nama' => 'nullable|string|max:255',
            'email' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z0-9._%+-]+@gmail\.com$/',
                'unique:tb_user,email',
            ],
            'password' => 'required|string|min:6',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.regex' => 'Registrasi wajib menggunakan alamat @gmail.com yang valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Ada kesalahan pada data input',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'nama' => $request->nama ?: Str::before($request->email, '@gmail.com'),
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil',
            'data' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer'
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

       
        $user = User::where('email', $request->email)->first();
        
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau Password salah'
            ], 401);
        }

        // Kalau request lewat route web (/auth/login), buat juga session login
        // supaya halaman server-side (/penjual/*, /admin/*) mengenali user ini.
        // Lewat /api/v3/login (tanpa session) hanya token yang dibuat.
        if ($request->hasSession()) {
            Auth::guard('web')->login($user);
            $request->session()->regenerate();
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'data' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer'
        ], 200);
    }

    public function sesiAktif(Request $request)
{
    $user = $request->user();
    $idSesiIni = $request->session()->getId();

    $sesi = DB::table('sessions')
        ->where('user_id', $user->id_user)
        ->orderByDesc('last_activity')
        ->get()
        ->map(function ($s) use ($idSesiIni) {
            $ua = (string) ($s->user_agent ?? '');

            $browser = str_contains($ua, 'Edg') ? 'Edge'
                : (str_contains($ua, 'Chrome') ? 'Chrome'
                : (str_contains($ua, 'Firefox') ? 'Firefox'
                : (str_contains($ua, 'Safari') ? 'Safari' : 'Browser')));

            $os = str_contains($ua, 'Windows') ? 'Windows'
                : (str_contains($ua, 'Android') ? 'Android'
                : ((str_contains($ua, 'iPhone') || str_contains($ua, 'iPad')) ? 'iOS'
                : (str_contains($ua, 'Mac') ? 'macOS'
                : (str_contains($ua, 'Linux') ? 'Linux' : 'Perangkat'))));

            $waktu = \Carbon\Carbon::createFromTimestamp($s->last_activity);

            return [
                'device' => "$browser di $os",
                'ip'     => $s->ip_address,
                'waktu'  => $waktu->locale('id')->translatedFormat('d M Y, H:i') . ' WIB',
                'relatif'=> $waktu->locale('id')->diffForHumans(),
                'ini'    => $s->id === $idSesiIni,
            ];
        })
        ->values();

    return response()->json(['success' => true, 'data' => $sesi]);
}

    public function logout(Request $request)
    {
        // 1. Hapus token Bearer yang dikirim FE (kalau ada)
        if ($bearer = $request->bearerToken()) {
            PersonalAccessToken::findToken($bearer)?->delete();
        }

        // 2. Matikan session web (hanya ada kalau lewat route /auth/logout)
        if ($request->hasSession()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil!'
        ], 200);
    }

    public function index() // atau getAllUsers
    {
        $users = User::all(); 

        return response()->json([
            'success' => true,
            'data' => $users
        ], 200);
    }

    public function update(Request $request, $id)
    {
    
        $user = \App\Models\User::where('id_user', $id)->first();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Data user tidak ditemukan!'
            ], 404);
        }
        if ($request->has('nama')) {
            $user->nama = $request->nama;
        }
        

        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Data user berhasil diupdate!',
            'data' => $user
        ], 200);
    }

    // Profil milik user yang sedang login + ringkasan insight
    public function profil(Request $request)
    {
        $user = $request->user();

        // "Dibatalkan" tidak dihitung sebagai transaksi
        $pesanan = Pesanan::where('id_pembeli', $user->id_user)
            ->where('status_pesanan', '!=', 'Dibatalkan');

        return response()->json([
            'success' => true,
            'data' => $user,
            'insight' => [
                'akun_dibeli' => (clone $pesanan)->where('status_pesanan', 'Selesai')->count(),
                'total_transaksi' => (clone $pesanan)->count(),
            ],
        ], 200);
    }

    // Ubah profil milik sendiri (selalu akun yang sedang login, bukan dari id di URL)
    public function updateProfil(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no_telp' => ['nullable', 'string', 'regex:/^\+?[0-9][0-9 ]{7,18}$/'],
        ], [
            'nama.required' => 'Nama tidak boleh kosong.',
            'no_telp.regex' => 'Nomor telepon tidak valid (8-19 digit, boleh diawali +).',
        ]);

        $user = $request->user();
        $user->nama = $validated['nama'];
        $user->no_telp = $validated['no_telp'] ?? null;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui!',
            'data' => $user,
        ], 200);
    }

    // Mengubah foto profil user yang sedang login
public function updateFotoProfil(Request $request)
{
    $request->validate([
        'foto_profil' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
    ], [
        'foto_profil.required' => 'Silakan pilih foto profil.',
        'foto_profil.image' => 'File harus berupa gambar.',
        'foto_profil.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
        'foto_profil.max' => 'Ukuran foto maksimal 2 MB.',
    ]);

    $user = $request->user();

    // Simpan foto baru terlebih dahulu
    $path = $request->file('foto_profil')
        ->store('foto_profil', 'public');

    // Hapus foto lama setelah foto baru berhasil disimpan
    if ($user->foto_profil) {
        Storage::disk('public')->delete($user->foto_profil);
    }

    $user->foto_profil = $path;
    $user->save();

    return response()->json([
        'success' => true,
        'message' => 'Foto profil berhasil diperbarui!',
        'data' => $user->only([
            'id_user',
            'nama',
            'username',
            'email',
            'no_telp',
            'role',
            'foto_profil',
        ]),
    ], 200);
}

// Mengubah password user yang sedang login
public function updatePassword(Request $request)
{
    $validated = $request->validate([
        'password_lama' => 'required|string',
        'password_baru' => 'required|string|min:8|confirmed',
    ], [
        'password_lama.required' => 'Password lama wajib diisi.',
        'password_baru.required' => 'Password baru wajib diisi.',
        'password_baru.min' => 'Password baru minimal 8 karakter.',
        'password_baru.confirmed' => 'Konfirmasi password baru tidak cocok.',
    ]);

    $user = $request->user();

    // Memastikan password lama benar
    if (!Hash::check($validated['password_lama'], $user->password)) {
        return response()->json([
            'success' => false,
            'message' => 'Password lama yang kamu masukkan salah.',
        ], 422);
    }

    // Simpan password baru dalam bentuk hash
    $user->password = Hash::make($validated['password_baru']);
    $user->save();

    return response()->json([
        'success' => true,
        'message' => 'Password berhasil diperbarui!',
    ], 200);
}


    // =============================================
    // RESET PASSWORD DENGAN OTP EMAIL
    // =============================================

    /**
     * 1. Mengirim OTP ke email pengguna.
     */
    public function kirimOtpResetPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255',
        ]);

        $email = Str::lower(trim($validated['email']));

        // Batasi permintaan pengiriman OTP: 1 kali per 60 detik.
        $sendKey = 'password-reset-send:' . hash('sha256', $email);

        if (RateLimiter::tooManyAttempts($sendKey, 1)) {
            $seconds = RateLimiter::availableIn($sendKey);

            return response()->json([
                'success' => false,
                'message' => "Silakan tunggu {$seconds} detik sebelum meminta OTP kembali.",
            ], 429);
        }

        RateLimiter::hit($sendKey, 60);

        // Hapus sesi reset sebelumnya jika pengguna meminta OTP baru.
        $request->session()->forget([
            'password_reset_user_id',
            'password_reset_verified_at',
        ]);

        // Cari pengguna berdasarkan email.
        $user = User::where('email', $email)->first();

        // Jangan mengungkapkan apakah email terdaftar atau tidak.
        if (!$user) {
            return response()->json([
                'success' => true,
                'message' => 'Jika email terdaftar, kode OTP akan dikirim. Silakan periksa Inbox atau Spam.',
            ]);
        }

        // Buat OTP enam digit.
        $otp = (string) random_int(100000, 999999);

        $otpKey = 'password-reset-otp:' . hash('sha256', $email);
        $attemptKey = 'password-reset-attempts:' . hash('sha256', $email);

        // Simpan hash OTP di cache selama lima menit.
        Cache::put($otpKey, [
            'user_id' => $user->id_user,
            'otp_hash' => Hash::make($otp),
        ], now()->addMinutes(5));

        // Reset penghitung percobaan OTP sebelumnya.
        RateLimiter::clear($attemptKey);

        try {
            $nama = $user->nama ?? 'Pengguna NEXAKUN';

            Mail::send(
    ['html' => 'emails.otp', 'text' => 'emails.otp-text'],
    ['nama' => $nama, 'otp' => $otp],
    function ($message) use ($user) {
        $message->to($user->email)
            ->subject('Kode Verifikasi Reset Password NEXAKUN');
    }
);
        } catch (\Throwable $e) {
            Cache::forget($otpKey);
            RateLimiter::clear($sendKey);

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Email OTP gagal dikirim. Silakan coba kembali.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Jika email terdaftar, kode OTP akan dikirim. Silakan periksa Inbox atau Spam.',
        ]);
    }

    /**
     * 2. Memverifikasi OTP yang dimasukkan pengguna.
     */
    public function verifikasiOtpResetPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255',
            'otp' => 'required|digits:6',
        ]);

        $email = Str::lower(trim($validated['email']));

        $otpKey = 'password-reset-otp:' . hash('sha256', $email);
        $attemptKey = 'password-reset-attempts:' . hash('sha256', $email);

        // Maksimal lima percobaan OTP.
        if (RateLimiter::tooManyAttempts($attemptKey, 5)) {
            return response()->json([
                'success' => false,
                'message' => 'Percobaan OTP sudah mencapai batas. Silakan minta kode baru.',
            ], 429);
        }

        $otpData = Cache::get($otpKey);

        // OTP tidak ditemukan atau sudah kedaluwarsa.
        if (!$otpData) {
            return response()->json([
                'success' => false,
                'message' => 'Kode OTP tidak ditemukan atau sudah kedaluwarsa. Silakan minta kode baru.',
            ], 422);
        }

        // Periksa kecocokan OTP.
        if (!Hash::check($validated['otp'], $otpData['otp_hash'])) {
            RateLimiter::hit($attemptKey, 300);

            $sisa = max(
                0,
                5 - RateLimiter::attempts($attemptKey)
            );

            return response()->json([
                'success' => false,
                'message' => "Kode OTP salah. Sisa percobaan: {$sisa}.",
            ], 422);
        }

        // Pastikan pengguna masih tersedia dan email sesuai.
        $user = User::where('id_user', $otpData['user_id'])
            ->where('email', $email)
            ->first();

        if (!$user) {
            Cache::forget($otpKey);

            return response()->json([
                'success' => false,
                'message' => 'Data akun tidak ditemukan. Silakan ulangi proses reset password.',
            ], 404);
        }

        // OTP hanya boleh digunakan satu kali.
        Cache::forget($otpKey);
        RateLimiter::clear($attemptKey);

        // Regenerasi sesi setelah verifikasi berhasil.
        $request->session()->regenerate();

        // Simpan identitas pengguna yang sudah lolos verifikasi.
        $request->session()->put([
            'password_reset_user_id' => $user->id_user,
            'password_reset_verified_at' => now()->timestamp,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Kode OTP berhasil diverifikasi.',
            'redirect' => route('otp.password.reset'),
        ]);
    }

    /**
     * Memeriksa apakah sesi verifikasi reset masih berlaku.
     */
    private function resetPasswordSessionValid(Request $request): bool
    {
        $userId = $request->session()->get('password_reset_user_id');

        $verifiedAt = (int) $request->session()->get(
            'password_reset_verified_at',
            0
        );

        // Sesi reset password hanya berlaku selama 10 menit.
        if (
            !$userId ||
            !$verifiedAt ||
            now()->timestamp - $verifiedAt > 600
        ) {
            return false;
        }

        return User::where('id_user', $userId)->exists();
    }

    /**
     * 3. Menampilkan halaman password baru.
     */
    public function formSimpanPasswordBaru(Request $request)
    {
        if (!$this->resetPasswordSessionValid($request)) {
            $request->session()->forget([
                'password_reset_user_id',
                'password_reset_verified_at',
            ]);

            return redirect()
                ->route('otp.password.request')
                ->with('error', 'Silakan verifikasi OTP terlebih dahulu.');
        }

        return view('auth.simpan-password-baru');
    }

    /**
     * 4. Menyimpan password baru.
     */
    public function simpanPasswordBaru(Request $request)
    {
        if (!$this->resetPasswordSessionValid($request)) {
            $request->session()->forget([
                'password_reset_user_id',
                'password_reset_verified_at',
            ]);

            return redirect()
                ->route('otp.password.request')
                ->with('error', 'Sesi reset password sudah berakhir. Silakan ulangi.');
        }

        $validated = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::where(
            'id_user',
            $request->session()->get('password_reset_user_id')
        )->firstOrFail();

        // Simpan password dalam bentuk hash.
        $user->password = Hash::make($validated['password']);
        $user->save();

        // Hapus hak reset password setelah berhasil.
        $request->session()->forget([
            'password_reset_user_id',
            'password_reset_verified_at',
        ]);

        $request->session()->regenerateToken();

        return redirect('/index')
            ->with('success', 'Password berhasil diperbarui. Silakan login kembali.');
    }

    public function destroy($id)
    {
        $user = \App\Models\User::where('id_user', $id)->first();

  
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Data user tidak ditemukan!'
            ], 404);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data user berhasil dihapus!'
        ], 200);
    }

   public function pengajuanPenjual(Request $request)
{
    $user = $request->user();

        $cekPengajuan = Penjual::where('id_user', $user->id_user)->first();
        if ($cekPengajuan) {
            return response()->json(['success' => false, 'message' => 'Anda sudah melakukan pengajuan!'], 400);
        }

        $request->validate([
            'nik' => 'required|string|min:16|max:16|unique:tb_penjual,nik',
            'nama_toko' => 'required|string|max:100|unique:tb_penjual,nama_toko',
            'no_telp_wa' => 'required|string|max:15',
            'no_ewallet' => 'required|string|max:30',
            'nama_ewallet' => 'required|string|max:100',
            'foto_ktp' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'foto_kk' => 'required|image|mimes:jpeg,png,jpg|max:5120',
        ]);


        $ktpPath = null;
        $kkPath = null;

        if ($request->hasFile('foto_ktp')) {
            $ktpPath = $request->file('foto_ktp')->store('dokumen_penjual/ktp', 'public');
        }
        
        if ($request->hasFile('foto_kk')) {
            $kkPath = $request->file('foto_kk')->store('dokumen_penjual/kk', 'public');
        }

        $penjual = new Penjual();
        $penjual->id_user = $user->id_user;
        $penjual->nik = $request->nik;
        $penjual->nama_toko = $request->nama_toko;
        $penjual->no_telp_wa = $request->no_telp_wa;
        $penjual->no_ewallet = $request->no_ewallet;
        $penjual->nama_ewallet = $request->nama_ewallet;
        $penjual->foto_ktp = $ktpPath;
        $penjual->foto_kk = $kkPath;
        $penjual->status_pengajuan = 'Menunggu Validasi';
        $penjual->save();

        $user->role = 'calon_penjual';
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan berhasil dikirim! Menunggu verifikasi admin.',
            'data' => $penjual
        ], 201);
    }
}