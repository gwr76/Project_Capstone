<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_penjual', function (Blueprint $table) {
            if (!Schema::hasColumn('tb_penjual', 'disetujui_at')) {
                $table->timestamp('disetujui_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        //
    }
};