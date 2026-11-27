<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Email pemberitahuan perubahan status (masuk antrean bila QUEUE_CONNECTION bukan "sync").
 */
class PemberitahuanEmail extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $judul, public string $pesan, public ?string $tautan = null)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->judul.' - LPPM UGP')
            ->view('emails.pemberitahuan', [
                'nama' => $notifiable->nama_lengkap,
                'judul' => $this->judul,
                'pesan' => $this->pesan,
                'tautan' => $this->tautan,
                'teksTombol' => 'Buka Sistem LPPM UGP',
            ]);
    }
}
