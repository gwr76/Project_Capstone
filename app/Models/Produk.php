<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'tb_produk';
    protected $primaryKey = 'id_akungame';

    protected $fillable = [
        'id_penjual',
        'id_kategori',
        'nama_produk',
        'harga',
        'deskripsi',
        'detail_akun',
        'gambar',
        'gambar_2',
        'status',
    ];

    // Sembunyikan detail akun (username/password) dari response umum
    protected $hidden = ['detail_akun'];

    public function penjual()
    {
        return $this->belongsTo(User::class, 'id_penjual', 'id_user');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function profilPenjual()
    {
        return $this->hasOne(Penjual::class, 'id_user', 'id_penjual');
    }
}