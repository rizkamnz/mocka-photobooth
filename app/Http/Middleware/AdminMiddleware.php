<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            if (Auth::user()->isAdmin()) {
                return $next($request);
            }
            return redirect()->route('dashboard')->with('error', 'Akses ditolak. Anda tidak memiliki wewenang administrator.');
        }

        return redirect()->route('login')->withErrors([
            'email' => 'Silakan masuk terlebih dahulu untuk mengakses halaman tersebut.'
        ]);
    }
}
