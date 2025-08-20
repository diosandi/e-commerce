<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckLevel
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $level): Response
    {
        // Cek apakah pengguna sudah login dan levelnya sesuai
        if (Auth::check() && Auth::user()->level == $level) {
            return $next($request);
        }

        // Jika level tidak cocok, arahkan ke halaman login atau halaman lain
        return redirect()->route('loginPelanggan')->withErrors(['msg' => 'Access denied']);
    }
}
