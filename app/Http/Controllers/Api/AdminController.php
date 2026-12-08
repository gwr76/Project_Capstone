<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Penjual;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller {
    public function daftarPengajuan() {
        if (auth()->user()->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Akses ditolak! Hanya untuk Admin.'], 403);
        }

        $pengajuan = User::where('role', 'calon_penjual')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar pengajuan penjual',
            'data' => $pengajuan
        ], 200);
    }

    // public function publicAdminSetujuiPenjual($id) {
    //     $penjual = Penjual::where('id_penjual', $id)->firstOrFail();

    //     DB::transaction(function () use ($penjual) {
    //         $penjual->status_pengajuan = 'Disetujui';
    //         $penjual->save();

    //         User::where('id_user', $penjual->id_user)->update(['role' => 'penjual']);
    //     });

    //     return redirect('/admin/user?tab=validasi')->with('success', 'Pengajuan penjual berhasil disetujui.');
    // }

    public function publicAdminSetujuiPenjual($id) {
        $penjual = Penjual::where('id_penjual', $id)->firstOrFail();

        DB::transaction(function () use ($penjual) {
            $penjual->status_pengajuan = 'Disetujui';
            $penjual->save();

            User::where('id_user', $penjual->id_user)->update(['role' => 'penjual']);
        });

        return redirect('/admin/user?tab=validasi')
        ->with('success', 'Pengajuan penjual berhasil disetujui.');
    }

    public function publicAdminRejectPenjual($id) {
        $penjual = Penjual::where('id_penjual', $id)->firstOrFail();

        DB::transaction(function () use ($penjual) {
            $penjual->status_pengajuan = 'Ditolak';
            $penjual->save();

            User::where('id_user', $penjual->id_user)->update(['role' => 'pembeli']);
        });

        return redirect('/admin/user?tab=validasi')
        ->with('success', 'Pengajuan penjual berhasil ditolak.');
    }

    public function approveProduk($id) {
        if (auth()->user()->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Akses ditolak!'], 403);
        }

        $produk = \App\Models\Produk::find($id);

        if (!$produk) {
            return response()->json(['success' => false, 'message' => 'Produk tidak ditemukan!'], 404);
        }

        $produk->status = 'Tersedia';
        $produk->save();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil disetujui (Tersedia)!',
            'data' => $produk
        ], 200);
    }

    public function rejectProduk($id) {
        if (auth()->user()->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Akses ditolak!'], 403);
        }

        $produk = \App\Models\Produk::find($id);

        if (!$produk) {
            return response()->json(['success' => false, 'message' => 'Produk tidak ditemukan!'], 404);
        }

        $produk->status = 'Ditolak';
        $produk->save();

        return response()->json([
            'success' => true,
            'message' => 'Validasi produk berhasil ditolak!',
            'data' => $produk
        ], 200);
    }

    // =========================================================
    // BAGIAN PUBLIC BARU KHUSUS ADMIN (TANPA UBAH METHOD ORIGINAL)
    // =========================================================



public function publicAdminDashboard() {
    // 1. Menghitung calon penjual yang belum divalidasi
    $dataPenjual = User::where('role', 'calon_penjual')->count();

    // 2. Menghitung produk yang menunggu validasi
    $dataProdukBelumRilis = Produk::where(
        'status',
        'Menunggu Validasi'
    )->count();

    // 3. Menghitung seluruh pengguna
    $totalPengguna = User::count();

    // 4. Menghitung produk yang tersedia
    $totalProdukAktif = Produk::where(
        'status',
        'Tersedia'
    )->count();

    // 5. Menghitung pesanan yang menunggu pembayaran
    $pesananPending = Pesanan::where(
        'status_pesanan',
        'Menunggu Pembayaran'
    )->count();

    // 6. Menghitung pembeli yang berhasil login dan
    // menunggu Admin melakukan transfer kepada penjual
    $pesananMenungguTransfer = Pesanan::where(
        'status_pesanan',
        'Selesai'
    )
        ->where('status_login', 'Berhasil')
        ->where('status_pencairan', 'Menunggu Transfer')
        ->count();

    // 7. Menghitung seluruh notifikasi yang membutuhkan tindakan Admin
    $notifCount = $dataPenjual
        + $dataProdukBelumRilis
        + $pesananPending
        + $pesananMenungguTransfer;

    // 8. Mengirimkan data ke halaman dashboard
    return view('dashboard_admin.admin_dasboard', compact(
        'dataPenjual',
        'dataProdukBelumRilis',
        'totalPengguna',
        'totalProdukAktif',
        'notifCount'
    ));
}





public function publicAdminProduk()
{
    // 1. Mengambil seluruh data produk
    $produkList = Produk::with(['kategori', 'penjual'])->get();

    // 2. Menghitung produk yang menunggu validasi
    $pendingCount = Produk::where(
        'status',
        'Menunggu Validasi'
    )->count();

    // 3. Menghitung calon penjual yang belum divalidasi
    $dataPenjual = User::where(
        'role',
        'calon_penjual'
    )->count();

    // 4. Menghitung pesanan yang menunggu pembayaran
    $pesananPending = Pesanan::where(
        'status_pesanan',
        'Menunggu Pembayaran'
    )->count();

    // 5. Menghitung pembeli yang berhasil login
    // dan menunggu Admin melakukan transfer
    $pesananMenungguTransfer = Pesanan::where(
        'status_pesanan',
        'Selesai'
    )
        ->where('status_login', 'Berhasil')
        ->where('status_pencairan', 'Menunggu Transfer')
        ->count();

    // 6. Menghitung notifikasi Admin
    $notifCount = $dataPenjual
        + $pendingCount
        + $pesananPending
        + $pesananMenungguTransfer;

    // 7. Mengirimkan data ke halaman Kelola Produk
    return view('dashboard_admin.admin_produk', compact(
        'produkList',
        'pendingCount',
        'notifCount'
    ));
}


    public function publicAdminApproveProduk($id) {
        $produk         = Produk::where('id_akungame', $id)->firstOrFail();
        $produk->status = 'Tersedia';
        $produk->save();

        return redirect('/admin/produk')->with('success', 'Produk berhasil disetujui (Tersedia).');
    }

    public function publicAdminRejectProduk($id) {
        $produk         = Produk::where('id_akungame', $id)->firstOrFail();
        $produk->status = 'Ditolak';
        $produk->save();

        return redirect('/admin/produk')->with('success', 'Produk berhasil ditolak.');
    }


public function publicAdminUser()
{
    // 1. Mengambil seluruh data pengguna
    $users = User::orderByDesc('id_user')->get();

    // 2. Mengambil seluruh data penjual
    $penjuals = Penjual::with('user')
        ->orderByDesc('id_penjual')
        ->get();

    // 3. Mengambil calon penjual
    $calonPenjualUsers = User::where('role', 'calon_penjual')
        ->orderByDesc('id_user')
        ->get();

    // 4. Menghitung produk yang menunggu validasi
    $produkPending = Produk::where(
        'status',
        'Menunggu Validasi'
    )->count();

    // 5. Menghitung pesanan yang menunggu pembayaran
    $pesananPending = Pesanan::where(
        'status_pesanan',
        'Menunggu Pembayaran'
    )->count();

    // 6. Menghitung pesanan yang menunggu transfer Admin
    $pesananMenungguTransfer = Pesanan::where(
        'status_pesanan',
        'Selesai'
    )
        ->where('status_login', 'Berhasil')
        ->where('status_pencairan', 'Menunggu Transfer')
        ->count();

    // 7. Menghitung seluruh notifikasi Admin
    $notifCount = $calonPenjualUsers->count()
        + $produkPending
        + $pesananPending
        + $pesananMenungguTransfer;

    // 8. Mengirimkan data ke halaman Kelola Akun
    return view('dashboard_admin.admin_user', compact(
        'users',
        'penjuals',
        'calonPenjualUsers',
        'notifCount'
    ));
}


    // public function publicAdminSetujuiPenjual($id) {
    //     // Bisa menerima id_penjual (dari tb_penjual) maupun id_user (jika calon_penjual di tb_user)
    //     $penjual = Penjual::where('id_penjual', $id)->first();

    //     if ($penjual) {
    //         $penjual->status_pengajuan = 'Disetujui';
    //         $penjual->save();

    //         if (!empty($penjual->id_user)) {
    //             $user = User::where('id_user', $penjual->id_user)->first();
    //             if ($user) {
    //                 $user->role = 'penjual';
    //                 $user->save();
    //             }
    //         }
    //     } else {
    //         $user       = User::where('id_user', $id)->firstOrFail();
    //         $user->role = 'penjual';
    //         $user->save();
    //     }

    //     return redirect('/admin/user?tab=validasi')->with('success', 'Pengajuan penjual berhasil disetujui.');
    // }

    // public function publicAdminRejectPenjual($id) {
    //     $penjual = Penjual::where('id_penjual', $id)->first();

    //     if ($penjual) {
    //         $penjual->status_pengajuan = 'Ditolak';
    //         $penjual->save();
    //     } else {
    //         $user       = User::where('id_user', $id)->firstOrFail();
    //         $user->role = 'pembeli';
    //         $user->save();
    //     }

    //     return redirect('/admin/user?tab=validasi')->with('success', 'Pengajuan penjual berhasil ditolak.');
    // }
    public function publicAdminHapusUser($id) {
        $user = User::where('id_user', $id)->firstOrFail();
        $user->delete();

        return redirect('/admin/user')->with('success', 'Akun pengguna berhasil dihapus.');
    }


public function publicAdminPesanan() {
    // 1. Mengambil seluruh data pesanan
    $orders = Pesanan::with([
        'pembeli',
        'produk.kategori',
        'transaksi'
    ])
        ->orderByDesc('id_pesanan')
        ->get();

    // 2. Menghitung calon penjual yang belum divalidasi
    $calonPenjualPending = User::where(
        'role',
        'calon_penjual'
    )->count();

    // 3. Menghitung produk yang menunggu validasi
    $produkPending = Produk::where(
        'status',
        'Menunggu Validasi'
    )->count();

    // 4. Menghitung pesanan yang menunggu pembayaran
    $pesananPending = Pesanan::where(
        'status_pesanan',
        'Menunggu Pembayaran'
    )->count();

    // 5. Menghitung pesanan yang menunggu transfer kepada penjual
    $pesananMenungguTransfer = Pesanan::where(
        'status_pesanan',
        'Selesai'
    )
        ->where('status_login', 'Berhasil')
        ->where('status_pencairan', 'Menunggu Transfer')
        ->count();

    // 6. Menghitung total notifikasi admin
    $notifCount = $calonPenjualPending
        + $produkPending
        + $pesananPending
        + $pesananMenungguTransfer;

    // 7. Mengirimkan data pesanan dan notifikasi ke halaman Blade
    return view('dashboard_admin.admin_pesanan', compact(
        'orders',
        'notifCount'
    ));
}


    public function publicAdminDetailPesanan($id) {
        $order = Pesanan::with(['pembeli', 'produk.kategori', 'produk.penjual', 'transaksi'])
        ->findOrFail($id);

        // Nama toko dari tb_penjual
        $toko = $order->produk
        ? Penjual::where('id_user', $order->produk->id_penjual)->first()
        : null;

        return view('dashboard_admin.admin_detailpesanan', compact('order', 'toko'));
    }
    
public function publicAdminUpdateStatusPesanan(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:validasi,ditolak',
    ]);

    $hasil = DB::transaction(function () use ($request, $id) {

        // Kunci pesanan agar tidak diproses bersamaan
        $order = Pesanan::where('id_pesanan', $id)
            ->lockForUpdate()
            ->firstOrFail();

        // Pesanan hanya boleh diproses jika masih menunggu pembayaran
        if ($order->status_pesanan !== 'Menunggu Pembayaran') {
            return 'status_tidak_valid';
        }

        // Ambil transaksi yang terkait dengan pesanan
        $transaksi = Transaksi::where('id_pesanan', $id)
            ->lockForUpdate()
            ->first();

        // Pastikan transaksi dan bukti pembayaran tersedia
        if (!$transaksi || !$transaksi->bukti_pembayaran) {
            return 'bukti_tidak_ada';
        }

        if ($transaksi->status_transaksi !== 'Menunggu Validasi') {
            return 'transaksi_tidak_valid';
        }

        if ($request->status === 'validasi') {

            // Pembayaran sudah divalidasi admin
            $transaksi->status_transaksi = 'Berhasil';
            $transaksi->save();

            // Pesanan masuk tahap pengiriman akun
            $order->status_pesanan = 'Diproses';
            $order->save();

            // Produk tetap Dipesan sampai pembeli mengonfirmasi login
            return 'berhasil_validasi';
        }

        // Jika pembayaran ditolak
        $transaksi->status_transaksi = 'Gagal';
        $transaksi->save();

        $order->status_pesanan = 'Dibatalkan';
        $order->save();

        // Produk dikembalikan ke katalog
        Produk::where('id_akungame', $order->id_akungame)
            ->where('status', 'Dipesan')
            ->update([
                'status' => 'Tersedia',
            ]);

        return 'berhasil_ditolak';
    });

    if ($hasil === 'status_tidak_valid') {
        return back()->with(
            'error',
            'Pesanan ini sudah tidak berada dalam status menunggu pembayaran.'
        );
    }

    if ($hasil === 'bukti_tidak_ada') {
        return back()->with(
            'error',
            'Transaksi atau bukti pembayaran tidak ditemukan.'
        );
    }

    if ($hasil === 'transaksi_tidak_valid') {
        return back()->with(
            'error',
            'Transaksi ini sudah pernah diproses.'
        );
    }

    if ($hasil === 'berhasil_validasi') {
        return redirect('/admin/pesanan')
            ->with(
                'success',
                'Pembayaran berhasil divalidasi. Pesanan masuk tahap pengiriman akun.'
            );
    }

    if ($hasil === 'berhasil_ditolak') {
        return redirect('/admin/pesanan')
            ->with(
                'success',
                'Pembayaran ditolak dan produk dikembalikan ke katalog.'
            );
    }

    return back()->with('error', 'Gagal memproses pesanan.');
}
public function publicAdminIzinkanLoginUlang($id)
{
    $hasil = DB::transaction(function () use ($id) {

        $order = Pesanan::where('id_pesanan', $id)
            ->lockForUpdate()
            ->first();

        if (!$order) {
            return 'pesanan_tidak_ditemukan';
        }

        // Pesanan harus masih dalam tahap Diproses
        if ($order->status_pesanan !== 'Diproses') {
            return 'status_pesanan_tidak_valid';
        }

        // Hanya laporan login gagal yang boleh dibuka kembali
        if ($order->status_login !== 'Gagal') {
            return 'status_login_tidak_valid';
        }

        // Izinkan pembeli mencoba login kembali
        $order->status_login = 'Menunggu';
        $order->save();

        return 'berhasil';
    });

    if ($hasil === 'pesanan_tidak_ditemukan') {
        return back()->with('error', 'Pesanan tidak ditemukan.');
    }

    if ($hasil === 'status_pesanan_tidak_valid') {
        return back()->with('error', 'Pesanan tidak berada dalam status Diproses.');
    }

    if ($hasil === 'status_login_tidak_valid') {
        return back()->with('error', 'Pesanan tidak memiliki laporan login gagal.');
    }

    return redirect('/admin/pesanan/' . $id)
        ->with('success', 'Pembeli sekarang diizinkan mencoba login kembali.');
}
    public function publicAdminHapusPesanan($id) {
        $order = Pesanan::findOrFail($id);
        $order->delete();

        return redirect('/admin/pesanan')->with('success', 'Pesanan berhasil dihapus.');
    }

    public function publicAdminLaporan(Request $request) {
        // 1. Mengambil tanggal dari filter
        $tanggalFilter = $request->query('tanggal');

        // 2. Membuat query dasar
        $pesananQuery = Pesanan::query();
        $userQuery    = User::query();
        $produkQuery  = Produk::query();

        // 3. Menerapkan filter tanggal jika dipilih
        if ($tanggalFilter) {
            // Pesanan berdasarkan tanggal dibuat
            $pesananQuery->whereDate('created_at', $tanggalFilter);

            // Pengguna berdasarkan tanggal mendaftar
            $userQuery->whereDate('created_at', $tanggalFilter);

            // Produk berdasarkan tanggal ditambahkan
            $produkQuery->whereDate('created_at', $tanggalFilter);
        }

        // 4. Menghitung seluruh pesanan
        $totalTransaksi = (clone $pesananQuery)->count();

        // 5. Menghitung pesanan yang sudah selesai
        $transaksiSelesai = (clone $pesananQuery)
        ->where('status_pesanan', 'Selesai')
        ->count();

        // 6. Menghitung pendapatan dari pesanan yang sudah selesai
        $totalPendapatan = (clone $pesananQuery)
        ->where('status_pesanan', 'Selesai')
        ->sum('total_harga');

        // 7. Menghitung pengguna yang mendaftar
        $totalPengguna = (clone $userQuery)->count();

        // 8. Menghitung seluruh penjual yang saat ini aktif
        $totalPenjualAktif = User::where('role', 'penjual')->count();

        // 9. Menghitung produk yang ditambahkan
        $totalProduk = (clone $produkQuery)->count();

        // 10. Menghitung produk yang sudah terjual
        $produkTerjualQuery = Produk::where('status', 'Terjual');

        if ($tanggalFilter) {
            // updated_at digunakan sebagai perkiraan tanggal produk terjual
            $produkTerjualQuery->whereDate('updated_at', $tanggalFilter);
        }

        $produkTerjual = $produkTerjualQuery->count();

// 11. Menghitung pesanan yang menunggu transfer Admin
$pesananMenungguTransfer = Pesanan::where(
    'status_pesanan',
    'Selesai'
)
    ->where('status_login', 'Berhasil')
    ->where('status_pencairan', 'Menunggu Transfer')
    ->count();

// 12. Menghitung seluruh notifikasi Admin
$notifCount = User::where('role', 'calon_penjual')->count()
    + Produk::where('status', 'Menunggu Validasi')->count()
    + Pesanan::where('status_pesanan', 'Menunggu Pembayaran')->count()
    + $pesananMenungguTransfer;


        // 13. Mengirimkan data ke halaman laporan
        return view('dashboard_admin.admin_laporan', compact(
        'tanggalFilter',
        'totalPendapatan',
        'totalTransaksi',
        'transaksiSelesai',
        'totalPengguna',
        'totalPenjualAktif',
        'totalProduk',
        'produkTerjual',
        'notifCount'
        ));
    }



public function publicAdminNotifikasi()
{
    // 1. Pengajuan calon penjual
    $calonPenjual = User::where('role', 'calon_penjual')
        ->orderByDesc('id_user')
        ->get();

    // 2. Produk yang menunggu validasi
    $produkPending = Produk::with(['kategori', 'penjual'])
        ->where('status', 'Menunggu Validasi')
        ->orderByDesc('id_akungame')
        ->get();

    // 3. Pesanan yang menunggu validasi pembayaran
    $pesananBaru = Pesanan::with('pembeli')
        ->where('status_pesanan', 'Menunggu Pembayaran')
        ->orderByDesc('id_pesanan')
        ->get();

    // 4. Laporan pembeli yang gagal login
    $laporanLoginGagal = Pesanan::with(['pembeli', 'produk'])
        ->where('status_pesanan', 'Diproses')
        ->where('status_login', 'Gagal')
        ->orderByDesc('updated_at')
        ->get();

    // 5. Pesanan yang masih menunggu konfirmasi login pembeli
    $pesananSelesai = Pesanan::where('status_pesanan', 'Diproses')
        ->where(function ($query) {
            $query->whereNull('status_login')
                ->orWhere('status_login', 'Menunggu');
        })
        ->orderByDesc('id_pesanan')
        ->take(3)
        ->get();

    // 6. Penjual yang sudah terverifikasi
    $penjualTerverifikasi = User::where('role', 'penjual')
        ->orderByDesc('id_user')
        ->take(3)
        ->get();

    // 7. Pesanan yang menunggu transfer dana kepada penjual
$pesananMenungguTransfer = Pesanan::with([
    'pembeli',
    'produk'
])
    ->where('status_pesanan', 'Selesai')
    ->where('status_login', 'Berhasil')
    ->whereIn('status_pencairan', [
        'Menunggu Transfer',
        'Sudah Transfer'
    ])
    ->orderByDesc('updated_at')
    ->get();

    // Ambil data rekening/e-wallet penjual berdasarkan produk
    $idUserPenjual = $pesananMenungguTransfer
        ->pluck('produk.id_penjual')
        ->filter()
        ->unique()
        ->values();

    $dataPencairanPenjual = Penjual::whereIn('id_user', $idUserPenjual)
        ->get()
        ->keyBy('id_user');

    // Pasangkan data pencairan dengan setiap pesanan
    foreach ($pesananMenungguTransfer as $pesanan) {
        $idPenjual = $pesanan->produk->id_penjual ?? null;

        $pesanan->dataPenjual = $dataPencairanPenjual->get($idPenjual);
    }

    // 8. Pesanan yang sudah dikonfirmasi diterima oleh penjual
    $pesananSudahDiterima = Pesanan::with([
        'pembeli',
        'produk'
    ])
        ->where('status_pencairan', 'Sudah Diterima')
        ->orderByDesc('updated_at')
        ->get();

// 9. Total notifikasi yang masih membutuhkan tindakan Admin
$totalNotif = User::where('role', 'calon_penjual')->count()
    + Produk::where('status', 'Menunggu Validasi')->count()
    + Pesanan::where('status_pesanan', 'Menunggu Pembayaran')->count()
    + Pesanan::where('status_pesanan', 'Diproses')
        ->where('status_login', 'Gagal')
        ->count()
    + Pesanan::where('status_pesanan', 'Selesai')
        ->where('status_login', 'Berhasil')
        ->where('status_pencairan', 'Menunggu Transfer')
        ->count();

    return view('dashboard_admin.admin_notifikasi', compact(
        'calonPenjual',
        'produkPending',
        'pesananBaru',
        'laporanLoginGagal',
        'pesananSelesai',
        'penjualTerverifikasi',
        'pesananMenungguTransfer',
        'pesananSudahDiterima',
        'totalNotif'
    ));
}


public function publicAdminSudahTransfer($id)
{
    $hasil = DB::transaction(function () use ($id) {

        // Kunci pesanan agar tidak terjadi proses transfer ganda
        $order = Pesanan::where('id_pesanan', $id)
            ->lockForUpdate()
            ->first();

        if (!$order) {
            return 'pesanan_tidak_ditemukan';
        }

        // Pastikan pembeli sudah berhasil login
        if (
            $order->status_pesanan !== 'Selesai' ||
            $order->status_login !== 'Berhasil'
        ) {
            return 'login_belum_berhasil';
        }

        // Pastikan pencairan memang sedang menunggu transfer
        if ($order->status_pencairan !== 'Menunggu Transfer') {
            return 'status_pencairan_tidak_valid';
        }

        // Ambil data produk
        $produk = Produk::where('id_akungame', $order->id_akungame)
            ->lockForUpdate()
            ->first();

        if (!$produk) {
            return 'produk_tidak_ditemukan';
        }

        // Ambil data rekening/e-wallet penjual
        // id_penjual pada produk berisi id_user
        $penjual = Penjual::where('id_user', $produk->id_penjual)
            ->first();

        if (!$penjual) {
            return 'data_penjual_tidak_ditemukan';
        }

        // Pastikan informasi pencairan sudah lengkap
        if (
            empty($penjual->metode_pencairan) ||
            empty($penjual->no_ewallet) ||
            empty($penjual->nama_ewallet)
        ) {
            return 'data_pencairan_tidak_lengkap';
        }

        // Admin menyatakan transfer manual sudah dilakukan
        $order->status_pencairan = 'Sudah Transfer';
        $order->save();

        return 'berhasil';
    });

    if ($hasil === 'pesanan_tidak_ditemukan') {
        return back()->with('error', 'Pesanan tidak ditemukan.');
    }

    if ($hasil === 'login_belum_berhasil') {
        return back()->with('error', 'Pembeli belum berhasil login. Dana belum dapat dicairkan.');
    }

    if ($hasil === 'status_pencairan_tidak_valid') {
        return back()->with('error', 'Pesanan sudah diproses atau belum memasuki tahap transfer.');
    }

    if ($hasil === 'produk_tidak_ditemukan') {
        return back()->with('error', 'Data produk tidak ditemukan.');
    }

    if ($hasil === 'data_penjual_tidak_ditemukan') {
        return back()->with('error', 'Data penjual tidak ditemukan.');
    }

    if ($hasil === 'data_pencairan_tidak_lengkap') {
        return back()->with('error', 'Data rekening atau e-wallet penjual belum lengkap.');
    }

    return redirect('/admin/notifikasi')
        ->with('success', 'Status transfer berhasil diperbarui. Penjual akan menerima notifikasi.');
}


}