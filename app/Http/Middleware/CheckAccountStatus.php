<?php

namespace App\Http\Middleware;
use Illuminate\Support\Facades\Auth;
use Closure;
use Illuminate\Http\Request;

use Symfony\Component\HttpFoundation\Response;

class CheckAccountStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
{
    if (Auth::check() && !Auth::user()->is_active) {
        Auth::logout(); // Paksa keluar jika status masih false
        
        return redirect()->route('login')->withErrors([
            'email' => 'Akun Anda belum dikonfirmasi oleh Admin.',
        ]);
    }

    return $next($request);
}
}
