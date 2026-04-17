<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class StoreIntendedUrl
{
    /**
     * Handle an incoming request.
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Only proceed if a route has been matched for the current request
        if ($request->route()) {
            $previousUrl = url()->previous();
            $isAuthRoute = str_contains($previousUrl, '/login') ||
                           str_contains($previousUrl, '/register') ||
                           str_contains($previousUrl, '/password');

            // Store intended URL only if:
            // 1. The current route is the login route.
            // 2. There was a previous URL.
            // 3. The previous URL was NOT an authentication-related page itself.
            if ($request->route()->getName() === 'login' && $previousUrl && ! $isAuthRoute) {
                session(['url.intended' => $previousUrl]);
            }
        }

        return $next($request);
    }
}
