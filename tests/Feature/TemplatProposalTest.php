<?php

namespace Tests\Feature;

use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TemplatProposalTest extends TestCase
{
    use RefreshDatabase;

    public function test_dosen_dapat_mengunduh_templat_bawaan(): void
    {
        Storage::fake('local');
        $dosen = User::factory()->create();

        foreach (['penelitian', 'pengabdian'] as $jenis) {
            $r = $this->actingAs($dosen)->get("/templat-proposal/{$jenis}");
            $r->assertOk();
            $this->assertStringContainsString('.docx', $r->headers->get('content-disposition'));
        }

        $this->actingAs($dosen)->get('/dosen/permohonan/baru')->assertSee('Unduh Templat');
        $this->actingAs($dosen)->get('/templat-proposal/lainnya')->assertNotFound();
    }

    /** Regresi: karakter "&" (mis. "R&D") pernah membuat docx rusak dan gagal dibuka Word. */
    public function test_templat_bawaan_berisi_xml_valid(): void
    {
        $layanan = app(\App\Services\TemplatProposal::class);
        foreach (['penelitian', 'pengabdian'] as $jenis) {
            $tujuan = sys_get_temp_dir().'/uji-templat-'.$jenis.'.docx';
            $layanan->buatBawaan($jenis, $tujuan);

            $zip = new \ZipArchive;
            $this->assertTrue($zip->open($tujuan) === true);
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $nama = $zip->getNameIndex($i);
                if (preg_match('/\.(xml|rels)$/', $nama)) {
                    $dom = new \DOMDocument;
                    $this->assertTrue(@$dom->loadXML($zip->getFromIndex($i)), "XML tidak valid: {$jenis}/{$nama}");
                }
            }
            $zip->close();
            @unlink($tujuan);
        }
    }

    public function test_tamu_tidak_dapat_mengunduh_templat(): void
    {
        $this->get('/templat-proposal/penelitian')->assertRedirect('/masuk');
    }

    public function test_admin_mengganti_templat_dengan_unggahan(): void
    {
        Storage::fake('local');
        $admin = User::factory()->admin()->create();
        $atur = Pengaturan::semua();

        $this->actingAs($admin)->put('/admin/pengaturan', array_merge($atur, [
            'email_notifikasi_aktif' => 1,
            'templat_penelitian' => UploadedFile::fake()->create('Format Resmi.pdf', 100, 'application/pdf'),
        ]))->assertSessionHas('sukses');

        $path = Pengaturan::ambil('templat_penelitian');
        $this->assertNotEmpty($path);
        Storage::disk('local')->assertExists($path);

        $r = $this->actingAs($admin)->get('/templat-proposal/penelitian');
        $r->assertOk();
        $this->assertStringContainsString('.pdf', $r->headers->get('content-disposition'));
    }
}
