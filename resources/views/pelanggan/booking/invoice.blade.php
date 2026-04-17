<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Booking #{{ $booking->id }}</title>
    {{-- Tailwind CSS CDN untuk styling dasar, atau sertakan CSS aplikasi jika diperlukan --}}
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            color: #333;
            background-color: #fff;
            margin: 0;
            padding: 0;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, .15);
            font-size: 14px;
            line-height: 24px;
            color: #555;
        }
        .invoice-box table {
            width: 100%;
            line-height: inherit;
            text-align: left;
            border-collapse: collapse;
        }
        .invoice-box table td {
            padding: 5px;
            vertical-align: top;
        }
        .invoice-box table tr td:nth-child(2) {
            text-align: right;
        }
        .invoice-box table tr.top table td {
            padding-bottom: 20px;
        }
        .invoice-box table tr.top table td.title {
            padding-bottom: 20px;
        }
        .invoice-box table tr.information table td {
            padding-bottom: 40px;
        }
        .invoice-box table tr.heading td {
            background: #eee;
            border-bottom: 1px solid #ddd;
            font-weight: bold;
            padding: 8px 5px;
        }
        .invoice-box table tr.details td {
            padding-bottom: 20px;
        }
        .invoice-box table tr.item td {
            border-bottom: 1px solid #eee;
            padding: 8px 5px;
        }
        .invoice-box table tr.item.last td {
            border-bottom: none;
        }
        .invoice-box table tr.total td:nth-child(2) {
            border-top: 2px solid #eee;
            font-weight: bold;
        }
        @media only screen and (max-width: 600px) {
            .invoice-box table tr.top table td {
                width: 100%;
                display: block;
                text-align: center;
            }
            .invoice-box table tr.information table td {
                width: 100%;
                display: block;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <table cellpadding="0" cellspacing="0">
            <tr class="top">
                <td colspan="2">
                    <table class="border-b border-gray-100 pb-8">
                        <tr>
                            <td class="title" style="padding-bottom: 20px;">
                                <div style="display: flex; flex-direction: column;">
                                    <span style="font-size: 28px; font-weight: 900; color: #4f46e5; letter-spacing: -0.05em; line-height: 1;">LAPANGO</span>
                                    <span style="font-size: 8px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.2em; margin-top: 4px;">Official Booking Receipt</span>
                                </div>
                            </td>
                            <td class="text-right" style="text-align: right; padding-bottom: 20px;">
                                <h1 style="font-size: 18px; font-weight: 900; color: #1e293b; text-transform: uppercase; letter-spacing: 0.3em; margin: 0;">INVOICE</h1>
                                <p style="font-size: 10px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.1em; margin: 2px 0 0 0;">ID: #{{ $booking->id }}</p>
                                <p style="font-size: 9px; font-weight: 500; color: #94a3b8; margin: 2px 0 0 0;">Dibuat: {{ $booking->created_at->format('d M Y') }}</p>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr class="information">
                <td colspan="2">
                    <table>
                        <tr>
                            <td>
                                Ditagihkan Kepada:<br>
                                <span class="font-semibold">{{ $booking->customer_name }}</span><br>
                                {{ $booking->customer_phone }}
                            </td>
                            <td>
                                Dari:<br>
                                <span class="font-semibold">{{ $booking->lapangan->owner->name }} ({{ $booking->lapangan->name }})</span><br>
                                {{ $booking->lapangan->alamat }}<br>
                                {{ $booking->lapangan->owner->phone_number }}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr class="heading">
                <td>Deskripsi</td>
                <td class="text-right">Harga</td>
            </tr>

            <tr class="item">
                <td>
                    Booking Lapangan "{{ $booking->lapangan->name }}"<br>
                    Tanggal: {{ \Carbon\Carbon::parse($booking->tanggal_booking)->isoFormat('dddd, D MMMM Y') }}<br>
                    Waktu: {{ \Carbon\Carbon::parse($booking->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->jam_selesai)->format('H:i') }}
                </td>
                <td class="text-right">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
            </tr>

            <tr class="heading">
                <td>Rincian Pembayaran</td>
                <td class="text-right">Jumlah</td>
            </tr>

            @php
                $totalPaid = $booking->dp_paid_amount ?? 0;
                if (in_array($booking->status, ['paid', 'completed'])) {
                    $totalPaid = max($totalPaid, $booking->total_harga);
                }
                $remainingAmount = $booking->total_harga - $totalPaid;
                $remainingAmount = max(0, $remainingAmount);
            @endphp

            <tr class="item">
                <td>Total Harga Booking</td>
                <td class="text-right">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
            </tr>

            @if($booking->down_payment_amount > 0)
            <tr class="item">
                <td>Ketentuan DP (Down Payment)</td>
                <td class="text-right">Rp {{ number_format($booking->down_payment_amount, 0, ',', '.') }}</td>
            </tr>
            @endif

            @if($totalPaid > 0)
            <tr class="item text-emerald-600">
                <td>Total Sudah Dibayar</td>
                <td class="text-right">- Rp {{ number_format($totalPaid, 0, ',', '.') }}</td>
            </tr>
            @endif

            <tr class="total">
                <td></td>
                <td class="text-right font-bold text-lg {{ $remainingAmount > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                   Sisa Tagihan (Kekurangan): Rp {{ number_format($remainingAmount, 0, ',', '.') }}
                </td>
            </tr>

            <tr class="item last">
                <td>Status Pembayaran:</td>
                <td class="text-right">
                    <span class="font-semibold
                        @if(in_array($booking->status, ['paid', 'completed'])) text-green-700
                        @elseif(in_array($booking->status, ['dp_paid'])) text-blue-700
                        @elseif(in_array($booking->status, ['pending_payment', 'payment_submitted', 'full_payment_submitted'])) text-yellow-700
                        @else text-red-700
                        @endif">
                        {{ ['completed' => 'Selesai', 'paid' => 'Lunas', 'pending' => 'Menunggu', 'dp_paid' => 'DP Dibayar', 'ditolak' => 'Ditolak', 'cancelled' => 'Dibatalkan', 'dikonfirmasi' => 'Dikonfirmasi', 'pending_payment' => 'Menunggu Pembayaran', 'cancelled_by_owner' => 'Dibatalkan Oleh Owner', 'payment_submitted' => 'Pembayaran Diajukan', 'full_payment_submitted' => 'Pelunasan Diajukan'][$booking->status] ?? Str::title(str_replace('_', ' ', $booking->status)) }}
                    </span>
                </td>
            </tr>
        </table>

        @php $pembayaran = $booking->pembayaran->last(); @endphp
        @if ($pembayaran)
            <div class="mt-8 p-4 bg-gray-50 border border-gray-200 rounded-lg">
                <h4 class="font-semibold text-gray-700 mb-2">Informasi Pembayaran</h4>
                <p class="text-sm">Metode Pembayaran: <span class="font-medium">{{ $pembayaran->paymentMethod->name ?? 'N/A' }}</span></p>
                <p class="text-sm">Status Pembayaran: <span class="font-medium">{{ ['pending' => 'Menunggu', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak', 'batal' => 'Batal', 'dibatalkan' => 'Dibatalkan', 'waiting' => 'Menunggu Verifikasi', 'expire' => 'Kedaluwarsa', 'lunas' => 'Lunas', 'dibayar' => 'Lunas', 'paid' => 'Lunas', 'dp' => 'DP'][$pembayaran->status_pembayaran] ?? Str::title(str_replace('_', ' ', $pembayaran->status_pembayaran)) }}</span></p>
                <p class="text-sm">Jumlah Dibayar Terakhir: <span class="font-medium">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</span></p>
            </div>
        @endif
        
        <div class="mt-8 p-6 bg-amber-50 rounded-2xl border border-amber-100">
            <h4 class="text-xs font-black text-amber-800 uppercase tracking-widest mb-3 flex items-center gap-2">
                <i class="fas fa-exclamation-triangle"></i> Ketentuan Penting
            </h4>
            <ul class="text-[10px] text-amber-700/80 leading-relaxed space-y-1 font-medium italic" style="list-style-type: none; padding-left: 0;">
                <li style="margin-bottom: 4px;">• Pelanggan wajib hadir di lokasi maksimal 15 menit setelah waktu pemesanan dimulai.</li>
                <li style="margin-bottom: 4px;">• Jika melebihi batas waktu tersebut pelanggan belum hadir, uang pembayaran (DP/Lunas) dinyatakan hangus.</li>
                <li>• Pembayaran tidak dapat dikembalikan (non-refundable) dan tidak menerima protes jika terjadi keterlambatan.</li>
            </ul>
        </div>

        <div class="mt-10 text-center text-gray-500 text-xs">
            Terima kasih telah melakukan booking dengan kami!
        </div>
    </div>
</body>
</html>
