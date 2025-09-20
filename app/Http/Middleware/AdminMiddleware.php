<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Hanya izinkan user yang login via guard 'admin'
        if (! Auth::guard('admin')->check()) {
            // arahkan ke halaman login admin (sesuaikan routenya)
            return redirect()->route('admin.login')
                ->with('error', 'Silakan login sebagai admin.');
        }

        return $next($request);
    }
}
