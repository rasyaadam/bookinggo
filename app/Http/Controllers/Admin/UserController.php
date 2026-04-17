<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB; // Tambahkan ini untuk transaksi database

class UserController extends Controller
{
    /**
     * Display a listing of the users.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        // Jika request adalah AJAX untuk statistik saja
        if ($request->ajax() && $request->has('stats_only')) {
            return response()->json([
                'success' => true,
                'stats' => $this->getStats(),
            ]);
        }

        $search = $request->input('search');
        $statusFilter = $request->input('status');

        $usersQuery = User::where('role', 'pelanggan') // Hanya tampilkan user dengan role 'pelanggan'
                      ->when($search, function ($query, $search) {
                          $query->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%")
                                ->orWhere('phone_number', 'like', "%{$search}%");
                      })
                      ->when($statusFilter && $statusFilter !== 'all', function ($query) use ($statusFilter) {
                          $query->where('status', (int) $statusFilter); // 1 for active, 0 for inactive
                      })
                      ->latest();

        $users = $usersQuery->paginate(10);

        if ($request->ajax()) {
            $paginationHtml = $users->links()->toHtml(); // Mendapatkan HTML paginasi

            return response()->json([
                'success' => true,
                'users' => $users,
                'pagination' => $paginationHtml,
                'stats' => $this->getStats(),
            ]);
        }

        return view('admin.users.index', compact('users', 'search', 'statusFilter'));
    }

    /**
     * Toggles the status of the specified user.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\JsonResponse
     */
    public function toggleStatus(User $user)
    {
        // Pastikan hanya user dengan role 'pelanggan' yang bisa diubah statusnya
        if ($user->role !== 'pelanggan') {
            return response()->json(['success' => false, 'message' => 'Status user ini tidak dapat diubah.'], 403);
        }

        try {
            DB::beginTransaction();
            $user->status = !$user->status; // Balikkan status
            $user->save();
            DB::commit();

            $message = $user->status ? 'User berhasil diaktifkan.' : 'User berhasil dinonaktifkan.';
            return response()->json(['success' => true, 'message' => $message, 'status' => $user->status]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal mengubah status user.'], 500);
        }
    }

    /**
     * Get user statistics.
     *
     * @return array
     */
    protected function getStats()
    {
        $totalUsers = User::where('role', 'pelanggan')->count();
        $activeUsers = User::where('role', 'pelanggan')->where('status', 1)->count();
        $inactiveUsers = User::where('role', 'pelanggan')->where('status', 0)->count();

        return [
            'total' => $totalUsers,
            'active' => $activeUsers,
            'inactive' => $inactiveUsers,
            'total_pelanggan' => $totalUsers, // Menggunakan nama yang sesuai dengan tampilan
        ];
    }

    /**
     * Show the form for creating a new user.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created user in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'role' => ['required', 'string', Rule::in(['pelanggan'])], // Hanya boleh 'pelanggan'
        ]);

        User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'phone_number' => $validatedData['phone_number'],
            'role' => $validatedData['role'],
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified user.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\View\View
     */
    public function edit(User $user)
    {
        // Pastikan hanya user dengan role 'pelanggan' yang bisa diedit melalui ini
        if ($user->role !== 'pelanggan') {
            return redirect()->route('admin.users.index')->with('error', 'Anda tidak dapat mengedit user ini.');
        }
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, User $user)
    {
        // Pastikan hanya user dengan role 'pelanggan' yang bisa diupdate melalui ini
        if ($user->role !== 'pelanggan') {
            return redirect()->route('admin.users.index')->with('error', 'Anda tidak dapat mengupdate user ini.');
        }

        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone_number' => ['nullable', 'string', 'max:20'],
        ]);

        $user->update($validatedData);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Remove the specified user from storage.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(User $user)
    {
        // Pastikan hanya user dengan role 'pelanggan' yang bisa dihapus melalui ini
        if ($user->role !== 'pelanggan') {
            return redirect()->route('admin.users.index')->with('error', 'Anda tidak dapat menghapus user ini.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }
}
