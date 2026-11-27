<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\AturUlangKataSandi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AutentikasiTest extends TestCase
{
    use RefreshDatabase;

    /** BB-01: login benar tiap peran diarahkan ke dasbor masing-masing */
    public function test_login_tiap_peran_diarahkan_ke_dasbornya(): void
    {
        $dosen = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $pimpinan = User::factory()->pimpinan()->create();

        $this->post('/masuk', ['username' => $dosen->nidn, 'password' => 'Rahasia#123'])->assertRedirect('/dosen/dasbor');
        $this->post('/keluar');
        $this->post('/masuk', ['username' => $admin->username, 'password' => 'Rahasia#123'])->assertRedirect('/admin/dasbor');
        $this->post('/keluar');
        $this->post('/masuk', ['username' => $pimpinan->username, 'password' => 'Rahasia#123'])->assertRedirect('/pimpinan/dasbor');
    }

    /** BB-02: kata sandi salah */
    public function test_login_kata_sandi_salah_menampilkan_pesan(): void
    {
        $dosen = User::factory()->create();

        $this->from('/masuk')->post('/masuk', ['username' => $dosen->username, 'password' => 'salah123'])
            ->assertRedirect('/masuk')
            ->assertSessionHasErrors(['username' => 'Username atau kata sandi salah.']);
        $this->assertGuest();
    }

    public function test_login_dikunci_setelah_lima_kali_gagal(): void
    {
        $dosen = User::factory()->create();
        foreach (range(1, 5) as $i) {
            $this->post('/masuk', ['username' => $dosen->username, 'password' => 'salah']);
        }

        $this->post('/masuk', ['username' => $dosen->username, 'password' => 'Rahasia#123'])
            ->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_akun_nonaktif_tidak_bisa_masuk(): void
    {
        $dosen = User::factory()->create(['aktif' => false]);

        $this->post('/masuk', ['username' => $dosen->username, 'password' => 'Rahasia#123'])->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    /** BB-20: lupa kata sandi -> email tautan -> kata sandi berubah */
    public function test_lupa_kata_sandi_mengirim_tautan_dan_mengubah_sandi(): void
    {
        Notification::fake();
        $dosen = User::factory()->create();

        $this->post('/lupa-kata-sandi', ['email' => $dosen->email])->assertSessionHas('sukses');

        $token = null;
        Notification::assertSentTo($dosen, AturUlangKataSandi::class, function ($n) use (&$token) {
            $token = $n->token;

            return true;
        });

        $this->post('/atur-ulang-kata-sandi', [
            'token' => $token, 'email' => $dosen->email,
            'password' => 'SandiBaru123', 'password_confirmation' => 'SandiBaru123',
        ])->assertRedirect('/masuk');

        $this->assertTrue(Hash::check('SandiBaru123', $dosen->fresh()->password));
    }
}
