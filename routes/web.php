<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PenjualController;
use App\Http\Controllers\Api\ProdukController;
use App\Http\Controllers\Api\PesananController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/index', function () {
    return view('index');
});

Route::view('/about', 'about');
Route::view('/contact', 'contact');

// Login/logout dari frontend (session + token sekaligus)
Route::post('/auth/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

// ========================================
// LUPA PASSWORD
// ========================================
// ========================================
// RESET PASSWORD NEXAKUN DENGAN OTP
// ========================================

Route::get('/lupa-password', function () {
    return view('auth.verifikasi-riset-password');
})->name('otp.password.request');

Route::post('/lupa-password/kirim-otp', [
    AuthController::class,
    'kirimOtpResetPassword'
])->name('otp.password.send');

Route::post('/lupa-password/verifikasi-otp', [
    AuthController::class,
    'verifikasiOtpResetPassword'
])->name('otp.password.verify');

Route::get('/simpan-password-baru', [
    AuthController::class,
    'formSimpanPasswordBaru'
])->name('otp.password.reset');

Route::post('/simpan-password-baru', [
    AuthController::class,
    'simpanPasswordBaru'
])->name('otp.password.update');

// ========================================
// PEMBELI
// ========================================
Route::get('/pembeli/profil', function () {
    return view('pembeli.profilesaya');
});
Route::get('/pembeli/profile', function () {
    return view('pembeli.profilesaya');
});
Route::get('/pembeli/pesanan', function () {
    return view('pembeli.pesanan');
});
Route::get('/pembeli/dashboard', function () {
    return view('pembeli.dashboard_pembeli');
})->name('pembeli.dashboard');

// ========================================
// PENJUAL
// ========================================
Route::prefix('penjual')
->name('penjual.')
->middleware('auth')
->group(function () {

    // Pendaftaran penjual
    Route::get('/daftar', [PenjualController::class, 'publicFormDaftarPenjual'])
    ->name('pendaftaran');

    Route::post('/daftar', [PenjualController::class, 'publicStoreDaftarPenjual'])
    ->name('pendaftaran.store');

    Route::view('/pendaftaran-berhasil', 'pembeli.pendaftaran_berhasil')
    ->name('pendaftaran.berhasil');

    // Dashboard
    Route::get('/dashboard', [PenjualController::class, 'publicDashboardPenjual'])
    ->name('dashboard');

    // Produk
    Route::get('/daftar_produk', [PenjualController::class, 'publicDaftarProduk'])
    ->name('produk.index');

    Route::get('/upload_produk', [PenjualController::class, 'publicUploadProduk'])
    ->name('produk.create');

    Route::post('/upload_produk', [PenjualController::class, 'publicStoreProduk'])
    ->name('produk.store');

    Route::delete('/produk/{id}', [PenjualController::class, 'publicHapusProduk'])
    ->name('produk.destroy');

    // Laporan
    Route::get('/laporan', [PenjualController::class, 'publicLaporanPenjual'])
    ->name('laporan');

    // Notifikasi
    Route::get('/notifikasi_penjual', [PenjualController::class, 'publicNotifikasiPenjual'])
    ->name('notifikasi');

    Route::post('/pesanan/{id}/sudah-menerima', [PenjualController::class, 'publicPenjualSudahMenerima'])
->name('pesanan.sudah-menerima');

    // Profil toko
    Route::get('/profile_penjual', [PenjualController::class, 'publicProfilePenjual'])
    ->name('profile');

    Route::post('/profile_penjual', [PenjualController::class, 'publicUpdateProfilePenjual'])
    ->name('profile.update');
});

// ========================================
// ADMIN (hanya role admin)
// ========================================
Route::prefix('admin')
->middleware(['auth', RoleMiddleware::class . ':admin'])
->group(function () {
    Route::get('/dashboard', [AdminController::class, 'publicAdminDashboard']);

    Route::get('/produk', [AdminController::class, 'publicAdminProduk']);
    Route::post('/produk/{id}/approve', [AdminController::class, 'publicAdminApproveProduk']);
    Route::post('/produk/{id}/reject', [AdminController::class, 'publicAdminRejectProduk']);

    Route::get('/user', [AdminController::class, 'publicAdminUser']);
    Route::post('/penjual/{id}/setujui', [AdminController::class, 'publicAdminSetujuiPenjual']);
    Route::post('/penjual/{id}/reject', [AdminController::class, 'publicAdminRejectPenjual']);
    Route::delete('/user/{id}', [AdminController::class, 'publicAdminHapusUser']);

    Route::get('/pesanan', [AdminController::class, 'publicAdminPesanan']);
    Route::get('/pesanan/{id}', [AdminController::class, 'publicAdminDetailPesanan']);
    Route::post('/pesanan/{id}/status', [AdminController::class, 'publicAdminUpdateStatusPesanan']);
    Route::post('/pesanan/{id}/izinkan-login-ulang', [AdminController::class, 'publicAdminIzinkanLoginUlang']);
    Route::delete('/pesanan/{id}', [AdminController::class, 'publicAdminHapusPesanan']);

    Route::get('/laporan', [AdminController::class, 'publicAdminLaporan']);
    Route::get('/notifikasi', [AdminController::class, 'publicAdminNotifikasi']);
    Route::post('/pesanan/{id}/sudah-transfer', [AdminController::class, 'publicAdminSudahTransfer']);
});

// ========================================
// PRODUK
// ========================================
Route::get('/produk/FF', function () {
    return app(ProdukController::class)->publicKatalogGame('ff');
})->middleware('auth');

Route::get('/produk/ML', function () {
    return app(ProdukController::class)->publicKatalogGame('ml');
})->middleware('auth');

Route::get('/produk/PUBG', function () {
    return app(ProdukController::class)->publicKatalogGame('pubg');
})->middleware('auth');

Route::get('/produk/detail_akun', [ProdukController::class, 'publicDetailAkun'])
->name('produk.detail');

Route::middleware('auth')->group(function () {
    Route::get('/pembayaran', [ProdukController::class, 'publicPembayaranQRIS'])
    ->name('produk.pembayaran.qris');

    Route::get('/pembayaran_ewallet', [ProdukController::class, 'publicPembayaranEwallet'])
    ->name('produk.pembayaran.ewallet');

    Route::post('/pembayaran', [PesananController::class, 'publicCheckout'])
    ->name('pembayaran.checkout');

    Route::get('/invoice_transaksi', [PesananController::class, 'publicInvoiceTransaksi'])
    ->name('produk.invoice');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';