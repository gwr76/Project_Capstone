<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::table('tb_pesanan', function (Blueprint $table) {
        $table->string('status_login', 20)
            ->default('Menunggu')
            ->after('status_pesanan');
    });
}

public function down(): void
{
    Schema::table('tb_pesanan', function (Blueprint $table) {
        $table->dropColumn('status_login');
    });
}
};
