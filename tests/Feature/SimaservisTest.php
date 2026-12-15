<?php

namespace Tests\Feature;

use App\Models\Pelanggan;
use App\Models\SukuCadang;
use App\Models\TiketServis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SimaservisTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function user(string $username): User
    {
        return User::where('username', $username)->firstOrFail();
    }

    private function tiketBaru(string $status = 'Diterima', ?string $teknisi = 'teknisi1'): TiketServis
    {
        return TiketServis::create([
            'no_tiket' => TiketServis::buatNoTiket(),
            'pelanggan_id' => Pelanggan::firstOrFail()->id,
            'teknisi_id' => $teknisi ? $this->user($teknisi)->id : null,
            'jenis_perangkat' => 'Laptop',
            'merek' => 'Asus',
            'keluhan' => 'Tidak bisa menyala',
            'status' => $status,
            'biaya_jasa' => 50000,
            'tgl_masuk' => now(),
        ]);
    }

    public function test_login_benar_dan_salah(): void
    {
        $this->post('/login', ['username' => 'admin', 'password' => 'salah'])->assertSessionHasErrors();
        $this->assertGuest();
        $this->post('/login', ['username' => 'admin', 'password' => 'admin1'])->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_halaman_utama_dan_dashboard(): void
    {
        $this->get('/')->assertOk();
        $this->get('/dashboard')->assertRedirect('/login');
        foreach (['admin', 'teknisi1', 'pemilik'] as $u) {
            $this->actingAs($this->user($u))->get('/dashboard')->assertOk();
        }
    }

    public function test_hak_akses_per_peran(): void
    {
        $this->actingAs($this->user('teknisi1'));
        foreach (['/pengguna', '/pelanggan', '/suku-cadang', '/tiket/create', '/laporan'] as $url) {
            $this->get($url)->assertForbidden();
        }
        $this->actingAs($this->user('pemilik'))->get('/pelanggan')->assertForbidden();
        $this->get('/laporan')->assertOk();
    }

    public function test_semua_halaman_admin_terbuka(): void
    {
        $this->actingAs($this->user('admin'));
        $id = TiketServis::firstOrFail()->id;
        foreach (['/pengguna', '/pengguna/create', '/pelanggan', '/pelanggan/create', '/suku-cadang',
            '/suku-cadang/create', '/tiket', '/tiket/create', "/tiket/$id", "/tiket/$id/nota",
            '/laporan', '/laporan/cetak', '/laporan/excel'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_nomor_tiket_otomatis_berurutan(): void
    {
        $a = $this->tiketBaru();
        $b = $this->tiketBaru();
        $this->assertMatchesRegularExpression('/^TFX-\d{8}-\d{3}$/', $a->no_tiket);
        $this->assertSame((int) substr($a->no_tiket, -3) + 1, (int) substr($b->no_tiket, -3));
    }

    public function test_status_tidak_boleh_melompat(): void
    {
        $tiket = $this->tiketBaru();
        $this->actingAs($this->user('admin'));
        $this->post("/tiket/{$tiket->id}/status", ['status' => 'Dalam perbaikan'])->assertSessionHasErrors('status');
        $this->post("/tiket/{$tiket->id}/status", ['status' => 'Diagnosa'])->assertSessionHasNoErrors();
        $this->assertSame('Diagnosa', $tiket->fresh()->status);
    }

    public function test_stok_berkurang_dan_kembali(): void
    {
        $tiket = $this->tiketBaru('Dalam perbaikan');
        $part = SukuCadang::where('stok', '>', 2)->firstOrFail();
        $awal = $part->stok;
        $this->actingAs($this->user('teknisi1'));

        $this->post("/tiket/{$tiket->id}/part", ['part_id' => $part->id, 'jumlah' => 2]);
        $this->assertSame($awal - 2, $part->fresh()->stok);

        $this->delete("/tiket/{$tiket->id}/part/{$tiket->pemakaian()->first()->id}");
        $this->assertSame($awal, $part->fresh()->stok);
    }

    public function test_pembayaran_satu_kali_dan_status_diambil(): void
    {
        $tiket = $this->tiketBaru('Selesai - siap diambil');
        $this->actingAs($this->user('admin'));
        $this->post("/tiket/{$tiket->id}/bayar", ['metode' => 'Tunai'])->assertRedirect();
        $this->post("/tiket/{$tiket->id}/bayar", ['metode' => 'Tunai']);
        $this->assertSame('Diambil', $tiket->fresh()->status);
        $this->assertDatabaseCount('pembayaran', \App\Models\Pembayaran::count());
        $this->assertSame(1, $tiket->pembayaran()->count());
    }

    public function test_api_cek_status_tanpa_data_pribadi(): void
    {
        $tiket = $this->tiketBaru();
        $this->getJson('/api/tiket/' . strtolower($tiket->no_tiket))
            ->assertOk()
            ->assertJsonPath('data.status', 'Diterima')
            ->assertJsonMissingPath('data.pelanggan');
        $this->getJson('/api/tiket/TFX-00000000-999')->assertNotFound();
        $this->getJson('/api/suku-cadang')->assertOk()->assertJsonCount(SukuCadang::count(), 'data');
    }

    public function test_api_ubah_status_butuh_token(): void
    {
        $tiket = $this->tiketBaru();
        $url = "/api/tiket/{$tiket->id}/status";
        $this->postJson($url, ['status' => 'Diagnosa'])->assertUnauthorized();

        $token = $this->postJson('/api/login', ['username' => 'teknisi1', 'password' => 'password'])
            ->assertOk()->json('token');
        $this->withToken($token)->postJson($url, ['status' => 'Dalam perbaikan'])->assertStatus(422);
        $this->withToken($token)->postJson($url, ['status' => 'Diagnosa'])->assertOk();
    }

    public function test_teknisi_tidak_bisa_membuka_tiket_orang_lain(): void
    {
        $tiket = $this->tiketBaru('Diagnosa', 'teknisi2');
        $this->actingAs($this->user('teknisi1'))->get("/tiket/{$tiket->id}")->assertForbidden();
    }

    public function test_input_tidak_valid_ditolak(): void
    {
        $this->actingAs($this->user('admin'));
        $this->post('/pelanggan', ['nama' => 'Uji', 'no_hp' => '123'])->assertSessionHasErrors('no_hp');
        $this->post('/tiket', [])->assertSessionHasErrors(['pelanggan_id', 'keluhan']);
    }
}
