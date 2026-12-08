<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    // Memeriksa apakah role pengguna sesuai dengan halaman
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Mengambil data pengguna yang sedang login
        $user = $request->user();

        if ($user->role !== $role) {     // Memeriksa apakah role pengguna sesuai
            abort(403, 'Kamu tidak memiliki akses ke halaman ini.');   // Jika tidak sesuai, tampilkan halaman akses ditolak
        }

        return $next($request);   // Jika sesuai, pengguna boleh melanjutkan ke halaman tujuan
    }
}
