<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::with([
            'kategori:id_kategori,nama_game',
            'penjual:id_user,nama,no_telp'
        ])
        ->where('status', 'Tersedia')
        ->latest()
        ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar produk tersedia berhasil diambil',
            'data'    => $produk
        ], 200);
    }

    public function store(Request $request)
    {
        $user = $request->user();

if (!$user || $user->role !== 'penjual') {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak! Anda harus divalidasi sebagai penjual oleh Admin terlebih dahulu.'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'id_kategori'  => 'required|exists:tb_kategori,id_kategori',
            'harga'        => 'required|numeric|min:1000',
            'deskripsi'    => 'required|string',
            'detail_akun'  => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Ada kesalahan pada data input',
                'errors'  => $validator->errors()
            ], 422);
        }

        $produk = Produk::create([
            'id_penjual'  => $request->user()->id_user,
            'id_kategori' => $request->id_kategori,
            'harga'       => $request->harga,
            'deskripsi'   => $request->deskripsi,
            'detail_akun' => $request->detail_akun,
            'status'      => 'Menunggu Validasi',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan dan menunggu validasi Admin',
            'data'    => $produk
        ], 201);
    }

    public function show($id)
    {
        $produk = Produk::with([
            'kategori:id_kategori,nama_game',
            'penjual:id_user,nama,no_telp'
        ])->find($id);

        if (!$produk) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail produk berhasil diambil',
            'data'    => $produk
        ], 200);
    }

    public function update(Request $request, $id)
{
    $user = $request->user();

    if (!$user || $user->role !== 'penjual') {
        return response()->json([
            'success' => false,
            'message' => 'Akses ditolak! Hanya Penjual.'
        ], 403);
    }

        if ($user->role !== 'penjual') {
            return response()->json(['success' => false, 'message' => 'Akses ditolak! Hanya Penjual.'], 403);
        }

        $produk = Produk::find($id);

        if (!$produk) {
            return response()->json(['success' => false, 'message' => 'Produk tidak ditemukan!'], 404);
        }

        if ($produk->id_penjual !== $user->id_user) {
            return response()->json(['success' => false, 'message' => 'Anda tidak berhak mengubah produk ini!'], 403);
        }

        if ($request->has('id_kategori')) $produk->id_kategori = $request->id_kategori;
        if ($request->has('harga')) $produk->harga = $request->harga;
        if ($request->has('deskripsi')) $produk->deskripsi = $request->deskripsi;
        if ($request->has('detail_akun')) $produk->detail_akun = $request->detail_akun;

        $produk->status = 'Menunggu Validasi';
        $produk->save();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil diperbarui dan status kembali menunggu validasi Admin!',
            'data' => $produk
        ], 200);
    }

   public function destroy(Request $request, $id)
{
    $user = $request->user();

    if (!$user || $user->role !== 'penjual') {
        return response()->json([
            'success' => false,
            'message' => 'Akses ditolak!'
        ], 403);
    }

        if ($user->role !== 'penjual') {
            return response()->json(['success' => false, 'message' => 'Akses ditolak!'], 403);
        }

        $produk = Produk::find($id);

        if (!$produk) {
            return response()->json(['success' => false, 'message' => 'Produk tidak ditemukan!'], 404);
        }

        if ($produk->id_penjual !== $user->id_user) {
            return response()->json(['success' => false, 'message' => 'Anda tidak berhak menghapus produk ini!'], 403);
        }

        $produk->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus!'
        ], 200);
    }

    public function rejectProduk($id)
    {
        $produk = Produk::find($id);

        if (!$produk) {
            return response()->json([
                'success' => false,
                'message' => 'Data produk tidak ditemukan!'
            ], 404);
        }

        $produk->status = 'Menunggu Validasi';
        $produk->save();

        return response()->json([
            'success' => true,
            'message' => 'Status produk berhasil diperbarui!',
            'data' => $produk
        ], 200);
    }

    
public function publicDetailAkun(Request $request)
{
    // Ambil ID produk dari URL
    $id = $request->query('id');

    // Ambil produk beserta kategori dan penjual
    $produk = Produk::with([
        'kategori:id_kategori,nama_game',
        'penjual:id_user,nama,email,no_telp,created_at',
    ])->find($id);

    // Ambil informasi toko penjual
    $toko = $produk
        ? DB::table('tb_penjual')
            ->where('id_user', $produk->id_penjual)
            ->first()
        : null;

    return view('produk.detail_akun', compact(
        'produk',
        'toko',
        'id'
    ));
}

public function publicPembayaranQRIS(Request $request)
{
    // Ambil ID produk dari URL
    $id = $request->query('id_produk');

    // Cari produk yang masih tersedia
    $produk = Produk::with([
        'kategori:id_kategori,nama_game',
        'penjual:id_user,nama,email,no_telp',
    ])
    ->where('status', 'Tersedia')
    ->find($id);

    // Jika produk tidak ditemukan atau sudah tidak tersedia
    if (!$produk) {
        return redirect('/index')->with(
            'error',
            'Produk tidak ditemukan atau sudah tidak tersedia.'
        );
    }

    // Ambil informasi toko penjual
    $toko = DB::table('tb_penjual')
        ->where('id_user', $produk->id_penjual)
        ->first();

    return view('produk.pembayaran_qris', compact(
        'produk',
        'toko'
    ));
}

public function publicPembayaranEwallet(Request $request)
{
    $id = $request->query('id_produk');

    $produk = Produk::with([
        'kategori:id_kategori,nama_game',
        'penjual:id_user,nama,email,no_telp',
    ])
    ->where('status', 'Tersedia')
    ->find($id);

    if (!$produk) {
        return redirect('/index')->with('error', 'Produk tidak ditemukan atau sudah tidak tersedia.');
    }

    $toko = DB::table('tb_penjual')
        ->where('id_user', $produk->id_penjual)
        ->first();

    return view('produk.pembayaran_ewallet', compact('produk', 'toko'));
}

   public function publicKatalogGame(string $gameSlug)
{
    $map = [
        'ff' => [
            'view' => 'produk.FF',
            'keyword' => 'Free Fire'
        ],
        'ml' => [
            'view' => 'produk.ML',
            'keyword' => 'Mobile Legends'
        ],
        'pubg' => [
            'view' => 'produk.PUBG',
            'keyword' => 'PUBG'
        ],
    ];

    $gameSlug = strtolower($gameSlug);

    // Pastikan kategori game yang diminta tersedia
    if (!isset($map[$gameSlug])) {
        abort(404);
    }

    $config = $map[$gameSlug];

    $produkList = Produk::with([
        'kategori',
        'penjual',
        'profilPenjual'
    ])
        ->where('status', 'Tersedia')
        ->whereHas('kategori', function ($query) use ($config) {
            $query->where(
                'nama_game',
                'like',
                '%' . $config['keyword'] . '%'
            );
        })
        ->orderByDesc('id_akungame')
        ->get();

    return view($config['view'], compact('produkList'));
}
}