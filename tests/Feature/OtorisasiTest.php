<?php

namespace Tests\Feature;

use App\Enums\StatusPermohonan as S;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OtorisasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Notification::fake();
    }

    /** BB-15 */
    public function test_dosen_tidak_bisa_melihat_permohonan_dosen_lain(): void
    {
        $pemilik = User::factory()->create();
        $lain = User::factory()->create();
        $p = $this->permohonan($pemilik);

        $this->actingAs($lain)->get("/dosen/permohonan/{$p->id}")->assertForbidden();
        $this->actingAs($lain)->get("/berkas/proposal/{$p->id}")->assertForbidden();
        $this->actingAs($lain)->get("/dosen/permohonan/{$p->id}/surat")->assertForbidden();
        $this->actingAs($lain)->delete("/dosen/permohonan/{$p->id}")->assertForbidden();
        $this->actingAs($pemilik)->get("/dosen/permohonan/{$p->id}")->assertOk();
    }

    /** BB-16 */
    public function test_dosen_tidak_bisa_mengakses_rute_admin_dan_pimpinan(): void
    {
        $dosen = User::factory()->create();
        foreach (['/admin/dasbor', '/admin/verifikasi', '/admin/pengguna', '/admin/laporan', '/pimpinan/dasbor', '/pimpinan/persetujuan'] as $url) {
            $this->actingAs($dosen)->get($url)->assertForbidden();
        }
    }

    public function test_admin_tidak_bisa_memutuskan_dan_pimpinan_tidak_bisa_memverifikasi(): void
    {
        $admin = User::factory()->admin()->create();
        $pimpinan = User::factory()->pimpinan()->create();
        $p = $this->permohonan(User::factory()->create(), S::Diverifikasi);

        $this->actingAs($admin)->post("/pimpinan/persetujuan/{$p->id}/setujui")->assertForbidden();
        $this->actingAs($pimpinan)->post("/admin/verifikasi/{$p->id}/teruskan")->assertForbidden();
        $this->assertSame(S::Diverifikasi, $p->fresh()->status);
    }

    public function test_tamu_diarahkan_ke_halaman_masuk(): void
    {
        $this->get('/dosen/dasbor')->assertRedirect('/masuk');
        $this->get('/admin/dasbor')->assertRedirect('/masuk');
    }

    public function test_admin_tidak_bisa_menonaktifkan_diri_atau_admin_terakhir(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->post("/admin/pengguna/{$admin->id}/status")->assertSessionHas('galat');
        $this->assertTrue($admin->fresh()->aktif);
        $this->actingAs($admin)->delete("/admin/pengguna/{$admin->id}")->assertSessionHas('galat');
        $this->assertModelExists($admin);
    }

    public function test_akun_dinonaktifkan_dikeluarkan_dari_sesi(): void
    {
        $dosen = User::factory()->create();
        $this->actingAs($dosen)->get('/dosen/dasbor')->assertOk();
        $dosen->forceFill(['aktif' => false])->save();
        $this->actingAs($dosen->fresh())->get('/dosen/dasbor')->assertRedirect('/masuk');
    }
}
