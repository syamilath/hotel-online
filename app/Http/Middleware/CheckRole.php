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
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Jika user tidak login, redirect ke login
        if (!$request->user()) {
            return redirect('login');
        }

        // Jika role user ada di dalam roles yang diizinkan
        if (in_array($request->user()->role, $roles)) {
            return $next($request);
        }

        // Jika owner mencoba rute selain dashboard/laporan, kembalikan ke dashboard owner
        if ($request->user()->isOwner()) {
            return redirect()->route('owner.dashboard');
        }

        // Admin dan user biasa kembali ke halaman home jika akses tidak sesuai
        return redirect('/');
    }
}
