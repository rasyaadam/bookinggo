<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Http\Requests\Owner\StoreLapanganRequest;
use App\Http\Requests\Owner\UpdateLapanganRequest;
use App\Models\Booking;
use App\Models\Jadwal;
use App\Models\JadwalLapangan;
use App\Models\Lapangan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewLapanganNotification;
use App\Notifications\LapanganDeletedNotification;

class LapanganController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Lapangan::class);

        $lapangans = Lapangan::where('owner_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('owner.lapangan.index', compact('lapangans'));
    }

    /**
     * Menampilkan halaman booking offline dengan slot waktu yang tersedia.
     */
    public function offlineBooking(Request $request, Lapangan $lapangan)
    {
        $this->authorize('update', $lapangan);

        $selectedDate = $request->input('tanggal');
        $jadwals = collect();

        if ($selectedDate) {
            $formattedDate = Carbon::parse($selectedDate)->format('Y-m-d');
            
            // Ambil jadwal lapangan berdasarkan tanggal (Rutin atau Override)
            $rawSchedules = $lapangan->getJadwalByTanggal($formattedDate);
            
            // Ambil booking yang sudah ada untuk tanggal tersebut
            $bookedTimes = Booking::where('lapangan_id', $lapangan->id)
                ->where('tanggal_booking', $formattedDate)
                ->whereIn('status', ['pending_payment', 'payment_submitted', 'payment_verified', 'paid', 'dp_paid', 'completed', 'confirmed'])
                ->get(['jam_mulai', 'jam_selesai']);

            $allSlots = collect();

            if ($rawSchedules->isNotEmpty()) {
                foreach ($rawSchedules as $jadwal) {
                    if (isset($jadwal->is_override) && $jadwal->status === 'unavailable') {
                        continue; 
                    }

                    $start = Carbon::parse($jadwal->jam_mulai);
                    $end = Carbon::parse($jadwal->jam_selesai);
                    $hourlyRate = (float) ($jadwal->harga_per_jam ?? $lapangan->price_per_hour); 

                    $now = \Carbon\Carbon::now();
                    while ($start->lt($end)) {
                        $slotEnd = $start->copy()->addMinutes(60); 
                        if ($slotEnd->gt($end)) break;

                        $currentTimeStr = $start->format('H:i:s');
                        $nextTimeStr = $slotEnd->format('H:i:s');

                        // Cek apakah slot sudah dibooking
                        $isBooked = $bookedTimes->contains(function ($booking) use ($currentTimeStr, $nextTimeStr) {
                            return ($currentTimeStr < $booking->jam_selesai && $nextTimeStr > $booking->jam_mulai);
                        });

                        $isPast = false;
                        $hasStarted = false;
                        $remainingMinutes = 60;
                        if ($formattedDate === $now->format('Y-m-d')) {
                            $slotStartDateTime = \Carbon\Carbon::parse($formattedDate . ' ' . $start->format('H:i:s'));
                            $slotEndDateTime = \Carbon\Carbon::parse($formattedDate . ' ' . $slotEnd->format('H:i:s'));
                            if ($slotEndDateTime->lt($now)) {
                                $isPast = true;
                            } elseif ($now->between($slotStartDateTime, $slotEndDateTime)) {
                                $hasStarted = true;
                                $remainingMinutes = (int) round($now->diffInMinutes($slotEndDateTime, true));
                                $remainingMinutes = max(1, $remainingMinutes);
                            }
                        }

                        $allSlots->push([
                            'original_jadwal_id' => $jadwal->id,
                            'id' => $jadwal->id . '_' . $start->format('Hi'),
                            'start_time' => $start->format('H:i'),
                            'end_time' => $slotEnd->format('H:i'),
                            'harga' => $hourlyRate,
                            'is_booked' => $isBooked,
                            'is_past' => $isPast,
                            'has_started' => $hasStarted,
                            'remaining_minutes' => $remainingMinutes,
                        ]);
                        $start->addMinutes(60);
                    }
                }
            }
            $jadwals = $allSlots;
        }

        return view('owner.lapangan.offline-booking', compact('lapangan', 'selectedDate', 'jadwals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Lapangan::class);

        return view('owner.lapangan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLapanganRequest $request)
    {
        $validated = $request->validated();

        $lapangan = new Lapangan;
        $lapangan->owner_id = Auth::id();
        $lapangan->name = $validated['name'];
        $lapangan->type = $validated['type'];
        $lapangan->price_per_hour = $validated['price_per_hour'];
        $lapangan->status = 'pending'; // Default status
        $lapangan->description = $validated['description'] ?? null;
        $lapangan->fasilitas = $validated['fasilitas'] ?? null;
        $lapangan->alamat = $validated['alamat'] ?? null;
        $lapangan->regency = $validated['regency'] ?? null;
        $lapangan->district = $validated['district'] ?? null;
        $lapangan->google_maps_url = $validated['google_maps_url'] ?? null;

        // Handle main image upload
        if ($request->hasFile('image')) {
            $path = $this->storeImage($request->file('image'));
            if ($path) {
                $lapangan->image = $path;
            } else {
                return back()->withInput()->withErrors(['image' => 'Gagal menyimpan gambar lapangan.']);
            }
        }

        // Handle multiple images upload
        if ($request->hasFile('images')) {
            $imagePaths = [];
            foreach ($request->file('images') as $img) {
                $p = $this->storeImage($img);
                if ($p) {
                    $imagePaths[] = $p;
                }
            }
            $lapangan->images = $imagePaths;
        }

        if (!$lapangan->save()) {
            Log::error("Gagal menyimpan data lapangan ke database saat store.");
            return back()->withInput()->withErrors(['general' => 'Terjadi kesalahan saat menyimpan data lapangan.']);
        }

        // Notify Admins
        $admins = User::where('role', 'admin')->get();
        Notification::send($admins, new NewLapanganNotification($lapangan));

        return redirect()->route('owner.lapangan.index')->with('success', 'Lapangan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Lapangan $lapangan)
    {
        $this->authorize('view', $lapangan);
        return view('owner.lapangan.show', compact('lapangan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lapangan $lapangan)
    {
        $this->authorize('update', $lapangan);
        
        if(is_array($lapangan->fasilitas)) {
            $lapangan->fasilitas = implode(', ', $lapangan->fasilitas);
        }

        return view('owner.lapangan.edit', compact('lapangan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLapanganRequest $request, Lapangan $lapangan)
    {
        $validated = $request->validated();

        // Handle main image update
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($lapangan->image && Storage::disk('public')->exists($lapangan->image)) {
                Storage::disk('public')->delete($lapangan->image);
            }
            $path = $this->storeImage($request->file('image'));
            if ($path) {
                $lapangan->image = $path;
            }
        }

        // Handle multiple images update
        if ($request->hasFile('images')) {
            // Hapus gambar lama dari gallery jika ada
            if ($lapangan->images && is_array($lapangan->images)) {
                foreach ($lapangan->images as $oldImagePath) {
                    if (Storage::disk('public')->exists($oldImagePath)) {
                        Storage::disk('public')->delete($oldImagePath);
                    }
                }
            }
            
            $imagePaths = [];
            foreach ($request->file('images') as $img) {
                $p = $this->storeImage($img);
                if ($p) {
                    $imagePaths[] = $p;
                }
            }
            $lapangan->images = $imagePaths;
        }
        
        $lapangan->name = $validated['name'];
        $lapangan->type = $validated['type'];
        $lapangan->price_per_hour = $validated['price_per_hour'];
        $lapangan->description = $validated['description'] ?? null;
        $lapangan->fasilitas = $validated['fasilitas'] ?? null;
        $lapangan->alamat = $validated['alamat'] ?? null;
        $lapangan->regency = $validated['regency'] ?? null;
        $lapangan->district = $validated['district'] ?? null;
        $lapangan->google_maps_url = $validated['google_maps_url'] ?? null;
        
        // Ubah status ke pending jika otomatis diedit setelah ditolak
        if ($lapangan->status === 'rejected') {
            $lapangan->status = 'pending';
            $lapangan->rejection_reason = null; // Opsional: reset alasan penolakan
        }
        
        if (!$lapangan->save()) {
            Log::error("Gagal memperbarui data lapangan ke database.");
            return back()->withInput()->withErrors(['general' => 'Terjadi kesalahan saat memperbarui data lapangan.']);
        }

        return redirect()->route('owner.lapangan.index')->with('success', 'Lapangan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lapangan $lapangan)
    {
        $this->authorize('delete', $lapangan);

        // Hapus gambar utama terkait jika ada
        if ($lapangan->image && Storage::disk('public')->exists($lapangan->image)) {
            Storage::disk('public')->delete($lapangan->image);
        }

        // Hapus galeri gambar jika ada
        if ($lapangan->images && is_array($lapangan->images)) {
            foreach ($lapangan->images as $imagePath) {
                if (Storage::disk('public')->exists($imagePath)) {
                    Storage::disk('public')->delete($imagePath);
                }
            }
        }

        if (!$lapangan->delete()) {
             return back()->with('error', 'Terjadi kesalahan saat menghapus lapangan.');
        }

        // Notify Admins
        $admins = User::where('role', 'admin')->get();
        Notification::send($admins, new LapanganDeletedNotification($lapangan));

        return redirect()->route('owner.lapangan.index')->with('success', 'Lapangan berhasil dihapus.');
    }

    /**
     * Helper to store image with optional compression via Intervention Image.
     * Falls back to simple storage if Intervention is not available.
     */
    private function storeImage($uploadedFile)
    {
        try {
            $filename = uniqid('lapangan_') . '.webp';
            $path = 'images/lapangans/' . $filename;
            $fullPath = storage_path('app/public/' . $path);

            // Get original image info
            $info = getimagesize($uploadedFile->getRealPath());
            if (!$info) throw new \Exception("Invalid image file.");

            $mime = $info['mime'];
            $width = $info[0];
            $height = $info[1];

            // Load source image using native GD
            $src = match($mime) {
                'image/jpeg' => imagecreatefromjpeg($uploadedFile->getRealPath()),
                'image/png' => imagecreatefrompng($uploadedFile->getRealPath()),
                'image/webp' => imagecreatefromwebp($uploadedFile->getRealPath()),
                default => null,
            };

            if (!$src) throw new \Exception("Unsupported image format.");

            // Calculate new dimensions (Max width 1200px)
            $maxWidth = 1200;
            $newWidth = $width;
            $newHeight = $height;

            if ($width > $maxWidth) {
                $newWidth = $maxWidth;
                $newHeight = (int) ($height * ($maxWidth / $width));
            }

            // Create destination canvas
            $dst = imagecreatetruecolor($newWidth, $newHeight);

            // Handle transparency for PNG
            if ($mime == 'image/png') {
                imagealphablending($dst, false);
                imagesavealpha($dst, true);
                $transparent = imagecolorallocatealpha($dst, 255, 255, 255, 127);
                imagefilledrectangle($dst, 0, 0, $newWidth, $newHeight, $transparent);
            }

            // Perform Resize
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

            // Save as WebP with 80% quality
            imagewebp($dst, $fullPath, 80);

            // Cleanup
            imagedestroy($src);
            imagedestroy($dst);

            Log::info("Image professionally optimized via GD: " . $path);
            return $path;
        } catch (\Exception $e) {
            Log::warning("GD optimization failed, using simple storage as fallback: " . $e->getMessage());
            return $uploadedFile->store('images/lapangans', 'public');
        }
    }
}
