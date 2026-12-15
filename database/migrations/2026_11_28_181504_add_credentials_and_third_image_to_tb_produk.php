
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_produk', function (Blueprint $table) {
            // Email dan password akun game
            $table->text('email_akun')->nullable();
            $table->text('password_akun')->nullable();

            // Gambar produk ketiga
            $table->string('gambar_3')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tb_produk', function (Blueprint $table) {
            $table->dropColumn([
                'email_akun',
                'password_akun',
                'gambar_3'
            ]);
        });
    }
};
