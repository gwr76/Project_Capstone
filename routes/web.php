<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\PenjualController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProdukController;

Route::view('/contact', 'contact');

Route::get('/', function () {
    return view('index');
});

Route::get('/index', function () {
    return view('index');
});

Route::view('/about', 'about');
Route::view('/contact', 'contact');

Route::post('/auth/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

// Pembeli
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

Route::get('/pembeli/profil', function () {
    return view('pembeli.profilesaya');
});

Route::get('/pembeli/profile', function () {
    return view('pembeli.profilesaya');
});

Route::get('/pembeli/pesanan', function () {
    return view('pembeli.pesanan');
});

// Penjual
// Route::get('/penjual/dashboard', function () {
   // return view('penjual.dashboard_penjual');
//});
// Penjual
// Route::get('/penjual/dashboard', [PenjualController::class, 'publicDashboardPenjual']);
// Route::get('/penjual/daftar_produk', [PenjualController::class, 'publicDaftarProduk']);
// Route::delete('/penjual/produk/{id}', [PenjualController::class, 'publicHapusProduk']);
// Route::get('/penjual/laporan', [PenjualController::class, 'publicLaporanPenjual']);
// Route::get('/penjual/notifikasi_penjual', [PenjualController::class, 'publicNotifikasiPenjual']);
// Route::get('/penjual/profile_penjual', [PenjualController::class, 'publicProfilePenjual']);
// Route::post('/penjual/profile_penjual', [PenjualController::class, 'publicUpdateProfilePenjual']);
// Route::get('/penjual/upload_produk', [PenjualController::class, 'publicUploadProduk']);
// Route::post('/penjual/upload_produk', [PenjualController::class, 'publicStoreProduk']);

// Route::get('/penjual/laporan', function () {
//    return view('penjual.laporan');
// });
// Route::get('/penjual/profile_penjual', function () {
//     return view('penjual.profile_penjual');
// });
// Route::get('/penjual/upload_produk', function () {
//     return view('penjual.upload_produk');
// });
// Route::get('/penjual/notifikasi_penjual', function () {
//     return view('penjual.notifikasi_penjual');
// });

// ========================================
// ROUTE PENJUAL
// ========================================

Route::prefix('penjual')
    ->name('penjual.')
    ->middleware('auth')
    ->group(function () {

        // Pendaftaran penjual
        Route::get('/daftar', [
            PenjualController::class,
            'publicFormDaftarPenjual'
        ])->name('pendaftaran');

        Route::post('/daftar', [
            PenjualController::class,
            'publicStoreDaftarPenjual'
        ])->name('pendaftaran.store');

        Route::view('/pendaftaran-berhasil', 'penjual.pendaftaran_berhasil')
            ->name('pendaftaran.berhasil');


        // Dashboard
        Route::get('/dashboard', [
            PenjualController::class,
            'publicDashboardPenjual'
        ])->name('dashboard');

        // Daftar produk
        Route::get('/daftar_produk', [
            PenjualController::class,
            'publicDaftarProduk'
        ])->name('produk.index');

        // Upload produk
        Route::get('/upload_produk', [
            PenjualController::class,
            'publicUploadProduk'
        ])->name('produk.create');

        Route::post('/upload_produk', [
            PenjualController::class,
            'publicStoreProduk'
        ])->name('produk.store');

        // Hapus produk
        Route::delete('/produk/{id}', [
            PenjualController::class,
            'publicHapusProduk'
        ])->name('produk.destroy');

        // Laporan
        Route::get('/laporan', [
            PenjualController::class,
            'publicLaporanPenjual'
        ])->name('laporan');

        // Notifikasi
        Route::get('/notifikasi_penjual', [
            PenjualController::class,
            'publicNotifikasiPenjual'
        ])->name('notifikasi');

        // Profil toko
        Route::get('/profile_penjual', [
            PenjualController::class,
            'publicProfilePenjual'
        ])->name('profile');

        Route::post('/profile_penjual', [
            PenjualController::class,
            'publicUpdateProfilePenjual'
        ])->name('profile.update');

    });

// Admin (Semua rute admin terhubung ke AdminController)
Route::prefix('admin')
    ->middleware(['auth', \App\Http\Middleware\RoleMiddleware::class . ':admin'])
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
    Route::delete('/pesanan/{id}', [AdminController::class, 'publicAdminHapusPesanan']);

    Route::get('/laporan', [AdminController::class, 'publicAdminLaporan']);
    Route::get('/notifikasi', [AdminController::class, 'publicAdminNotifikasi']);
});

// Produk
Route::get('/produk/FF', function () {
    return view('produk.FF');
});
Route::get('/produk/ML', function () {
    return view('produk.ML');
});
Route::get('/produk/PUBG', function () {
    return app(\App\Http\Controllers\Api\ProdukController::class)
        ->publicKatalogGame('pubg');
})->middleware('auth');

Route::get('/produk/detail_akun', [ProdukController::class, 'publicDetailAkun'])
    ->name('produk.detail');


Route::get('/pembayaran', [
    ProdukController::class,
    'publicPembayaranQRIS'
])->name('produk.pembayaran.qris');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
