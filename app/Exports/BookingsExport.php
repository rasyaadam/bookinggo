<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BookingsExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    protected $bookings;

    public function __construct($bookings)
    {
        $this->bookings = $bookings;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return $this->bookings;
    }

    public function headings(): array
    {
        return [
            'ID Booking',
            'Lapangan',
            'Pelanggan',
            'Tanggal Booking',
            'Jam Mulai',
            'Jam Selesai',
            'Total Harga',
            'Status Booking',
            'Status Pembayaran',
        ];
    }

    public function map($booking): array
    {
        return [
            $booking->id,
            $booking->lapangan->nama,
            $booking->user->name,
            $booking->booking_date,
            $booking->start_time,
            $booking->end_time,
            'Rp '.number_format($booking->total_harga, 0, ',', '.'),
            ucfirst($booking->status),
            ucfirst($booking->payment_status),
        ];
    }
}
