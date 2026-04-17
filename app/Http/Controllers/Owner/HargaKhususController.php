<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\HargaKhusus;
use App\Models\Lapangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HargaKhususController extends Controller
{
    /**
     * Halaman manajemen harga khusus (dynamic pricing).
     */
    public function index(Request $request)
    {
        $ownerId   = Auth::id();
        $lapangans = Lapangan::where('owner_id', $ownerId)->get();

        $selectedLapanganId = $request->input('lapangan_id', $lapangans->first()?->id);
        $selectedLapangan   = null;
        $hargaKhususList    = collect();

        if ($selectedLapanganId) {
            $selectedLapangan = Lapangan::where('id', $selectedLapanganId)
                ->where('owner_id', $ownerId)
                ->firstOrFail();

            $hargaKhususList = HargaKhusus::where('lapangan_id', $selectedLapangan->id)
                ->orderByRaw("FIELD(hari,'senin','selasa','rabu','kamis','jumat','sabtu','minggu')")
                ->orderBy('jam_mulai')
                ->get();
        }

        $semuaHari = [
            'senin'  => 'Senin',  'selasa' => 'Selasa', 'rabu'   => 'Rabu',
            'kamis'  => 'Kamis',  'jumat'  => 'Jumat',  'sabtu'  => 'Sabtu',
            'minggu' => 'Minggu',
        ];

        return view('owner.harga-khusus.index', compact(
            'lapangans', 'selectedLapanganId', 'selectedLapangan',
            'hargaKhususList', 'semuaHari'
        ));
    }

    /**
     * Simpan aturan harga khusus baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'lapangan_id' => 'required|exists:lapangans,id',
            'hari'        => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
            'jam_mulai'   => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'harga'       => 'required|numeric|min:1000',
            'label'       => 'nullable|string|max:100',
        ]);

        // Pastikan lapangan milik owner ini
        Lapangan::where('id', $validated['lapangan_id'])
            ->where('owner_id', Auth::id())
            ->firstOrFail();

        HargaKhusus::create($validated + ['is_active' => true]);

        return back()
            ->with('success', 'Aturan harga khusus berhasil ditambahkan.')
            ->with('selectedLapanganId', $validated['lapangan_id']);
    }

    /**
     * Toggle aktif / nonaktif sebuah aturan.
     */
    public function toggle(HargaKhusus $hargaKhusus)
    {
        // Pastikan aturan ini milik lapangan yang dimiliki owner ini
        $hargaKhusus->lapangan()
            ->where('owner_id', Auth::id())
            ->firstOrFail();

        $hargaKhusus->update(['is_active' => !$hargaKhusus->is_active]);

        $status = $hargaKhusus->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Aturan harga berhasil {$status}.");
    }

    /**
     * Hapus sebuah aturan harga khusus.
     */
    public function destroy(HargaKhusus $hargaKhusus)
    {
        $lapanganId = $hargaKhusus->lapangan_id;

        $hargaKhusus->lapangan()
            ->where('owner_id', Auth::id())
            ->firstOrFail();

        $hargaKhusus->delete();

        return back()
            ->with('success', 'Aturan harga khusus berhasil dihapus.')
            ->with('selectedLapanganId', $lapanganId);
    }
}
