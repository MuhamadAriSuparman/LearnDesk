<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsLoggedIn
{
    // Memeriksa apakah pengguna sudah login dan role-nya sesuai dengan halaman
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Belum login: arahkan ke halaman login dan ingat halaman tujuan
        // (dipakai agar murid yang membuka link kuis kembali ke link tersebut setelah login)
        if (!auth()->check()) {
            return redirect()->guest(route('login'))
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // Role tidak sesuai: kembalikan pengguna ke halaman miliknya sendiri
        if (!empty($roles) && !in_array(auth()->user()->role, $roles)) {
            return redirect($this->halamanRole(auth()->user()->role))
                ->with('error', 'Tidak bisa mengakses halaman tersebut.');
        }

        return $next($request);
    }

    // Menentukan halaman utama untuk setiap role
    private function halamanRole($role)
    {
        if ($role == 'admin') {
            return route('admin.dashboard');
        }

        if ($role == 'guru') {
            return route('guru.dashboard');
        }

        return route('murid.kuis');
    }
}
