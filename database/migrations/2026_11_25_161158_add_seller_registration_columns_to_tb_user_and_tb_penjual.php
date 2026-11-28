
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Menambahkan username ke tabel tb_user
        Schema::table('tb_user', function (Blueprint $table) {
            $table->string('username', 50)
                  ->nullable()
                  ->unique();
        });

        // Menambahkan informasi toko dan dokumen penjual
        Schema::table('tb_penjual', function (Blueprint $table) {
            $table->string('kategori_game')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('metode_pencairan', 50)->nullable();
            $table->string('logo_toko')->nullable();
            $table->string('foto_selfie_ktp')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tb_penjual', function (Blueprint $table) {
            $table->dropColumn([
                'kategori_game',
                'deskripsi',
                'metode_pencairan',
                'logo_toko',
                'foto_selfie_ktp',
            ]);
        });

        Schema::table('tb_user', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn('username');
        });
    }
};
