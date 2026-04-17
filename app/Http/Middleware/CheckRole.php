<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! Auth::check() || $request->user()->role !== $role) {
            // If user is not logged in, the default Authenticate middleware will handle it.
            // If they are logged in but the role doesn't match, redirect them.
            if (Auth::check()) {
                $userRole = Auth::user()->role;
                $redirectRoute = '';

                switch ($userRole) {
                    case 'admin':
                        $redirectRoute = 'admin.dashboard';
                        break;
                    case 'owner':
                        $redirectRoute = 'owner.dashboard';
                        break;
                    case 'pelanggan':
                        $redirectRoute = 'home';
                        break;
                    default:
                        // Fallback for unknown roles: logout and redirect to login
                        Auth::logout();
                        $request->session()->invalidate();
                        $request->session()->regenerateToken();

                        return redirect('/')->with('error', 'Role tidak dikenali. Anda telah logout.');
                }

                return redirect()->route($redirectRoute)->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
            }

            // This part will likely not be reached due to the default auth middleware, but as a fallback.
            // Removed redundant redirect to '/'
            // return redirect('/');
        }

        return $next($request);
    }
}
