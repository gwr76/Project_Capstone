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

class PenjualController extends Controller
{
    // =====================================================
    // PENDAFTARAN PENJUAL
    // =====================================================

    public function publicFormDaftarPenjual()
    {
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

    public function publicStoreDaftarPenjual(Request $request)
    {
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
                $user->role = 'calon_penjual';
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

    public function rejectPenjual($id)
    {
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

    private function resolvePenjualContext(): array
    {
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

    private function isProdukAktif(?string $status): bool
    {
        return $status === 'Tersedia';
    }

    private function isProdukPending(?string $status): bool
    {
        return $status === 'Menunggu Validasi';
    }

    private function isProdukTerjual(?string $status): bool
    {
        return $status === 'Terjual';
    }

    private function isProdukDitolak(?string $status): bool
    {
        return $status === 'Ditolak';
    }

    private function getPesananTerkait($produkIds)
    {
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

    // =====================================================
    // DASHBOARD & HALAMAN PENJUAL
    // =====================================================

    public function publicDashboardPenjual()
    {
        [$user, $penjual, $produkList] = $this->resolvePenjualContext();

        $produkIds = $produkList->pluck('id_akungame')->filter()->values();

        $pendingValidasiCount = $produkList->filter(fn ($p) => $this->isProdukPending($p->status ?? null))->count();
        $akunAktifCount = $produkList->filter(fn ($p) => $this->isProdukAktif($p->status ?? null))->count();
        $akunTerjualCount = $produkList->filter(fn ($p) => $this->isProdukTerjual($p->status ?? null))->count();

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

    public function publicDaftarProduk()
    {
        [$user, $penjual, $produkList] = $this->resolvePenjualContext();

        $activeCount = $produkList->filter(fn ($p) => $this->isProdukAktif($p->status ?? null))->count();

        $namaToko = $penjual->nama_toko
            ?? ($user->nama ?? $user->name ?? 'ALDONESIA HENGKER TZY');

        $produkIds = $produkList->pluck('id_akungame')->filter()->values();
        $pesananTerkait = $this->getPesananTerkait($produkIds);
        $notifCount = $pesananTerkait->filter(function ($ord) {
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

    public function publicHapusProduk($id)
    {
        [$user] = $this->resolvePenjualContext();

        $produk = Produk::where('id_akungame', $id)
            ->where('id_penjual', $user->id_user)
            ->firstOrFail();

        $produk->delete();

        return redirect('/penjual/daftar_produk')
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function publicLaporanPenjual(Request $request)
    {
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
        $totalTransaksi = $suksesPesanan->count();
        $produkTerjual = $suksesPesanan->count();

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

    public function publicNotifikasiPenjual()
    {
        [$user, $penjual, $produkList] = $this->resolvePenjualContext();

        $produkList = $produkList->sortByDesc(function ($p) {
            $ts = $p->updated_at ? $p->updated_at->getTimestamp() : 0;
            return ($ts * 100000) + (int) ($p->id_akungame ?? 0);
        })->values();

        $produkIds = $produkList->pluck('id_akungame')->filter()->values();
        $allPesanan = $this->getPesananTerkait($produkIds);

        $pesananBaru = $allPesanan
            ->filter(fn ($ord) => $ord->status_pesanan === 'Menunggu Pembayaran')
            ->values();

        $produkMenunggu = $produkList
            ->filter(fn ($p) => $this->isProdukPending($p->status ?? null))
            ->values();

        $produkReviewed = $produkList->filter(function ($p) {
            return $this->isProdukAktif($p->status ?? null) || $this->isProdukDitolak($p->status ?? null);
        })->take(10)->values();

        $pesananSelesai = $allPesanan
            ->filter(fn ($ord) => $ord->status_pesanan === 'Selesai')
            ->take(5)
            ->values();

        $notifCount = $pesananBaru->count() + $produkMenunggu->count() + $produkReviewed->count();

        return view('penjual.notifikasi_penjual', compact(
            'pesananBaru',
            'produkMenunggu',
            'produkReviewed',
            'pesananSelesai',
            'notifCount'
        ));
    }

    public function publicProfilePenjual()
    {
        [$user, $penjual, $produkList] = $this->resolvePenjualContext();

        $totalProduk = $produkList->count();

        $totalTerjual = $produkList
            ->filter(fn ($p) => $this->isProdukTerjual($p->status ?? null))
            ->count();

        $produkIds = $produkList->pluck('id_akungame')->filter()->values();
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

    public function publicUpdateProfilePenjual(Request $request)
    {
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
                $user->nama = $validated['nama_pemilik'];
                $user->email = $validated['email'];
                $user->no_telp = $validated['no_telp'];

                if (!empty($validated['password'])) {
                    $user->password = Hash::make($validated['password']);
                }

                $user->save();

                $penjual->nama_toko = $validated['nama_toko'];
                $penjual->deskripsi = $validated['deskripsi'] ?? null;
                $penjual->no_telp_wa = $validated['no_telp'];
                $penjual->metode_pencairan = $validated['metode_pencairan'];
                $penjual->no_ewallet = $validated['no_ewallet'];
                $penjual->nama_ewallet = $validated['nama_ewallet'];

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

    public function publicUploadProduk(Request $request)
    {
        [$user, , $produkList] = $this->resolvePenjualContext();

        $produkIds = $produkList->pluck('id_akungame')->filter()->values();
        $pesananTerkait = $this->getPesananTerkait($produkIds);
        $notifCount = $pesananTerkait->filter(function ($ord) {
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

    public function publicStoreProduk(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori'    => 'required|string|max:100',
            'harga'       => 'required|numeric|min:1000',
            'bind_type'   => 'nullable|string|max:100',
            'detail_akun' => 'nullable|string',
            'deskripsi'   => 'required|string',
            'gambar'      => 'nullable|array|max:2',
            'gambar.*'    => 'image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        [$user] = $this->resolvePenjualContext();
        $ownerUserId = $user->id_user;

        $katRow = DB::table('tb_kategori')
            ->where('nama_game', 'like', '%' . $request->kategori . '%')
            ->first();

        $kategoriId = $katRow
            ? $katRow->id_kategori
            : DB::table('tb_kategori')->insertGetId([
                'nama_game'  => $request->kategori,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        $isEdit = $request->filled('edit_id');
        $produk = $isEdit
            ? Produk::where('id_akungame', $request->edit_id)
                ->where('id_penjual', $ownerUserId)
                ->firstOrFail()
            : new Produk();

        $produk->id_penjual  = $ownerUserId;
        $produk->id_kategori = $kategoriId;
        $produk->nama_produk = $request->nama_produk;
        $produk->harga       = $request->harga;
        $produk->deskripsi   = trim($request->deskripsi)
            . ($request->filled('bind_type') ? ' (Login: ' . $request->bind_type . ')' : '');
        $produk->status      = 'Menunggu Validasi';

        if ($request->filled('detail_akun')) {
            $produk->detail_akun = $request->detail_akun;
        } elseif (!$isEdit) {
            $produk->detail_akun = null;
        }

        if ($request->hasFile('gambar')) {
            $files = $request->file('gambar');

            if (isset($files[0])) {
                if ($produk->gambar) {
                    Storage::disk('public')->delete($produk->gambar);
                }
                $produk->gambar = $files[0]->store('produk', 'public');
            }
            if (isset($files[1])) {
                if ($produk->gambar_2) {
                    Storage::disk('public')->delete($produk->gambar_2);
                }
                $produk->gambar_2 = $files[1]->store('produk', 'public');
            }
        }

        $produk->save();

        return redirect('/penjual/daftar_produk')
            ->with('success', 'Akun game berhasil disimpan dan sedang menunggu validasi Admin.');
    }
}