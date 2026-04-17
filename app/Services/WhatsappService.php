<?php

namespace App\Services;

use App\Models\Booking;
use Carbon\Carbon; // Moved to top

class WhatsappService
{
    /**
     * Generate a WhatsApp wa.me link.
     *
     * @param  string  $phoneNumber  The recipient's phone number.
     * @param  string  $message  The message to send.
     * @return string The generated wa.me link.
     */
    public static function generateLink(string $phoneNumber, string $message): string
    {
        // Remove non-numeric characters and ensure '62' prefix
        $cleanedNumber = preg_replace('/[^0-9]/', '', $phoneNumber);
        if (substr($cleanedNumber, 0, 1) === '0') {
            $cleanedNumber = '62'.substr($cleanedNumber, 1);
        } elseif (substr($cleanedNumber, 0, 2) !== '62') {
            $cleanedNumber = '62'.$cleanedNumber;
        }

        $encodedMessage = urlencode($message);

        return "https://wa.me/{$cleanedNumber}?text={$encodedMessage}";
    }

    /**
     * Generate WhatsApp message for customer after booking created.
     */
    public static function customerBookingCreatedMessage(Booking $booking): string
    {
        return "Halo {$booking->user->name},\n\n".
               "Booking Anda untuk lapangan {$booking->lapangan->name} pada tanggal ".
               Carbon::parse($booking->tanggal_booking)->format('d M Y').
               " jam {$booking->jam_mulai} - {$booking->jam_selesai} telah berhasil dibuat.\n\n".
               'Total harga: Rp '.number_format($booking->total_harga, 0, ',', '.')."\n".
               "Status: Pending pembayaran.\n\n".
               "Segera lakukan pembayaran dan unggah bukti transfer Anda.\n".
               'Terima kasih!';
    }

    /**
     * Generate WhatsApp message for owner about new booking.
     */
    public static function ownerNewBookingMessage(Booking $booking): string
    {
        return "Halo Owner {$booking->lapangan->owner->name},\n\n".
               "Ada booking baru untuk lapangan {$booking->lapangan->name} Anda.\n\n".
               "Detail Booking:\n".
               "Pelanggan: {$booking->user->name}\n".
               'Tanggal: '.Carbon::parse($booking->tanggal_booking)->format('d M Y')."\n".
               "Jam: {$booking->jam_mulai} - {$booking->jam_selesai}\n".
               'Total Harga: Rp '.number_format($booking->total_harga, 0, ',', '.')."\n".
               "Status: Pending pembayaran.\n\n".
               'Mohon segera cek dashboard Anda.';
    }

    /**
     * Generate WhatsApp message for customer after payment uploaded.
     */
    public static function customerPaymentUploadedMessage(Booking $booking): string
    {
        return "Halo {$booking->user->name},\n\n".
               "Bukti pembayaran Anda untuk booking lapangan {$booking->lapangan->name} pada tanggal ".
               Carbon::parse($booking->tanggal_booking)->format('d M Y').
               " telah berhasil diunggah.\n\n".
               "Kami akan segera memverifikasi pembayaran Anda.\n".
               "Status: Menunggu verifikasi.\n\n".
               'Terima kasih!';
    }

    /**
     * Generate WhatsApp message for owner about new payment upload.
     */
    public static function ownerNewPaymentMessage(Booking $booking): string
    {
        return "Halo Owner {$booking->lapangan->owner->name},\n\n".
               "Ada bukti pembayaran baru yang diunggah untuk booking lapangan {$booking->lapangan->name} Anda.\n\n".
               "Detail Booking:\n".
               "Pelanggan: {$booking->user->name}\n".
               'Tanggal: '.Carbon::parse($booking->tanggal_booking)->format('d M Y')."\n".
               "Jam: {$booking->jam_mulai} - {$booking->jam_selesai}\n".
               'Total Harga: Rp '.number_format($booking->total_harga, 0, ',', '.')."\n".
               "Status: Pembayaran diunggah, menunggu verifikasi.\n\n".
               'Mohon segera cek dan verifikasi pembayaran di dashboard Anda.';
    }

    /**
     * Generate WhatsApp message for customer after payment verification.
     *
     * @param  string  $status  'dikonfirmasi' or 'ditolak'
     */
    public static function customerPaymentVerifiedMessage(Booking $booking, string $status): string
    {
        $message = "Halo {$booking->user->name},\n\n";
        if ($status === 'dikonfirmasi') {
            $message .= "Pembayaran Anda untuk booking lapangan {$booking->lapangan->name} pada tanggal ".
                        Carbon::parse($booking->tanggal_booking)->format('d M Y').
                        " jam {$booking->jam_mulai} - {$booking->jam_selesai} telah BERHASIL DIKONFIRMASI.\n\n".
                        "Booking Anda sekarang aktif. Selamat bermain!\n";
        } else { // ditolak
            $message .= "Pembayaran Anda untuk booking lapangan {$booking->lapangan->name} pada tanggal ".
                        Carbon::parse($booking->tanggal_booking)->format('d M Y').
                        " jam {$booking->jam_mulai} - {$booking->jam_selesai} telah DITOLAK.\n\n".
                        "Mohon periksa kembali bukti pembayaran Anda atau hubungi admin jika ada kendala.\n";
        }
        $message .= 'Terima kasih!';

        return $message;
    }

    /**
     * Generate WhatsApp message for owner after payment verification.
     *
     * @param  string  $status  'dikonfirmasi' or 'ditolak'
     */
    public static function ownerPaymentVerifiedMessage(Booking $booking, string $status): string
    {
        $message = "Halo Owner {$booking->lapangan->owner->name},\n\n";
        if ($status === 'dikonfirmasi') {
            $message .= "Pembayaran untuk booking lapangan {$booking->lapangan->name} oleh {$booking->user->name} telah BERHASIL DIKONFIRMASI.\n\n".
                        'Booking sekarang aktif.';
        } else { // ditolak
            $message .= "Pembayaran untuk booking lapangan {$booking->lapangan->name} oleh {$booking->user->name} telah DITOLAK.";
        }
        $message .= "\n\nMohon cek dashboard Anda.";

        return $message;
    }
}
