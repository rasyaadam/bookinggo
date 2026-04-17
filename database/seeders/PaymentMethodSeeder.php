<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Gunakan updateOrCreate untuk menghindari duplikasi saat seeder dijalankan berkali-kali.
        // Pencocokan berdasarkan 'code'.

        PaymentMethod::updateOrCreate(
            ['code' => 'BCA_TRANSFER'],
            [
                'name' => 'Transfer Bank BCA',
                'account_name' => 'PT Lapango Indonesia',
                'account_number' => '8290123456',
                'instructions' => 'Silakan lakukan transfer ke rekening BCA kami dan unggah bukti pembayaran. Pesanan Anda akan diproses setelah pembayaran diverifikasi.',
                'is_active' => true,
            ]
        );

        PaymentMethod::updateOrCreate(
            ['code' => 'GOPAY'],
            [
                'name' => 'GoPay',
                'account_name' => 'PT Lapango Indonesia',
                'account_number' => '081234567890',
                'instructions' => 'Silakan lakukan pembayaran ke nomor GoPay kami dan unggah bukti screenshot pembayaran. Pastikan nama dan jumlah transfer terlihat jelas.',
                'is_active' => true,
            ]
        );

        PaymentMethod::updateOrCreate(
            ['code' => 'COD'],
            [
                'name' => 'Bayar di Tempat (COD)',
                'account_name' => null,
                'account_number' => null,
                'instructions' => 'Silakan lakukan pembayaran secara tunai langsung di lokasi pada saat jadwal booking Anda.',
                'is_active' => false, // Non-aktifkan secara default, bisa diaktifkan nanti.
            ]
        );

        // Tambahkan metode pembayaran lainnya
        PaymentMethod::updateOrCreate(
            ['code' => 'MANDIRI_TRANSFER'],
            [
                'name' => 'Transfer Bank Mandiri',
                'account_name' => 'PT Lapango Indonesia',
                'account_number' => '1230009876543',
                'instructions' => 'Silakan transfer ke rekening Mandiri kami dan unggah bukti pembayaran.',
                'is_active' => true,
            ]
        );

        PaymentMethod::updateOrCreate(
            ['code' => 'BRI_TRANSFER'],
            [
                'name' => 'Transfer Bank BRI',
                'account_name' => 'PT Lapango Indonesia',
                'account_number' => '0012345678901',
                'instructions' => 'Silakan transfer ke rekening BRI kami dan unggah bukti pembayaran.',
                'is_active' => true,
            ]
        );

        PaymentMethod::updateOrCreate(
            ['code' => 'OVO'],
            [
                'name' => 'OVO',
                'account_name' => 'PT Lapango Indonesia',
                'account_number' => '0813xxxxxxxx', // Contoh nomor OVO
                'instructions' => 'Lakukan pembayaran via aplikasi OVO ke nomor ini. Unggah screenshot bukti transaksi.',
                'is_active' => true,
            ]
        );

        PaymentMethod::updateOrCreate(
            ['code' => 'DANA'],
            [
                'name' => 'DANA',
                'account_name' => 'PT Lapango Indonesia',
                'account_number' => '0878xxxxxxxx', // Contoh nomor DANA
                'instructions' => 'Lakukan pembayaran via aplikasi DANA ke nomor ini. Unggah screenshot bukti transaksi.',
                'is_active' => true,
            ]
        );

        // Tambahkan metode pembayaran Midtrans (Online Payment)
        PaymentMethod::updateOrCreate(
            ['code' => 'MIDTRANS_SNAP'],
            [
                'name' => 'Midtrans (Pembayaran Online)',
                'account_name' => 'Midtrans',
                'account_number' => 'Online',
                'instructions' => 'Pembayaran otomatis melalui Midtrans Snap. Anda bisa membayar menggunakan kartu kredit, transfer bank (VA), e-wallet, dll.',
                'is_active' => true,
            ]
        );
    }
}
