<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;

use App\Models\Booking;
use App\Models\Pembayaran;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Midtrans\Config; // Tambahkan ini
use Midtrans\Snap;   // Tambahkan ini
use Illuminate\Support\Str; // Tambahkan ini untuk generate random string   
use Illuminate\Support\Facades\Log; // Tambahkan ini untuk logging
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; // Tambahkan ini untuk authorization
use Illuminate\Support\Facades\Notification;
use App\Notifications\PaymentReceivedNotification;
use App\Notifications\PaymentSuccessNotification;

class PembayaranController extends Controller
{
    use AuthorizesRequests;
    public function callback(Request $request)
{
    $serverKey = config('services.midtrans.server_key');
    $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

    // 1. Validasi Signature Key (Keamanan)
    if ($hashed !== $request->signature_key) {
        Log::error('Midtrans Callback: Invalid Signature Key', ['data' => $request->all()]);
        return response()->json(['message' => 'Invalid signature'], 403);
    }

    // 2. Cari Booking berdasarkan midtrans_order_id
    $booking = Booking::where('midtrans_order_id', $request->order_id)->first();

    if (!$booking) {
        Log::error('Midtrans Callback: Booking not found', ['order_id' => $request->order_id]);
        return response()->json(['message' => 'Booking not found'], 404);
    }

    // 3. Update Status berdasarkan respond Midtrans
    $transactionStatus = $request->transaction_status;
    $type = $request->payment_type;
    $fraud = $request->fraud_status;

    DB::beginTransaction();
    try {
        if ($transactionStatus == 'capture' || $transactionStatus == 'settlement') {
            if ($fraud == 'challenge') {
                $booking->status = 'pending_payment'; // Butuh review manual
            } else {
                // Identifikasi Tipe Pembayaran: Membaca kata -DP- atau -FULL- dari order_id
                $isDp = str_contains($request->order_id, '-DP-'); 
                $booking->status = $isDp ? 'dp_paid' : 'paid';
                
                // Sinkronisasi dp_paid_amount: Catat jumlah uang yang masuk ke database
                if ($isDp) {
                    $booking->dp_paid_amount = $request->gross_amount;
                }

                // Otomatisasi Tabel Pembayaran: Buat record otomatis saat pembayaran sukses
                Pembayaran::updateOrCreate(
                    ['booking_id' => $booking->id, 'payment_type' => $isDp ? 'DP' : 'FULL'],
                    [
                        'user_id' => $booking->user_id,
                        'payment_method_id' => \App\Models\PaymentMethod::where('code', 'MIDTRANS_SNAP')->first()->id ?? null,
                        'jumlah_bayar' => $request->gross_amount,
                        'status_pembayaran' => 'diterima', // Status otomatis diterima
                        'verified_at' => now(), // Verifikasi otomatis oleh sistem
                        'verified_by' => null, // Tanpa admin karena otomatis Midtrans
                    ]
                );
            }
        } elseif ($transactionStatus == 'deny' || $transactionStatus == 'expire' || $transactionStatus == 'cancel') {
            $booking->status = 'payment_rejected';
        }

        $booking->save();
        DB::commit();

        return response()->json(['message' => 'Callback handled successfully']);
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Midtrans Callback Error: ' . $e->getMessage());
        return response()->json(['message' => 'Internal Server Error'], 500);
    }
}

    public function __construct() // Tambahkan constructor untuk Midtrans config
    {
        // Atur konfigurasi Midtrans
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = true; // Agar aman dari XSS
        Config::$is3ds = true;       // Aktifkan 3DS untuk keamanan tambahan
    }

    // Pelanggan: Form upload bukti pembayaran / Inisiasi Pembayaran Online
    public function create(Booking $booking)
    {
        // Security: Ensure booking belongs to the authenticated user
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke booking ini.');
        }

        // Check if booking was cancelled or rejected payment
        if ($booking->status === 'cancelled' || $booking->status === 'payment_rejected') {
            return redirect()->route('booking.myBooking')->with('error', 'Booking telah dibatalkan atau pembayaran sebelumnya ditolak.');
        }

        // Check if booking is already fully paid
        if ($booking->status === 'paid' || $booking->status === 'completed') {
            return redirect()->route('booking.myBooking')->with('info', 'Booking ini sudah lunas.');
        }

        // Hitung jumlah DP dan sisa pembayaran secara dinamis
        $totalHarga = $booking->total_harga;
        $dpPercentage = 0.5; // Persentase DP, bisa diambil dari pengaturan jika ada
        $dpAmount = $totalHarga * $dpPercentage;
        $alreadyPaid = $booking->dp_paid_amount ?? 0; // Jumlah yang sudah dibayar sebagai DP

        // Jumlah yang harus dibayar jika memilih DP
        $amountToPayForDp = $dpAmount;
        // Jumlah yang harus dibayar jika memilih Lunas (termasuk sisa pelunasan jika DP sudah dibayar)
        $amountToPayForFull = $totalHarga - $alreadyPaid;

        // Pastikan jumlah DP tidak 0 jika total_harga > 0 dan DP belum dibayar
        if ($amountToPayForDp <= 0 && $totalHarga > 0 && $booking->status === 'pending_payment') {
            return redirect()->back()->with('error', 'Jumlah DP tidak valid.');
        }

        // --- PERUBAHAN DIMULAI DI SINI ---

        // Ambil SEMUA metode pembayaran yang aktif
        $allActivePaymentMethods = \App\Models\PaymentMethod::where('is_active', true)->get();

        // Ambil Midtrans Client Key dari konfigurasi
        $midtransClientKey = config('services.midtrans.client_key');
        $snapToken = null; // Inisialisasi snapToken
        $midtransPaymentMethod = null; // Inisialisasi variabel untuk metode Midtrans

        // Cari metode pembayaran Midtrans dari metode yang aktif
        $midtransPaymentMethod = $allActivePaymentMethods->firstWhere('code', 'MIDTRANS_SNAP');

        // Logika untuk membuat Snap Token Midtrans jika Midtrans method ditemukan dan aktif
        if ($midtransPaymentMethod && $midtransClientKey) {
            // Asumsi: Untuk Midtrans, selalu bayar lunas atau berdasarkan status booking.
            // Jika status pending_payment, kita bisa menawarkannya sebagai DP via Midtrans juga,
            // namun saat ini logika di view dan controller lebih cenderung ke full payment.
            // Untuk kesederhanaan, kita gunakan amountToPayForFull jika tersedia, jika tidak, gunakan DP.
            // Jika booking masih pending_payment, dan Midtrans dipilih, ini bisa jadi untuk DP atau Lunas.
            // Kita perlu memastikan payload Midtrans sesuai dengan pilihan user.

            // Logika untuk menentukan jumlah yang akan dibayar via Midtrans
            // Prioritaskan full payment jika ada sisa, atau DP jika itu satu-satunya opsi yang tersisa atau jika booking masih pending.
            $grossAmount = 0;
            if ($booking->status === 'pending_payment') {
                // Jika status pending, tawarkan DP atau Full berdasarkan pilihan user nanti.
                // Namun, Snap Token perlu dibuat dengan jumlah tertentu.
                // Kita bisa default ke DP atau biarkan user memilih. Mari kita default ke DP jika tersedia.
                $grossAmount = $amountToPayForDp > 0 ? $amountToPayForDp : ($amountToPayForFull > 0 ? $amountToPayForFull : 0);
            } else { // Jika status sudah DP_PAID atau lain, gunakan sisa pelunasan
                $grossAmount = $amountToPayForFull > 0 ? $amountToPayForFull : 0;
            }
            
            // Jika setelah kalkulasi jumlahnya 0 dan bukan booking baru, mungkin tidak perlu Midtrans.
            if ($grossAmount <= 0 && $booking->status !== 'pending_payment') {
                $midtransPaymentMethod = null; // Disable Midtrans
            } elseif ($grossAmount <= 0 && $booking->status === 'pending_payment') {
                // Jika booking pending dan DP 0, cek lagi. Mungkin user harus bayar penuh.
                // Atau jika DP 0, maka DP adalah 0.
                $grossAmount = $amountToPayForDp; // DP bisa 0 atau lebih.
                if ($grossAmount <= 0) { // Jika DP tetap 0 atau negatif, cek full payment
                    $grossAmount = $amountToPayForFull > 0 ? $amountToPayForFull : 0;
                }
                if ($grossAmount <= 0) { // Jika keduanya 0, disable Midtrans
                    $midtransPaymentMethod = null;
                }
            }

            if ($midtransPaymentMethod && $grossAmount > 0) { // Pastikan masih ada metode dan jumlah > 0
                // Perbaiki order ID agar lebih unik dan informatif
                // Contoh: BOOKING-ID-TIPE-UNIK
                $orderId = 'BOOKING-' . $booking->id . '-' . ($grossAmount == $amountToPayForDp ? 'DP' : 'FULL') . '-' . Str::random(8); 

                // Buat detail transaksi untuk Midtrans
                $transactionDetails = [
                    'order_id' => $orderId,
                    'gross_amount' => (int) $grossAmount, // Midtrans butuh integer
                ];

                // Informasi pelanggan
                $customerDetails = [
                    'first_name' => $booking->user->name,
                    'email' => $booking->user->email,
                    'phone' => $booking->user->phone_number,
                ];

                // Item details (opsional tapi bagus untuk Midtrans)
                $itemDetails = [
                    [
                        'id' => $booking->id, // Gunakan ID booking sebagai ID item
                        'price' => (int) $grossAmount, // Sesuaikan dengan jumlah yang dibayar
                        'quantity' => 1,
                        'name' => 'Booking Lapangan ' . $booking->lapangan->name . ' (' . \Carbon\Carbon::parse($booking->tanggal_booking)->isoFormat('D MMMM Y') . ')',
                    ]
                ];

                // Gabungkan semua detail
                $payload = [
                    'transaction_details' => $transactionDetails,
                    'customer_details' => $customerDetails,
                    'item_details' => $itemDetails, // Tambahkan item details
                    'enabled_payments' => [ // Sesuaikan dengan yang diizinkan di Midtrans
                        'credit_card', 'gopay', 'shopeepay', 'permata_va', 'bca_va', 'bni_va', 'bri_va', 'echannel'
                    ],
                    'metadata' => [
                        'booking_id' => $booking->id,
                        // Kita perlu menyimpan tipe pembayaran yang sedang diproses untuk callback Midtrans
                        // Ini bisa menjadi masalah jika user memilih DP tapi payload dikirim sbg FULL
                        // Untuk saat ini, kita set metadata payment_type berdasarkan $grossAmount yang dikirim
                        'payment_type' => ($grossAmount == $amountToPayForDp) ? 'dp' : 'full',
                    ],
                    'expiry' => [
                        'start_time' => now()->format('Y-m-d H:i:s O'),
                        'unit' => 'minutes',
                        'duration' => 30,
                    ],
                ];

                try {
                    $snapToken = Snap::getSnapToken($payload);
                    // Simpan order_id Midtrans ke booking untuk referensi callback
                    $booking->update(['midtrans_order_id' => $orderId]);
                } catch (\Exception $e) {
                    Log::error('Gagal mendapatkan Snap Token Midtrans di PembayaranController: ' . $e->getMessage(), ['exception' => $e]);
                    // Jika gagal, nonaktifkan opsi Midtrans untuk view ini
                    $midtransPaymentMethod = null;
                    session()->flash('error', 'Gagal membuat token pembayaran Midtrans. Silakan coba lagi atau pilih metode lain.');
                }
            } elseif ($midtransPaymentMethod && $grossAmount <= 0) {
                // Jika metode Midtrans ada tapi tidak ada jumlah yang harus dibayar, nonaktifkan.
                $midtransPaymentMethod = null;
            }
        } else {
            Log::warning('Midtrans payment method not found or not active, or Midtrans client key not configured.');
        }

        // Kembalikan view dengan SEMUA metode pembayaran aktif DAN detail Midtrans
        return view('pembayaran.create', compact(
            'booking',
            'totalHarga',
            'dpAmount',
            'amountToPayForDp',
            'amountToPayForFull',
            'allActivePaymentMethods', // *** MENGGUNAKAN SEMUA METODE AKTIF ***
            'midtransClientKey',
            'midtransPaymentMethod', // Metode Midtrans spesifik (bisa null jika tidak ditemukan/gagal)
            'snapToken' // Token Midtrans (bisa null)
        ));
    }



    /**
     * Pelanggan: Simpan bukti pembayaran (DP atau Pelunasan).
     * Handle upload proof of payment for both Down Payment and Full Payment.
     */
    public function store(Request $request, Booking $booking)
    {
        // Security: Ensure booking belongs to the authenticated user
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke booking ini.');
        }

        // Determine if it's a DP payment or a full payment based on user selection
        $requestedPaymentType = $request->input('payment_type');
        $isDpPayment = ($requestedPaymentType === 'dp');
        $paymentTypeForDb = $isDpPayment ? 'DP' : 'FULL'; // For DB storage

        // Calculate actual DP amount based on total_harga
        $dpPercentage = 0.5; // Can be pulled from settings if needed
        $calculatedDpAmount = $booking->total_harga * $dpPercentage;
        $remainingToPay = $booking->total_harga - ($booking->dp_paid_amount ?? 0);

        // Set target amount for validation based on requested payment type
        if ($requestedPaymentType === 'dp') {
            $targetAmount = $calculatedDpAmount;
        } else { // full payment
            $targetAmount = $remainingToPay;
        }

        // Basic validation for status
        if ($booking->status === 'paid' || $booking->status === 'completed') {
            return redirect()->route('booking.show', $booking)->with('info', 'Booking ini sudah lunas.');
        }

        // Only allow full payment if DP is already paid or it's a full payment option from the start
        if ($requestedPaymentType === 'full' && $booking->status === 'pending_payment') {
             return redirect()->route('booking.show', $booking)->with('error', 'Pelunasan hanya bisa dilakukan setelah Down Payment dibayar, atau Anda memilih untuk langsung melunasi.');
        }

        if ($targetAmount <= 0 && $requestedPaymentType === 'full') {
            return redirect()->route('booking.show', $booking)->with('info', 'Tidak ada pembayaran yang harus dilunasi.');
        }

        $request->validate([
            'bukti_pembayaran' => 'required|file|image|mimes:jpg,jpeg,png|max:2048', // Max 2MB, images only
            'jumlah_bayar' => 'required|numeric|min:1', // Changed to numeric
            'payment_method_id' => 'required|exists:payment_methods,id', // Validasi baru
            'payment_type' => ['required', Rule::in(['dp', 'full'])], // Validasi untuk tipe pembayaran
        ]);

        if ((float) $request->jumlah_bayar < $targetAmount) { // Compare as float
            return back()->with('error', 'Jumlah bayar tidak boleh kurang dari '.($isDpPayment ? 'DP (Rp '.number_format($targetAmount, 0, ',', '.').')' : 'sisa pelunasan (Rp '.number_format($targetAmount, 0, ',', '.').')').'.')->withInput();
        }

        $filePath = null;
        if ($request->hasFile('bukti_pembayaran')) {
            // Delete old proof for the specific payment type if it exists
            $existingPembayaran = Pembayaran::where('booking_id', $booking->id)
                                             ->where('payment_type', $paymentTypeForDb) // Use new $paymentTypeForDb
                                             ->first();
            if ($existingPembayaran && $existingPembayaran->bukti_pembayaran) {
                Storage::disk('public')->delete($existingPembayaran->bukti_pembayaran);
            }
            $filePath = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');
        }

        DB::beginTransaction();
        try {
            // Create or update payment record
            $pembayaran = Pembayaran::updateOrCreate(
                ['booking_id' => $booking->id, 'payment_type' => $paymentTypeForDb], // Use new $paymentTypeForDb
                [
                    'user_id' => Auth::id(),
                    'payment_method_id' => $request->payment_method_id, // Menggunakan ID metode pembayaran yang dipilih
                    'bukti_pembayaran' => $filePath,
                    'jumlah_bayar' => $request->jumlah_bayar,
                    'status_pembayaran' => 'waiting', // Set payment status to waiting
                    // payment_type is already in updateOrCreate criteria
                ]
            );

            // Update booking status based on payment type
            $booking->status = $isDpPayment ? 'payment_submitted' : 'full_payment_submitted';
            $booking->save();

            DB::commit();

            // Notify owner via WhatsApp
            $ownerWhatsappMessage = WhatsappService::ownerNewPaymentMessage($booking, $paymentTypeForDb);
            session()->flash('ownerWhatsappLink', WhatsappService::generateLink($booking->lapangan->owner->phone_number ?? '', $ownerWhatsappMessage));

            // Notify Owner in app
            $owner = $booking->lapangan->owner;
            if ($owner) {
                $owner->notify(new PaymentReceivedNotification($booking, $isDpPayment ? 'DP' : 'Pelunasan'));
            }

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error uploading payment proof: ' . $e->getMessage(), ['booking_id' => $booking->id, 'payment_type' => $paymentTypeForDb]);
            return redirect()->route('booking.show', $booking)->with('error', 'Terjadi kesalahan saat mengunggah bukti pembayaran.');
        }

        return redirect()->route('booking.show', $booking)->with('success', 'Bukti pembayaran '.($isDpPayment ? 'DP' : 'pelunasan').' berhasil diunggah dan sedang menunggu verifikasi.');
    }

    // Owner / Admin: List pembayaran
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Pembayaran::with(['booking.lapangan', 'booking.user'])->latest();

        if ($user->role === 'owner') {
            $ownerLapanganIds = $user->lapangans->pluck('id');
            $query->whereHas('booking', function ($q) use ($ownerLapanganIds) {
                $q->whereIn('lapangan_id', $ownerLapanganIds);
            });
        } elseif ($user->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        $pembayaran = $query->paginate(10);

        return view('pembayaran.index', compact('pembayaran'));
    }

    // Owner / Admin: Verifikasi pembayaran
    public function verify(Request $request, Pembayaran $pembayaran)
    {
        
        $this->authorize('verify', $pembayaran); // Use Policy for authorization

        $request->validate([
            'status' => ['required', Rule::in(['diterima', 'ditolak'])],
            'alasan_ditolak' => Rule::requiredIf($request->status === 'ditolak').'|nullable|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            // Update Pembayaran record
            $pembayaran->status_pembayaran = $request->status;
            $pembayaran->alasan_ditolak = $request->status === 'ditolak' ? $request->alasan_ditolak : null;
            $pembayaran->verified_by = Auth::id();
            $pembayaran->verified_at = now();
            $pembayaran->save();

            // Update associated Booking's status
            $booking = $pembayaran->booking;
            if ($request->status === 'diterima') {
                if ($pembayaran->payment_type == 'FULL') { // Changed from OFFLINE_FULL to FULL
                    $booking->status = 'paid'; // Full payment received
                    // No need to update dp_paid_amount here, it should already be set from DP verification
                } elseif ($pembayaran->payment_type == 'DP') { 
                    $booking->status = 'dp_paid'; // DP verified
                    $booking->dp_paid_amount = $pembayaran->jumlah_bayar; // Store DP amount paid
                }
            } else { // status is 'ditolak'
                $booking->status = 'payment_rejected';
                // Reset dp_paid_amount if DP was rejected? Or let it stay for re-submission?
                // For now, will leave dp_paid_amount as is on rejection.
            }
            $booking->save(); // Save the updated booking status

            DB::commit();

            // Notifikasi dalam aplikasi
            if ($request->status === 'diterima') {
                $booking->user->notify(new PaymentSuccessNotification($booking));
            }

            // Send notification to customer via WhatsApp
            $customerWhatsappMessage = WhatsappService::customerPaymentVerifiedMessage($booking, $request->status, $request->alasan_ditolak);
            session()->flash('customerWhatsappLink', WhatsappService::generateLink($booking->user->phone_number ?? '', $customerWhatsappMessage));

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Terjadi kesalahan saat verifikasi pembayaran: '.$e->getMessage());
        }

        return back()->with('success', 'Verifikasi pembayaran berhasil diperbarui.');
    }
}
