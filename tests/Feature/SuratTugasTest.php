<?php

namespace Tests\Feature;

use App\Enums\StatusPermohonan as S;
use App\Models\SuratTugas;
use App\Models\User;
use App\Services\SuratService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SuratTugasTest extends TestCase
{
    use RefreshDatabase;

    private User $dosen;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Notification::fake();
        $this->dosen = User::factory()->create();
        $this->admin = User::factory()->admin()->create();
        User::factory()->pimpinan()->create();
    }

    /** BB-12 */
    public function test_admin_terbitkan_surat_nomor_otomatis_pdf_dan_qr(): void
    {
        $p = $this->permohonan($this->dosen, S::Disetujui);

        $this->actingAs($this->admin)->post("/admin/surat/terbitkan/{$p->id}", [
            'nomor_surat' => 'abaikan', 'nomor_diubah' => 0, 'tanggal_terbit' => '2026-11-20',
        ])->assertRedirect("/admin/surat/sukses/{$p->id}");

        $s = SuratTugas::query()->firstOrFail();
        $this->assertSame('001/LPPM-UGP/ST/XI/2026', $s->nomor_surat);
        $this->assertMatchesRegularExpression('/^[a-f0-9]{32}$/', $s->kode_verifikasi);
        Storage::disk('local')->assertExists($s->file_surat);
        $this->assertStringStartsWith('%PDF', Storage::disk('local')->get($s->file_surat));
        $this->assertDatabaseHas('notifikasi', ['id_user' => $this->dosen->id, 'judul' => 'Surat tugas telah terbit']);
    }

    /** BB-13 */
    public function test_terbitkan_dua_kali_tidak_membuat_ganda(): void
    {
        $p = $this->permohonan($this->dosen, S::Disetujui);
        $data = ['nomor_surat' => 'x', 'nomor_diubah' => 0, 'tanggal_terbit' => '2026-11-20'];

        $this->actingAs($this->admin)->post("/admin/surat/terbitkan/{$p->id}", $data);
        $this->actingAs($this->admin)->post("/admin/surat/terbitkan/{$p->id}", $data);

        $this->assertSame(1, SuratTugas::query()->count());
        $this->actingAs($this->admin)->get("/admin/surat/terbitkan/{$p->id}")->assertRedirect("/admin/surat/sukses/{$p->id}");
    }

    public function test_nomor_berurutan_unik_dan_reset_tiap_tahun(): void
    {
        $layanan = app(SuratService::class);
        $nomor = [];
        foreach (['2026-11-01', '2026-11-02', '2026-12-05', '2027-01-03'] as $tgl) {
            $p = $this->permohonan($this->dosen, S::Disetujui);
            $nomor[] = $layanan->terbitkan($p, $this->admin, Carbon::parse($tgl))->nomor_surat;
        }

        $this->assertSame([
            '001/LPPM-UGP/ST/XI/2026',
            '002/LPPM-UGP/ST/XI/2026',
            '003/LPPM-UGP/ST/XII/2026',
            '001/LPPM-UGP/ST/I/2027',
        ], $nomor);
    }

    public function test_nomor_manual_yang_sudah_dipakai_ditolak(): void
    {
        $layanan = app(SuratService::class);
        $a = $this->permohonan($this->dosen, S::Disetujui);
        $layanan->terbitkan($a, $this->admin, Carbon::parse('2026-11-20'), '010/LPPM-UGP/ST/XI/2026');

        $b = $this->permohonan($this->dosen, S::Disetujui);
        $this->actingAs($this->admin)->post("/admin/surat/terbitkan/{$b->id}", [
            'nomor_surat' => '010/LPPM-UGP/ST/XI/2026', 'nomor_diubah' => 1, 'tanggal_terbit' => '2026-11-20',
        ])->assertSessionHas('galat');
        $this->assertSame(1, SuratTugas::query()->count());

        // Nomor otomatis berikutnya melanjutkan setelah nomor manual
        $this->assertSame('011/LPPM-UGP/ST/XI/2026', $layanan->terbitkan($b, $this->admin, Carbon::parse('2026-11-20'))->nomor_surat);
    }

    public function test_surat_tidak_bisa_terbit_sebelum_disetujui(): void
    {
        $p = $this->permohonan($this->dosen, S::Diverifikasi);
        $this->actingAs($this->admin)->get("/admin/surat/terbitkan/{$p->id}")->assertRedirect();
        $this->actingAs($this->admin)->post("/admin/surat/terbitkan/{$p->id}", ['nomor_surat' => 'x', 'tanggal_terbit' => '2026-11-20'])
            ->assertSessionHas('galat');
        $this->assertSame(0, SuratTugas::query()->count());
    }

    /** BB-14 & BB-17 */
    public function test_dosen_unduh_surat_dan_verifikasi_publik_sah(): void
    {
        $p = $this->permohonan($this->dosen, S::Disetujui);
        $s = app(SuratService::class)->terbitkan($p, $this->admin, Carbon::parse('2026-11-20'));

        $this->actingAs($this->dosen)->get("/dosen/permohonan/{$p->id}/surat")
            ->assertOk()->assertHeader('content-type', 'application/pdf');

        auth()->logout();
        $this->get("/verifikasi/{$s->kode_verifikasi}")->assertOk()->assertSee('Dokumen SAH')->assertSee($s->nomor_surat);
        $this->get('/verifikasi/'.str_repeat('a', 32))->assertNotFound()->assertSee('Dokumen tidak ditemukan');
    }

    public function test_pratinjau_surat_menghasilkan_pdf(): void
    {
        $p = $this->permohonan($this->dosen, S::Disetujui);
        $this->actingAs($this->admin)->get("/admin/surat/pratinjau/{$p->id}?tanggal=2026-11-20")
            ->assertOk()->assertHeader('content-type', 'application/pdf');
    }
}
