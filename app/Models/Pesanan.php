<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'tb_pesanan';
    protected $primaryKey = 'id_pesanan';

protected $fillable = [
    'id_pembeli',
    'id_akungame',
    'total_harga',
    'status_pesanan',
    'status_login',
    'status_pencairan'
];

    public function pembeli()
    {
        return $this->belongsTo(User::class, 'id_pembeli', 'id_user');
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_akungame', 'id_akungame');
    }

    public function transaksi()
    {
        return $this->hasOne(Transaksi::class, 'id_pesanan', 'id_pesanan');
    }
}