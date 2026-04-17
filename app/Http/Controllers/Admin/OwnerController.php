<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class OwnerController extends Controller
{
    public function index(Request $request)
    {
        try {
            // Jika request stats_only
            if ($request->has('stats_only') && $request->stats_only == 'true') {
                $stats = $this->getOwnerStats();

                return response()->json([
                    'success' => true,
                    'stats' => $stats,
                ]);
            }

            // Query dasar untuk owners
            $query = User::where('role', 'owner')->withCount('lapangans');

            // Search functionality
            if ($request->has('search') && ! empty($request->search)) {
                $searchTerm = $request->search;
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('name', 'LIKE', "%{$searchTerm}%")
                        ->orWhere('email', 'LIKE', "%{$searchTerm}%")
                        ->orWhere('phone', 'LIKE', "%{$searchTerm}%");
                });
            }

            // Filter status
            if ($request->has('status') && $request->status != 'all') {
                $isActive = $request->status == 'active';
                $query->where('status', $isActive);
            }

            // Pagination dengan 10 item per halaman
            $owners = $query->latest()->paginate(10);

            // Hitung statistik
            $stats = $this->getOwnerStats();

            // Jika request AJAX, return JSON
            if ($request->ajax() || $request->wantsJson()) {
                $view = view('admin.owners.partials.owners_table', compact('owners'))->render();
                $pagination = view('admin.owners.partials.pagination', compact('owners'))->render();

                return response()->json([
                    'success' => true,
                    'owners' => [
                        'data' => $owners->items(),
                        'current_page' => $owners->currentPage(),
                        'last_page' => $owners->lastPage(),
                        'per_page' => $owners->perPage(),
                        'total' => $owners->total(),
                        'from' => $owners->firstItem(),
                        'to' => $owners->lastItem(),
                        'links' => $owners->links()->toHtml(),
                    ],
                    'html' => $view,
                    'pagination' => $pagination,
                    'stats' => $stats,
                ]);
            }

            return view('admin.owners.index', compact('owners', 'stats'));

        } catch (\Exception $e) {
            // Log error untuk debugging
            Log::error('OwnerController index error: '.$e->getMessage());

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan server: '.$e->getMessage(),
                ], 500);
            }

            // Jika bukan AJAX, redirect dengan error
            return back()->with('error', 'Terjadi kesalahan: '.$e->getMessage());
        }
    }

    private function getOwnerStats()
    {
        try {
            return [
                'total' => User::where('role', 'owner')->count(),
                'active' => User::where('role', 'owner')->where('status', true)->count(),
                'inactive' => User::where('role', 'owner')->where('status', false)->count(),
                'total_lapangans' => Lapangan::count(),
            ];
        } catch (\Exception $e) {
            Log::error('Error getting owner stats: '.$e->getMessage());

            return [
                'total' => 0,
                'active' => 0,
                'inactive' => 0,
                'total_lapangans' => 0,
            ];
        }
    }

    public function create()
    {
        return view('admin.owners.create');
    }

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'phone' => ['required', 'string', 'max:20', 'unique:users'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'role' => 'owner',
                'status' => false, // Set status to false (inactive/pending) by default
            ]);

            return redirect()->route('admin.owners.index')
                ->with('success', 'Owner berhasil ditambahkan!');

        } catch (\Exception $e) {
            Log::error('OwnerController store error: '.$e->getMessage());

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan server saat menyimpan owner.');
        }
    }

    public function show(User $owner)
    {
        try {
            if ($owner->role !== 'owner') {
                return response()->json(['success' => false, 'message' => 'User not found or is not an owner.'], 404);
            }

            // Memuat relasi lapangans
            $owner->load('lapangans');

            return response()->json([
                'success' => true,
                'owner' => $owner,
            ]);
        } catch (\Exception $e) {
            Log::error('OwnerController show error: '.$e->getMessage());

            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan server.'], 500);
        }
    }

    public function update(Request $request, User $owner)
    {
        if ($owner->role !== 'owner') {
            return response()->json(['success' => false, 'message' => 'User not found or is not an owner.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$owner->id],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone,'.$owner->id],
            'status' => ['required', 'boolean'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            $owner->name = $request->name;
            $owner->email = $request->email;
            $owner->phone = $request->phone;
            $owner->status = $request->status;

            if ($request->filled('password')) {
                $owner->password = Hash::make($request->password);
            }

            $owner->save();

            return response()->json(['success' => true, 'message' => 'Owner berhasil diperbarui.']);

        } catch (\Exception $e) {
            Log::error('OwnerController update error: '.$e->getMessage());

            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan server saat memperbarui owner.'], 500);
        }
    }

    public function destroy(User $owner)
    {
        try {
            if ($owner->role !== 'owner') {
                return response()->json(['success' => false, 'message' => 'User not found or is not an owner.'], 404);
            }

            $owner->delete();

            return response()->json(['success' => true, 'message' => 'Owner berhasil dihapus.']);

        } catch (\Exception $e) {
            Log::error('OwnerController destroy error: '.$e->getMessage());

            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan server saat menghapus owner.'], 500);
        }
    }

    public function toggleStatus($id)
    {
        try {
            $owner = User::findOrFail($id);
            $owner->status = ! $owner->status;
            $owner->save();

            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diubah!',
                'status' => $owner->status ? 'active' : 'inactive',
            ]);
        } catch (\Exception $e) {
            Log::error('Toggle status error: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: '.$e->getMessage(),
            ], 500);
        }
    }

    public function bulkActions(Request $request)
    {
        // ... kode bulkActions yang sudah ada ...
    }

    /**
     * Handle the export of owners data.
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function export()
    {
        $fileName = 'data-owners-'.now()->format('Y-m-d_H-i-s').'.csv';

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $owners = User::where('role', 'owner')->get();

        $handle = fopen('php://temp', 'r+');

        // Add CSV headers
        fputcsv($handle, [
            'ID',
            'Name',
            'Email',
            'Phone',
            'Status',
            'Joined At',
        ], ';');

        // Add data to CSV
        foreach ($owners as $owner) {
            fputcsv($handle, [
                $owner->id,
                $owner->name,
                $owner->email,
                $owner->phone,
                $owner->status ? 'Active' : 'Inactive',
                $owner->created_at->format('d-m-Y H:i:s'),
            ], ';');
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response($csv, 200, $headers);
    }
}
