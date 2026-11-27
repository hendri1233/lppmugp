<?php

namespace Tests\Feature;

use App\Enums\StatusPermohonan as S;
use App\Models\Permohonan;
use App\Models\User;
use App\Services\PermohonanService;
use App\Services\SuratService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnggotaTimTest extends TestCase
{
    use RefreshDatabase;

    private User $ketua;
    private User $rekan;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Notification::fake();
        $this->ketua = User::factory()->create(['nama_lengkap' => 'Hendri Syahputra, S.T., M.T.']);
        $this->rekan = User::factory()->create(['nama_lengkap' => 'Rayuwati, M.Kom', 'program_studi' => 'Teknik Informatika']);
        User::factory()->admin()->create();
        User::factory()->pimpinan()->create();
    }

    private function ajukanDenganAnggota(): Permohonan
    {
        $this->actingAs($this->ketua)->post('/dosen/permohonan', $this->dataKegiatan() + [
            'proposal' => $this->pdf(), 'aksi' => 'kirim',
            'anggota' => [
                ['id_user' => $this->rekan->id],
                ['nama' => 'Dr. Mitra Luar, M.Si', 'nidn' => '0011223344', 'program_studi' => 'Universitas Syiah Kuala'],
                ['id_user' => $this->ketua->id],              // diri sendiri: dibuang
                ['id_user' => $this->rekan->id],              // ganda: dibuang
                ['nama' => '', 'nidn' => '', 'program_studi' => ''], // baris kosong: dibuang
            ],
        ])->assertSessionHasNoErrors()->assertRedirect();

        return Permohonan::query()->firstOrFail();
    }

    public function test_dosen_menambah_anggota_terdaftar_dan_manual(): void
    {
        $p = $this->ajukanDenganAnggota();

        $this->assertSame(2, $p->anggota()->count());
        $a = $p->anggota()->get();
        $this->assertSame($this->rekan->id, $a[0]->id_user);
        $this->assertSame('Rayuwati, M.Kom', $a[0]->nama);          // diambil dari data akun
        $this->assertSame('Teknik Informatika', $a[0]->program_studi);
        $this->assertNull($a[1]->id_user);
        $this->assertSame('Dr. Mitra Luar, M.Si', $a[1]->nama);
        $this->assertSame('0011223344', $a[1]->nidn);
    }

    public function test_validasi_anggota_manual(): void
    {
        $this->actingAs($this->ketua)->post('/dosen/permohonan', $this->dataKegiatan() + [
            'proposal' => $this->pdf(), 'anggota' => [['nama' => 'Ab', 'nidn' => '12a']],
        ])->assertSessionHasErrors(['anggota.0.nama', 'anggota.0.nidn']);

        $this->actingAs($this->ketua)->post('/dosen/permohonan', $this->dataKegiatan() + [
            'proposal' => $this->pdf(), 'anggota' => [['id_user' => User::query()->where('role', 'admin')->value('id')]],
        ])->assertSessionHasErrors('anggota.0.id_user'); // hanya dosen

        $this->assertSame(0, Permohonan::query()->count());
    }

    public function test_revisi_dapat_mengubah_anggota(): void
    {
        $p = $this->ajukanDenganAnggota();
        app(PermohonanService::class)->ubahStatus($p, S::Revisi, User::query()->where('role', 'admin')->first(), 'Tambahkan anggota dari prodi lain.');

        $this->actingAs($this->ketua)->put("/dosen/permohonan/{$p->id}", $this->dataKegiatan() + [
            'aksi' => 'kirim', 'anggota' => [['nama' => 'Anggota Pengganti, M.Pd']],
        ])->assertRedirect();

        $this->assertSame(['Anggota Pengganti, M.Pd'], $p->anggota()->pluck('nama')->all());
        $this->assertSame(S::Diajukan, $p->fresh()->status);
    }

    public function test_anggota_terdaftar_dapat_melihat_dan_mengunduh_tetapi_tidak_mengubah(): void
    {
        $p = $this->ajukanDenganAnggota();
        $lain = User::factory()->create();

        $this->actingAs($this->rekan)->get('/dosen/permohonan')->assertOk()->assertSee($p->judul_kegiatan)->assertSee('Sebagai anggota');
        $this->actingAs($this->rekan)->get("/dosen/permohonan/{$p->id}")->assertOk()->assertSee('anggota tim');
        $this->actingAs($this->rekan)->get("/berkas/proposal/{$p->id}")->assertOk();
        $this->actingAs($this->rekan)->get("/dosen/permohonan/{$p->id}/revisi")->assertForbidden();
        $this->actingAs($this->rekan)->delete("/dosen/permohonan/{$p->id}")->assertForbidden();
        $this->actingAs($lain)->get("/dosen/permohonan/{$p->id}")->assertForbidden();
    }

    public function test_surat_mencantumkan_tim_dan_anggota_dinotifikasi(): void
    {
        $p = $this->ajukanDenganAnggota();
        $admin = User::query()->where('role', 'admin')->first();
        $layanan = app(PermohonanService::class);
        $layanan->ubahStatus($p, S::Diverifikasi, $admin);
        $layanan->ubahStatus($p, S::Disetujui, User::query()->where('role', 'pimpinan')->first());
        app(SuratService::class)->terbitkan($p, $admin, Carbon::parse('2026-11-27'));

        $html = view('pdf.surat-tugas', [
            'p' => $p->fresh()->load(['dosen', 'anggota']), 'nomor' => 'X', 'tanggal' => now(), 'qr' => '', 'logo' => '',
            'atur' => \App\Models\Pengaturan::semua(), 'pratinjau' => false, 'urlVerifikasi' => 'http://contoh',
        ])->render();
        $this->assertStringContainsString('Jabatan dalam Tim', $html);
        $this->assertStringContainsString('Hendri Syahputra, S.T., M.T.', $html);
        $this->assertStringContainsString('Rayuwati, M.Kom', $html);
        $this->assertStringContainsString('Dr. Mitra Luar, M.Si', $html);

        $this->assertDatabaseHas('notifikasi', ['id_user' => $this->rekan->id, 'judul' => 'Surat tugas telah terbit']);
        $this->actingAs($this->rekan)->get("/dosen/permohonan/{$p->id}/surat")->assertOk();

        // Halaman verifikasi publik ikut menampilkan anggota
        auth()->logout();
        $this->get('/verifikasi/'.$p->suratTugas->kode_verifikasi)->assertSee('Anggota Tim')->assertSee('Dr. Mitra Luar, M.Si');
    }

    public function test_ajukan_ulang_menyalin_anggota(): void
    {
        $p = $this->ajukanDenganAnggota();
        $layanan = app(PermohonanService::class);
        $layanan->ubahStatus($p, S::Diverifikasi, User::query()->where('role', 'admin')->first());
        $layanan->ubahStatus($p, S::Ditolak, User::query()->where('role', 'pimpinan')->first(), 'Perbaiki metode penelitian.');

        $this->actingAs($this->ketua)->get("/dosen/permohonan/baru?salin={$p->id}")
            ->assertOk()->assertSee('Dr. Mitra Luar, M.Si', false);
    }
}
