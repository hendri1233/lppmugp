<?php

namespace Tests\Feature;

use App\Enums\StatusPermohonan as S;
use App\Models\SusResponden;
use App\Models\User;
use App\Services\SuratService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LaporanDanAdminTest extends TestCase
{
    use RefreshDatabase;

    /** BB-18 */
    public function test_ekspor_laporan_pdf_excel_dan_cetak_sesuai_filter(): void
    {
        Storage::fake('local');
        Notification::fake();
        $admin = User::factory()->admin()->create();
        $pimpinan = User::factory()->pimpinan()->create();
        $dosen = User::factory()->create();

        $a = $this->permohonan($dosen, S::Disetujui);
        app(SuratService::class)->terbitkan($a, $admin, Carbon::parse('2026-11-10'));
        $b = $this->permohonan($dosen, S::Disetujui);
        $b->update(['judul_kegiatan' => 'Judul Di Luar Rentang Filter']);
        app(SuratService::class)->terbitkan($b, $admin, Carbon::parse('2026-01-10'));

        $filter = '?dari=2026-11-01&sampai=2026-11-30&status=terbit';

        $this->actingAs($admin)->get('/admin/laporan'.$filter)->assertOk()
            ->assertSee($a->judul_kegiatan)->assertDontSee('Judul Di Luar Rentang Filter');

        $this->actingAs($admin)->get('/admin/laporan/pdf'.$filter)->assertOk()->assertHeader('content-type', 'application/pdf');
        $excel = $this->actingAs($admin)->get('/admin/laporan/excel'.$filter);
        $excel->assertOk();
        $this->assertStringContainsString('spreadsheetml', $excel->headers->get('content-type'));
        $this->actingAs($pimpinan)->get('/pimpinan/laporan/cetak'.$filter)->assertOk()
            ->assertSee($a->judul_kegiatan)->assertDontSee('Judul Di Luar Rentang Filter');
    }

    public function test_admin_tambah_pengguna_dosen_dengan_validasi(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/pengguna', [
            'nama_lengkap' => 'Dosen Baru, M.Kom.', 'role' => 'dosen', 'username' => '0199019901', 'nidn' => '0199019901',
            'email' => 'baru@ugp.ac.id', 'password' => 'lemah', 'password_confirmation' => 'lemah',
        ])->assertSessionHasErrors('password');

        $this->actingAs($admin)->post('/admin/pengguna', [
            'nama_lengkap' => 'Dosen Baru, M.Kom.', 'role' => 'dosen', 'username' => '0199019901', 'nidn' => '0199019901',
            'email' => 'baru@ugp.ac.id', 'password' => 'Sandi12345', 'password_confirmation' => 'Sandi12345', 'aktif' => 1,
        ])->assertRedirect('/admin/pengguna');

        $this->post('/keluar');
        $this->post('/masuk', ['username' => '0199019901', 'password' => 'Sandi12345'])->assertRedirect('/dosen/dasbor');
    }

    public function test_skor_sus_dihitung_benar(): void
    {
        // Jawaban ideal: ganjil 5, genap 1 => 100
        $this->assertSame(100.0, SusResponden::hitungSkor([1 => 5, 1, 5, 1, 5, 1, 5, 1, 5, 1]));
        // Semua netral (3) => 50
        $this->assertSame(50.0, SusResponden::hitungSkor(array_combine(range(1, 10), array_fill(0, 10, 3))));

        $dosen = User::factory()->create();
        $data = [];
        foreach (range(1, 10) as $i) {
            $data["q{$i}"] = $i % 2 ? 4 : 2;
        }
        $this->actingAs($dosen)->post('/kuesioner-sus', $data)->assertRedirect();
        $this->assertSame(75.0, SusResponden::query()->firstOrFail()->skor);
    }
}
