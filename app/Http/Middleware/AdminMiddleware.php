<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
public function handle(Request $request, Closure $next): Response
{
    // Gunakan Auth:: (Facade) agar dikenali VS Code
    if (\Illuminate\Support\Facades\Auth::check() && \Illuminate\Support\Facades\Auth::user()->is_admin) {
        return $next($request); // <-- WAJIB: Izinkan admin lanjut ke halaman tujuan
    }

    return redirect('/')->with('error', 'Akses ditolak! Anda bukan admin.');
}
}
