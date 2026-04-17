<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Using the general LoginRequest

class AdminLoginController extends Controller
{
    /**
     * Display the admin login view.
     */
    public function showAdminLoginForm()
    {
        return view('admin.auth.login');
    }

    /**
     * Handle an admin login request.
     */
    public function adminLogin(LoginRequest $request)
    {
        $request->authenticate(); // Authenticate using the general LoginRequest

        // Check if the authenticated user has the 'admin' role
        if (Auth::user()->role !== 'admin') {
            Auth::logout(); // Log out the user if not an admin
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')->withErrors(['email' => 'Anda tidak memiliki akses sebagai Admin.']);
        }

        $request->session()->regenerate();
        session()->flash('success', 'Selamat datang Admin, Anda berhasil login!');

        return redirect()->intended(route('admin.dashboard')); // Redirect to admin dashboard
    }

    /**
     * Log the admin out of the application.
     */
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/admin/login');
    }
}
