<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(Request $request): View
    {
        // Jika ada parameter redirect (misal dari halaman lapangan saat tamu klik Login),
        // simpan ke session url.intended agar setelah login bisa kembali ke halaman itu.
        if ($request->has('redirect')) {
            $redirectUrl = $request->get('redirect');
            // Validasi: pastikan URL redirect masih di domain yang sama (keamanan)
            if (str_starts_with($redirectUrl, config('app.url')) || str_starts_with($redirectUrl, '/')) {
                session(['url.intended' => $redirectUrl]);
            }
        } elseif (!session()->has('url.intended')) {
            session(['url.intended' => url()->previous()]);
        }
        
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = $request->user();

        if (!$user->status) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['email' => 'akun anda telah di nonaktifkan oleh admin']);
        }

        $request->session()->regenerate();

        if ($user->role === 'admin') {
            session()->flash('success', 'Selamat datang Admin, Anda berhasil login!');
            return redirect()->intended(route('admin.dashboard'));
        } elseif ($user->role === 'owner') {
            session()->flash('success', 'Selamat datang Owner, kelola lapangan Anda di sini.');
            return redirect()->intended(route('owner.dashboard'));
        } else {
            session()->flash('success', 'Login berhasil, selamat datang di Lapango.');
            return redirect()->intended(route('home'));
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
