<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah kolom nama_produk, gambar, gambar_2, dan perbaiki enum status di tb_produk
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

        DB::statement("ALTER TABLE tb_produk MODIFY COLUMN status ENUM('Tersedia', 'Menunggu Validasi', 'Dipesan', 'Terjual', 'Ditolak') DEFAULT 'Menunggu Validasi'");

        // 2. Perbaiki enum status_pesanan di tb_pesanan agar mendukung status 'Selesai'
        DB::statement("ALTER TABLE tb_pesanan MODIFY COLUMN status_pesanan ENUM('Menunggu Pembayaran', 'Diproses', 'Selesai', 'Dibatalkan') DEFAULT 'Menunggu Pembayaran'");

        // 3. Tambah kolom id_pesanan & metode_pembayaran di tb_transaksi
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