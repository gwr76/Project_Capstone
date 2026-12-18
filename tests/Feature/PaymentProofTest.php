<?php

namespace Tests\Feature;

use App\Models\Pesanan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentProofTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        if (!extension_loaded('pdo_sqlite')) {
            $this->markTestSkipped('Pengujian pembayaran memerlukan pdo_sqlite.');
        }

        config([
            'database.default' => 'proof_test',
            'database.connections.proof_test' => ['driver' => 'sqlite', 'database' => ':memory:'],
        ]);
        DB::statement('CREATE TABLE tb_produk (id_akungame INTEGER PRIMARY KEY, id_penjual INTEGER,
            harga INTEGER, status TEXT, created_at TEXT, updated_at TEXT)');
        DB::statement('CREATE TABLE tb_pesanan (id_pesanan INTEGER PRIMARY KEY, id_pembeli INTEGER,
            id_akungame INTEGER, total_harga INTEGER, status_pesanan TEXT, nama_pengirim TEXT,
            email_penerima TEXT, created_at TEXT, updated_at TEXT)');
        DB::statement('CREATE TABLE tb_transaksi (id_transaksi INTEGER PRIMARY KEY, id_pesanan INTEGER,
            bukti_pembayaran TEXT, status_transaksi TEXT, created_at TEXT, updated_at TEXT)');
        DB::table('tb_produk')->insert([
            'id_akungame' => 12, 'id_penjual' => 2, 'harga' => 19000, 'status' => 'Tersedia',
        ]);
        Storage::fake('local');
        // Tidak ada direktori publik yang dapat dipakai untuk menulis file.
        $this->app->usePublicPath(__FILE__);
        $this->actingAs((new User)->forceFill(['id_user' => 1, 'role' => 'pembeli']));
    }

    private function checkout()
    {
        return $this->post('/pembayaran', [
            'id_akungame' => 12,
            'nama_pengirim' => 'Pembeli Uji',
            'email_penerima' => 'uji@gmail.com',
            'bukti_pembayaran' => UploadedFile::fake()->image('transfer.png'),
        ], ['Accept' => 'application/json']);
    }

    public function test_checkout_stores_proof_privately_and_only_admin_can_view_it(): void
    {
        $this->checkout()->assertCreated()->assertJsonPath('success', true);
        $transaction = Transaksi::firstOrFail();
        $path = $transaction->bukti_pembayaran;
        $this->assertStringStartsWith('bukti-pembayaran/', $path);
        Storage::disk('local')->assertExists($path);
        $this->assertSame('Dipesan', DB::table('tb_produk')->value('status'));

        $url = route('admin.transaksi.bukti', $transaction);
        $this->get($url)->assertForbidden();
        $this->actingAs((new User)->forceFill(['id_user' => 3, 'role' => 'admin']));
        $response = $this->get($url)->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->assertTrue($response->headers->hasCacheControlDirective('no-store'));
        $this->assertSame(Storage::disk('local')->get($path), $response->streamedContent());

        $order = Pesanan::firstOrFail()->setRelation('pembeli', null)->setRelation('produk', null)
            ->setRelation('transaksi', $transaction);
        $this->view('dashboard_admin.admin_detailpesanan', ['order' => $order, 'toko' => null])
            ->assertSee($url, false);
        $transaction->bukti_pembayaran = 'uploads/pembayaran/legacy.jpg';
        $this->view('dashboard_admin.admin_detailpesanan', ['order' => $order, 'toko' => null])
            ->assertSee(asset('uploads/pembayaran/legacy.jpg'), false);
    }

    public function test_unavailable_product_and_failed_transaction_leave_no_extra_file(): void
    {
        Log::spy();
        $this->checkout()->assertCreated();
        $proof = Transaksi::firstOrFail()->bukti_pembayaran;
        $this->checkout()->assertStatus(409);
        DB::table('tb_produk')->update(['status' => 'Tersedia']);
        DB::statement("CREATE TRIGGER fail_insert BEFORE INSERT ON tb_transaksi BEGIN SELECT RAISE(ABORT, 'test'); END");
        $response = $this->checkout()->assertStatus(500);
        $this->assertStringStartsWith('DB-', $response->json('reference'));
        $this->assertSame([$proof], Storage::disk('local')->allFiles());
        $this->assertDatabaseCount('tb_pesanan', 1);
    }

    public function test_storage_failure_does_not_reserve_the_product(): void
    {
        Log::spy();
        Storage::disk('local')->put('bukti-pembayaran', 'directory blocked');
        $response = $this->checkout()->assertStatus(500);
        $this->assertStringStartsWith('FILE-', $response->json('reference'));
        $this->assertDatabaseCount('tb_pesanan', 0);
        $this->assertSame('Tersedia', DB::table('tb_produk')->value('status'));
    }

    public function test_payment_api_also_uses_private_storage(): void
    {
        $id = DB::table('tb_pesanan')->insertGetId([
            'id_pembeli' => 1, 'id_akungame' => 12, 'status_pesanan' => 'Menunggu Pembayaran',
        ]);
        $this->post("/api/v3/pesanan/$id/bayar", [
            'bukti_pembayaran' => UploadedFile::fake()->image('transfer.jpg'),
        ], ['Accept' => 'application/json'])->assertOk();
        Storage::disk('local')->assertExists(Transaksi::firstOrFail()->bukti_pembayaran);
        $this->assertSame('Diproses', Pesanan::firstOrFail()->status_pesanan);
    }
}
