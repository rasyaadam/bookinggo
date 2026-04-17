<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PaymentMethod
 *
 * @package App\Models
 * @property string $name Nama metode pembayaran (e.g., "Transfer Bank BCA")
 * @property string $code Kode unik (e.g., "BCA_TRANSFER")
 * @property string|null $account_name Nama pemilik rekening
 * @property string|null $account_number Nomor rekening
 * @property string|null $logo Path ke logo
 * @property string|null $instructions Instruksi pembayaran
 * @property bool $is_active Status aktif/tidak aktif
 */
class PaymentMethod extends Model
{
    use HasFactory;

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'code',
        'account_name',
        'account_number',
        'logo',
        'instructions',
        'is_active',
    ];

    /**
     * Atribut yang harus di-cast ke tipe data tertentu.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Relasi one-to-many dengan model Pembayaran.
     * Satu metode pembayaran bisa memiliki banyak pembayaran.
     */
    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class);
    }
}
