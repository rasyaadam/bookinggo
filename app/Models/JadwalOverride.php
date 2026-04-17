<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalOverride extends Model
{
    use HasFactory;

    protected $fillable = [
        'lapangan_id',
        'start_date',
        'end_date',
        'jam_mulai',
        'jam_selesai',
        'status',
        'description',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'jam_mulai' => 'datetime', // Cast to Carbon instance
        'jam_selesai' => 'datetime', // Cast to Carbon instance
    ];

    /**
     * Get the lapangan that owns the JadwalOverride.
     */
    public function lapangan(): BelongsTo
    {
        return $this->belongsTo(Lapangan::class);
    }
}
