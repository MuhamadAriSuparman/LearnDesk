<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kuis;
use App\Models\Rombel;
use App\Models\User;

class DashboardController extends Controller
{
    // Menampilkan jumlah data ringkas untuk admin
    public function index()
    {
        $jumlah = [
            'guru' => User::where('role', 'guru')->count(),
            'murid' => User::where('role', 'murid')->count(),
            'rombel' => Rombel::count(),
            'kuis' => Kuis::count(),
        ];

        return view('admin.dashboard', compact('jumlah'));
    }
}
