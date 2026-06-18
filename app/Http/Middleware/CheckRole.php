<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Jika belum login, tendang ke halaman login
        if (!Auth::check()) {
            return redirect('login');
        }

        // Cek apakah role user saat ini ada di dalam list role yang diizinkan
        if (in_array(Auth::user()->role, $roles)) {
            return $next($request);
        }

        // Jika tidak punya akses, batalkan dengan error 403 (Unauthorized)
        abort(403, 'Anda tidak memiliki akses ke halaman ini.');
    }
}