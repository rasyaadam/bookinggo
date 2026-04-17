<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log; // Impor Log facade

class Lapangan extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'name',
        'type',
        'alamat',
        'regency',
        'district',
        'description',
        'price_per_hour',
        'status',
        'image',
        'images',
        'fasilitas',
        'verified_at',
        'rejected_at',
        'rejection_reason',
        'is_pilihan',
        'google_maps_url',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'images' => 'array',
        'fasilitas' => 'array',
        'operational_hours' => 'array',
        'price_per_hour' => 'decimal:0',
        'verified_at' => 'datetime',
        'rejected_at' => 'datetime',
        'is_pilihan' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function rejectedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class);
    }

    public function overrides(): HasMany
    {
        return $this->hasMany(JadwalOverride::class);
    }



    public function topLevelReviews(): HasMany
    {
        return $this->hasMany(Review::class)->whereNull('parent_id');
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /*
    |--------------------------------------------------------------------------
    | IMAGE ACCESSOR
    |--------------------------------------------------------------------------
    */

    /**
     * URL foto utama
     */
    public function getImageUrlAttribute(): string
    {
        $imagePathFromDb = $this->image; // Path dari database
        $disk = 'public'; 
        
        if ($imagePathFromDb) {
            // Coba cari versi WebP-nya (hasil optimasi controller)
            $webpPath = preg_replace('/\.(png|jpg|jpeg)$/i', '.webp', $imagePathFromDb);
            
            if (Storage::disk($disk)->exists($webpPath)) {
                return Storage::disk($disk)->url($webpPath);
            }

            // Jika tidak ada webp, gunakan original asalkan ada
            if (Storage::disk($disk)->exists($imagePathFromDb)) {
                return Storage::disk($disk)->url($imagePathFromDb);
            }
        }

        // --- FALLBACK LOGIC BERDASARKAN TIPE LAPANGAN ---
        // Kita gunakan versi .webp yang jauh lebih ringan (48KB vs 1.3MB)
        $type = strtolower($this->type ?? 'futsal');
        
        // Map beberapa tipe yang mungkin punya penulisan spasi
        $typeMap = [
            'tenis lapangan' => 'tenis',
            'tenis meja' => 'tenis meja',
            'mini soccer' => 'mini soccer',
        ];

        $imageName = $typeMap[$type] ?? $type;
        $fallbackWebp = 'images/' . $imageName . '.webp';

        return asset($fallbackWebp);
    }


    /**
     * Semua URL foto (jika multi image dipakai)
     */
    public function getAllImageUrlsAttribute(): array
    {
        $urls = [];
        $images = [];

        if (!empty($this->image)) {
            $images[] = $this->image;
        }

        if (!empty($this->images) && is_array($this->images)) {
            $images = array_merge($images, $this->images);
        }

        foreach ($images as $imagePath) {
            if (filter_var($imagePath, FILTER_VALIDATE_URL)) {
                $urls[] = $imagePath;
            }
            elseif (Storage::disk('public')->exists($imagePath)) {
                $urls[] = asset('storage/' . $imagePath);
            }
        }

        if (empty($urls)) {
            $urls[] = asset('images/futsal.png');
        }

        return $urls;
    }
    
    /**
     * Get the short address (e.g., city/regency) for the lapangan.
     *
     * @return string
     */
    public function getShortAlamatAttribute(): string
    {
        if ($this->regency) {
            return ($this->district ? $this->district . ', ' : '') . $this->regency;
        }
        
        $parts = explode(',', $this->alamat);
        return trim($parts[0] ?? $this->alamat);
    }

    /**
     * Mengambil jadwal reguler dan override untuk tanggal tertentu.
     *
     Awalnya digunakan untuk mendapatkan hari dalam Bahasa Inggris, namun berdasarkan migrasi dan logika yang ada, tabel 'jadwals' menggunakan 'hari' yang diasumsikan sebagai string nama hari. 
     Untuk perbandingan yang akurat, periksa format penyimpanan kolom 'hari' di tabel 'jadwals'. Jika disimpan dalam Bahasa Indonesia, perlu penyesuaian.
     * @param string $date Tanggal dalam format 'YYYY-MM-DD'.
     * @return \Illuminate\Support\Collection
     */
    public function getJadwalByTanggal(string $date): \Illuminate\Support\Collection
    {
        // Parse tanggal untuk mendapatkan nama hari dalam Bahasa Inggris (default locale PHP)
        $carbonDate = \Carbon\Carbon::parse($date);
        $dayName = $carbonDate->dayName; // e.g., 'Monday', 'Tuesday'

        // Ambil override untuk tanggal spesifik ini (Dukung Rentang Tanggal)
        $overrides = $this->overrides()
                          ->where('start_date', '<=', $date)
                          ->where('end_date', '>=', $date)
                          ->get();

        // Periksa apakah ada override yang membuat seluruh hari tidak tersedia
        $fullDayUnavailable = $overrides->first(function ($override) {
            return $override->status === 'unavailable' && is_null($override->jam_mulai) && is_null($override->jam_selesai);
        });

        if ($fullDayUnavailable) {
            return collect(); // Jika seluruh hari tidak tersedia karena override, kembalikan koleksi kosong
        }

        // Get the Indonesian day name for the given date
        $indonesianDayName = $carbonDate->locale('id')->dayName; // e.g., 'Senin', 'Selasa'

        // Ambil jadwal reguler untuk hari tersebut, pastikan mencocokkan nama hari dalam Bahasa Indonesia
        $regularJadwals = $this->jadwals()
            ->where('hari', $indonesianDayName) // Langsung bandingkan dengan nama hari dalam Bahasa Indonesia
            ->where('status', 'aktif')
            ->orderBy('jam_mulai')
            ->get();
        
        // Filter jadwal reguler berdasarkan override waktu tertentu
        $finalJadwals = $regularJadwals->filter(function ($jadwal) use ($overrides) {
            foreach ($overrides as $override) {
                if ($override->status === 'unavailable' && !is_null($override->jam_mulai) && !is_null($override->jam_selesai)) {
                    $overrideStart = \Carbon\Carbon::parse($override->jam_mulai);
                    $overrideEnd = \Carbon\Carbon::parse($override->jam_selesai);
                    $jadwalStart = \Carbon\Carbon::parse($jadwal->jam_mulai);
                    $jadwalEnd = \Carbon\Carbon::parse($jadwal->jam_selesai);

                    // Cek apakah jadwal reguler bertabrakan dengan override unavailable
                    if ($jadwalStart->lt($overrideEnd) && $jadwalEnd->gt($overrideStart)) {
                        return false; // Hapus jadwal reguler ini karena bertabrakan
                    }
                }
            }
            return true; // Pertahankan jadwal reguler ini
        });
        
        return $finalJadwals->values(); // Mengembalikan koleksi dengan indeks yang diatur ulang
    }

    /**
     * Mendapatkan rata-rata rating dari ulasan lapangan ini.
     *
     * @return float
     */
    public function getAverageRatingAttribute(): float
    {
        // Mengembalikan rata-rata rating dari ulasan, atau 0.0 jika tidak ada ulasan.
        return $this->reviews()->avg('rating') ?? 0.0;
    }

    /**
     * Mengecek apakah lapangan memiliki jadwal aktif atau tidak.
     *
     * @return bool
     */
    public function getHasActiveJadwalAttribute(): bool
    {
        return $this->jadwals()->where('status', 'aktif')->exists();
    }
}
