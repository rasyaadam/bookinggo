<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use App\Notifications\LapanganApprovedNotification;
use App\Notifications\LapanganRejectedNotification;

class LapanganController extends Controller
{
    /**
     * Toggles the 'is_pilihan' status of a specific lapangan.
     * Mengubah status 'is_pilihan' (lapangan pilihan) dari suatu lapangan.
     *
     * @param  \App\Models\Lapangan  $lapangan
     * @return \Illuminate\Http\JsonResponse
     */
    public function toggleIsPilihan(Lapangan $lapangan)
    {
        $lapangan->is_pilihan = !$lapangan->is_pilihan;
        $lapangan->save();

        return response()->json([
            'success' => true,
            'message' => 'Status lapangan pilihan berhasil diubah.',
            'is_pilihan' => $lapangan->is_pilihan,
        ]);
    }

    /**
     * Menampilkan halaman verifikasi lapangan dengan filter status.
     */
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending'); // Default to 'pending'

        $lapangans = Lapangan::with('owner')
            ->where('status', $status)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Menghitung summary untuk cards
        $totalPending = Lapangan::where('status', 'pending')->count();
        $totalApproved = Lapangan::where('status', 'approved')->count();
        $totalRejected = Lapangan::where('status', 'rejected')->count();
        $totalInactive = Lapangan::where('status', 'inactive')->count(); // Menambahkan inactive juga

        return view('admin.lapangan.index', compact('lapangans', 'totalPending', 'totalApproved', 'totalRejected', 'totalInactive'));
    }

    /**
     * Menampilkan detail lapangan untuk admin.
     */
    public function show(Lapangan $lapangan)
    {
        $lapangan->load('owner');

        return view('admin.lapangan.show', compact('lapangan'));
    }

    /**
     * Menampilkan form edit terbatas untuk admin.
     */
    public function edit(Lapangan $lapangan)
    {
        return view('admin.lapangan.edit', compact('lapangan'));
    }

    /**
     * Update data lapangan terbatas oleh admin.
     */
    public function update(Request $request, Lapangan $lapangan)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price_per_hour' => 'required|numeric|min:0',
            'status' => 'required|in:pending,approved,rejected,inactive',
        ]);

        $lapangan->update([
            'name' => $request->name,
            'price_per_hour' => $request->price_per_hour,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.lapangan.index')->with('success', 'Data lapangan berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Lapangan $lapangan)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected,inactive',
            'rejection_reason' => 'nullable|string|max:500',
        ]);

        $updateData = ['status' => $validated['status']];

        if ($validated['status'] == 'rejected') {
            $updateData['rejection_reason'] = $validated['rejection_reason'] ?? null;
        } else {
            $updateData['rejection_reason'] = null;
        }

        $lapangan->update($updateData);

        // Notify Owner
        if ($validated['status'] == 'approved') {
            $lapangan->owner->notify(new LapanganApprovedNotification($lapangan));
        } elseif ($validated['status'] == 'rejected') {
            $lapangan->owner->notify(new LapanganRejectedNotification($lapangan));
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Status lapangan berhasil diubah.', 'new_status' => $lapangan->status]);
        }

        return back()->with('success', 'Status lapangan berhasil diubah.');
    }

    /**
     * Soft delete lapangan dengan mengubah statusnya menjadi 'inactive'.
     */
    public function destroy(Request $request, Lapangan $lapangan)
    {
        $lapangan->update(['status' => 'inactive']);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Lapangan berhasil dinonaktifkan.']);
        }

        return back()->with('success', 'Lapangan berhasil dinonaktifkan.');
    }

    /**
     * Update admin note untuk lapangan.
     */
    public function updateAdminNote(Request $request, Lapangan $lapangan)
    {
        $request->validate([
            'admin_note' => 'nullable|string|in:Tidak ada,Perlu survey,Data tidak lengkap,Foto tidak valid',
        ]);

        $lapangan->update(['admin_note' => $request->admin_note]);

        return response()->json(['message' => 'Catatan admin berhasil diupdate.']);
    }
}
