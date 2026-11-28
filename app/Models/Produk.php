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
        'email_akun',
        'password_akun',
        'gambar',
        'gambar_2',
        'gambar_3',
        'status',
    ];

    protected $hidden = [
        'detail_akun',
        'email_akun',
        'password_akun',
    ];

    protected function casts(): array
    {
        return [
            'email_akun' => 'encrypted',
            'password_akun' => 'encrypted',
        ];
    }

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