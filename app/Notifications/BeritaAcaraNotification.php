<?php

namespace App\Notifications;

use App\Models\PersonalLetterBeritaAcara;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BeritaAcaraNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public PersonalLetterBeritaAcara $letter)
    {
    }

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Berita Acara Baru: ' . $this->letter->nomor)
            ->greeting('Halo, ' . $notifiable->name)
            ->line('Sebuah Berita Acara telah dibuat dan Anda tercatat sebagai salah satu pihak di dalamnya.')
            ->line('Nomor: ' . $this->letter->nomor)
            ->line('Perihal: ' . $this->letter->telah_melaksanakan)
            ->line('Tanggal Acara: ' . optional($this->letter->tanggal_acara)->translatedFormat('d F Y'))
            ->action('Lihat Detail Surat', route('transaction.personal.beritaacara.show', $this->letter->id))
            ->line('Email ini dikirim otomatis oleh sistem Tata Naskah. Mohon tidak membalas email ini.');
    }

    public function toArray($notifiable): array
    {
        return [
            'jenis_surat' => 'Berita Acara',
            'nomor_surat' => $this->letter->nomor,
            'link' => route('transaction.personal.beritaacara.show', $this->letter->id),
        ];
    }
}