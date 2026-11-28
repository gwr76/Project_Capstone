<?php

namespace app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjual extends Model
{
    use HasFactory;

    protected $table = 'tb_penjual';
    protected $primaryKey = 'id_penjual';

    protected $fillable = [
        'id_user',
        'nik',
        'nama_toko',
        'kategori_game',
        'deskripsi',
        'no_telp_wa',
        'no_ewallet',
        'nama_ewallet',
        'metode_pencairan',
        'logo_toko',
        'foto_ktp',
        'foto_selfie_ktp',
        'foto_kk',
        'status_pengajuan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
