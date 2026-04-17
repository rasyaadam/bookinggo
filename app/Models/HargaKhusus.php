<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HargaKhusus extends Model
{
    use HasFactory;

    protected $table = 'harga_khusus';

    protected $fillable = [
        'lapangan_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'harga',
        'label',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'harga'     => 'integer',
    ];

    /**
     * Relasi ke Lapangan.
     */
    public function lapangan()
    {
        return $this->belongsTo(Lapangan::class);
    }

    /**
     * Scope: hanya yang aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Cari harga khusus yang berlaku untuk slot jam tertentu pada hari tertentu.
     * Kembalikan harga jika ada, atau null jika tidak ada aturan yang cocok.
     *
     * @param  string $lapanganId
     * @param  string $hari (e.g., 'senin')
     * @param  string $slotStart (e.g., '14:00')
     * @param  string $slotEnd   (e.g., '15:00')
     * @return int|null
     */
    public static function findApplicablePrice(
        int $lapanganId,
        string $hari,
        string $slotStart,
        string $slotEnd
    ): ?int {
        $rule = self::where('lapangan_id', $lapanganId)
            ->where('is_active', true)
            ->where(function ($q) use ($hari) {
                $q->where('hari', $hari)->orWhereNull('hari');
            })
            // Aturan berlaku jika rentangnya overlap dengan slot jam
            ->where('jam_mulai', '<', $slotEnd)
            ->where('jam_selesai', '>', $slotStart)
            // Prioritaskan aturan yang spesifik per hari (bukan null)
            ->orderByRaw("CASE WHEN hari IS NULL THEN 1 ELSE 0 END")
            ->orderBy('jam_mulai')
            ->first();

        return $rule ? $rule->harga : null;
    }
}
