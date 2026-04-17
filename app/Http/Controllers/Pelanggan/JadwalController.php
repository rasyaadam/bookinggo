<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;

use App\Models\Booking;
use App\Models\Jadwal; // Pastikan model Jadwal sudah digunakan
use App\Models\JadwalOverride; // Pastikan model JadwalOverride sudah digunakan
use App\Models\Lapangan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;



class JadwalController extends Controller
{
    // Batas maksimal rentang tanggal yang bisa dicari (dalam hari)
    const MAX_DATE_RANGE_DAYS = 31; 
    // Jumlah item (hari) per halaman untuk pagination
    const ITEMS_PER_PAGE = 7; 

    /**
     * Menampilkan daftar jadwal untuk rentang tanggal tertentu.
     * Memproses pencarian berdasarkan lokasi, tipe lapangan, lapangan, dan rentang tanggal.
     */
    public function index(Request $request)
    {
        // 1. Ambil semua lapangan yang disetujui (approved)
        $allLapangans = Lapangan::where('status', 'approved')->get();

        // 2. Ambil daftar lokasi unik (kita asumsikan alamat mengandung nama kota/kabupaten)
        $locations = $allLapangans->map(function($l) {
            // Kita coba ambil bagian sebelum koma atau gunakan alamat lengkap jika tidak ada koma
            $parts = explode(',', $l->alamat);
            return trim($parts[0]);
        })->unique()->sort()->values();

        // 3. Ambil daftar tipe lapangan unik (Futsal, Badminton, dll)
        $types = $allLapangans->pluck('type')->unique()->sort()->values();

        // 4. Tangkap Input Filter
        $selectedLocation = $request->input('location');
        $selectedType = $request->input('type');
        $selectedLapanganId = $request->input('lapangan_id');
        $inputStartDate = $request->input('start_date');
        $inputEndDate = $request->input('end_date');

        // Flag untuk mengecek apakah user sedang melakukan pencarian atau baru membuka halaman
        $isSearch = $request->has('start_date') || $request->has('lapangan_id');

        // Inisialisasi tanggal pemrosesan dengan default
        $processedStartDate = Carbon::today();
        $processedEndDate = Carbon::today();

        // Tentukan rentang tanggal
        if ($isSearch) {
            $processedStartDate = $inputStartDate ? \Carbon\Carbon::parse($inputStartDate) : \Carbon\Carbon::today();
            $processedEndDate = $inputEndDate ? \Carbon\Carbon::parse($inputEndDate) : $processedStartDate->copy();

            // Validasi: Mulai tidak boleh sebelum hari ini
            if ($processedStartDate->isBefore(\Carbon\Carbon::today())) {
                $processedStartDate = \Carbon\Carbon::today();
            }
            
            // Validasi: Selesai tidak boleh sebelum mulai
            if ($processedEndDate->isBefore($processedStartDate)) {
                $processedEndDate = $processedStartDate->copy();
            }

            // Validasi: Rentang maksimal
            if ($processedStartDate->diffInDays($processedEndDate) >= self::MAX_DATE_RANGE_DAYS) {
                $processedEndDate = $processedStartDate->copy()->addDays(self::MAX_DATE_RANGE_DAYS - 1);
            }
        } else {
            $processedStartDate = \Carbon\Carbon::today();
            $processedEndDate = \Carbon\Carbon::today();
        }

        // 5. Tentukan Tanggal Aktif (untuk Date Selection Bar)
        $activeDateInput = $request->input('active_date');
        $activeDate = $activeDateInput ? \Carbon\Carbon::parse($activeDateInput) : $processedStartDate->copy();
        
        // Pastikan active_date berada dalam rentang
        if ($activeDate->isBefore($processedStartDate)) $activeDate = $processedStartDate->copy();
        if ($activeDate->isAfter($processedEndDate)) $activeDate = $processedEndDate->copy();

        // Generate daftar kartu untuk Date Selection Bar
        $dateBar = [];
        for ($d = $processedStartDate->copy(); $d->lte($processedEndDate); $d->addDay()) {
            $dateBar[] = [
                'date' => $d->format('Y-m-d'),
                'dayName' => $d->locale('id')->translatedFormat('D'),
                'dayNumber' => $d->format('d'),
                'monthName' => $d->locale('id')->translatedFormat('M'),
                'is_active' => $d->format('Y-m-d') === $activeDate->format('Y-m-d')
            ];
        }

        $aggregatedResults = [];

        // 6. Proses pencarian jadwal (HANYA JIKA isSearch bernilai true)
        if ($isSearch) {
            // Tentukan daftar lapangan yang akan diproses
            $lapanganQuery = Lapangan::where('status', 'approved');

            if ($selectedLapanganId && $selectedLapanganId !== 'all') {
                $lapanganQuery->where('id', $selectedLapanganId);
            } else {
                if ($selectedLocation) {
                    $lapanganQuery->where('alamat', 'LIKE', $selectedLocation . '%');
                }
                if ($selectedType) {
                    $lapanganQuery->where('type', $selectedType);
                }
            }

            $targetLapangans = $lapanganQuery->get();

            // Jika ada lapangan yang ditemukan, proses jadwal HANYA UNTUK TANGGAL AKTIF
            if ($targetLapangans->isNotEmpty()) {
                $currentDate = $activeDate->format('Y-m-d');
                $displayDate = $activeDate->locale('id')->translatedFormat('l, d F Y');
                $namaHari = strtolower($activeDate->locale('id')->dayName);

                foreach ($targetLapangans as $lapanganItem) {
                    // Eager load data untuk lapangan spesifik pada tanggal aktif
                    $lapangan = Lapangan::with([
                        'jadwals' => function($query) use ($namaHari) {
                            $query->where('hari', $namaHari)->where('status', 'aktif')->orderBy('jam_mulai');
                        },
                        'overrides' => function($query) use ($currentDate) {
                            $query->whereDate('start_date', '<=', $currentDate)
                                    ->whereDate('end_date', '>=', $currentDate);
                        },
                        'bookings' => function($query) use ($currentDate) {
                            $query->whereDate('tanggal_booking', $currentDate)
                                    ->whereIn('status', ['pending_payment', 'payment_submitted', 'payment_verified', 'paid', 'dp_paid', 'completed']);
                        }
                    ])->find($lapanganItem->id);

                    if ($lapangan) {
                        $slots = [];
                        
                        // Ambil jadwal reguler & override
                        $rawSchedules = $lapangan->jadwals;
                        $overrides = $lapangan->overrides;

                        $fullDayUnavailable = $overrides->first(function ($override) {
                            return $override->status === 'unavailable' && is_null($override->jam_mulai);
                        });

                        $bookedTimes = $lapangan->bookings;
                        $now = \Carbon\Carbon::now();

                        if ($fullDayUnavailable) {
                            foreach ($rawSchedules as $jadwal) {
                                $start = \Carbon\Carbon::parse($jadwal->jam_mulai);
                                $end = \Carbon\Carbon::parse($jadwal->jam_selesai);

                                while ($start->lt($end)) {
                                    $slotEnd = $start->copy()->addMinutes(60);
                                    if ($slotEnd->gt($end)) break;
                                    $slots[] = [
                                        'id' => $jadwal->id . '_' . $start->format('Hi'),
                                        'time' => $start->format('H:i') . ' - ' . $slotEnd->format('H:i'),
                                        'harga' => (float) ($jadwal->harga ?? $lapangan->price_per_hour),
                                        'is_booked' => false,
                                        'is_past' => false,
                                        'status' => 'off',
                                    ];
                                    $start->addMinutes(60);
                                }
                            }
                        } elseif ($rawSchedules->isNotEmpty()) {
                            foreach ($rawSchedules as $jadwal) {
                                $start = \Carbon\Carbon::parse($jadwal->jam_mulai);
                                $end = \Carbon\Carbon::parse($jadwal->jam_selesai);
                                $hourlyRate = (float) ($jadwal->harga ?? $lapangan->price_per_hour);

                                while ($start->lt($end)) {
                                    $slotEnd = $start->copy()->addMinutes(60);
                                    if ($slotEnd->gt($end)) break;

                                    $currentTimeStr = $start->format('H:i:s');
                                    $nextTimeStr = $slotEnd->format('H:i:s');

                                    $isOff = $overrides->contains(function ($override) use ($currentTimeStr, $nextTimeStr) {
                                        return ($override->status === 'unavailable' && 
                                                !is_null($override->jam_mulai) && 
                                                $currentTimeStr < $override->jam_selesai && 
                                                $nextTimeStr > $override->jam_mulai);
                                    });

                                    $isBooked = $bookedTimes->contains(function ($booking) use ($currentTimeStr, $nextTimeStr) {
                                        return ($currentTimeStr < $booking->jam_selesai && $nextTimeStr > $booking->jam_mulai);
                                    });

                                    $isPast = false;
                                    if ($currentDate === $now->format('Y-m-d')) {
                                        $slotStartDateTime = \Carbon\Carbon::parse($currentDate . ' ' . $start->format('H:i:s'));
                                        $expiryThreshold = $slotStartDateTime->copy()->addMinutes(5);
                                        if ($now->greaterThanOrEqualTo($expiryThreshold)) {
                                            $isPast = true;
                                        }
                                    }

                                    $slots[] = [
                                        'id' => $jadwal->id . '_' . $start->format('Hi'),
                                        'time' => $start->format('H:i') . ' - ' . $slotEnd->format('H:i'),
                                        'harga' => $hourlyRate,
                                        'is_booked' => $isBooked,
                                        'is_past' => $isPast,
                                        'status' => $isOff ? 'off' : 'aktif',
                                    ];
                                    $start->addMinutes(60);
                                }
                            }
                        }
                        $override = $overrides->first(); 
                        $isUnavailable = $fullDayUnavailable !== null;
                        $overrideMessage = $isUnavailable ? ($override->description ?? 'Lapangan tidak tersedia pada tanggal ini.') : null;

                        $aggregatedResults[] = [
                            'date' => $currentDate,
                            'displayDate' => $displayDate,
                            'lapangan' => $lapangan,
                            'slots' => $slots,
                            'is_unavailable' => $isUnavailable,
                            'override_message' => $overrideMessage,
                        ];
                    }
                }
            }
        }

        // Pagination
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $collection = new \Illuminate\Support\Collection($aggregatedResults);
        $paginatedResults = new LengthAwarePaginator(
            $collection->forPage($currentPage, self::ITEMS_PER_PAGE),
            $collection->count(),
            self::ITEMS_PER_PAGE,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('pelanggan.jadwal.index', [
            'locations' => $locations,
            'types' => $types,
            'allLapangans' => $allLapangans,
            'aggregatedResults' => $paginatedResults,
            'isSearch' => $isSearch, 
            'selectedLocation' => $selectedLocation,
            'selectedType' => $selectedType,
            'selectedLapanganId' => $selectedLapanganId,
            'selectedStartDate' => $processedStartDate->format('Y-m-d'),
            'selectedEndDate' => $processedEndDate->format('Y-m-d'),
            'activeDate' => $activeDate->format('Y-m-d'),
            'dateBar' => $dateBar,
            'pendingCheckouts' => auth()->check() ? collect(session('pending_checkouts', []))->filter(fn($item) => \Carbon\Carbon::parse($item['expires_at'])->isFuture())->all() : [],
        ]);
    }
}
