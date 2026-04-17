<!DOCTYPE html>
<html>
<head>
    <title>Laporan Booking</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
        }
        .container {
            width: 100%;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            font-size: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .summary {
            margin-top: 20px;
            padding: 15px;
            border: 1px solid #ddd;
            background-color: #f9f9f9;
        }
        .summary h3 {
            margin-top: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Laporan Booking</h1>
            <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Lapangan</th>
                    <th>Pelanggan</th>
                    <th>Tanggal & Jam</th>
                    <th>Total Harga</th>
                    <th>Status Booking</th>
                    <th>Status Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $booking->lapangan->nama }}</td>
                        <td>{{ $booking->user->name }}</td>
                        <td>{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}, {{ $booking->start_time }} - {{ $booking->end_time }}</td>
                        <td>Rp {{ number_format($booking->total_harga, (int) $booking->total_harga == $booking->total_harga ? 0 : 2, ',', '.') }}</td>
                        <td>{{ ucfirst($booking->status) }}</td>
                        <td>{{ ucfirst($booking->payment_status) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center;">Tidak ada data untuk periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="summary">
            <h3>Ringkasan</h3>
            <p><strong>Total Booking:</strong> {{ $totalBookings }}</p>
            <p><strong>Total Pendapatan (Lunas):</strong> Rp {{ number_format($totalPendapatan, (int) $totalPendapatan == $totalPendapatan ? 0 : 2, ',', '.') }}</p>
        </div>
    </div>
</body>
</html>
