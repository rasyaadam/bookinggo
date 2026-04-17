<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OwnerLoginController extends Controller
{
    /**
     * Display the owner login view.
     */
    public function showOwnerLoginForm()
    {
        return view('owner.auth.login');
    }

    /**
     * Handle an owner login request.
     */
    public function ownerLogin(LoginRequest $request)
    {
        $request->authenticate();

        if (Auth::user()->role !== 'owner') {
            Auth::logout();

            return redirect()->route('owner.login')->withErrors(['email' => 'Anda tidak memiliki akses sebagai owner.']);
        }

        if (!Auth::user()->status) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('owner.login')->withErrors(['email' => 'akun anda telah di nonaktifkan oleh admin']);
        }

        $request->session()->regenerate();
        session()->flash('success', 'Selamat datang Owner, kelola lapangan Anda di sini.');

        return redirect()->intended(route('owner.dashboard'));
    }
}
