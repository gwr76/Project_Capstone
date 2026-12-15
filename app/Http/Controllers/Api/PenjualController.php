<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Penjual;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PenjualController extends Controller {
    public function publicFormDaftarPenjual() {
        $user = Auth::user();

        abort_if($user->role === 'admin', 403, 'Admin tidak bisa mendaftar sebagai penjual.');

        // Sudah jadi penjual -> langsung ke dashboard
        if ($user->role === 'penjual') {
            return redirect('/penjual/dashboard');
        }

        $pengajuan = Penjual::where('id_user', $user->id_user)->first();

        // Sudah mengajukan (menunggu / disetujui) -> tampilkan halaman status
        if ($pengajuan && $pengajuan->status_pengajuan !== 'Ditolak') {
            return view('penjual.status_pengajuan', compact('user', 'pengajuan'));
        }

        // Belum pernah daftar, atau sebelumnya ditolak -> boleh isi form lagi
        return view('pembeli.daftar_jadi_penjual', compact('user', 'pengajuan'));
    }

    public function publicStoreDaftarPenjual(Request $request) {
        $user = Auth::user();

        abort_if(
            in_array($user->role, ['penjual', 'admin'], true),
            403,
            'Anda tidak bisa mendaftar sebagai penjual.'
        );

        $lama = Penjual::where('id_user', $user->id_user)->first();

        // Cegah pengajuan ganda (kecuali yang sebelumnya ditolak)
        if ($lama && $lama->status_pengajuan !== 'Ditolak') {
            return redirect('/penjual/daftar')
                ->with('error', 'Anda sudah memiliki pengajuan penjual.');
        }

        $validated = $request->validate([
            'username' => [
                'required', 'string', 'min:3', 'max:50', 'regex:/^[a-z0-9_]+$/',
                Rule::unique('tb_user', 'username')->ignore($user->id_user, 'id_user'),
            ],
            'nik' => [
                'required', 'digits:16',
                Rule::unique('tb_penjual', 'nik')->ignore($lama?->id_penjual, 'id_penjual'),
            ],
            'nama_toko' => [
                'required', 'string', 'min:3', 'max:100',
                Rule::unique('tb_penjual', 'nama_toko')->ignore($lama?->id_penjual, 'id_penjual'),
            ],
            'kategori_game'    => 'required|string|max:255',
            'deskripsi'        => 'nullable|string',
            'no_telp_wa'       => 'required|string|max:15',
            'metode_pencairan' => 'required|in:Dana,GoPay,OVO,BCA,Mandiri',
            'no_ewallet'       => 'required|string|max:30',
            'nama_ewallet'     => 'required|string|max:255',
            'logo_toko'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'foto_ktp'         => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'foto_selfie_ktp'  => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'foto_kk'          => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'agree_terms'      => 'accepted',
            ], [
                'username.regex'       => 'Username hanya boleh huruf kecil, angka, dan underscore.',
                'username.unique'      => 'Username sudah dipakai.',
                'nik.digits'           => 'NIK harus 16 digit angka.',
                'nik.unique'           => 'NIK sudah terdaftar.',
                'nama_toko.unique'     => 'Nama toko sudah dipakai.',
                'agree_terms.accepted' => 'Anda harus menyetujui syarat dan ketentuan.',
        ]);

        $uploaded = [];

        try {
            $uploaded['foto_ktp']        = $request->file('foto_ktp')->store('dokumen_penjual/ktp', 'public');
            $uploaded['foto_selfie_ktp'] = $request->file('foto_selfie_ktp')->store('dokumen_penjual/selfie', 'public');
            $uploaded['foto_kk']         = $request->file('foto_kk')->store('dokumen_penjual/kk', 'public');

            if ($request->hasFile('logo_toko')) {
                $uploaded['logo_toko'] = $request->file('logo_toko')->store('logo_penjual', 'public');
            }

            DB::transaction(function () use ($user, $validated, $uploaded, $lama) {
                $user->username = $validated['username'];
                $user->role     = 'calon_penjual';
                $user->save();

                // Pengajuan lama yang ditolak diganti dengan yang baru
                if ($lama) {
                    $lama->delete();
                }

                Penjual::create([
                    'id_user'          => $user->id_user,
                    'nik'              => $validated['nik'],
                    'nama_toko'        => $validated['nama_toko'],
                    'kategori_game'    => $validated['kategori_game'],
                    'deskripsi'        => $validated['deskripsi'] ?? null,
                    'no_telp_wa'       => $validated['no_telp_wa'],
                    'metode_pencairan' => $validated['metode_pencairan'],
                    'no_ewallet'       => $validated['no_ewallet'],
                    'nama_ewallet'     => $validated['nama_ewallet'],
                    'logo_toko'        => $uploaded['logo_toko'] ?? null,
                    'foto_ktp'         => $uploaded['foto_ktp'],
                    'foto_selfie_ktp'  => $uploaded['foto_selfie_ktp'],
                    'foto_kk'          => $uploaded['foto_kk'],
                    'status_pengajuan' => 'Menunggu Validasi',
                ]);
            });

            // Hapus file pengajuan lama setelah yang baru tersimpan
            if ($lama) {
                foreach (['foto_ktp', 'foto_selfie_ktp', 'foto_kk', 'logo_toko'] as $kolom) {
                    if ($lama->$kolom) {
                        Storage::disk('public')->delete($lama->$kolom);
                    }
                }
            }

            return redirect()
                ->route('penjual.pendaftaran.berhasil')
                ->with('success', 'Pendaftaran berhasil dikirim dan menunggu validasi Admin.');

        } catch (\Throwable $e) {
            foreach ($uploaded as $path) {
                Storage::disk('public')->delete($path);
            }
            throw $e;
        }
    }

    public function rejectPenjual($id) {
        $penjual = Penjual::where('id_penjual', $id)->first();

        if (!$penjual) {
            return response()->json([
                'success' => false,
                'message' => 'Data pengajuan penjual tidak ditemukan!'
                ], 404);
        }

        $penjual->status_pengajuan = 'Ditolak';
        $penjual->save();

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan penjual berhasil ditolak!',
            'data' => $penjual
            ], 200);
    }

    // =====================================================
    // HELPER
    // =====================================================

    private function resolvePenjualContext(): array {
        $user = Auth::user();

        abort_unless($user, 401, 'Silakan login terlebih dahulu.');

        abort_unless(
            $user->role === 'penjual',
            403,
            'Anda tidak memiliki akses sebagai penjual.'
        );

        $penjual = Penjual::where('id_user', $user->id_user)->first();

        abort_unless($penjual, 403, 'Data penjual tidak ditemukan.');

        abort_unless(
            $penjual->status_pengajuan === 'Disetujui',
            403,
            'Akun penjual belum disetujui oleh Admin.'
        );

        $produkList = Produk::where('id_penjual', $user->id_user)
            ->orderByDesc('id_akungame')
            ->get();

        return [$user, $penjual, $produkList];
    }

    private function isProdukAktif(?string $status): bool {
        return $status === 'Tersedia';
    }

    private function isProdukPending(?string $status): bool {
        return $status === 'Menunggu Validasi';
    }

    private function isProdukTerjual(?string $status): bool {
        return $status === 'Terjual';
    }

    private function isProdukDitolak(?string $status): bool {
        return $status === 'Ditolak';
    }

    private function getPesananTerkait($produkIds) {
        if (!Schema::hasTable('tb_pesanan')) {
            return collect();
        }

        if ($produkIds->isEmpty()) {
            return collect();
        }

        if (!Schema::hasColumn('tb_pesanan', 'id_akungame')) {
            return collect();
        }

        return Pesanan::whereIn('id_akungame', $produkIds)
            ->orderByDesc('id_pesanan')
            ->get();
    }
    // Menghitung notifikasi penjual yang masih membutuhkan tindakan
    private function getPenjualNotifCount($produkIds): int {
        return $this->getPesananTerkait($produkIds)
            ->where('status_pencairan', 'Sudah Transfer')
            ->count();
    }

    // =====================================================
    // DASHBOARD & HALAMAN PENJUAL
    // =====================================================

    public function publicDashboardPenjual() {
        [$user, $penjual, $produkList] = $this->resolvePenjualContext();

        $produkIds = $produkList->pluck('id_akungame')->filter()->values();

        $pendingValidasiCount = $produkList->filter(fn ($p) => $this->isProdukPending($p->status ?? null))->count();
        $akunAktifCount       = $produkList->filter(fn ($p) => $this->isProdukAktif($p->status ?? null))->count();
        $akunTerjualCount     = $produkList->filter(fn ($p) => $this->isProdukTerjual($p->status ?? null))->count();

        $pesananTerkait = $this->getPesananTerkait($produkIds);

        $pendapatanBulanIni = $pesananTerkait->filter(function ($ord) {
            return $ord->status_pesanan === 'Selesai'
                && $ord->created_at
                && $ord->created_at->isSameMonth(now());
        })->sum(fn ($ord) => (float) $ord->total_harga);

        $notifCount = $pesananTerkait->filter(function ($ord) {
            $st = strtolower(trim((string) ($ord->status_pesanan ?? $ord->status ?? '')));
            return in_array($st, ['menunggu pembayaran', 'pending', 'menunggu'], true);
        })->count() + $pendingValidasiCount + $akunAktifCount;

        $namaToko = $penjual->nama_toko
            ?? ($user->nama ?? $user->name ?? 'Aldonesia TZY');

        return view('penjual.dashboard_penjual', compact(
            'namaToko',
            'pendingValidasiCount',
            'akunAktifCount',
            'akunTerjualCount',
            'pendapatanBulanIni',
            'notifCount'
        ));
    }

    public function publicDaftarProduk() {
        [$user, $penjual, $produkList] = $this->resolvePenjualContext();

        $activeCount = $produkList->filter(fn ($p) => $this->isProdukAktif($p->status ?? null))->count();

        $namaToko = $penjual->nama_toko
            ?? ($user->nama ?? $user->name ?? 'ALDONESIA HENGKER TZY');

        $produkIds      = $produkList->pluck('id_akungame')->filter()->values();
        $pesananTerkait = $this->getPesananTerkait($produkIds);
        $notifCount     = $pesananTerkait->filter(function ($ord) {
            $st = strtolower(trim((string) ($ord->status_pesanan ?? $ord->status ?? '')));
            return in_array($st, ['menunggu pembayaran', 'pending', 'menunggu'], true);
        })->count() + $activeCount;

        return view('penjual.daftar_produk', compact(
            'produkList',
            'activeCount',
            'namaToko',
            'notifCount'
        ));
    }

    public function publicHapusProduk($id) {
        [$user] = $this->resolvePenjualContext();

        $produk = Produk::where('id_akungame', $id)
            ->where('id_penjual', $user->id_user)
            ->firstOrFail();

        $produk->delete();

        return redirect('/penjual/daftar_produk')
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function publicLaporanPenjual(Request $request) {
        [$user, $penjual, $produkList] = $this->resolvePenjualContext();

        $validated = $request->validate([
            'tanggal' => 'nullable|date_format:Y-m-d',
        ]);

        $tanggalFilter = $validated['tanggal'] ?? '';

        $produkIds = $produkList->pluck('id_akungame')->filter()->values();

        $semuaPesanan = $this->getPesananTerkait($produkIds);

        $transaksiList = $semuaPesanan;

        if (!empty($tanggalFilter)) {
            $transaksiList = $transaksiList
                ->filter(function ($ord) use ($tanggalFilter) {
                    return optional($ord->created_at)->format('Y-m-d') === $tanggalFilter;
                })
                ->values();
        }

        $suksesPesanan = $transaksiList
            ->filter(fn ($ord) => $ord->status_pesanan === 'Selesai');

        $totalPendapatan = $suksesPesanan->sum(fn ($ord) => (float) $ord->total_harga);
        $totalTransaksi  = $suksesPesanan->count();
        $produkTerjual   = $suksesPesanan->count();

        $notifCount = $semuaPesanan->filter(function ($ord) {
            $st = strtolower(trim((string) ($ord->status_pesanan ?? '')));
            return in_array($st, ['menunggu pembayaran', 'pending', 'menunggu'], true);
        })->count();
        $validasiBaru = $penjual->disetujui_at
            && $penjual->disetujui_at->gt(now()->subDays(7));
        $waktuValidasi = $penjual->disetujui_at
            ? $penjual->disetujui_at->format('d M Y · H:i') . ' WIB'
            : null;
        $idPenjual = $penjual->id_penjual;

        $notifCount = $semuaPesanan->filter(function ($ord) {
            $st = strtolower(trim((string) ($ord->status_pesanan ?? '')));
            return in_array($st, ['menunggu pembayaran', 'pending', 'menunggu'], true);
        })->count();

        return view('penjual.laporan', compact(
            'transaksiList',
            'totalPendapatan',
            'totalTransaksi',
            'produkTerjual',
            'notifCount',
            'tanggalFilter'
        ));
    }



    public function publicNotifikasiPenjual() {
        [$user, $penjual, $produkList] = $this->resolvePenjualContext();

        $produkIds = $produkList
            ->pluck('id_akungame')
            ->filter()
            ->values();

        $allPesanan = $this->getPesananTerkait($produkIds);

        // Satu tempat untuk menampung seluruh jenis notifikasi
        $semuaNotifikasi = collect();

        // =========================================
        // 1. PESANAN BARU
        // =========================================
        foreach ($allPesanan->where('status_pesanan', 'Menunggu Pembayaran') as $order) {
            $pembeli = \App\Models\User::where('id_user', $order->id_pembeli)->first();
            $produk  = $produkList->firstWhere('id_akungame', $order->id_akungame);

            $namaPembeli = $pembeli->nama ?? $pembeli->name ?? ('User #' . $order->id_pembeli);
            $namaProduk  = $produk->nama_produk ?? $produk->judul ?? ('Akun Game #' . $order->id_akungame);

            $semuaNotifikasi->push([
                'jenis' => 'pesanan_baru',
                'waktu_sort' => $order->created_at ? $order->created_at->timestamp : 0,
                'waktu' => $order->created_at
                    ? $order->created_at->format('d M Y · H:i') . ' WIB'
                    : 'Baru saja',
                'id_pesanan' => $order->id_pesanan,
                'kode_trx' => 'TRX' . str_pad($order->id_pesanan, 3, '0', STR_PAD_LEFT),
                'nama_pembeli' => $namaPembeli,
                'nama_produk' => $namaProduk,
                'nominal' => 'Rp ' . number_format((float) ($order->total_harga ?? $order->total ?? $order->harga ?? 0), 0, ',', '.'),
            ]);
        }

        // =========================================
        // 2. PRODUK LOLOS VALIDASI / DITOLAK
        // =========================================
        $produkReviewed = $produkList->filter(function ($produk) {
            return $this->isProdukAktif($produk->status ?? null)
                || $this->isProdukDitolak($produk->status ?? null);
        });

        foreach ($produkReviewed as $produk) {
            $isApproved = $this->isProdukAktif($produk->status ?? null);

            $semuaNotifikasi->push([
                'jenis' => $isApproved ? 'produk_disetujui' : 'produk_ditolak',
                'waktu_sort' => $produk->updated_at ? $produk->updated_at->timestamp : 0,
                'waktu' => $produk->updated_at
                    ? $produk->updated_at->format('d M Y · H:i') . ' WIB'
                    : 'Baru saja',
                'nama_produk' => $produk->nama_produk ?? $produk->judul ?? ('Akun Game #' . $produk->id_akungame),
            ]);
        }

        // =========================================
        // 3. PRODUK MENUNGGU VALIDASI
        // =========================================
        $produkMenunggu = $produkList->filter(function ($produk) {
            return $this->isProdukPending($produk->status ?? null);
        });

        foreach ($produkMenunggu as $produk) {
            $semuaNotifikasi->push([
                'jenis' => 'produk_menunggu',
                'waktu_sort' => $produk->updated_at ? $produk->updated_at->timestamp : 0,
                'waktu' => $produk->updated_at
                    ? $produk->updated_at->format('d M Y · H:i') . ' WIB'
                    : 'Menunggu',
                'nama_produk' => $produk->nama_produk ?? $produk->judul ?? ('Akun Game #' . $produk->id_akungame),
            ]);
        }

        // =========================================
        // 4. PESANAN SELESAI
        // =========================================
        foreach ($allPesanan->where('status_pesanan', 'Selesai')->take(5) as $order) {
            $kodeTrx = 'TRX' . str_pad($order->id_pesanan, 3, '0', STR_PAD_LEFT);

            $semuaNotifikasi->push([
                'jenis' => 'pesanan_selesai',
                'waktu_sort' => $order->updated_at ? $order->updated_at->timestamp : 0,
                'waktu' => $order->updated_at
                    ? $order->updated_at->format('d M Y · H:i') . ' WIB'
                    : '-',
                'kode_trx' => $kodeTrx,
                'nominal' => 'Rp ' . number_format((float) ($order->total_harga ?? $order->total ?? $order->harga ?? 0), 0, ',', '.'),
            ]);
        }

        // =========================================
        // 5. NOTIFIKASI PENCAIRAN DANA
        // =========================================
        $pesananPencairan = $allPesanan->filter(function ($order) {
            return in_array(
                $order->status_pencairan,
                ['Sudah Transfer', 'Sudah Diterima'],
                true
            );
        });

        foreach ($pesananPencairan as $order) {
            $produk = $produkList->firstWhere('id_akungame', $order->id_akungame);

            $semuaNotifikasi->push([
                'jenis' => $order->status_pencairan === 'Sudah Transfer'
                    ? 'dana_ditransfer'
                    : 'dana_diterima',
                'waktu_sort' => $order->updated_at ? $order->updated_at->timestamp : 0,
                'waktu' => $order->updated_at
                    ? $order->updated_at->format('d M Y · H:i') . ' WIB'
                    : '-',
                'id_pesanan' => $order->id_pesanan,
                'nama_produk' => $produk->nama_produk ?? $produk->judul ?? 'Akun Game',
            ]);
        }

        $waktuSetuju = $penjual->disetujui_at ?? $penjual->updated_at;

        if ($penjual->status_pengajuan === 'Disetujui') {
            $semuaNotifikasi->push([
                'jenis' => 'penjual_disetujui',
                'waktu_sort' => $waktuSetuju ? $waktuSetuju->timestamp : 0,
                'waktu' => $waktuSetuju
                    ? $waktuSetuju->format('d M Y · H:i') . ' WIB'
                    : '-',
                'nama_toko' => $penjual->nama_toko,
            ]);
        }
        // =========================================
        // URUTKAN SEMUA NOTIFIKASI TERBARU
        // =========================================
        $semuaNotifikasi = $semuaNotifikasi
            ->sortByDesc('waktu_sort')
            ->values();

        // Titik merah muncul jika ada notifikasi
        // Hitung notifikasi yang masih membutuhkan tindakan penjual
        $validasiBaru = $penjual->disetujui_at
            && $penjual->disetujui_at->gt(now()->subDays(7));

        $notifCount = $semuaNotifikasi
            ->where('jenis', 'dana_ditransfer')
            ->count() + ($validasiBaru ? 1 : 0);

        return view('penjual.notifikasi_penjual', compact(
            'semuaNotifikasi',
            'notifCount'
        ));
    }



    public function publicPenjualSudahMenerima($id) {
        [$user, $penjual, $produkList] = $this->resolvePenjualContext();

        $produkIds = $produkList
            ->pluck('id_akungame')
            ->filter()
            ->values()
            ->all();

        $hasil = DB::transaction(function () use ($id, $produkIds) {

            $order = Pesanan::where('id_pesanan', $id)
                ->lockForUpdate()
                ->first();

            if (!$order) {
                return 'pesanan_tidak_ditemukan';
            }

            // Pastikan pesanan merupakan milik produk penjual yang login
            if (!in_array($order->id_akungame, $produkIds)) {
                return 'bukan_pesanan_penjual';
            }

            if ($order->status_pencairan === 'Sudah Diterima') {
                return 'sudah_dikonfirmasi';
            }

            if ($order->status_pencairan !== 'Sudah Transfer') {
                return 'belum_ditransfer';
            }

            $order->status_pencairan = 'Sudah Diterima';
            $order->save();

            return 'berhasil';
        });

        if ($hasil === 'pesanan_tidak_ditemukan') {
            return back()->with('error', 'Pesanan tidak ditemukan.');
        }

        if ($hasil === 'bukan_pesanan_penjual') {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        if ($hasil === 'sudah_dikonfirmasi') {
            return redirect('/penjual/notifikasi_penjual')
                ->with('success', 'Penerimaan dana sudah pernah dikonfirmasi.');
        }

        if ($hasil === 'belum_ditransfer') {
            return back()->with('error', 'Admin belum mengonfirmasi transfer dana.');
        }

        return redirect('/penjual/notifikasi_penjual')
            ->with('success', 'Penerimaan dana berhasil dikonfirmasi.');
    }



    public function publicProfilePenjual() {
        [$user, $penjual, $produkList] = $this->resolvePenjualContext();

        $totalProduk = $produkList->count();

        $totalTerjual = $produkList
            ->filter(fn ($p) => $this->isProdukTerjual($p->status ?? null))
            ->count();

        $produkIds      = $produkList->pluck('id_akungame')->filter()->values();
        $pesananTerkait = $this->getPesananTerkait($produkIds);

        $notifCount = $pesananTerkait->filter(function ($ord) {
            $st = strtolower(trim((string) ($ord->status_pesanan ?? $ord->status ?? '')));
            return in_array($st, ['menunggu pembayaran', 'pending', 'menunggu'], true);
        })->count();

        return view('penjual.profile_penjual', compact(
            'user',
            'penjual',
            'totalProduk',
            'totalTerjual',
            'notifCount'
        ));
    }

    public function publicUpdateProfilePenjual(Request $request) {
        [$user, $penjual] = $this->resolvePenjualContext();

        $validated = $request->validate([
            'nama_toko' => 'required|string|max:255',
            'nama_pemilik' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('tb_user', 'email')->ignore($user->id_user, 'id_user'),
            ],
            'no_telp' => 'required|string|max:15',
            'deskripsi' => 'nullable|string',
            'metode_pencairan' => 'required|in:Dana,GoPay,OVO,BCA,Mandiri',
            'no_ewallet' => 'required|string|max:30',
            'nama_ewallet' => 'required|string|max:255',
            'logo_toko' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $logoLama = $penjual->logo_toko;
        $logoBaru = null;

        try {
            if ($request->hasFile('logo_toko')) {
                $logoBaru = $request->file('logo_toko')->store('logo_penjual', 'public');
            }

            DB::transaction(function () use ($user, $penjual, $validated, $logoBaru) {
                $user->nama    = $validated['nama_pemilik'];
                $user->email   = $validated['email'];
                $user->no_telp = $validated['no_telp'];

                if (!empty($validated['password'])) {
                    $user->password = Hash::make($validated['password']);
                }

                $user->save();

                $penjual->nama_toko        = $validated['nama_toko'];
                $penjual->deskripsi        = $validated['deskripsi'] ?? null;
                $penjual->no_telp_wa       = $validated['no_telp'];
                $penjual->metode_pencairan = $validated['metode_pencairan'];
                $penjual->no_ewallet       = $validated['no_ewallet'];
                $penjual->nama_ewallet     = $validated['nama_ewallet'];

                if ($logoBaru) {
                    $penjual->logo_toko = $logoBaru;
                }

                $penjual->save();
            });

            if ($logoBaru && $logoLama) {
                Storage::disk('public')->delete($logoLama);
            }

        } catch (\Throwable $e) {
            if ($logoBaru) {
                Storage::disk('public')->delete($logoBaru);
            }
            throw $e;
        }

        return redirect('/penjual/profile_penjual')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function publicUploadProduk(Request $request) {
        [$user, , $produkList] = $this->resolvePenjualContext();

        $produkIds      = $produkList->pluck('id_akungame')->filter()->values();
        $pesananTerkait = $this->getPesananTerkait($produkIds);
        $notifCount     = $pesananTerkait->filter(function ($ord) {
            $st = strtolower(trim((string) ($ord->status_pesanan ?? $ord->status ?? '')));
            return in_array($st, ['menunggu pembayaran', 'pending', 'menunggu'], true);
        })->count();

        $editProduk = null;

        if ($request->query('edit')) {
            $editProduk = Produk::where('id_akungame', $request->query('edit'))
                ->where('id_penjual', $user->id_user)
                ->firstOrFail();
        }

        return view('penjual.upload_produk', compact('notifCount', 'editProduk'));
    }
    private function buildPenjualInsertData($user, string $defaultToko = 'Toko Penjual'): array {
        $userId = $user->id_user ?? $user->id ?? (DB::table('tb_user')->value('id_user') ?? DB::table('tb_user')->value('id'));
        $data   = [
            'id_user' => $userId,
            'nama_toko' => $user->nama ?? $user->name ?? $defaultToko,
            'status_pengajuan' => 'Disetujui',
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $metaColumns = DB::select(
            "SELECT COLUMN_NAME, DATA_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tb_penjual'"
        );

        foreach ($metaColumns as $col) {
            $name = $col->COLUMN_NAME;
            if (array_key_exists($name, $data)) {
                continue;
            }
            if (str_contains(strtolower((string) $col->EXTRA), 'auto_increment')) {
                continue;
            }
            if (strtoupper((string) $col->IS_NULLABLE) === 'YES') {
                continue;
            }
            if ($col->COLUMN_DEFAULT !== null) {
                continue;
            }

            $type = strtolower((string) $col->DATA_TYPE);
            if (str_contains($name, 'nik')) {
                $data[$name] = '0000000000000000';
            } elseif (str_contains($name, 'hp') || str_contains($name, 'telp') || str_contains($name, 'wa') || str_contains($name, 'ewallet') || str_contains($name, 'rekening')) {
                $data[$name] = '080000000000';
            } elseif (str_contains($name, 'status')) {
                $data[$name] = 'Disetujui';
            } elseif (in_array($type, ['int', 'integer', 'bigint', 'smallint', 'mediumint', 'tinyint', 'decimal', 'float', 'double'], true)) {
                $data[$name] = 0;
            } elseif (in_array($type, ['date', 'datetime', 'timestamp'], true)) {
                $data[$name] = now();
            } else {
                $data[$name] = '-';
            }
        }

        return $data;
    }


    public function publicStoreProduk(Request $request) {
        // 1. Pastikan pengguna adalah penjual yang sudah disetujui
        [$user] = $this->resolvePenjualContext();

        $ownerUserId = $user->id_user;

        // 2. Tentukan apakah sedang menambah atau mengedit produk
        $isEdit = $request->filled('edit_id');

        if ($isEdit) {
            $produk = Produk::where('id_akungame', $request->edit_id)
                ->where('id_penjual', $ownerUserId)
                ->firstOrFail();
        } else {
            $produk = new Produk();
        }

        // 3. Validasi data formulir
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'harga' => 'required|numeric|min:1000',
            'bind_type' => 'nullable|string|max:100',
            'deskripsi' => 'required|string',
            'email_akun' => 'required|email|max:255',
            'password_akun' => $isEdit
                ? 'nullable|string|max:5000'
                : 'required|string|max:5000',
            'gambar' => 'nullable|array|max:3',
            'gambar.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        // 4. Cari atau buat kategori game
        $katRow = DB::table('tb_kategori')
            ->where('nama_game', 'like', '%' . $validated['kategori'] . '%')
            ->first();

        $kategoriId = $katRow
            ? $katRow->id_kategori
            : DB::table('tb_kategori')->insertGetId([
                'nama_game' => $validated['kategori'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        // 5. Simpan informasi produk
        $produk->id_penjual  = $ownerUserId;
        $produk->id_kategori = $kategoriId;
        $produk->nama_produk = $validated['nama_produk'];
        $produk->harga       = $validated['harga'];

        $produk->deskripsi = trim($validated['deskripsi'])
            . (!empty($validated['bind_type'])
                    ? ' (Login: ' . $validated['bind_type'] . ')'
                    : '');
        // Simpan detail akun
        // Jika edit dan detail tidak dikirim, pertahankan data lama
        // $produk->detail_akun = $validated['detail_akun']
        //     ?? ($isEdit ? $produk->detail_akun : null);

        // Email otomatis dienkripsi melalui casts() pada model Produk
        $produk->email_akun = $validated['email_akun'];

        // Password hanya diperbarui jika diisi
        // Jika kosong saat edit, password lama tetap dipertahankan
        if (!empty($validated['password_akun'])) {
            $produk->password_akun = $validated['password_akun'];
        } elseif (!$isEdit) {
            $produk->password_akun = null;
        }

        // Produk yang ditambah atau diedit harus divalidasi kembali oleh admin
        $produk->status = 'Menunggu Validasi';

        // 6. Simpan maksimal 3 gambar
        $gambarBaru = [];
        $gambarLama = [];

        try {
            if ($request->hasFile('gambar')) {
                $kolomGambar = [
                    0 => 'gambar',
                    1 => 'gambar_2',
                    2 => 'gambar_3',
                ];

                $files = array_values($request->file('gambar'));

                foreach ($files as $index => $file) {
                    $kolom = $kolomGambar[$index];

                    // Catat gambar lama agar dapat dihapus setelah penyimpanan berhasil
                    if ($produk->{$kolom}) {
                        $gambarLama[] = $produk->{$kolom};
                    }

                    // Simpan gambar baru
                    $path = $file->store('produk', 'public');

                    $gambarBaru[] = $path;

                    $produk->{$kolom} = $path;
                }
            }

            // 7. Simpan produk ke database
            $produk->save();

        } catch (\Throwable $e) {

            // Jika penyimpanan gagal, hapus gambar baru yang sempat diunggah
            foreach ($gambarBaru as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        // 8. Hapus gambar lama setelah produk berhasil disimpan
        foreach ($gambarLama as $path) {
            Storage::disk('public')->delete($path);
        }

        return redirect('/penjual/daftar_produk')
            ->with('success', 'Akun game berhasil disimpan dan sedang menunggu validasi Admin.');
    }

}