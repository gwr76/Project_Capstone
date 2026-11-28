<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. tb_produk: tambah nama_produk, gambar, gambar_2
        Schema::table('tb_produk', function (Blueprint $table) {
            if (!Schema::hasColumn('tb_produk', 'nama_produk')) {
                $table->string('nama_produk')->nullable()->after('id_kategori');
            }
            if (!Schema::hasColumn('tb_produk', 'gambar')) {
                $table->string('gambar')->nullable()->after('detail_akun');
            }
            if (!Schema::hasColumn('tb_produk', 'gambar_2')) {
                $table->string('gambar_2')->nullable()->after('gambar');
            }
        });

        DB::statement("ALTER TABLE tb_produk MODIFY COLUMN status ENUM('Tersedia', 'Menunggu Validasi', 'Dipesan', 'Terjual', 'Ditolak') NOT NULL DEFAULT 'Menunggu Validasi'");

        // 2. tb_pesanan: tambah status 'Selesai'
        DB::statement("ALTER TABLE tb_pesanan MODIFY COLUMN status_pesanan ENUM('Menunggu Pembayaran', 'Diproses', 'Selesai', 'Dibatalkan') NOT NULL DEFAULT 'Menunggu Pembayaran'");

        // 3. tb_transaksi: tambah id_pesanan dan metode_pembayaran
        Schema::table('tb_transaksi', function (Blueprint $table) {
            if (!Schema::hasColumn('tb_transaksi', 'id_pesanan')) {
                $table->unsignedBigInteger('id_pesanan')->nullable()->after('id_transaksi');
                $table->foreign('id_pesanan')->references('id_pesanan')->on('tb_pesanan')->onDelete('cascade');
            }
            if (!Schema::hasColumn('tb_transaksi', 'metode_pembayaran')) {
                $table->string('metode_pembayaran')->default('QRIS / E-Wallet')->after('bukti_pembayaran');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tb_transaksi', function (Blueprint $table) {
            if (Schema::hasColumn('tb_transaksi', 'id_pesanan')) {
                $table->dropForeign(['id_pesanan']);
                $table->dropColumn('id_pesanan');
            }
            if (Schema::hasColumn('tb_transaksi', 'metode_pembayaran')) {
                $table->dropColumn('metode_pembayaran');
            }
        });

        Schema::table('tb_produk', function (Blueprint $table) {
            $table->dropColumn(['nama_produk', 'gambar', 'gambar_2']);
        });
    }
};