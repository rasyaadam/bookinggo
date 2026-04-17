<?php

namespace App\Notifications;

use App\Models\Lapangan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LapanganApprovedNotification extends Notification
{
    use Queueable;

    public $lapangan;

    /**
     * Create a new notification instance.
     */
    public function __construct(Lapangan $lapangan)
    {
        $this->lapangan = $lapangan;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'lapangan_id' => $this->lapangan->id,
            'title' => 'Permintaan Posting Lapangan Disetujui',
            'message' => 'Selamat! Lapangan '.$this->lapangan->nama.' Anda telah disetujui dan dipublikasikan.',
        ];
    }
}
