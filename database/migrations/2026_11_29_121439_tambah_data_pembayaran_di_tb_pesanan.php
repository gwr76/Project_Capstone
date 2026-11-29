<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_pesanan', function (Blueprint $table) {
            if (!Schema::hasColumn('tb_pesanan', 'nama_pengirim')) {
                $table->string('nama_pengirim', 100)->nullable();
            }
            if (!Schema::hasColumn('tb_pesanan', 'email_penerima')) {
                $table->string('email_penerima', 255)->nullable();
            }
        });
    }

    public function down(): void
    {
        //
    }
};