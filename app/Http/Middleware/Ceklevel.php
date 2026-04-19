<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class Ceklevel
{
    public function handle($request, Closure $next, ...$roles)
    {
        // Cek authenticated di masing-masing guard
        $isAdmin = Auth::guard('admin')->check();
        $isSiswa = Auth::guard('siswa')->check();

        if (! $isAdmin && ! $isSiswa) {
            return redirect()->route('login');
        }

        // Jika route mengizinkan 'admin' dan admin terautentikasi => lanjut
        if ($isAdmin && in_array('admin', $roles, true)) {
            return $next($request);
        }

        // Jika route mengizinkan 'user' dan siswa terautentikasi => lanjut
        if ($isSiswa && in_array('user', $roles, true)) {
            return $next($request);
        }

        // Jika admin sedang login tetapi mencoba akses halaman siswa => redirect ke admin dashboard
        if ($isAdmin && in_array('user', $roles, true)) {
            return redirect('/dashboard')->with('error', 'Akses ditolak — dialihkan ke dashboard admin');
        }

        // Jika siswa sedang login tetapi mencoba akses halaman admin => redirect ke siswa dashboard
        if ($isSiswa && in_array('admin', $roles, true)) {
            return redirect('/dashboard-us')->with('error', 'Akses ditolak — dialihkan ke dashboard pengguna');
        }

        abort(403, 'Akses ditolak');
    }
}

