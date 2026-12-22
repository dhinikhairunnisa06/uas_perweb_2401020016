<?php

namespace Tests\Feature;

use App\Models\Kendaraan;
use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PaketBTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $p1;
    private User $p2;
    private Kendaraan $kd02;
    private Permintaan $pj01;
    private Permintaan $pj02;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->akun('admin', 'admin');
        $this->p1 = $this->akun('pemohon_1', 'pemohon');
        $this->p2 = $this->akun('pemohon_2', 'pemohon');

        $kd01 = Kendaraan::create(['kode' => 'KD01', 'nama' => 'Minibus Kampus']);
        $this->kd02 = Kendaraan::create(['kode' => 'KD02', 'nama' => 'Mobil Bak']);

        $this->pj01 = $this->permintaan('PJ01', $this->p1, $kd01);
        $this->pj02 = $this->permintaan('PJ02', $this->p2, $this->kd02);
    }

    private function akun(string $nama, string $role): User
    {
        return User::forceCreate([
            'name' => $nama,
            'email' => "$nama@example.test",
            'password' => Hash::make('password'),
            'role' => $role,
        ]);
    }

    private function permintaan(string $kode, User $user, Kendaraan $k): Permintaan
    {
        return Permintaan::forceCreate([
            'kode' => $kode,
            'user_id' => $user->id,
            'kendaraan_id' => $k->id,
            'catatan' => 'Data awal',
            'status' => 'menunggu',
        ]);
    }

    public function test_1_pemohon_membuat_permintaan(): void
    {
        $this->actingAs($this->p1)->post('/permintaan', [
            'kendaraan_id' => $this->kd02->id,
            'catatan' => 'Angkut peralatan laboratorium',
            'user_id' => $this->p2->id,
            'status' => 'disetujui',
        ])->assertRedirect('/permintaan');

        $this->assertDatabaseHas('permintaans', [
            'user_id' => $this->p1->id,
            'catatan' => 'Angkut peralatan laboratorium',
            'status' => 'menunggu',
        ]);

        $this->actingAs($this->p1)->get('/permintaan')
            ->assertSee('PJ01')
            ->assertDontSee('PJ02');
    }

    public function test_2_admin_memutuskan(): void
    {
        $this->actingAs($this->admin)->get('/permintaan')->assertSee('PJ01')->assertSee('PJ02');

        $this->actingAs($this->admin)->patch("/permintaan/{$this->pj01->id}/putusan", [
            'status' => 'disetujui', 'catatan_admin' => 'Silakan',
        ])->assertRedirect();

        $this->actingAs($this->admin)->patch("/permintaan/{$this->pj02->id}/putusan", [
            'status' => 'ditolak', 'catatan_admin' => '<script>alert(1)</script>',
        ])->assertRedirect();

        $this->assertDatabaseHas('permintaans', ['id' => $this->pj01->id, 'status' => 'disetujui', 'catatan_admin' => 'Silakan']);
        $this->assertDatabaseHas('permintaans', ['id' => $this->pj02->id, 'status' => 'ditolak']);

        $this->actingAs($this->p2)->get("/permintaan/{$this->pj02->id}")
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_3_detail_milik_orang_lain_ditolak(): void
    {
        $this->actingAs($this->p1)->get("/permintaan/{$this->pj02->id}")->assertForbidden();
    }

    public function test_4_pemohon_tidak_bisa_menyetujui(): void
    {
        $this->actingAs($this->p1)->patch("/permintaan/{$this->pj01->id}/putusan", [
            'status' => 'disetujui', 'catatan_admin' => 'coba',
        ])->assertForbidden();

        $this->assertSame('menunggu', $this->pj01->fresh()->status);
    }

    public function test_5_input_tidak_valid(): void
    {
        $this->actingAs($this->p1)->post('/permintaan', ['kendaraan_id' => 999, 'catatan' => 'x'])
            ->assertSessionHasErrors('kendaraan_id');

        $this->actingAs($this->p1)->post('/permintaan', ['kendaraan_id' => $this->kd02->id, 'catatan' => ''])
            ->assertSessionHasErrors('catatan');

        $this->assertDatabaseCount('permintaans', 2);
    }

    public function test_6_batal_dan_putusan_ulang(): void
    {
        $baru = $this->permintaan('PJ03', $this->p1, $this->kd02);

        $this->actingAs($this->p1)->patch("/permintaan/{$baru->id}/batal")->assertRedirect();
        $this->assertSame('dibatalkan', $baru->fresh()->status);

        $this->actingAs($this->admin)->patch("/permintaan/{$this->pj01->id}/putusan", [
            'status' => 'disetujui', 'catatan_admin' => 'ok',
        ]);

        $this->actingAs($this->admin)->patch("/permintaan/{$this->pj01->id}/putusan", [
            'status' => 'ditolak', 'catatan_admin' => 'ulang',
        ])->assertStatus(409);

        $this->assertSame('disetujui', $this->pj01->fresh()->status);
    }
}