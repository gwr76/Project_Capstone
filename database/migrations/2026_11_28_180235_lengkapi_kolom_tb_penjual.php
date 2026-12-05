<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $kolom = [
            'nik'              => fn (Blueprint $t) => $t->string('nik', 16)->nullable(),
            'nama_toko'        => fn (Blueprint $t) => $t->string('nama_toko', 255)->nullable(),
            'kategori_game'    => fn (Blueprint $t) => $t->string('kategori_game')->nullable(),
            'deskripsi'        => fn (Blueprint $t) => $t->text('deskripsi')->nullable(),
            'no_telp_wa'       => fn (Blueprint $t) => $t->string('no_telp_wa', 20)->nullable(),
            'metode_pencairan' => fn (Blueprint $t) => $t->string('metode_pencairan', 50)->nullable(),
            'no_ewallet'       => fn (Blueprint $t) => $t->string('no_ewallet', 30)->nullable(),
            'nama_ewallet'     => fn (Blueprint $t) => $t->string('nama_ewallet', 255)->nullable(),
            'logo_toko'        => fn (Blueprint $t) => $t->string('logo_toko')->nullable(),
            'foto_ktp'         => fn (Blueprint $t) => $t->string('foto_ktp')->nullable(),
            'foto_selfie_ktp'  => fn (Blueprint $t) => $t->string('foto_selfie_ktp')->nullable(),
            'foto_kk'          => fn (Blueprint $t) => $t->string('foto_kk')->nullable(),
            'status_pengajuan' => fn (Blueprint $t) => $t->string('status_pengajuan', 50)->default('Menunggu Validasi'),
            'created_at'       => fn (Blueprint $t) => $t->timestamp('created_at')->nullable(),
            'updated_at'       => fn (Blueprint $t) => $t->timestamp('updated_at')->nullable(),
        ];

        foreach ($kolom as $nama => $definisi) {
            if (!Schema::hasColumn('tb_penjual', $nama)) {
                Schema::table('tb_penjual', function (Blueprint $table) use ($definisi) {
                    $definisi($table);
                });
            }
        }
    }

    public function down(): void
    {
        //
    }
};