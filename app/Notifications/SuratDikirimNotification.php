<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SuratDikirimNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @param string $jenisSurat  contoh: "Surat Dinas", "Proposal Marketing MCU"
     * @param string $nomorSurat  contoh: "001/SD/VII/2026"
     * @param string $perihal     perihal/subjek surat
     * @param string|null $linkPreview  link preview/download surat (opsional)
     */
    public function __construct(
        public string $jenisSurat,
        public string $nomorSurat,
        public string $perihal,
        public ?string $linkPreview = null,
    ) {
    }

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject("Surat Baru: {$this->jenisSurat} - {$this->nomorSurat}")
            ->greeting("Halo, {$notifiable->name}")
            ->line("Anda menerima surat baru dengan jenis **{$this->jenisSurat}**.")
            ->line("Nomor Surat: {$this->nomorSurat}")
            ->line("Perihal: {$this->perihal}");

        if ($this->linkPreview) {
            $mail->action('Lihat Surat', $this->linkPreview);
        }

        $mail->line('Email ini dikirim otomatis oleh sistem Tata Naskah. Mohon tidak membalas email ini.');

        return $mail;
    }

    /**
     * Supaya notifikasi juga muncul di tabel `notifications` (in-app),
     * pastikan sudah jalankan: php artisan notifications:table && php artisan migrate
     */
    public function toArray($notifiable): array
    {
        return [
            'jenis_surat' => $this->jenisSurat,
            'nomor_surat' => $this->nomorSurat,
            'perihal' => $this->perihal,
            'link_preview' => $this->linkPreview,
        ];
    }
}