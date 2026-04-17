<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Tambahkan ini

class Pembayaran extends Model
{
    use HasFactory, SoftDeletes; // Gunakan SoftDeletes di sini

    protected $table = 'pembayaran'; // Define table name if not pluralized

    protected $fillable = [
        'booking_id',
        'user_id',
        'payment_method_id', // Menggantikan metode_pembayaran
        'bukti_pembayaran',
        'jumlah_bayar',
        'status_pembayaran',
        'payment_type',
        'midtrans_transaction_id', // Tambahkan ini
        'verified_by',
        'verified_at',
    ];

    /**
     * Get the booking that owns the Pembayaran.
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Get the user that made the Pembayaran.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Mendapatkan metode pembayaran yang digunakan untuk pembayaran ini.
     */
    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    /**
     * Get the user who verified the Pembayaran.
     */
    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
