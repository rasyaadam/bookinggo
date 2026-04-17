<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Tambahkan ini

class Booking extends Model
{
    use HasFactory, SoftDeletes; // Gunakan SoftDeletes di sini

    protected $fillable = [
        'user_id',
        'customer_name_offline',
        'customer_phone_offline',
        'booking_type',
        'lapangan_id',
        'jadwal_id',
        'tanggal_booking',
        'jam_mulai',
        'jam_selesai',
        'total_harga',
        'status', // Unified booking status
        'down_payment_amount',
        'dp_amount',
        'dp_paid_amount',
        'midtrans_order_id',
        'refund_status', // Status refund: pending, success, failed
        'refund_amount', // Jumlah dana yang di-refund
        'refund_at',     // Waktu dana berhasil dikembalikan
        'refund_reason', // Alasan refund dilakukan
    ];

    protected $casts = [
        'total_harga' => 'float',
        'down_payment_amount' => 'float',
        'dp_amount' => 'float',
        'dp_paid_amount' => 'float',
        'refund_amount' => 'float',
        'refund_at' => 'datetime', // Cast ke datetime agar mudah digunakan
    ];

    /**
     * Get the user that owns the Booking
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the lapangan that owns the Booking
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function lapangan()
    {
        return $this->belongsTo(Lapangan::class);
    }

    /**
     * Get the jadwal that owns the Booking
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'jadwal_id');
    }

    /**
     * Get the pembayaran associated with the Booking.
     */
    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class);
    }

    /**
     * Get the display name of the customer.
     */
    public function getCustomerNameAttribute()
    {
        if ($this->booking_type === 'offline') {
            return $this->customer_name_offline ?? 'Pelanggan Offline';
        }

        return $this->user->name ?? 'N/A';
    }

    /**
     * Get the display phone of the customer.
     */
    public function getCustomerPhoneAttribute()
    {
        if ($this->booking_type === 'offline') {
            return $this->customer_phone_offline ?? '-';
        }

        return $this->user->phone ?? $this->user->phone_number ?? $this->user->email ?? '-';
    }
}
