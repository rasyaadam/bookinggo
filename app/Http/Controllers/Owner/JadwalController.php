<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\HargaKhusus;
use App\Models\JadwalOverride;
use App\Models\Lapangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class JadwalController extends Controller
{
    /**
     * Tampilan utama manajemen jadwal owner.
     */
    public function index(Request $request)
    {
        $ownerId = Auth::id();
        $lapangans = Lapangan::where('owner_id', $ownerId)->get();
        $selectedLapanganId = $request->input('lapangan_id', $lapangans->first()?->id);
        
        $jadwalRutin = collect();
        $overrides = collect();
        $selectedLapangan = null;

        if ($selectedLapanganId) {
            $selectedLapangan = Lapangan::where('id', $selectedLapanganId)
                                        ->where('owner_id', $ownerId)
                                        ->firstOrFail();

            // Ambil jadwal tetap mingguan
            $jadwalRutin = Jadwal::where('lapangan_id', $selectedLapangan->id)
                                ->orderByRaw("FIELD(hari, 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu')")
                                ->orderBy('jam_mulai')
                                ->get()
                                ->groupBy('hari');

            // Ambil jadwal pengecualian (override)
            $overrides = JadwalOverride::where('lapangan_id', $selectedLapangan->id)
                                        ->where('end_date', '>=', now()->format('Y-m-d'))
                                        ->orderBy('start_date')
                                        ->get();
        }

        $semuaHari = ['senin' => 'Senin', 'selasa' => 'Selasa', 'rabu' => 'Rabu', 'kamis' => 'Kamis', 'jumat' => 'Jumat', 'sabtu' => 'Sabtu', 'minggu' => 'Minggu'];
        $hariTersedia = collect($semuaHari)->reject(function ($nama, $key) use ($jadwalRutin) {
            return $jadwalRutin->has($key);
        })->toArray();

        return view('owner.jadwal.index', compact('lapangans', 'jadwalRutin', 'overrides', 'selectedLapanganId', 'hariTersedia', 'selectedLapangan'));
    }

    /**
     * Simpan Jadwal Rutin Mingguan.
     */
    public function storeRutin(Request $request)
    {
        $request->validate([
            'lapangan_id'             => 'required|exists:lapangans,id',
            'hari'                    => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
            'jam_mulai'               => 'required|date_format:H:i',
            'jam_selesai'             => 'required|date_format:H:i|after:jam_mulai',
            'harga'                   => 'required|numeric|min:0',
            // Validasi kondisional untuk harga khusus
            'harga_khusus_jam_mulai'  => 'required_if:harga_khusus_aktif,1|nullable|date_format:H:i',
            'harga_khusus_jam_selesai'=> 'required_if:harga_khusus_aktif,1|nullable|date_format:H:i|after:harga_khusus_jam_mulai',
            'harga_khusus'            => 'required_if:harga_khusus_aktif,1|nullable|numeric|min:1000',
            'harga_khusus_label'      => 'nullable|string|max:100',
        ]);

        // Pastikan lapangan milik owner ini
        Lapangan::where('id', $request->lapangan_id)
            ->where('owner_id', Auth::id())
            ->firstOrFail();

        $jadwal = Jadwal::create([
            'lapangan_id' => $request->lapangan_id,
            'hari'        => $request->hari,
            'jam_mulai'   => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'harga'       => $request->harga,
            'status'      => 'aktif',
        ]);

        // Simpan harga khusus jika toggle aktif
        if ($request->input('harga_khusus_aktif') == '1'
            && $request->harga_khusus_jam_mulai
            && $request->harga_khusus_jam_selesai
            && $request->harga_khusus) {

            HargaKhusus::create([
                'lapangan_id' => $request->lapangan_id,
                'hari'        => $request->hari,
                'jam_mulai'   => $request->harga_khusus_jam_mulai,
                'jam_selesai' => $request->harga_khusus_jam_selesai,
                'harga'       => $request->harga_khusus,
                'label'       => $request->harga_khusus_label ?: null,
                'is_active'   => true,
            ]);
        }

        return back()
            ->with('success', 'Jadwal rutin berhasil ditambahkan.')
            ->with('activeTab', 'rutin');
    }

    /**
     * Simpan Jadwal Pengecualian (Override).
     */
    public function storeOverride(Request $request)
    {
        $request->validate([
            'lapangan_id' => 'required|exists:lapangans,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:available,unavailable',
            'jam_mulai' => 'required_if:status,available|nullable|date_format:H:i',
            'jam_selesai' => 'required_if:status,available|nullable|date_format:H:i|after:jam_mulai',
            'description' => 'nullable|string|max:255',
        ]);

        JadwalOverride::create([
            'lapangan_id' => $request->lapangan_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'jam_mulai' => $request->jam_mulai ?? '00:00',
            'jam_selesai' => $request->jam_selesai ?? '00:00',
            'status' => $request->status,
            'description' => $request->description,
        ]);

        return back()
            ->with('success', 'Pengecualian jadwal berhasil ditambahkan.')
            ->with('activeTab', 'override');
    }

    /**
     * Tampilkan form untuk mengedit Jadwal Rutin.
     */
    public function editRutin($id)
    {
        $jadwal = Jadwal::whereHas('lapangan', function ($query) {
            $query->where('owner_id', Auth::id());
        })->findOrFail($id);

        $lapangans = Lapangan::where('owner_id', Auth::id())->get();
        $selectedLapanganId = $jadwal->lapangan_id;

        $semuaHari = ['senin' => 'Senin', 'selasa' => 'Selasa', 'rabu' => 'Rabu', 'kamis' => 'Kamis', 'jumat' => 'Jumat', 'sabtu' => 'Sabtu', 'minggu' => 'Minggu'];
        $jadwalRutinKeys = Jadwal::where('lapangan_id', $selectedLapanganId)->pluck('hari')->toArray();
        $hariTersedia = collect($semuaHari)->reject(function ($nama, $key) use ($jadwalRutinKeys, $jadwal) {
            return in_array($key, $jadwalRutinKeys) && $key !== $jadwal->hari;
        })->toArray();

        // Ambil harga khusus yang ada
        $hargaKhusus = HargaKhusus::where('lapangan_id', $selectedLapanganId)
            ->where('hari', $jadwal->hari)
            ->first();

        return view('owner.jadwal.edit_rutin', compact('jadwal', 'lapangans', 'selectedLapanganId', 'hariTersedia', 'hargaKhusus'));
    }

    /**
     * Update Jadwal Rutin di database.
     */
    public function updateRutin(Request $request, $id)
    {
        $request->validate([
            'lapangan_id' => 'required|exists:lapangans,id',
            'hari' => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'harga' => 'required|numeric|min:0',
            // Validasi harga khusus (opsional di edit)
            'harga_khusus_jam_mulai'  => 'required_if:harga_khusus_aktif,1|nullable|date_format:H:i',
            'harga_khusus_jam_selesai'=> 'required_if:harga_khusus_aktif,1|nullable|date_format:H:i|after:harga_khusus_jam_mulai',
            'harga_khusus'            => 'required_if:harga_khusus_aktif,1|nullable|numeric|min:1000',
        ]);

        $jadwal = Jadwal::whereHas('lapangan', function ($query) {
            $query->where('owner_id', Auth::id());
        })->findOrFail($id);

        $oldHari = $jadwal->hari;

        $jadwal->update([
            'lapangan_id' => $request->lapangan_id,
            'hari' => $request->hari,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'harga' => $request->harga,
        ]);

        // Atur Harga Khusus
        if ($request->input('harga_khusus_aktif') == '1') {
            HargaKhusus::updateOrCreate(
                ['lapangan_id' => $request->lapangan_id, 'hari' => $request->hari],
                [
                    'jam_mulai'   => $request->harga_khusus_jam_mulai,
                    'jam_selesai' => $request->harga_khusus_jam_selesai,
                    'harga'       => $request->harga_khusus,
                    'label'       => $request->harga_khusus_label ?: null,
                    'is_active'   => true,
                ]
            );
        } else {
            // Jika dimatikan, hapus harga khusus untuk hari tersebut
            HargaKhusus::where('lapangan_id', $request->lapangan_id)
                ->where('hari', $request->hari)
                ->delete();
        }

        return redirect()
            ->route('owner.jadwal.index', ['lapangan_id' => $request->lapangan_id])
            ->with('success', 'Jadwal rutin berhasil diperbarui.')
            ->with('activeTab', 'rutin');
    }

    /**
     * Tampilkan form untuk mengedit Jadwal Pengecualian (Override).
     */
    public function editOverride($id)
    {
        $override = JadwalOverride::whereHas('lapangan', function ($query) {
            $query->where('owner_id', Auth::id());
        })->findOrFail($id);
        
        $lapangans = Lapangan::where('owner_id', Auth::id())->get();
        $selectedLapanganId = $override->lapangan_id;

        return view('owner.jadwal.edit_override', compact('override', 'lapangans', 'selectedLapanganId'));
    }

    /**
     * Update Jadwal Pengecualian (Override) di database.
     */
    public function updateOverride(Request $request, $id)
    {
        $request->validate([
            'lapangan_id' => 'required|exists:lapangans,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:available,unavailable',
            'jam_mulai' => 'required_if:status,available|nullable|date_format:H:i',
            'jam_selesai' => 'required_if:status,available|nullable|date_format:H:i|after:jam_mulai',
            'description' => 'nullable|string|max:255',
        ]);

        $override = JadwalOverride::whereHas('lapangan', function ($query) {
            $query->where('owner_id', Auth::id());
        })->findOrFail($id);

        $override->update([
            'lapangan_id' => $request->lapangan_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'jam_mulai' => $request->jam_mulai ?? '00:00',
            'jam_selesai' => $request->jam_selesai ?? '00:00',
            'status' => $request->status,
            'description' => $request->description,
        ]);

        return redirect()
            ->route('owner.jadwal.index', ['lapangan_id' => $request->lapangan_id])
            ->with('success', 'Pengecualian jadwal berhasil diperbarui.')
            ->with('activeTab', 'override');
    }


    /**
     * Hapus Jadwal Rutin.
     */
    public function destroyRutin($id)
    {
        $jadwal = Jadwal::whereHas('lapangan', function ($query) {
            $query->where('owner_id', Auth::id());
        })->findOrFail($id);

        // Hapus juga harga khusus yang terkait hari + lapangan ini
        HargaKhusus::where('lapangan_id', $jadwal->lapangan_id)
            ->where('hari', $jadwal->hari)
            ->delete();

        $jadwal->delete();

        return back()
            ->with('success', 'Jadwal rutin (dan harga khusus terkait) berhasil dihapus.')
            ->with('activeTab', 'rutin');
    }

    /**
     * Hapus Override.
     */
    public function destroyOverride($id)
    {
        $override = JadwalOverride::whereHas('lapangan', function ($query) {
            $query->where('owner_id', Auth::id());
        })->findOrFail($id);

        $override->delete();
        return back()
            ->with('success', 'Pengecualian jadwal berhasil dihapus.')
            ->with('activeTab', 'override');
    }
}
