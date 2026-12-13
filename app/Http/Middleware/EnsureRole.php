<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if ($request->user()?->role !== $role) {
            return redirect()->route('home')->with('error', 'Akses ditolak! Halaman ini bukan untuk akun Anda.');
        }

        return $next($request);
    }
}
