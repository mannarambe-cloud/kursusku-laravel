<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Kalau belum login, arahkan ke halaman login
        if (! $user) {
            return redirect()->route('login');
        }

        // Rapikan role: huruf kecil dan tanpa spasi
        $userRole = strtolower(trim($user->role));
        $allowed  = array_map(fn ($r) => strtolower(trim($r)), $roles);

        if (! in_array($userRole, $allowed)) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        return $next($request);
    }
}