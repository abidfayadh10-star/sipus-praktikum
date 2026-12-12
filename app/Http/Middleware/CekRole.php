<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    public function handle(Request $request, Closure $next, string $role_diizinkan): Response
    {
        if (!Auth::check()) {
            return redirect('/perpus/login');
        }

        if (Auth::user()->role !== $role_diizinkan) {
            abort(403, 'Akses Ditolak! Halaman ini hanya untuk role: ' . strtoupper($role_diizinkan));
        }

        return $next($request);
    }
}
