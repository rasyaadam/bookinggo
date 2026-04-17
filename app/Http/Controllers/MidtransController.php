<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Pembayaran; // Tambahkan ini jika belum ada
use App\Models\PaymentMethod; // Tambahkan ini jika belum ada
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log; // Import the Log facade
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;
use Midtrans\Notification as MidtransNotification; // Alias untuk Midtrans
use Illuminate\Support\Facades\Notification; // Tambahkan ini untuk dispatch notifikasi
use App\Notifications\NewBookingNotification;
use App\Notifications\PaymentSuccessNotification;
use App\Notifications\PaymentReceivedNotification;

class MidtransController extends Controller
{
    protected $bookingService;

    public function __construct(\App\Services\BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
        
        // Atur konfigurasi Midtrans
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = true; // Agar aman dari XSS
        Config::$is3ds = true;       // Aktifkan 3DS untuk keamanan tambahan
    }

    /**
     * Menangani notifikasi (webhook) dari Midtrans untuk pembaruan status pembayaran.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function notification(Request $request)
    {
        // LOG AGRESIF: Lihat apa yang dikirim Midtrans
        Log::info('--- MIDTRANS WEBHOOK START ---');
        $payload = $request->all();
        Log::info('Raw Payload: ', $payload);
        
        // Konfigurasi Midtrans
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');

        $orderId = $payload['order_id'] ?? null;
        $statusCode = $payload['status_code'] ?? null;
        $grossAmount = $payload['gross_amount'] ?? null;
        $signatureKeyReceived = $payload['signature_key'] ?? null;
        $serverKey = config('services.midtrans.server_key');

        // 1. Validasi Signature Key (SANGAT KRUSIAL)
        $signatureKeyGenerated = hash("sha512", $orderId . $statusCode . $grossAmount . $serverKey);
        
        if ($signatureKeyGenerated !== $signatureKeyReceived) {
            Log::error('Midtrans Signature Mismatch!', [
                'order_id' => $orderId,
                'received' => $signatureKeyReceived,
                'generated' => $signatureKeyGenerated
            ]);
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $transactionStatus = $payload['transaction_status'] ?? null;
        $fraudStatus = $payload['fraud_status'] ?? null;

        Log::info('Midtrans Signature Validated OK', ['order_id' => $orderId, 'status' => $transactionStatus]);

        // --- LOGIKA BARU: PENANGANAN NEWBOOK ---
        if ($orderId && str_starts_with($orderId, 'NEWBOOK-')) {
            if ($transactionStatus == 'settlement' || $transactionStatus == 'capture') {
                
                // 1. Cari booking yang sudah dibuat di store() tadi
                $booking = Booking::where('midtrans_order_id', $orderId)->first();

                // AMBIL METADATA DENGAN CARA YANG LEBIH AMAN (Handling stdClass nesting)
                $rawMetadata = $payload['metadata'] ?? [];
                $metadata = (is_object($rawMetadata) && isset($rawMetadata->stdClass)) ? (array) $rawMetadata->stdClass : (array) $rawMetadata;

                DB::beginTransaction();
                try {
                    if (!$booking) {
                        // FALLBACK: Jika karena suatu alasan booking belum dibuat di store() (jarang terjadi)
                        Log::info('Webhook Fallback: Creating missing booking for ' . $orderId);
                        
                        $userId = (int) ($metadata['user_id'] ?? 0);
                        $lapanganId = (int) ($metadata['lapangan_id'] ?? 0);
                        $totalHarga = (float) ($metadata['total_harga'] ?? 0);
                        $tanggalBooking = $metadata['tanggal_booking'] ?? null;
                        $jamMulai = $metadata['jam_mulai'] ?? null;
                        $jamSelesai = $metadata['jam_selesai'] ?? null;

                        $bookingService = app(\App\Services\BookingService::class);
                        $user = \App\Models\User::find($userId);
                        
                        if (!$user) {
                            Log::error('NewBooking Error: User not found', ['user_id' => $userId]);
                            return response()->json(['message' => 'User not found'], 404);
                        }

                        $booking = $bookingService->createBooking([
                            'lapangan_id' => $lapanganId,
                            'jadwal_id' => $metadata['jadwal_id'] ?? null,
                            'tanggal_booking' => $tanggalBooking,
                            'jam_mulai' => $jamMulai,
                            'jam_selesai' => $jamSelesai,
                        ], $user, $totalHarga);
                    }

                    // 2. Update Status Booking & Catat Pembayaran
                    $paymentType = $metadata['payment_type'] ?? 'full';
                    $isDp = ($paymentType === 'dp');
                    
                    $booking->status = $isDp ? 'dp_paid' : 'paid';
                    $booking->dp_paid_amount = (float) $grossAmount;
                    $booking->midtrans_order_id = $orderId;
                    $booking->save();

                    Pembayaran::create([
                        'booking_id' => $booking->id,
                        'user_id' => $booking->user_id,
                        'payment_type' => $isDp ? 'DP' : 'FULL',
                        'payment_method_id' => PaymentMethod::where('code', 'MIDTRANS_SNAP')->first()->id ?? null,
                        'jumlah_bayar' => (float) $grossAmount,
                        'status_pembayaran' => 'diterima',
                        'midtrans_transaction_id' => $payload['transaction_id'] ?? null,
                        'verified_at' => now(),
                    ]);

                    DB::commit();

                    // Notifikasi
                    $owner = $booking->lapangan->owner;
                    if ($owner) $owner->notify(new NewBookingNotification($booking));
                    $booking->user->notify(new PaymentSuccessNotification($booking));

                    Log::info('--- NEWBOOK SUCCESS PROCESSED ---', ['booking_id' => $booking->id, 'order_id' => $orderId]);
                    return response()->json(['message' => 'Booking updated successfully']);

                } catch (\Exception $e) {
                    DB::rollBack();
                    Log::error('Midtrans NewBooking Error: ' . $e->getMessage());
                    return response()->json(['message' => 'Internal Server Error'], 500);
                }
            }
            return response()->json(['message' => 'Notification processed']);
        }

        // --- LOGIKA LAMA (PELUNASAN / DP EXISTING) ---
        $orderIdParts = explode('-', $orderId);
        $bookingId = $orderIdParts[1] ?? null;
        $paymentTypeTag = strtoupper($orderIdParts[2] ?? 'FULL');

        if (!$bookingId) {
            Log::error('Midtrans Notification: Invalid Order ID format', ['order_id' => $orderId]);
            return response()->json(['message' => 'Invalid Order ID format'], 400);
        }

        $booking = Booking::with(['user', 'lapangan.owner'])->find($bookingId);

        if (!$booking) {
            Log::error('Midtrans Notification: Booking not found', ['booking_id' => $bookingId]);
            return response()->json(['message' => 'Booking not found'], 404);
        }

        DB::beginTransaction();
        try {
            $isSuccess = false;
            if ($transactionStatus == 'settlement' || ($transactionStatus == 'capture' && $fraudStatus == 'accept')) {
                $isSuccess = true;
            }

            if ($isSuccess) {
                $isDp = ($paymentTypeTag === 'DP');
                $booking->dp_paid_amount = (float) ($booking->dp_paid_amount ?? 0) + (float) $grossAmount;
                $booking->status = $isDp ? 'dp_paid' : 'paid';
                
                Pembayaran::updateOrCreate(
                    [
                        'booking_id' => $booking->id, 
                        'payment_type' => $isDp ? 'DP' : 'FULL',
                        'midtrans_transaction_id' => $payload['transaction_id'] ?? null
                    ],
                    [
                        'user_id' => $booking->user_id,
                        'payment_method_id' => PaymentMethod::where('code', 'MIDTRANS_SNAP')->first()->id ?? null,
                        'jumlah_bayar' => (float) $grossAmount,
                        'status_pembayaran' => 'diterima',
                        'verified_at' => now(),
                    ]
                );
                
                $booking->save();
                DB::commit();

                // Notifikasi Pembayaran Berhasil
                $booking->user->notify(new PaymentSuccessNotification($booking));

                // Beritahu Owner ada pembayaran yang masuk/lunas
                $owner = $booking->lapangan->owner;
                if ($owner) {
                    $owner->notify(new PaymentReceivedNotification($booking, $isDp ? 'DP' : 'Pelunasan'));
                }

                Log::info('Existing Booking Payment Success', ['booking_id' => $booking->id]);
            }
            return response()->json(['message' => 'Notification processed']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Existing Booking Notification Error: ' . $e->getMessage());
            return response()->json(['message' => 'Internal Server Error'], 500);
        }
    }

    /**
     * Meminta Snap Token dari Midtrans untuk Popup Pembayaran
     *
     * @param Request $request
     * @param Booking $booking
     * @return \Illuminate\Http\JsonResponse
     */
    public function createSnapToken(Request $request, Booking $booking)
    {
        try {
            // Validasi Input
            $request->validate([
                'payment_type' => 'required|in:dp,full',
                'amount' => 'required|numeric|min:1',
            ]);

            $paymentType = $request->input('payment_type');
            $grossAmount = $request->input('amount');

            // --- Generate Order ID Unik ---
            // Format: BOOKING-{ID}-{DP/FULL}-{RANDOM}
            $orderId = 'BOOKING-' . $booking->id . '-' . strtoupper($paymentType) . '-' . \Illuminate\Support\Str::random(5);

            // Siapkan Payload untuk Midtrans Snap
            $payload = [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => (int) $grossAmount,
                ],
                'customer_details' => [
                    'first_name' => $booking->user->name,
                    'email' => $booking->user->email,
                    'phone' => $booking->user->phone_number,
                ],
                'item_details' => [
                    [
                        'id' => $booking->id,
                        'price' => (int) $grossAmount,
                        'quantity' => 1,
                        'name' => 'Pembayaran ' . strtoupper($paymentType) . ' - ' . $booking->lapangan->name,
                    ]
                ],
                'expiry' => [
                    'start_time' => now()->format('Y-m-d H:i:s O'),
                    'unit' => 'minutes',
                    'duration' => 30,
                ],
            ];

            // Dapatkan Snap Token
            $snapToken = Snap::getSnapToken($payload);

            if ($snapToken) {
                // Simpan Order ID sementara ke booking (opsional, tapi disarankan)
                $booking->update(['midtrans_order_id' => $orderId]);
                
                return response()->json([
                    'status' => 'success',
                    'snap_token' => $snapToken,
                    'order_id' => $orderId
                ]);
            }

            return response()->json(['status' => 'error', 'message' => 'Gagal mendapatkan Snap Token dari Midtrans'], 500);

        } catch (\Exception $e) {
            Log::error('Midtrans createSnapToken Error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error', 
                'message' => 'Terjadi kesalahan sistem saat menghubungi Midtrans: ' . $e->getMessage()
            ], 500);
        }
    }
}
