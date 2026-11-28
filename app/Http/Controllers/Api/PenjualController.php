<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Penjual;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class PenjualController extends Controller {

    public function publicFormDaftarPenjual() {
        $user           = Auth::user();
        $user->username = $validated['username'];
        $user->save();

        abort_unless($user, 401, 'Silakan login terlebih dahulu.');

        // Cegah pengguna yang sudah menjadi penjual mendaftar lagi
        abort_if(
        $user->role === 'penjual',
        403,
        'Anda sudah terdaftar sebagai penjual.'
        );

        // Periksa apakah sudah pernah mengajukan pendaftaran
        $pengajuan = Penjual::where('id_user', $user->id_user)->first();

        abort_if(
        $pengajuan,
        403,
        'Anda sudah memiliki pengajuan penjual.'
        );

        return view('penjual.daftar_penjual', compact('user'));
    }

    public function publicStoreDaftarPenjual(Request $request) {
        $user = Auth::user();

        abort_unless($user, 401, 'Silakan login terlebih dahulu.');

        abort_if(
        $user->role === 'penjual',
        403,
        'Anda sudah menjadi penjual.'
        );

        // Cegah pengajuan ganda
        if (Penjual::where('id_user', $user->id_user)->exists()) {
            return redirect()
            ->back()
            ->with('error', 'Anda sudah memiliki pengajuan penjual.');
        }

        // Validasi data formulir
        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'min:3',
                'max:50',
                'regex:/^[a-z0-9_]+$/',
                'unique:tb_user,username',
            ],

            'nik' => 'required|digits:16',

            'nama_toko' => 'required|string|min:3|max:255',
            'kategori_game' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',

            'no_telp_wa' => 'required|string|max:15',
            'metode_pencairan' => 'required|string|max:50',
            'no_ewallet' => 'required|string|max:30',
            'nama_ewallet' => 'required|string|max:255',

            'logo_toko' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

            'foto_ktp' => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'foto_selfie_ktp' => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'foto_kk' => 'required|image|mimes:jpg,jpeg,png|max:5120',

            'agree_terms' => 'accepted',
        ]);

        $uploadedFiles = [];

        try {
            // Simpan dokumen ke storage/app/public
            $uploadedFiles['foto_ktp'] =
            $request->file('foto_ktp')->store('dokumen_penjual/ktp', 'public');

            $uploadedFiles['foto_selfie_ktp'] =
            $request->file('foto_selfie_ktp')->store('dokumen_penjual/selfie', 'public');

            $uploadedFiles['foto_kk'] =
            $request->file('foto_kk')->store('dokumen_penjual/kk', 'public');

            if ($request->hasFile('logo_toko')) {
                $uploadedFiles['logo_toko'] =
                $request->file('logo_toko')->store('logo_penjual', 'public');
            }
            /** @var \App\Models\User $user */
            DB::transaction(function () use ($user, $validated, $uploadedFiles) {

                // Perbarui username akun pembeli yang sudah ada
                $user->username = $validated['username'];
                $user->save();

                // Buat data pengajuan penjual
                Penjual::create([
                    'id_user' => $user->id_user,
                    'nik' => $validated['nik'],
                    'nama_toko' => $validated['nama_toko'],
                    'kategori_game' => $validated['kategori_game'],
                    'deskripsi' => $validated['deskripsi'] ?? null,

                    'no_telp_wa' => $validated['no_telp_wa'],
                    'metode_pencairan' => $validated['metode_pencairan'],
                    'no_ewallet' => $validated['no_ewallet'],
                    'nama_ewallet' => $validated['nama_ewallet'],

                    'logo_toko' => $uploadedFiles['logo_toko'] ?? null,
                    'foto_ktp' => $uploadedFiles['foto_ktp'],
                    'foto_selfie_ktp' => $uploadedFiles['foto_selfie_ktp'],
                    'foto_kk' => $uploadedFiles['foto_kk'],

                    'status_pengajuan' => 'Menunggu Validasi',
                ]);
            });

            return redirect()
            ->route('penjual.pendaftaran.berhasil')
            ->with('success', 'Pendaftaran penjual berhasil dikirim dan menunggu validasi Admin.');

        } catch (\Throwable $e) {

            // Hapus file yang sudah terunggah jika penyimpanan database gagal
            foreach ($uploadedFiles as $path) {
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


    private function resolvePenjualContext(): array {
        // 1. Ambil pengguna yang sedang login
        $user = Auth::user();

        // 2. Pastikan pengguna sudah login
        abort_unless($user, 401, 'Silakan login terlebih dahulu.');

        // 3. Pastikan role pengguna adalah penjual
        abort_unless(
        $user->role === 'penjual',
        403,
        'Anda tidak memiliki akses sebagai penjual.'
        );

        // 4. Cari data penjual berdasarkan id_user
        $penjual = Penjual::where('id_user', $user->id_user)
        ->first();

        // 5. Pastikan data penjual tersedia
        abort_unless(
        $penjual,
        403,
        'Data penjual tidak ditemukan.'
        );

        // 6. Pastikan pengajuan sudah disetujui admin
        abort_unless(
        $penjual->status_pengajuan === 'Disetujui',
        403,
        'Akun penjual belum disetujui oleh Admin.'
        );

        // 7. Ambil produk milik pengguna yang sedang login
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
        // Jika tabel pesanan tidak tersedia
        if (!Schema::hasTable('tb_pesanan')) {
            return collect();
        }

        // Jika tidak ada produk milik penjual
        if ($produkIds->isEmpty()) {
            return collect();
        }

        // Pastikan kolom relasi tersedia
        if (!Schema::hasColumn('tb_pesanan', 'id_akungame')) {
            return collect();
        }

        // Ambil pesanan hanya dari produk milik penjual
        return Pesanan::whereIn('id_akungame', $produkIds)
        ->orderByDesc('id_pesanan')
        ->get();
    }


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
        // Ambil data penjual yang sedang login
        [$user] = $this->resolvePenjualContext();

        // Cari produk berdasarkan ID dan pemiliknya
        $produk = Produk::where('id_akungame', $id)
        ->where('id_penjual', $user->id_user)
        ->firstOrFail();

        // Hapus produk
        $produk->delete();

        return redirect('/penjual/daftar_produk')
        ->with('success', 'Produk berhasil dihapus.');
    }

    public function publicLaporanPenjual(Request $request) {
        // Ambil data penjual yang sedang login dan produk miliknya
        [$user, $penjual, $produkList] = $this->resolvePenjualContext();

        // Validasi filter tanggal jika diisi
        $validated = $request->validate([
            'tanggal' => 'nullable|date_format:Y-m-d',
        ]);

        $tanggalFilter = $validated['tanggal'] ?? '';

        // Ambil ID seluruh produk milik penjual
        $produkIds = $produkList
        ->pluck('id_akungame')
        ->filter()
        ->values();

        // Ambil seluruh pesanan yang berhubungan dengan produk penjual
        $semuaPesanan = $this->getPesananTerkait($produkIds);

        // Salin daftar pesanan untuk ditampilkan pada tabel
        $transaksiList = $semuaPesanan;

        // Terapkan filter tanggal jika pengguna memilih tanggal
        if (!empty($tanggalFilter)) {
            $transaksiList = $transaksiList
            ->filter(function ($ord) use ($tanggalFilter) {
                return optional($ord->created_at)->format('Y-m-d') === $tanggalFilter;
            })
            ->values();
        }

        // Ambil pesanan yang benar-benar sudah selesai
        $suksesPesanan = $transaksiList
        ->filter(function ($ord) {
            return $ord->status_pesanan === 'Selesai';
        });

        // Hitung total pendapatan dari pesanan selesai
        $totalPendapatan = $suksesPesanan->sum(
        fn ($ord) => (float) $ord->total_harga
        );

        // Hitung jumlah transaksi yang selesai
        $totalTransaksi = $suksesPesanan->count();

        // Hitung jumlah produk terjual pada periode yang dipilih
        $produkTerjual = $suksesPesanan->count();

        // Hitung notifikasi dari seluruh pesanan, tidak terpengaruh filter tanggal
        $notifCount = $semuaPesanan->filter(function ($ord) {
            $st = strtolower(trim((string) ($ord->status_pesanan ?? '')));

            return in_array($st, [
                    'menunggu pembayaran',
                    'pending',
                    'menunggu'
                ], true);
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

        $produkList = $produkList->sortByDesc(function ($p) {
            $ts = $p->updated_at ? $p->updated_at->getTimestamp() : 0;
            return ($ts * 100000) + (int) ($p->id_akungame ?? 0);
        })->values();

        $produkIds  = $produkList->pluck('id_akungame')->filter()->values();
        $allPesanan = $this->getPesananTerkait($produkIds);

        $pesananBaru = $allPesanan->filter(function ($ord) {
            return $ord->status_pesanan === 'Menunggu Pembayaran';
        })->values();

        $produkMenunggu = $produkList->filter(fn ($p) => $this->isProdukPending($p->status ?? null))->values();

        $produkReviewed = $produkList->filter(function ($p) {
            return $this->isProdukAktif($p->status ?? null) || $this->isProdukDitolak($p->status ?? null);
        })->take(10)->values();

        $pesananSelesai = $allPesanan->filter(function ($ord) {
            return $ord->status_pesanan === 'Selesai';
        })->take(5)->values();

        $notifCount = $pesananBaru->count() + $produkMenunggu->count() + $produkReviewed->count();

        return view('penjual.notifikasi_penjual', compact(
        'pesananBaru',
        'produkMenunggu',
        'produkReviewed',
        'pesananSelesai',
        'notifCount'
        ));
    }

    public function publicProfilePenjual() {
        [$user, $penjual, $produkList] = $this->resolvePenjualContext();

        // Menghitung jumlah produk
        $totalProduk = $produkList->count();

        // Menghitung produk yang sudah terjual
        $totalTerjual = $produkList
        ->filter(fn ($p) => $this->isProdukTerjual($p->status ?? null))
        ->count();

        // Menghitung notifikasi
        $produkIds = $produkList->pluck('id_akungame')->filter()->values();

        $pesananTerkait = $this->getPesananTerkait($produkIds);

        $notifCount = $pesananTerkait->filter(function ($ord) {
            $st = strtolower(trim((string) ($ord->status_pesanan ?? $ord->status ?? '')));

            return in_array($st, [
                    'menunggu pembayaran',
                    'pending',
                    'menunggu'
                ], true);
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
        // Ambil data user dan penjual yang sedang login
        [$user, $penjual] = $this->resolvePenjualContext();

        // 1. Validasi seluruh input profil
        $validated = $request->validate([
            'nama_toko' => 'required|string|max:255',
            'nama_pemilik' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                \Illuminate\Validation\Rule::unique('tb_user', 'email')
                ->ignore($user->id_user, 'id_user'),
            ],

            'no_telp' => 'required|string|max:15',

            'deskripsi' => 'nullable|string',

            'metode_pencairan' => 'required|in:Dana,GoPay,OVO,BCA,Mandiri',
            'no_ewallet' => 'required|string|max:30',
            'nama_ewallet' => 'required|string|max:255',

            'logo_toko' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Simpan lokasi logo lama
        $logoLama = $penjual->logo_toko;

        // Siapkan lokasi logo baru
        $logoBaru = null;

        try {
            // 2. Upload logo jika pengguna memilih gambar baru
            if ($request->hasFile('logo_toko')) {
                $logoBaru = $request->file('logo_toko')
                ->store('logo_penjual', 'public');
            }

            // 3. Simpan perubahan ke database
            DB::transaction(function () use (
            $user,
            $penjual,
            $validated,
            $logoBaru
            ) {

                // UPDATE TABEL TB_USER
                $user->nama    = $validated['nama_pemilik'];
                $user->email   = $validated['email'];
                $user->no_telp = $validated['no_telp'];

                // Password hanya diubah jika diisi
                if (!empty($validated['password'])) {
                    $user->password = Hash::make($validated['password']);
                }

                $user->save();

                // UPDATE TABEL TB_PENJUAL
                $penjual->nama_toko = $validated['nama_toko'];
                $penjual->deskripsi = $validated['deskripsi'] ?? null;

                $penjual->no_telp_wa       = $validated['no_telp'];
                $penjual->metode_pencairan = $validated['metode_pencairan'];
                $penjual->no_ewallet       = $validated['no_ewallet'];
                $penjual->nama_ewallet     = $validated['nama_ewallet'];

                // Logo hanya diperbarui jika ada upload baru
                if ($logoBaru) {
                    $penjual->logo_toko = $logoBaru;
                }

                $penjual->save();
            });

            // 4. Hapus logo lama setelah penyimpanan berhasil
            if ($logoBaru && $logoLama) {
                Storage::disk('public')->delete($logoLama);
            }

        } catch (\Throwable $e) {

            // Hapus logo baru jika proses penyimpanan gagal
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

   
public function publicStoreProduk(Request $request)
{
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

        // Data login akun
        'email_akun' => 'required|email|max:255',
        'password_akun' => $isEdit
            ? 'nullable|string|max:5000'
            : 'required|string|max:5000',

        // Maksimal 3 gambar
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
    $produk->id_penjual = $ownerUserId;
    $produk->id_kategori = $kategoriId;
    $produk->nama_produk = $validated['nama_produk'];
    $produk->harga = $validated['harga'];

    $produk->deskripsi = trim($validated['deskripsi'])
        . (!empty($validated['bind_type'])
            ? ' (Login: ' . $validated['bind_type'] . ')'
            : '');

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
