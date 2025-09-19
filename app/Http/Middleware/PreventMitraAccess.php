<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventMitraAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated and is a mitra
        if (auth()->check() && auth()->user()->role === 'mitra') {
            // Redirect mitra to their dashboard
            return redirect()->route('mitra.dashboard')->with('warning', 'Anda tidak dapat mengakses halaman ini. Silakan gunakan dashboard mitra.');
        }

        return $next($request);
    }
}
