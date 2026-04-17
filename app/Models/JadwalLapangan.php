<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalLapangan extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'jadwal_lapangan'; // Mengarahkan model ke tabel jadwal_lapangan yang benar

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'lapangan_id',
        'hari',
        'jam_buka',
        'jam_tutup',
        'harga_per_jam',
        'status',
    ];

    /**
     * Get the lapangan that owns the jadwal.
     */
    public function lapangan()
    {
        return $this->belongsTo(Lapangan::class);
    }

    /**
     * Get all of the bookings for the JadwalLapangan
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'jadwal_id');
    }
}
