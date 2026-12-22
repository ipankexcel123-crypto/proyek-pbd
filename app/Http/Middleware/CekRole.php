<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CekRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        if (!session()->has('iduser')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $userRole = (string) session('idrole');

        if (!empty($roles) && !in_array($userRole, $roles, true)) {
            return redirect('/')->with('error', 'Akses ditolak! Role Anda tidak memiliki izin membuka halaman tersebut.');
        }

        return $next($request);
    }
}
