<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Penjual;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use App\Models\Transaksi;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use League\Flysystem\FilesystemException;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\Mime\Exception\LogicException as MimeException;

class PesananController extends Controller
{
    private const BIAYA_LAYANAN = 10000;
    private const KODE_UNIK = 120;

    public function store(Request $request)
    {
        $user = auth()->user();

        if ($user->role !== 'pembeli') {
            return response()->json(['success' => false, 'message' => 'Hanya pembeli yang dapat membuat pesanan!'], 403);
        }

        $request->validate([
            'id_akungame' => 'required|exists:tb_produk,id_akungame'
        ]);

        $produk = Produk::find($request->id_akungame);

        if ($produk->status !== 'Tersedia') {
            return response()->json([
                'success' => false,
                'message' => 'Maaf, produk ini sudah tidak tersedia atau sedang dipesan orang lain.'
            ], 400);
        }

        $pesanan = new Pesanan();
        $pesanan->id_pembeli = $user->id_user; 
        
        $pesanan->id_akungame = $produk->id_akungame; 
        
        $pesanan->total_harga = $produk->harga; 
        $pesanan->status_pesanan = 'Menunggu Pembayaran';
        $pesanan->save();

        $produk->status = 'Dipesan';
        $produk->save();

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dibuat! Silakan lanjutkan ke pembayaran.',
            'data' => $pesanan
        ], 201);
    }
    
    // Melihat daftar pesanan milik pembeli yang sedang login
    public function riwayatPesanan()
    {
        $user = auth()->user();

        // calon_penjual tetap boleh melihat riwayat belanjanya
        if (!in_array($user->role, ['pembeli', 'calon_penjual'])) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak!'], 403);
        }

        $pesanan = Pesanan::with('produk.kategori')
            ->where('id_pembeli', $user->id_user)
            ->orderByDesc('created_at')
            ->orderByDesc('id_pesanan')
            ->get();

        // Nama toko penjual (tb_penjual.id_user = tb_produk.id_penjual)
        $idPenjual = $pesanan->pluck('produk.id_penjual')->filter()->unique()->values();
        $namaToko = Penjual::whereIn('id_user', $idPenjual)->pluck('nama_toko', 'id_user');

        $data = $pesanan->map(function ($p) use ($namaToko) {
            return [
                'id_pesanan' => $p->id_pesanan,
                'kode' => 'TRX-' . str_pad($p->id_pesanan, 4, '0', STR_PAD_LEFT),
'status_pesanan' => $p->status_pesanan,
'status_login' => $p->status_login,
'total_harga' => (float) $p->total_harga,
                'tanggal' => $p->created_at,
                'game' => $p->produk?->kategori?->nama_game,
                'judul' => $p->produk ? Str::limit(Str::before($p->produk->deskripsi, "\n"), 90) : 'Produk sudah tidak tersedia',
                'penjual' => $p->produk ? ($namaToko[$p->produk->id_penjual] ?? null) : null,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Daftar riwayat pesanan',
            'data' => $data
        ], 200);
    }
// Notifikasi pembeli berdasarkan status pesanan

public function notifikasiPembeli()
{
    $user = auth()->user();

    if (!in_array($user->role, ['pembeli', 'calon_penjual'], true)) {
        return response()->json([
            'success' => false,
            'message' => 'Akses ditolak!'
        ], 403);
    }

    $pesanan = Pesanan::where('id_pembeli', $user->id_user)
        ->whereIn('status_pesanan', ['Diproses', 'Selesai'])
        ->orderByDesc('updated_at')
        ->get();

    $data = $pesanan->map(function ($p) {
        if ($p->status_login === 'Gagal') {
            $judul = 'Masalah Login Akun';
            $pesan = 'Login akun dilaporkan gagal. Silakan hubungi admin melalui halaman Contact.';
        } elseif ($p->status_pesanan === 'Selesai') {
            $judul = 'Pesanan Selesai';
            $pesan = 'Anda telah mengonfirmasi bahwa akun game berhasil digunakan.';
        } else {
            $judul = 'Pembayaran Berhasil';
            $pesan = 'Pembayaran Anda telah divalidasi. Silakan lihat data akun dan coba login.';
        }

        return [
            'id_pesanan' => $p->id_pesanan,
            'kode' => 'TRX-' . str_pad($p->id_pesanan, 4, '0', STR_PAD_LEFT),
            'judul' => $judul,
            'pesan' => $pesan,
            'status_pesanan' => $p->status_pesanan,
            'status_login' => $p->status_login,
            'tanggal' => $p->updated_at,
            'url' => '/pembeli/pesanan',
        ];
    });

    return response()->json([
        'success' => true,
        'data' => $data
    ], 200);
}


// Pembeli mengonfirmasi apakah berhasil login ke akun game


public function konfirmasiLogin(Request $request, $id)
{
    $request->validate([
        'status_login' => 'required|in:Berhasil,Gagal',
    ]);

    $user = auth()->user();

    if (!in_array($user->role, ['pembeli', 'calon_penjual'], true)) {
        return response()->json([
            'success' => false,
            'message' => 'Akses ditolak!'
        ], 403);
    }

    try {
        $hasil = DB::transaction(function () use ($id, $request, $user) {

            $pesanan = Pesanan::where('id_pesanan', $id)
                ->lockForUpdate()
                ->first();

            if (!$pesanan || (int) $pesanan->id_pembeli !== (int) $user->id_user) {
                return [
                    'error' => 'Pesanan tidak ditemukan!',
                    'code' => 404
                ];
            }

            if ($pesanan->status_pesanan !== 'Diproses') {
                return [
                    'error' => 'Pesanan tidak sedang menunggu konfirmasi login.',
                    'code' => 400
                ];
            }

            if (in_array($pesanan->status_login, ['Berhasil', 'Gagal'], true)) {
                return [
                    'error' => 'Hasil login sudah dikirim. Silakan tunggu tindak lanjut admin.',
                    'code' => 400
                ];
            }

            $produk = Produk::where('id_akungame', $pesanan->id_akungame)
                ->lockForUpdate()
                ->first();

            if (!$produk) {
                return [
                    'error' => 'Data produk tidak ditemukan.',
                    'code' => 404
                ];
            }

            if ($request->status_login === 'Berhasil') {

                // Pembeli berhasil login
                $pesanan->status_login = 'Berhasil';
                $pesanan->status_pesanan = 'Selesai';

                // Pesanan siap masuk proses pencairan dana penjual
                $pesanan->status_pencairan = 'Menunggu Transfer';

                $pesanan->save();

                // Produk sudah resmi terjual
                $produk->status = 'Terjual';
                $produk->save();

                return [
                    'success' => true,
                    'message' => 'Konfirmasi berhasil. Pesanan selesai dan menunggu transfer dana kepada penjual.'
                ];
            }

            // Login gagal: belum boleh dilakukan pencairan dana
            $pesanan->status_login = 'Gagal';
            $pesanan->save();

            return [
                'success' => true,
                'message' => 'Laporan kegagalan login berhasil dikirim. Silakan hubungi admin.'
            ];
        });

        if (isset($hasil['error'])) {
            return response()->json([
                'success' => false,
                'message' => $hasil['error']
            ], $hasil['code']);
        }

        return response()->json($hasil, 200);

    } catch (\Throwable $e) {
        report($e);

        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan saat memproses konfirmasi login.'
        ], 500);
    }
}


    // Data login akun game. Hanya untuk pembeli pemilik pesanan, dan hanya
    // setelah pembayaran divalidasi admin (status Selesai).
// Data login akun game.
// Pembeli bisa melihat akun setelah pembayaran divalidasi admin.
public function akun($id)
{
    $user = auth()->user();

    $pesanan = Pesanan::with('produk')->find($id);

    if (!$pesanan || (int) $pesanan->id_pembeli !== (int) $user->id_user) {
        return response()->json([
            'success' => false,
            'message' => 'Pesanan tidak ditemukan!'
        ], 404);
    }

    if (!in_array($pesanan->status_pesanan, ['Diproses', 'Selesai'], true)) {
        return response()->json([
            'success' => false,
            'message' => 'Data akun belum tersedia. Pembayaran harus divalidasi admin terlebih dahulu.'
        ], 403);
    }

    if (!$pesanan->produk) {
        return response()->json([
            'success' => false,
            'message' => 'Data produk akun tidak ditemukan.'
        ], 404);
    }

    return response()->json([
        'success' => true,
        'data' => [
            'id_pesanan' => $pesanan->id_pesanan,
            'detail_akun' => $pesanan->produk->detail_akun,
            'email_akun' => $pesanan->produk->email_akun,
            'password_akun' => $pesanan->produk->password_akun,
        ]
    ], 200);
}

      public function bayar(\Illuminate\Http\Request $request, $id)
    {
        // 1. Cari pesanan berdasarkan ID
        $pesanan = \App\Models\Pesanan::find($id);

        if (!$pesanan) {
            return response()->json(['success' => false, 'message' => 'Pesanan tidak ditemukan!'], 404);
        }

        // Hanya pemilik pesanan yang boleh membayar
        if ((int) $pesanan->id_pembeli !== (int) auth()->user()->id_user) {
            return response()->json(['success' => false, 'message' => 'Anda tidak berhak mengakses pesanan ini!'], 403);
        }

        // Pastikan statusnya masih Menunggu Pembayaran
        if ($pesanan->status_pesanan !== 'Menunggu Pembayaran') {
            return response()->json(['success' => false, 'message' => 'Pesanan ini tidak bisa dibayar!'], 400);
        }

        // 2. Validasi file yang diunggah
        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        try {
            $pathBukti = $this->storePaymentProof($request->file('bukti_pembayaran'));
        } catch (FileException|FilesystemException $e) {
            return $this->paymentFileFailure($e);
        }

        try {
            $transaksi = DB::transaction(function () use ($pesanan, $pathBukti) {
                $transaksi = Transaksi::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'bukti_pembayaran' => $pathBukti,
                ]);
                $pesanan->status_pesanan = 'Diproses';
                $pesanan->save();

                return $transaksi;
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($pathBukti);
            throw $e;
        }

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil diunggah ke tabel transaksi!',
            'data' => [
                'pesanan' => $pesanan,
                'transaksi' => $transaksi
            ]
        ], 200);
    }
    
    public function batal($id)
    {
        // Cari pesanan berdasarkan ID
        $pesanan = \App\Models\Pesanan::find($id);

        if (!$pesanan) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan tidak ditemukan!'
            ], 404);
        }

        // Hanya pemilik pesanan yang boleh membatalkan
        if ((int) $pesanan->id_pembeli !== (int) auth()->user()->id_user) {
            return response()->json(['success' => false, 'message' => 'Anda tidak berhak mengakses pesanan ini!'], 403);
        }

        // Hanya pesanan yang belum dibayar yang bisa dibatalkan pembeli
        if ($pesanan->status_pesanan !== 'Menunggu Pembayaran') {
            return response()->json(['success' => false, 'message' => 'Pesanan ini tidak bisa dibatalkan lagi!'], 400);
        }

        // Ubah status pesanan menjadi Dibatalkan (Sesuaikan nama kolom status pesananmu)
        $pesanan->status_pesanan = 'Dibatalkan'; 
        $pesanan->save();

        // Kembalikan status produk menjadi Tersedia lagi
        $produk = \App\Models\Produk::find($pesanan->id_akungame);
        if ($produk) {
            $produk->status = 'Tersedia'; // Status produk agar bisa dibeli lagi
            $produk->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dibatalkan!',
            'data' => $pesanan
        ], 200);
    }

    private function storePaymentProof(UploadedFile $file): string
    {
        $path = Storage::disk('local')->putFile('bukti-pembayaran', $file, 'private');
        if ($path === false) {
            throw new FileException('Gagal menyimpan bukti pembayaran.');
        }

        return $path;
    }

    private function paymentFileFailure(\Throwable $e)
    {
        $directory = Storage::disk('local')->path('bukti-pembayaran');
        return $this->checkoutFailure('FILE', 'Server gagal menyimpan bukti pembayaran.', [
            'exception' => $e::class,
            'directory_exists' => is_dir($directory),
            'directory_writable' => is_writable($directory),
            'parent_writable' => is_writable(dirname($directory)),
        ]);
    }

    public function publicCheckout(Request $request)
    {
        try {
            return $this->processCheckout($request);
        } catch (FileException|FilesystemException $e) {
            return $this->paymentFileFailure($e);
        } catch (MimeException $e) {
            return $this->checkoutFailure('MIME', 'Server gagal memeriksa jenis file bukti pembayaran.', [
                'exception' => $e::class,
                'fileinfo_enabled' => extension_loaded('fileinfo'),
            ]);
        } catch (QueryException $e) {
            // Jangan mencatat nilai input, email, nama pengirim, atau isi bukti.
            preg_match('/\btb_(produk|pesanan|transaksi)\b/', $e->getSql(), $table);
            return $this->checkoutFailure('DB', 'Server gagal memproses pesanan. Periksa riwayat pesanan sebelum mengirim ulang.', [
                'table' => $table[0] ?? null,
                'sqlstate' => $e->errorInfo[0] ?? $e->getCode(),
                'driver_code' => $e->errorInfo[1] ?? null,
            ]);
        }
    }

    private function checkoutFailure(string $type, string $message, array $context)
    {
        $reference = $type . '-' . Str::upper(Str::random(8));
        Log::error('Pengiriman bukti pembayaran gagal', ['reference' => $reference] + $context);

        return response()->json([
            'success' => false,
            'message' => $message . ' Hubungi admin dengan kode ' . $reference . '.',
            'reference' => $reference,
        ], 500);
    }

    private function processCheckout(Request $request)
    {
        $user = $request->user();

        if (!in_array($user->role, ['pembeli', 'calon_penjual'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya pembeli yang dapat membuat pesanan.',
            ], 403);
        }

        $validated = $request->validate([
            'id_akungame'      => 'required|integer|exists:tb_produk,id_akungame',
            'nama_pengirim'    => 'required|string|max:100',
            'email_penerima'   => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z0-9._%+-]+@gmail\.com$/i',
            ],
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'email_penerima.required' => 'Email penerima akun wajib diisi.',
            'email_penerima.regex'    => 'Email harus menggunakan format lengkap @gmail.com (contoh: nama@gmail.com).',
            'bukti_pembayaran.uploaded' => 'Unggahan gagal diterima server. Periksa ukuran file dan batas unggah di hosting.',
            'bukti_pembayaran.image'  => 'Bukti pembayaran harus berupa gambar.',
            'bukti_pembayaran.max'    => 'Ukuran bukti pembayaran maksimal 5 MB.',
        ]);

        // Tidak boleh membeli produk sendiri
        $pemilik = Produk::where('id_akungame', $validated['id_akungame'])->value('id_penjual');
        if ((int) $pemilik === (int) $user->id_user) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak bisa membeli produk milik sendiri.',
            ], 403);
        }

        $pathBukti = $this->storePaymentProof($request->file('bukti_pembayaran'));

        try {
            $pesanan = DB::transaction(function () use ($user, $validated, $pathBukti) {
                // Kunci baris produk supaya tidak dibeli dua orang bersamaan
                $produk = Produk::where('id_akungame', $validated['id_akungame'])
                    ->lockForUpdate()
                    ->first();

                if (!$produk || $produk->status !== 'Tersedia') {
                    return null;
                }

                $pesanan = new Pesanan();
                $pesanan->id_pembeli     = $user->id_user;
                $pesanan->id_akungame    = $produk->id_akungame;
                $pesanan->total_harga    = $produk->harga;
                $pesanan->status_pesanan = 'Menunggu Pembayaran';
                $pesanan->nama_pengirim  = $validated['nama_pengirim'];
                $pesanan->email_penerima = $validated['email_penerima'];
                $pesanan->save();

                $transaksi = new Transaksi();
                $transaksi->id_pesanan       = $pesanan->id_pesanan;
                $transaksi->bukti_pembayaran = $pathBukti;
                $transaksi->status_transaksi = 'Menunggu Validasi';
                $transaksi->save();

                $produk->status = 'Dipesan';
                $produk->save();

                return $pesanan;
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($pathBukti);
            throw $e;
        }

        if (!$pesanan) {
            Storage::disk('local')->delete($pathBukti);
            return response()->json([
                'success' => false,
                'message' => 'Maaf, produk ini sudah tidak tersedia atau sedang dipesan orang lain.',
            ], 409);
        }

        return response()->json([
            'success'  => true,
            'message'  => 'Bukti pembayaran terkirim.',
            'redirect' => url('/invoice_transaksi?id=' . $pesanan->id_pesanan),
        ], 201);
    }

    // Halaman invoice: hanya untuk pembeli pemilik pesanan
    public function publicInvoiceTransaksi(Request $request)
    {
        $user = $request->user();

        $pesanan = Pesanan::with(['produk.kategori', 'produk.penjual'])
            ->where('id_pesanan', $request->query('id'))
            ->where('id_pembeli', $user->id_user)
            ->firstOrFail();

        $toko = $pesanan->produk
            ? Penjual::where('id_user', $pesanan->produk->id_penjual)->first()
            : null;

        $hargaProduk  = (float) $pesanan->total_harga;
        $biayaLayanan = self::BIAYA_LAYANAN + self::KODE_UNIK;
        $totalBayar   = $hargaProduk + $biayaLayanan;
        $kode         = 'TRX-' . str_pad($pesanan->id_pesanan, 4, '0', STR_PAD_LEFT);

        return view('produk.invoice_transaksi', compact(
            'pesanan',
            'toko',
            'kode',
            'hargaProduk',
            'biayaLayanan',
            'totalBayar'
        ));
    }
}
