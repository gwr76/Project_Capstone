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

        // 2. Menghitung produk yang menunggu validasi admin
        $dataProdukBelumRilis = Produk::where(
        'status',
        'Menunggu Validasi'
        )->count();

        // 3. Menghitung seluruh akun pengguna
        $totalPengguna = User::count();

        // 4. Menghitung produk yang sudah disetujui dan tersedia
        $totalProdukAktif = Produk::where(
        'status',
        'Tersedia'
        )->count();

        // 5. Mengirimkan data ke halaman dashboard
        return view('dashboard_admin.admin_dasboard', compact(
        'dataPenjual',
        'dataProdukBelumRilis',
        'totalPengguna',
        'totalProdukAktif'
        ));
    }


    public function publicAdminProduk() {
        // Mengambil semua produk beserta kategori dan data penjual
        $produkList = Produk::with(['kategori', 'penjual'])->get();

        // Menghitung produk yang menunggu validasi
        $pendingCount = Produk::where(
        'status',
        'Menunggu Validasi'
        )->count();

        // Menghitung total notifikasi admin
        $notifCount = User::where('role', 'calon_penjual')->count()
        + $pendingCount;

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

    public function publicAdminUser() {
        $users             = User::orderByDesc('id_user')->get();
        $penjuals          = Penjual::with('user')->orderByDesc('id_penjual')->get();
        $calonPenjualUsers = User::where('role', 'calon_penjual')->orderByDesc('id_user')->get();

        $notifCount = $calonPenjualUsers->count()
        + Produk::where('status', 'Menunggu Validasi')->count()
        + Pesanan::where('status_pesanan', 'Menunggu Pembayaran')->count();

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
        $orders = Pesanan::with(['pembeli', 'produk.kategori', 'transaksi'])
        ->orderByDesc('id_pesanan')
        ->get();

        return view('dashboard_admin.admin_pesanan', compact('orders'));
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
    public function publicAdminUpdateStatusPesanan(Request $request, $id) {
        $request->validate([
            'status' => 'required|in:selesai,ditolak',
        ]);

        $order = Pesanan::findOrFail($id);

        if ($request->status === 'selesai') {
            $order->status_pesanan = 'Selesai';
            $order->save();

            if ($order->transaksi) {
                $order->transaksi->status_transaksi = 'Berhasil';
                $order->transaksi->save();
            }

            if ($order->id_akungame) {
                Produk::where('id_akungame', $order->id_akungame)->update(['status' => 'Terjual']);
            }
        } else {
            $order->status_pesanan = 'Dibatalkan';
            $order->save();

            if ($order->transaksi) {
                $order->transaksi->status_transaksi = 'Gagal';
                $order->transaksi->save();
            }

            if ($order->id_akungame) {
                Produk::where('id_akungame', $order->id_akungame)->update(['status' => 'Tersedia']);
            }
        }

        return redirect('/admin/pesanan')->with('success', 'Status pesanan berhasil diperbarui.');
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

        // 11. Menghitung notifikasi yang masih menunggu tindakan admin
        $notifCount = User::where('role', 'calon_penjual')->count()
        + Produk::where('status', 'Menunggu Validasi')->count()
        + Pesanan::where('status_pesanan', 'Menunggu Pembayaran')->count();

        // 12. Mengirimkan data ke halaman laporan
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

    public function publicAdminNotifikasi() {
        // 1. Belum dibaca / Menunggu tindakan admin
        $calonPenjual = User::where('role', 'calon_penjual')
        ->orderByDesc('id_user')
        ->get();

        $produkPending = Produk::with(['kategori', 'penjual'])
        ->where('status', 'Menunggu Validasi')
        ->orderByDesc('id_akungame')
        ->get();

        $pesananBaru = Pesanan::where('status_pesanan', 'Menunggu Pembayaran')
        ->orderByDesc('id_pesanan')
        ->get();

        // 2. Riwayat aktivitas yang sudah selesai diproses (read)
        $pesananSelesai = Pesanan::where('status_pesanan', 'Diproses')
        ->orderByDesc('id_pesanan')
        ->take(3)
        ->get();

        $penjualTerverifikasi = User::where('role', 'penjual')
        ->orderByDesc('id_user')
        ->take(3)
        ->get();

        $totalNotif = $calonPenjual->count() + $produkPending->count() + $pesananBaru->count();

        return view('dashboard_admin.admin_notifikasi', compact(
        'calonPenjual',
        'produkPending',
        'pesananBaru',
        'pesananSelesai',
        'penjualTerverifikasi',
        'totalNotif'
        ));
    }
}
