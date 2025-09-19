<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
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
        if (!$request->user() || !$request->user()->hasRole($role)) {
            // Redirect to appropriate dashboard based on user role
            if ($request->user()) {
                if ($request->user()->isAdmin()) {
                    return redirect()->route('admin.dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
                } elseif ($request->user()->isMitra()) {
                    return redirect()->route('mitra.dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
                } elseif ($request->user()->isPelamar()) {
                    return redirect()->route('pelamar.dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
                }
            }
            return redirect()->route('home')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
} 