<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjual extends Model {
    protected $table      = 'tb_penjual';
    protected $primaryKey = 'id_penjual';

    protected $fillable = [
        'id_user', 'nik', 'nama_toko', 'kategori_game', 'deskripsi',
        'no_telp_wa', 'metode_pencairan', 'no_ewallet', 'nama_ewallet',
        'logo_toko', 'foto_ktp', 'foto_selfie_ktp', 'foto_kk',
        'status_pengajuan', 'disetujui_at',
    ];

    protected $casts = [
        'disetujui_at' => 'datetime',
    ];

    public function user() {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}