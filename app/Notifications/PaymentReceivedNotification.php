<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentReceivedNotification extends Notification
{
    use Queueable;

    private $booking;
    private $paymentType;

    /**
     * Create a new notification instance.
     */
    public function __construct($booking, $paymentType = 'Pembayaran')
    {
        $this->booking = $booking;
        $this->paymentType = $paymentType;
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
            'booking_id' => $this->booking->id,
            'title' => $this->paymentType . ' Diterima',
            'message' => $this->paymentType . ' untuk booking lapangan ' . $this->booking->lapangan->name . ' telah diterima dan menunggu konfirmasi.',
            'url' => route('owner.bookings.show', $this->booking->id),
        ];
    }
}
