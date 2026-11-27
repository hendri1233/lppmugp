<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Email tautan atur ulang kata sandi (berlaku 60 menit). */
class AturUlangKataSandi extends Notification
{
    public function __construct(public string $token)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = route('password.reset', ['token' => $this->token, 'email' => $notifiable->email]);
        $menit = config('auth.passwords.users.expire', 60);

        return (new MailMessage)
            ->subject('Atur Ulang Kata Sandi - LPPM UGP')
            ->view('emails.pemberitahuan', [
                'nama' => $notifiable->nama_lengkap,
                'judul' => 'Atur Ulang Kata Sandi',
                'pesan' => "Kami menerima permintaan untuk mengatur ulang kata sandi akun Anda. Tekan tombol di bawah untuk membuat kata sandi baru. Tautan ini berlaku selama {$menit} menit. Jika Anda tidak meminta pengaturan ulang, abaikan email ini.",
                'tautan' => $url,
                'teksTombol' => 'Atur Ulang Kata Sandi',
            ]);
    }
}
