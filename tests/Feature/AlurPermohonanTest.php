<?php

namespace Tests\Feature;

use App\Enums\StatusPermohonan as S;
use App\Models\Notifikasi;
use App\Models\Permohonan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AlurPermohonanTest extends TestCase
{
    use RefreshDatabase;

    private User $dosen;
    private User $admin;
    private User $pimpinan;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Notification::fake();
        $this->dosen = User::factory()->create();
        $this->admin = User::factory()->admin()->create();
        $this->pimpinan = User::factory()->pimpinan()->create();
    }

    /** BB-03 */
    public function test_dosen_kirim_form_lengkap_status_diajukan_dan_admin_dinotifikasi(): void
    {
        $this->actingAs($this->dosen)
            ->post('/dosen/permohonan', $this->dataKegiatan() + ['proposal' => $this->pdf(), 'aksi' => 'kirim'])
            ->assertRedirect()
            ->assertSessionHas('sukses', 'Permohonan berhasil dikirim.');

        $p = Permohonan::query()->firstOrFail();
        $this->assertSame(S::Diajukan, $p->status);
        $this->assertMatchesRegularExpression('/^PMH-\d{4}-0001$/', $p->kode_permohonan);
        Storage::disk('local')->assertExists($p->file_proposal);
        $this->assertDatabaseHas('notifikasi', ['id_user' => $this->admin->id, 'judul' => 'Permohonan baru']);
        $this->assertDatabaseHas('riwayat_status', ['id_permohonan' => $p->id, 'status_baru' => 'diajukan']);
    }

    public function test_simpan_draf_tanpa_berkas(): void
    {
        $this->actingAs($this->dosen)->post('/dosen/permohonan', $this->dataKegiatan() + ['aksi' => 'draf'])->assertRedirect();
        $this->assertSame(S::Draft, Permohonan::query()->firstOrFail()->status);
        $this->assertSame(0, Notifikasi::query()->where('id_user', $this->admin->id)->count());
    }

    /** BB-04 */
    public function test_berkas_bukan_pdf_atau_lebih_5mb_ditolak(): void
    {
        $pesan = 'Berkas harus berformat PDF dan berukuran maksimal 5 MB.';

        $this->actingAs($this->dosen)
            ->post('/dosen/permohonan', $this->dataKegiatan() + ['proposal' => \Illuminate\Http\UploadedFile::fake()->create('a.docx', 20, 'application/msword')])
            ->assertSessionHasErrors(['proposal' => $pesan]);

        $this->actingAs($this->dosen)
            ->post('/dosen/permohonan', $this->dataKegiatan() + ['proposal' => $this->pdf('besar.pdf', 6000)])
            ->assertSessionHasErrors(['proposal' => $pesan]);

        $this->assertSame(0, Permohonan::query()->count());
    }

    /** BB-05 */
    public function test_tanggal_selesai_sebelum_mulai_ditolak(): void
    {
        $this->actingAs($this->dosen)
            ->post('/dosen/permohonan', $this->dataKegiatan(['tgl_mulai' => '2026-12-10', 'tgl_selesai' => '2026-12-01']) + ['proposal' => $this->pdf()])
            ->assertSessionHasErrors(['tgl_selesai' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.']);
    }

    /** BB-06 & BB-07 */
    public function test_admin_minta_revisi_wajib_catatan_lalu_dosen_dinotifikasi(): void
    {
        $p = $this->permohonan($this->dosen);

        $this->actingAs($this->admin)->post("/admin/verifikasi/{$p->id}/revisi", ['catatan_revisi' => ''])
            ->assertSessionHasErrors('catatan_revisi');
        $this->actingAs($this->admin)->post("/admin/verifikasi/{$p->id}/revisi", ['catatan_revisi' => 'pendek'])
            ->assertSessionHasErrors('catatan_revisi');
        $this->assertSame(S::Diajukan, $p->fresh()->status);

        $this->actingAs($this->admin)->post("/admin/verifikasi/{$p->id}/revisi", ['catatan_revisi' => 'Lampirkan lembar pengesahan prodi.'])
            ->assertSessionHas('sukses', 'Catatan revisi telah dikirim ke dosen.');

        $this->assertSame(S::Revisi, $p->fresh()->status);
        $this->assertSame('Lampirkan lembar pengesahan prodi.', $p->fresh()->catatan_revisi);
        $this->assertDatabaseHas('notifikasi', ['id_user' => $this->dosen->id, 'judul' => 'Permohonan perlu revisi']);
    }

    /** BB-08 */
    public function test_dosen_kirim_ulang_setelah_revisi_dengan_berkas_baru(): void
    {
        $p = $this->permohonan($this->dosen, S::Revisi);
        $berkasLama = $p->file_proposal;

        $this->actingAs($this->dosen)
            ->put("/dosen/permohonan/{$p->id}", $this->dataKegiatan(['lokasi' => 'Lokasi diperbaiki']) + ['proposal' => $this->pdf('baru.pdf'), 'aksi' => 'kirim'])
            ->assertRedirect("/dosen/permohonan/{$p->id}");

        $p->refresh();
        $this->assertSame(S::Diajukan, $p->status);
        $this->assertSame('Lokasi diperbaiki', $p->lokasi);
        $this->assertNotSame($berkasLama, $p->file_proposal);
        Storage::disk('local')->assertExists($berkasLama); // versi lama tetap disimpan
        $this->assertSame(2, $p->riwayatBerkas()->count());
    }

    public function test_unggah_via_xhr_mengembalikan_json_tujuan(): void
    {
        $this->actingAs($this->dosen)
            ->post('/dosen/permohonan', $this->dataKegiatan() + ['proposal' => $this->pdf(), 'aksi' => 'kirim'], ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()->assertJsonStructure(['redirect']);
    }

    /** BB-09 */
    public function test_admin_verifikasi_dan_teruskan_pimpinan_dinotifikasi(): void
    {
        $p = $this->permohonan($this->dosen);

        $this->actingAs($this->admin)->post("/admin/verifikasi/{$p->id}/teruskan", ['catatan_verifikasi' => 'Lengkap'])->assertRedirect();

        $this->assertSame(S::Diverifikasi, $p->fresh()->status);
        $this->assertSame($this->admin->id, $p->fresh()->id_verifikator);
        $this->assertDatabaseHas('notifikasi', ['id_user' => $this->pimpinan->id, 'judul' => 'Menunggu persetujuan']);
    }

    /** BB-10 */
    public function test_pimpinan_setujui(): void
    {
        $p = $this->permohonan($this->dosen, S::Diverifikasi);

        $this->actingAs($this->pimpinan)->post("/pimpinan/persetujuan/{$p->id}/setujui")->assertRedirect();

        $this->assertSame(S::Disetujui, $p->fresh()->status);
        $this->assertDatabaseHas('notifikasi', ['id_user' => $this->dosen->id, 'judul' => 'Permohonan disetujui']);
        $this->assertDatabaseHas('notifikasi', ['id_user' => $this->admin->id, 'judul' => 'Siap diterbitkan']);
    }

    /** BB-11 */
    public function test_pimpinan_tolak_wajib_alasan(): void
    {
        $p = $this->permohonan($this->dosen, S::Diverifikasi);

        $this->actingAs($this->pimpinan)->post("/pimpinan/persetujuan/{$p->id}/tolak", ['alasan_penolakan' => ''])
            ->assertSessionHasErrors('alasan_penolakan');
        $this->assertSame(S::Diverifikasi, $p->fresh()->status);

        $this->actingAs($this->pimpinan)->post("/pimpinan/persetujuan/{$p->id}/tolak", ['alasan_penolakan' => 'Tidak sesuai roadmap penelitian LPPM.']);
        $this->assertSame(S::Ditolak, $p->fresh()->status);
        $this->assertDatabaseHas('notifikasi', ['id_user' => $this->dosen->id, 'judul' => 'Permohonan ditolak']);
    }

    public function test_persetujuan_massal(): void
    {
        $a = $this->permohonan($this->dosen, S::Diverifikasi);
        $b = $this->permohonan($this->dosen, S::Diverifikasi);

        $this->actingAs($this->pimpinan)->post('/pimpinan/persetujuan/massal', ['pilih' => [$a->id, $b->id]])->assertSessionHas('sukses');
        $this->assertSame(S::Disetujui, $a->fresh()->status);
        $this->assertSame(S::Disetujui, $b->fresh()->status);
    }

    public function test_transisi_tidak_sah_ditolak_sistem(): void
    {
        $p = $this->permohonan($this->dosen); // diajukan
        $this->actingAs($this->pimpinan)->post("/pimpinan/persetujuan/{$p->id}/setujui")->assertSessionHas('galat');
        $this->assertSame(S::Diajukan, $p->fresh()->status);

        $selesai = $this->permohonan($this->dosen, S::Disetujui);
        $this->actingAs($this->admin)->post("/admin/verifikasi/{$selesai->id}/revisi", ['catatan_revisi' => 'Coba revisi setelah disetujui'])
            ->assertSessionHas('galat');
        $this->assertSame(S::Disetujui, $selesai->fresh()->status);
    }

    public function test_dosen_tidak_bisa_mengubah_permohonan_yang_sudah_diproses(): void
    {
        $p = $this->permohonan($this->dosen, S::Diverifikasi);
        $this->actingAs($this->dosen)->get("/dosen/permohonan/{$p->id}/revisi")->assertForbidden();
        $this->actingAs($this->dosen)->put("/dosen/permohonan/{$p->id}", $this->dataKegiatan())->assertForbidden();
    }

    public function test_batalkan_permohonan_diajukan(): void
    {
        $p = $this->permohonan($this->dosen);
        $this->actingAs($this->dosen)->delete("/dosen/permohonan/{$p->id}")->assertRedirect('/dosen/permohonan');
        $this->assertSoftDeleted($p);
        $this->assertDatabaseHas('riwayat_status', ['id_permohonan' => $p->id, 'status_baru' => 'dibatalkan']);
    }

    public function test_ajukan_ulang_menyalin_data_permohonan_ditolak(): void
    {
        $p = $this->permohonan($this->dosen, S::Ditolak);
        $this->actingAs($this->dosen)->get("/dosen/permohonan/baru?salin={$p->id}")
            ->assertOk()->assertSee($p->judul_kegiatan);
    }
}
