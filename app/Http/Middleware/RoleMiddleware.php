<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Kalau belum login, kembalikan ke halaman login sebelum cek role.
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        // Satu middleware dengan parameter role, contoh: role:admin atau role:guru.
        if (! in_array(Auth::user()->role, $roles)) {
            abort(403, 'Kamu tidak punya akses ke halaman ini');
        }

        return $next($request);
    }
}
