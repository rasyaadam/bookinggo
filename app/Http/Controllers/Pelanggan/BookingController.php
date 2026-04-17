<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;

use App\Models\Booking;
use App\Models\Jadwal;
use App\Models\JadwalOverride;
use App\Models\Lapangan;
use App\Models\JadwalLapangan; // Import JadwalLapangan model
use App\Models\HargaKhusus;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; // Tambahkan ini
use Barryvdh\DomPDF\Facade\Pdf;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap as MidtransSnap;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    use AuthorizesRequests; // Tambahkan ini
    
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
        
        // Konfigurasi Midtrans
        MidtransConfig::$serverKey = config('services.midtrans.server_key');
        MidtransConfig::$isProduction = config('services.midtrans.is_production');
        MidtransConfig::$isSanitized = true;
        MidtransConfig::$is3ds = true;
    }

    /**
     * Tampilkan detail lapangan dan jadwal yang tersedia (Logika Baru).
     */
    public function showLapangan(Request $request, Lapangan $lapangan)
    {
        if ($lapangan->status !== 'approved') {
            return redirect()->route('home')->with('error', 'Lapangan ini tidak tersedia untuk dibooking.');
        }

        $selectedDate = $request->input('tanggal');
        $jadwals = collect();

        if ($selectedDate) {
            $formattedDate = Carbon::parse($selectedDate)->format('Y-m-d');
            $indonesianDayName = Carbon::parse($formattedDate)->locale('id')->dayName;

            // Ambil jadwal reguler tanpa filter override di awal
            $rawSchedules = $lapangan->jadwals()
                ->where('hari', $indonesianDayName)
                ->where('status', 'aktif')
                ->orderBy('jam_mulai')
                ->get();
            
            // Ambil override untuk mengecek slot libur (off)
            $overrides = $lapangan->overrides()
                ->where('start_date', '<=', $formattedDate)
                ->where('end_date', '>=', $formattedDate)
                ->get();

            $fullDayUnavailable = $overrides->first(function ($override) {
                return $override->status === 'unavailable' && is_null($override->jam_mulai) && is_null($override->jam_selesai);
            });

            // Cek booking yang sudah ada untuk tanggal tersebut
            $bookedTimes = Booking::where('lapangan_id', $lapangan->id)
                ->where('tanggal_booking', $formattedDate)
                ->whereIn('status', ['paid', 'dp_paid', 'completed', 'confirmed', 'payment_verified'])
                ->get(['jam_mulai', 'jam_selesai']);

            $allSlots = [];
            
            $now = Carbon::now();
            $isToday = $now->format('Y-m-d') === $formattedDate;

            if ($fullDayUnavailable) {
                // Jika libur seharian, tandai semua jadwal sebagai off
                foreach ($rawSchedules as $jadwal) {
                    $start = Carbon::parse($jadwal->jam_mulai);
                    $end   = Carbon::parse($jadwal->jam_selesai);
                    while ($start->lt($end)) {
                        $slotEnd = $start->copy()->addMinutes(60);
                        if ($slotEnd->gt($end)) break;
                        $allSlots[] = [
                            'original_jadwal_id' => $jadwal->id,
                            'id'        => $jadwal->id . '_' . $start->format('Hi'),
                            'start_time'=> $start->format('H:i'),
                            'end_time'  => $slotEnd->format('H:i'),
                            'harga'     => (float) ($jadwal->harga_per_jam ?? $lapangan->price_per_hour),
                            'is_booked' => false,
                            'is_past'   => false,
                            'status'    => 'off',
                        ];
                        $start->addMinutes(60);
                    }
                }
            } elseif ($rawSchedules->isNotEmpty()) {
                // Muat semua aturan harga khusus untuk lapangan ini sekali saja
                $hariIndo = strtolower(Carbon::parse($formattedDate)->locale('id')->dayName);
                $hargaKhususList = HargaKhusus::where('lapangan_id', $lapangan->id)
                    ->where('is_active', true)
                    ->where(function ($q) use ($hariIndo) {
                        $q->where('hari', $hariIndo)->orWhereNull('hari');
                    })
                    ->get();

                foreach ($rawSchedules as $jadwal) {
                    $start = Carbon::parse($jadwal->jam_mulai);
                    $end   = Carbon::parse($jadwal->jam_selesai);

                    while ($start->lt($end)) {
                        $slotEnd = $start->copy()->addMinutes(60);
                        if ($slotEnd->gt($end)) break;

                        $currentTimeStr = $start->format('H:i:s');
                        $nextTimeStr    = $slotEnd->format('H:i:s');

                        // Terapkan harga khusus jika ada yang cocok
                        $matchedRule = $hargaKhususList->first(function ($rule) use ($start, $slotEnd) {
                            return $rule->jam_mulai < $slotEnd->format('H:i:s')
                                && $rule->jam_selesai > $start->format('H:i:s');
                        });
                        $hourlyRate = $matchedRule
                            ? (float) $matchedRule->harga
                            : (float) ($jadwal->harga_per_jam ?? $lapangan->price_per_hour);

                        // Cek apakah slot ini libur (off) berdasarkan override jam
                        $isOff = $overrides->contains(function ($override) use ($currentTimeStr, $nextTimeStr) {
                            return ($override->status === 'unavailable' &&
                                    !is_null($override->jam_mulai) &&
                                    $currentTimeStr < $override->jam_selesai &&
                                    $nextTimeStr > $override->jam_mulai);
                        });

                        // Cek ketersediaan booking
                        $isBooked = $bookedTimes->contains(function ($booking) use ($currentTimeStr, $nextTimeStr) {
                            return ($currentTimeStr < $booking->jam_selesai && $nextTimeStr > $booking->jam_mulai);
                        });

                        $isPast = false;
                        if ($isToday) {
                            $slotStartDateTime = Carbon::parse($formattedDate . ' ' . $start->format('H:i:s'));
                            if ($slotStartDateTime->lt($now)) {
                                $isPast = true;
                            }
                        }

                        $allSlots[] = [
                            'original_jadwal_id' => $jadwal->id,
                            'id'         => $jadwal->id . '_' . $start->format('Hi'),
                            'start_time' => $start->format('H:i'),
                            'end_time'   => $slotEnd->format('H:i'),
                            'harga'      => $hourlyRate,
                            'is_booked'  => $isBooked,
                            'is_past'    => $isPast,
                            'status'     => $isOff ? 'off' : 'aktif',
                            'has_special_price' => $matchedRule !== null,
                            'special_label' => $matchedRule?->label,
                        ];
                        $start->addMinutes(60);
                    }
                }
            }
            $jadwals = collect($allSlots)->sortBy('start_time');
        }

        $reviews = $lapangan->topLevelReviews()->with(['user', 'replies.user'])->latest()->paginate(5, ['*'], 'reviews_page');
        $averageRating = $lapangan->reviews()->avg('rating');
        $reviewCount = $lapangan->reviews()->whereNull('parent_id')->count();

        $userHasBookedAndNotReviewed = false;
        $hasCompletedBooking = false;
        $hasAlreadyReviewed = false;

        if (Auth::check()) {
            $user = Auth::user();
            $hasCompletedBooking = Booking::where('user_id', $user->id)
                ->where('lapangan_id', $lapangan->id)
                ->whereIn('status', ['paid', 'confirmed', 'completed'])
                ->exists();
            $hasAlreadyReviewed = $lapangan->reviews()->where('user_id', $user->id)->whereNull('parent_id')->exists();
            $userHasBookedAndNotReviewed = $hasCompletedBooking && !$hasAlreadyReviewed;
        }

        $pendingCheckouts = [];
        if (Auth::check()) {
            $pendingCheckouts = collect(session('pending_checkouts', []))->filter(function ($item) {
                return Carbon::parse($item['expires_at'])->isFuture();
            })->all();
        }

        return view('pelanggan.booking.show-lapangan', compact(
            'lapangan', 
            'selectedDate', 
            'jadwals', 
            'reviews', 
            'userHasBookedAndNotReviewed', 
            'hasCompletedBooking', 
            'hasAlreadyReviewed', 
            'averageRating', 
            'reviewCount',
            'pendingCheckouts'
        ));
    }

    /**
     * API untuk mengambil slot waktu yang tersedia via AJAX (Logika Baru).
     */
    public function getAvailableTimeSlots(Request $request, Lapangan $lapangan)
    {
        try {
            $request->validate([
                'date' => 'required|date_format:d-m-Y',
            ]);

            if ($lapangan->status !== 'approved') {
                return response()->json(['message' => 'Lapangan ini tidak aktif.'], 404);
            }

            $formattedDate = Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d');

            $indonesianDayName = Carbon::parse($formattedDate)->locale('id')->dayName;

            // 1. Ambil Jadwal reguler
            $rawSchedules = $lapangan->jadwals()
                ->where('hari', $indonesianDayName)
                ->where('status', 'aktif')
                ->orderBy('jam_mulai')
                ->get();
            
            // Ambil override untuk mengecek slot libur (off)
            $overrides = $lapangan->overrides()
                ->where('start_date', '<=', $formattedDate)
                ->where('end_date', '>=', $formattedDate)
                ->get();

            $fullDayUnavailable = $overrides->first(function ($override) {
                return $override->status === 'unavailable' && is_null($override->jam_mulai) && is_null($override->jam_selesai);
            });
            
            // 2. Ambil data booking yang sudah ada
            $bookedTimes = Booking::where('lapangan_id', $lapangan->id)
                ->where('tanggal_booking', $formattedDate)
                ->whereIn('status', ['paid', 'dp_paid', 'completed', 'confirmed', 'payment_verified'])
                ->get(['jam_mulai', 'jam_selesai']);

            $allSlots = [];
            
            $now = Carbon::now();
            $isToday = $now->format('Y-m-d') === $formattedDate;

            if ($fullDayUnavailable) {
                // Jika libur seharian, tandai semua jadwal sebagai off
                foreach ($rawSchedules as $jadwal) {
                    $start = Carbon::parse($jadwal->jam_mulai);
                    $end   = Carbon::parse($jadwal->jam_selesai);
                    while ($start->lt($end)) {
                        $slotEnd = $start->copy()->addMinutes(60);
                        if ($slotEnd->gt($end)) break;
                        $allSlots[] = [
                            'original_jadwal_id' => $jadwal->id,
                            'id'        => $jadwal->id . '_' . $start->format('Hi'),
                            'start_time'=> $start->format('H:i'),
                            'end_time'  => $slotEnd->format('H:i'),
                            'harga'     => (float) ($jadwal->harga_per_jam ?? $lapangan->price_per_hour),
                            'is_booked' => false,
                            'is_past'   => false,
                            'status'    => 'off',
                        ];
                        $start->addMinutes(60);
                    }
                }
            } elseif ($rawSchedules->isNotEmpty()) {
                // Muat semua aturan harga khusus untuk lapangan ini sekali saja
                $hariIndo = strtolower(Carbon::parse($formattedDate)->locale('id')->dayName);
                $hargaKhususList = HargaKhusus::where('lapangan_id', $lapangan->id)
                    ->where('is_active', true)
                    ->where(function ($q) use ($hariIndo) {
                        $q->where('hari', $hariIndo)->orWhereNull('hari');
                    })
                    ->get();

                foreach ($rawSchedules as $jadwal) {
                    $start = Carbon::parse($jadwal->jam_mulai);
                    $end   = Carbon::parse($jadwal->jam_selesai);

                    while ($start->lt($end)) {
                        $slotEnd = $start->copy()->addMinutes(60);
                        if ($slotEnd->gt($end)) break;

                        $currentTimeStr = $start->format('H:i:s');
                        $nextTimeStr    = $slotEnd->format('H:i:s');

                        // Terapkan harga khusus jika ada yang cocok
                        $matchedRule = $hargaKhususList->first(function ($rule) use ($start, $slotEnd) {
                            return $rule->jam_mulai < $slotEnd->format('H:i:s')
                                && $rule->jam_selesai > $start->format('H:i:s');
                        });
                        $hourlyRate = $matchedRule
                            ? (float) $matchedRule->harga
                            : (float) ($jadwal->harga_per_jam ?? $lapangan->price_per_hour);

                        // Cek apakah slot ini libur (off) berdasarkan override jam
                        $isOff = $overrides->contains(function ($override) use ($currentTimeStr, $nextTimeStr) {
                            return ($override->status === 'unavailable' &&
                                    !is_null($override->jam_mulai) &&
                                    $currentTimeStr < $override->jam_selesai &&
                                    $nextTimeStr > $override->jam_mulai);
                        });

                        // Cek ketersediaan
                        $isBooked = $bookedTimes->contains(function ($booking) use ($currentTimeStr, $nextTimeStr) {
                            return ($currentTimeStr < $booking->jam_selesai && $nextTimeStr > $booking->jam_mulai);
                        });

                        $isPast = false;
                        if ($isToday) {
                            $slotStartDateTime = Carbon::parse($formattedDate . ' ' . $start->format('H:i:s'));
                            $expiryThreshold = $slotStartDateTime->copy()->addMinutes(5);
                            if ($now->greaterThanOrEqualTo($expiryThreshold)) {
                                $isPast = true;
                            }
                        }

                        $allSlots[] = [
                            'original_jadwal_id' => $jadwal->id,
                            'id'         => $jadwal->id . '_' . $start->format('Hi'),
                            'start_time' => $start->format('H:i'),
                            'end_time'   => $slotEnd->format('H:i'),
                            'harga'      => $hourlyRate,
                            'is_booked'  => $isBooked,
                            'is_past'    => $isPast,
                            'status'     => $isOff ? 'off' : 'aktif',
                            'has_special_price' => $matchedRule !== null,
                            'special_label'     => $matchedRule?->label,
                        ];
                        $start->addMinutes(60);
                    }
                }
            }

            // Determine message based on overrides
            $message = '';
            if (empty($allSlots)) {
                // Check for JadwalOverride with unavailable status and description
                $override = \App\Models\JadwalOverride::where('lapangan_id', $lapangan->id)
                    ->where('start_date', '<=', $formattedDate)
                    ->where('end_date', '>=', $formattedDate)
                    ->where('status', 'unavailable')
                    ->whereNotNull('description') // Ensure there is a description
                    ->first();

                if ($override) {
                    $message = $override->description; // Use the owner's description
                } else {
                    // Fallback to a generic message if no specific description is found
                    $message = 'Lapangan tidak tersedia untuk tanggal ini.'; 
                }
            }

            return response()->json([
                'schedules' => collect($allSlots),
                'message' => $message, // Use the determined message
            ]);
        } catch (\Exception $e) {
            Log::error('Error in getAvailableTimeSlots: '.$e->getMessage());
            return response()->json(['message' => 'Terjadi kesalahan saat memuat jadwal.'], 500);
        }
    }

    /**
     * Show the form for creating a new resource (booking confirmation).
     */
   public function create(Request $request)
{
    $validated = $request->validate([
        'lapangan' => 'required|exists:lapangans,id',
        'tanggal' => 'required|date_format:Y-m-d|after_or_equal:today',
        'jadwal_id' => 'required|array|min:1',
    ]);

    // Check for existing pending checkouts to avoid cluttering
    $pendingCheckouts = session('pending_checkouts', []);
    $activePending = collect($pendingCheckouts)->filter(function ($item) {
        return Carbon::parse($item['expires_at'])->isFuture();
    });

    if ($activePending->count() >= 5) { // Limit to 5 active drafts/pending to avoid abuse
        return redirect()->route('booking.myBooking')->with('error', 'Anda memiliki terlalu banyak booking yang belum dibayar. Silakan selesaikan atau batalkan pesanan Anda di sini.');
    }

    $lapangan = Lapangan::findOrFail($validated['lapangan']);
    $selectedDate = Carbon::parse($validated['tanggal']);
    
    $processedSlots = collect();
    $totalHarga = 0;

    foreach ($validated['jadwal_id'] as $slotIdString) {
        $parts = explode('_', $slotIdString);
        if (count($parts) !== 2) {
            // Log error for malformed slotIdString
            Log::warning("Malformed slotIdString encountered: {$slotIdString}");
            continue; 
        }

        $origId = $parts[0]; // This should be the ID from JadwalLapangan (or lapangans table)
        $timeStr = $parts[1];

        $jamMulai = Carbon::parse(substr($timeStr, 0, 2) . ':' . substr($timeStr, 2, 2));
        $jamSelesai = $jamMulai->copy()->addMinutes(60);

        // Fetch Jadwal using the extracted ID
        $originalJadwal = Jadwal::find($origId); 
        if (!$originalJadwal) {
            // Log error if Jadwal ID is not found
            Log::error("Jadwal ID {$origId} not found when processing slot {$slotIdString}.");
            continue; // Skip this slot if ID is invalid
        }
        
        // Use harga_per_jam from Jadwal
        $hourlyRate = (float) ($originalJadwal->harga_per_jam ?? $lapangan->price_per_hour);
        $totalHarga += $hourlyRate;

        $hasStarted = false;
        $remainingMinutes = 60;
        $now = Carbon::now();
        $isToday = $now->format('Y-m-d') === $selectedDate->format('Y-m-d');

        if ($isToday) {
            $slotStartDateTime = Carbon::parse($selectedDate->format('Y-m-d') . ' ' . $jamMulai->format('H:i:s'));
            $slotEndDateTime = Carbon::parse($selectedDate->format('Y-m-d') . ' ' . $jamSelesai->format('H:i:s'));
            
            if ($now->between($slotStartDateTime, $slotEndDateTime)) {
                $hasStarted = true;
                $remainingMinutes = (int) round($now->diffInMinutes($slotEndDateTime, true));
                $remainingMinutes = max(1, $remainingMinutes);
            }
        }

        $processedSlots->push([
            'jam_mulai' => $jamMulai->format('H:i'),
            'jam_selesai' => $jamSelesai->format('H:i'),
            'has_started' => $hasStarted,
            'remaining_minutes' => $remainingMinutes,
        ]);
    }

    // Check if any valid slots were processed
    if ($processedSlots->isEmpty()) {
        // If no valid slots were found after processing all IDs, return an error
        return redirect()->back()->with('error', 'Slot waktu tidak valid atau tidak tersedia. Silakan pilih kembali.');
    }

    $processedSlots = $processedSlots->sortBy('jam_mulai');
$finalJamMulai = $processedSlots->first()['jam_mulai'];
$finalJamSelesai = $processedSlots->last()['jam_selesai'];

// Create DRAFT for pending checkout
$draftId = 'DRAFT-' . Str::random(10) . '-' . time();
$expiresAt = now()->addMinutes(30)->toIso8601String();

// Save to pending checkouts session immediately
$pendingCheckouts = session('pending_checkouts', []);
$pendingCheckouts[$draftId] = [
    'order_id' => $draftId, // Temporary ID
    'lapangan_name' => $lapangan->name,
    'lapangan_id' => $lapangan->id,
    'tanggal' => $selectedDate->format('Y-m-d'),
    'jam_mulai' => $finalJamMulai,
    'jam_selesai' => $finalJamSelesai,
    'total_harga' => $totalHarga,
    'amount_to_pay' => $totalHarga, // Default to full price for now
    'payment_type' => 'unknown', // Not selected yet
    'snap_token' => null, // No token yet
    'expires_at' => $expiresAt,
    'created_at' => now()->toIso8601String(),
    'jadwal_ids' => $validated['jadwal_id'], // Store slot selection
    'is_draft' => true,
];
session(['pending_checkouts' => $pendingCheckouts]);

return view('pelanggan.booking.create', [
    'lapangan' => $lapangan,
    'selectedDate' => $selectedDate->format('Y-m-d'),
    'displayDate' => $selectedDate->translatedFormat('l, d F Y'),
    'slots' => $processedSlots, // Kirim semua slot yang diproses
    'jamMulai' => $finalJamMulai,
    'jamSelesai' => $finalJamSelesai,
    'totalHarga' => $totalHarga, // Total harga yang benar
    'totalJam' => $processedSlots->count(),
    'jadwal_ids' => $validated['jadwal_id'], // Untuk dikirim lagi ke form store
    'draft_id' => $draftId,
    'expires_at' => $expiresAt,
]);
}

/**
 * Store a newly created booking (Logika Baru: Pre-Booking).
 */
public function store(Request $request)
{
    $validated = $request->validate([
        'draft_id' => 'required|string',
        'lapangan_id' => 'required|exists:lapangans,id',
        'jadwal_id' => 'required|array|min:1',
        'tanggal' => 'required|date|after_or_equal:today',
        'payment_type' => 'required|in:dp,full', // User pilih DP atau Lunas di awal
    ]);

    $draftId = $validated['draft_id'];
    $pendingCheckouts = session('pending_checkouts', []);

    if (!isset($pendingCheckouts[$draftId])) {
        return redirect()->route('home')->with('error', 'Sesi pemesanan tidak ditemukan atau telah kadaluarsa. Silakan ulangi.');
    }

    $draftSession = $pendingCheckouts[$draftId];

    // Validasi apakah draft sudah kadaluarsa sebelum memproses
    if (Carbon::parse($draftSession['expires_at'])->isPast()) {
        unset($pendingCheckouts[$draftId]);
        session(['pending_checkouts' => $pendingCheckouts]);
        return redirect()->route('home')->with('error', 'Waktu konfirmasi pemesanan telah habis. Silakan ulangi.');
    }

    $selectedDate = Carbon::parse($validated['tanggal'])->format('Y-m-d');
    $lapangan = Lapangan::findOrFail($validated['lapangan_id']);
    
    $processedSlots = collect();
    $totalHarga = 0;
    $primaryJadwalId = null;

    foreach ($validated['jadwal_id'] as $slotIdString) {
        $parts = explode('_', $slotIdString);
        if (count($parts) !== 2) continue;

        $origId = $parts[0];
        $timeStr = $parts[1];

        if (!$primaryJadwalId) $primaryJadwalId = $origId;

        $jamMulai = Carbon::parse(substr($timeStr, 0, 2) . ':' . substr($timeStr, 2, 2));
        $jamSelesai = $jamMulai->copy()->addMinutes(60);

        $originalJadwal = Jadwal::find($origId);
        if (!$originalJadwal) continue;

        $hourlyRate = (float) ($originalJadwal->harga_per_jam ?? $lapangan->price_per_hour);
        $totalHarga += $hourlyRate;

        $processedSlots->push([
            'jam_mulai' => $jamMulai->format('H:i:s'),
            'jam_selesai' => $jamSelesai->format('H:i:s'),
        ]);
    }

    if ($processedSlots->isEmpty()) {
        return redirect()->back()->with('error', 'Slot waktu tidak valid.');
    }

    $processedSlots = $processedSlots->sortBy('jam_mulai');
    $finalJamMulai = $processedSlots->first()['jam_mulai'];
    $finalJamSelesai = $processedSlots->last()['jam_selesai'];

    // 1. Cek Ketersediaan Sekali Lagi
    $isBooked = Booking::where('lapangan_id', $lapangan->id)
        ->where('tanggal_booking', $selectedDate)
        ->where('jam_selesai', '>', $finalJamMulai)
        ->where('jam_mulai', '<', $finalJamSelesai)
        ->whereIn('status', ['pending_payment', 'payment_submitted', 'payment_verified', 'paid', 'dp_paid', 'completed'])
        ->exists();

    if ($isBooked) {
        return redirect()->back()->with('error', 'Maaf, slot ini baru saja dibooking oleh orang lain. Silakan pilih waktu lain.');
    }

    // 2. Tentukan Jumlah yang Harus Dibayar (DP 50% atau Lunas)
    $isDp = ($validated['payment_type'] === 'dp');
    $amountToPay = $isDp ? ($totalHarga * 0.5) : $totalHarga;

    // 3. Buat SNAP Token Midtrans dengan METADATA lengkap
    $orderId = 'NEWBOOK-' . Str::random(10) . '-' . time();
    
    $payload = [
        'transaction_details' => [
            'order_id' => $orderId,
            'gross_amount' => (int) $amountToPay,
        ],
        'customer_details' => [
            'first_name' => Auth::user()->name,
            'email' => Auth::user()->email,
            'phone' => Auth::user()->phone_number,
        ],
        'metadata' => [
            'user_id' => Auth::id(),
            'lapangan_id' => $lapangan->id,
            'jadwal_id' => $primaryJadwalId,
            'tanggal_booking' => $selectedDate,
            'jam_mulai' => $finalJamMulai,
            'jam_selesai' => $finalJamSelesai,
            'total_harga' => $totalHarga,
            'payment_type' => $validated['payment_type'], 
            'is_new_booking' => true,
        ],
        'enabled_payments' => ['credit_card', 'gopay', 'shopeepay', 'permata_va', 'bca_va', 'bni_va', 'bri_va', 'echannel'],
        'expiry' => [
            'start_time' => now()->format('Y-m-d H:i:s O'),
            'unit' => 'minutes',
            'duration' => 30, // Midtrans tetap 30 menit (maksimal)
        ],
    ];

    try {
        $snapToken = MidtransSnap::getSnapToken($payload);
        
        // Simpan data ke SESSION untuk halaman checkout
        session([
            'checkout_data' => [
                'order_id' => $orderId,
                'lapangan_name' => $lapangan->name,
                'tanggal' => $selectedDate,
                'jam_mulai' => $finalJamMulai,
                'jam_selesai' => $finalJamSelesai,
                'total_harga' => $totalHarga,
                'amount_to_pay' => $amountToPay,
                'payment_type' => $validated['payment_type'],
                'lapangan_id' => $lapangan->id,
                'snap_token' => $snapToken,
            ]
        ]);

        // PERBARUI DRAFT DI PENDING CHECKOUTS
        $draftSession['order_id'] = $orderId;
        $draftSession['snap_token'] = $snapToken;
        $draftSession['payment_type'] = $validated['payment_type'];
        $draftSession['amount_to_pay'] = $amountToPay;
        $draftSession['is_draft'] = false;

        unset($pendingCheckouts[$draftId]);
        $pendingCheckouts[$orderId] = $draftSession;
        session(['pending_checkouts' => $pendingCheckouts]);

        return redirect()->route('booking.checkout');

        } catch (\Exception $e) {
        Log::error("Gagal membuat checkout: " . $e->getMessage());
        return redirect()->back()->with('error', 'Terjadi kesalahan sistem. Mohon coba lagi.');
        }
        }

        /**
        * Halaman sukses setelah pembayaran Midtrans.
        * Mencari booking berdasarkan order_id dan redirect ke detail.
        */
        public function success(Request $request)
        {
        $orderId = $request->query('order_id');

        // Cari booking berdasarkan order_id
        $booking = Booking::where('midtrans_order_id', $orderId)->first();

        if ($booking) {
            // Hapus pending checkout dari session karena sudah berhasil dibayar
            $pendingCheckouts = session('pending_checkouts', []);
            if (isset($pendingCheckouts[$orderId])) {
                unset($pendingCheckouts[$orderId]);
                session(['pending_checkouts' => $pendingCheckouts]);
            }
            // Hapus juga checkout_data
            session()->forget('checkout_data');

        return redirect()->route('booking.show', $booking)->with('success', 'Pembayaran berhasil dan booking telah dikonfirmasi!');
        }

        // Jika belum ditemukan (delay webhook), tampilkan halaman tunggu sebentar
        return view('pelanggan.booking.processing', ['order_id' => $orderId]);
        }
/**
 * Resume checkout dari pending_checkouts session (dipanggil via AJAX dari "Booking Saya").
 */
public function resumeCheckout(Request $request)
{
    $orderId = $request->input('order_id');
    $pendingCheckouts = session('pending_checkouts', []);

    if (!isset($pendingCheckouts[$orderId])) {
        return response()->json(['success' => false, 'message' => 'Booking tidak ditemukan.']);
    }

    $pending = $pendingCheckouts[$orderId];

    // Cek apakah sudah expired
    if (Carbon::parse($pending['expires_at'])->isPast()) {
        unset($pendingCheckouts[$orderId]);
        session(['pending_checkouts' => $pendingCheckouts]);
        return response()->json(['success' => false, 'message' => 'Waktu pembayaran sudah habis. Silakan buat booking baru.']);
    }

    // Selalu kembalikan ke halaman konfirmasi (Pilih DP/Lunas) agar pelanggan bisa merubah metode bayar
    $url = route('booking.resumeDraft', ['draft_id' => $orderId]);
    return response()->json(['success' => true, 'redirect_url' => $url]);
}

/**
 * Route khusus untuk membuka kembali halaman konfirmasi dari draft
 */
public function resumeDraft(Request $request)
{
    $draftId = $request->query('draft_id');
    $pendingCheckouts = session('pending_checkouts', []);

    if (!isset($pendingCheckouts[$draftId])) {
        return redirect()->route('home')->with('error', 'Sesi pemesanan tidak ditemukan atau telah kadaluarsa. Silakan ulangi.');
    }

    $draft = $pendingCheckouts[$draftId];

    if (Carbon::parse($draft['expires_at'])->isPast()) {
        unset($pendingCheckouts[$draftId]);
        session(['pending_checkouts' => $pendingCheckouts]);
        return redirect()->route('home')->with('error', 'Waktu konfirmasi pemesanan telah habis. Silakan ulangi.');
    }

    // Rekonstruksi request dummy untuk function create()
    $request->merge([
        'lapangan' => $draft['lapangan_id'],
        'tanggal' => Carbon::parse($draft['tanggal'])->format('Y-m-d'),
        'jadwal_id' => $draft['jadwal_ids'], 
    ]);

    // Kita override create() process karena draft_id dan expires_at sudah ada
    // Supaya create() tidak membuat draft_id baru, kita panggil logic extract dari create() saja
    $lapangan = Lapangan::findOrFail($draft['lapangan_id']);
    $selectedDate = Carbon::parse($draft['tanggal']);
    
    // Karena slots sudah kita punya info-nya di draft (minimal jam mulai dan selesai),
    // kita construct $processedSlots dengan dummy
    // Namun idealnya, jalankan ulang fetch dari jadwal_ids
    $processedSlots = collect();
    $totalHarga = 0;

    foreach ($draft['jadwal_ids'] as $slotIdString) {
        $parts = explode('_', $slotIdString);
        if (count($parts) !== 2) continue;

        $origId = $parts[0];
        $timeStr = $parts[1];

        $jamMulai = Carbon::parse(substr($timeStr, 0, 2) . ':' . substr($timeStr, 2, 2));
        $jamSelesai = $jamMulai->copy()->addMinutes(60);

        $originalJadwal = Jadwal::find($origId);
        if (!$originalJadwal) continue;
        
        $hourlyRate = (float) ($originalJadwal->harga_per_jam ?? $lapangan->price_per_hour);
        $totalHarga += $hourlyRate;

        // Cek has_started dsb (dilewati untuk simplifikasi, karena validasi awal sudah di-passing)
        $processedSlots->push([
            'jam_mulai' => $jamMulai->format('H:i'),
            'jam_selesai' => $jamSelesai->format('H:i'),
            'has_started' => false,
            'remaining_minutes' => 60,
        ]);
    }

    if ($processedSlots->isEmpty()) {
        return redirect()->route('home')->with('error', 'Slot sudah tidak valid.');
    }

    $processedSlots = $processedSlots->sortBy('jam_mulai');

    return view('pelanggan.booking.create', [
        'lapangan' => $lapangan,
        'selectedDate' => $selectedDate->format('Y-m-d'),
        'displayDate' => $selectedDate->translatedFormat('l, d F Y'),
        'slots' => $processedSlots, 
        'jamMulai' => $processedSlots->first()['jam_mulai'],
        'jamSelesai' => $processedSlots->last()['jam_selesai'],
        'totalHarga' => $totalHarga, 
        'totalJam' => $processedSlots->count(),
        'jadwal_ids' => $draft['jadwal_ids'], 
        'draft_id' => $draftId, // Pass draft_id existing
        'expires_at' => $draft['expires_at'], // Pass expires_at existing
    ]);
}

/**
 * Halaman Checkout Sementara (Sebelum Booking dibuat).
 */
public function checkout()
{
    $data = session('checkout_data');
    if (!$data) return redirect()->route('home');

    return view('pelanggan.booking.checkout', compact('data'));
}

    public function show(Booking $booking)
    {
        // Otorisasi seperti biasa
        if (Auth::id() !== $booking->user_id) abort(403);

        // Eager load relasi yang dibutuhkan untuk tampilan detail
        $booking->load(['lapangan.owner', 'pembayaran.paymentMethod', 'user']);

        $remainingAmount = $booking->total_harga - ($booking->dp_paid_amount ?? 0);
        return view('pelanggan.booking.show', compact('booking', 'remainingAmount'));
    }

     public function myBooking()
     {
         $bookings = Booking::where('user_id', Auth::id())
             ->whereIn('status', ['paid', 'dp_paid', 'completed', 'confirmed', 'payment_verified', 'pending_offline'])
             ->with(['lapangan'])
             ->latest()
             ->paginate(10);

        // Ambil pending checkouts dari session, hapus yang sudah expired
        $pendingCheckouts = collect(session('pending_checkouts', []))->filter(function ($item) {
            return Carbon::parse($item['expires_at'])->isFuture();
        })->values()->all();

        // Update session: hanya simpan yang masih aktif
        session(['pending_checkouts' => collect($pendingCheckouts)->keyBy('order_id')->all()]);

        // Juga hapus pending checkout jika booking yang sama sudah ada di DB (sudah dibayar)
        $dbOrderIds = Booking::where('user_id', Auth::id())
            ->whereNotNull('midtrans_order_id')
            ->pluck('midtrans_order_id')
            ->toArray();

        $pendingCheckouts = collect($pendingCheckouts)->filter(function ($item) use ($dbOrderIds) {
            return !in_array($item['order_id'], $dbOrderIds);
        })->values()->all();

        session(['pending_checkouts' => collect($pendingCheckouts)->keyBy('order_id')->all()]);

        return view('pelanggan.booking.my-bookings', compact('bookings', 'pendingCheckouts'));
    }

    public function pay(Booking $booking)
    {
        if (Auth::id() !== $booking->user_id) abort(403);
        return redirect()->route('pembayaran.create', $booking);
    }

    /**
     * Memproses permintaan pelunasan secara offline di lokasi.
     */
    public function payOffline(Booking $booking)
    {
        // Pastikan pengguna yang sedang login adalah pemilik booking
        if (Auth::id() !== $booking->user_id) {
            abort(403);
        }

        // Pastikan status booking saat ini adalah dp_paid dan masih ada sisa pembayaran
        $remainingAmount = $booking->total_harga - ($booking->dp_paid_amount ?? 0);
        
        if ($booking->status === 'dp_paid' && $remainingAmount > 0) {
            // Ubah status menjadi pending_offline untuk menandakan pelunasan di tempat
            $booking->update([
                'status' => 'pending_offline'
            ]);

            return redirect()->route('booking.show', $booking)->with('success', 'Anda telah memilih untuk melunasi pembayaran di lokasi. Silakan tunjukkan detail booking ini saat datang ke venue.');
        }

        return redirect()->route('booking.show', $booking)->with('error', 'Status booking tidak valid untuk pelunasan offline.');
    }

    public function cancel(Request $request, Booking $booking)
    {
        if (Auth::id() !== $booking->user_id) abort(403);

        $lapanganId = $booking->lapangan_id;
        
        // --- LOGIKA BARU: BATAS PEMBATALAN 30 MENIT ---
        $bookingStart = Carbon::parse($booking->tanggal_booking . ' ' . $booking->jam_mulai);
        $now = Carbon::now();

        // Jika waktu sekarang sudah melewati (atau kurang dari) 30 menit sebelum main
        if ($now->addMinutes(30)->greaterThan($bookingStart)) {
            return redirect()->back()->with('error', 'Maaf, booking tidak dapat dibatalkan karena waktu main sudah kurang dari 30 menit lagi. Silakan hubungi admin jika ada kendala mendesak.');
        }
        // ----------------------------------------------

        $cancelReason = $request->input('cancel_reason', 'Tanpa alasan');
        \Illuminate\Support\Facades\Log::info("Cancelling booking #{$booking->id} for lapangan #{$lapanganId}. Reason: {$cancelReason}");
        
        // Simpan alasan ke kolom refund_reason atau catatan jika diperlukan sebelum didelete
        $booking->update(['refund_reason' => 'Dibatalkan Pelanggan: ' . $cancelReason]);
        
        $booking->delete();

        return redirect()->route('lapangan.show', ['lapangan' => $lapanganId])->with('success', 'Booking berhasil dibatalkan.');
    }

    /**
     * Membatalkan proses checkout (sebelum booking dibuat di DB).
     */
    public function cancelCheckout()
    {
        $data = session('checkout_data');
        
        if (!$data) {
            return redirect()->route('home');
        }

        $lapanganId = $data['lapangan_id'] ?? null;
        session()->forget('checkout_data');

        if ($lapanganId) {
            return redirect()->route('lapangan.show', ['lapangan' => $lapanganId])->with('error', 'Pembayaran dibatalkan.');
        }

        return redirect()->route('home')->with('error', 'Pembayaran dibatalkan.');
    }

    /**
     * Mengubah halaman invoice menjadi unduhan PDF.
     */
    public function showInvoice(Booking $booking)
    {
        // Otorisasi menggunakan BookingPolicy yang sudah ada
        $this->authorize('view', $booking);

        // Eager load relasi yang dibutuhkan untuk ditampilkan di invoice
        $booking->load(['lapangan.owner', 'pembayaran.paymentMethod', 'user']);

        // Muat view invoice
        $pdf = Pdf::loadview('pelanggan.booking.invoice', compact('booking'));

        // Unduh PDF dengan nama file yang sesuai
        return $pdf->download('invoice-' . $booking->id . '.pdf');
    }

    /**
     * Membatalkan draft booking yang ada di session secara manual.
     */
    public function cancelDraft(Request $request)
    {
        $orderId = $request->input('order_id');
        $pendingCheckouts = session('pending_checkouts', []);

        if (isset($pendingCheckouts[$orderId])) {
            unset($pendingCheckouts[$orderId]);
            session(['pending_checkouts' => $pendingCheckouts]);

            // Jika kebetulan yang dibatalkan adalah checkout data aktif, hapus juga
            $checkoutData = session('checkout_data');
            if ($checkoutData && isset($checkoutData['order_id']) && $checkoutData['order_id'] === $orderId) {
                session()->forget('checkout_data');
            }

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Draft tidak ditemukan atau sudah kadaluarsa.']);
    }
}
