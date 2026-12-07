<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan halaman registrasi
    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses login memakai email dan password
    public function login(Request $request)
    {
        // Memeriksa email dan password
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Memeriksa email dan password pengguna
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $role = Auth::user()->role;

            // Mengarahkan murid ke halaman materi
            if ($role == 'murid') {
                return redirect()->route('murid.dashboard');
            }

            // Mengarahkan admin ke dashboard
            if ($role == 'admin') {
                return redirect()->route('admin.dashboard');
            }

            // Mengarahkan guru ke dashboard
            if ($role == 'guru') {
                return redirect()->route('guru.dashboard');
            }

            // Logout jika role tidak dikenali
            Auth::logout();

            return redirect()->route('login')
                ->with('error', 'Role akun tidak dikenali.');
        }

        // Menampilkan pesan jika login gagal
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // Proses pendaftaran akun murid menggunakan NIS
    public function register(Request $request)
    {
        // Memeriksa data yang dikirim dari formulir
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'nis' => 'required|string|max:50',
            'email' => [
                'required',
                'email',
                'unique:users,email',
                'regex:/^[^@\s]+@[^@\s]+\.com$/i',
            ],
            'password' => 'required|string|min:6',
        ], [
            'email.regex' => 'Email harus menggunakan akhiran .com.',
            'email.unique' => 'Email sudah digunakan. Silakan gunakan email lain.',
        ]);

        // Menghilangkan spasi berlebih pada nama dan NIS
        $data['name'] = preg_replace('/\s+/', ' ', trim($data['name']));
        $data['nis'] = trim($data['nis']);

        // Mencari seluruh data murid berdasarkan NIS
        $daftarSiswa = Siswa::where('nis', $data['nis'])->get();

        // Menolak jika NIS tidak ditemukan
        if ($daftarSiswa->count() == 0) {
            return back()
                ->withErrors([
                    'nis' => 'NIS tidak terdaftar. Pastikan NIS sesuai dengan data dari guru.',
                ])
                ->withInput();
        }

        // Menolak jika NIS tercatat lebih dari satu kali
        if ($daftarSiswa->count() > 1) {
            return back()
                ->withErrors([
                    'nis' => 'NIS tercatat lebih dari satu kali. Silakan hubungi guru untuk memperbaiki data.',
                ])
                ->withInput();
        }

        // Mengambil satu data murid yang ditemukan
        $siswa = $daftarSiswa->first();

        // Membandingkan nama dengan data dari Excel
        // Perbedaan huruf besar, kecil, dan spasi berlebih diabaikan
        $namaInput = mb_strtolower($data['name']);
        $namaExcel = mb_strtolower(
            preg_replace('/\s+/', ' ', trim($siswa->nama_siswa))
        );

        // Menolak jika nama tidak cocok
        if ($namaInput != $namaExcel) {
            return back()
                ->withErrors([
                    'name' => 'Nama tidak sesuai dengan data murid yang didaftarkan guru.',
                ])
                ->withInput();
        }

        // Memastikan NIS belum memiliki akun
        if ($siswa->user_id != null) {
            return back()
                ->withErrors([
                    'nis' => 'NIS ini sudah memiliki akun. Silakan login.',
                ])
                ->withInput();
        }

        // Membuat akun dan menghubungkannya dengan data murid
        $user = DB::transaction(function () use ($data, $siswa) {

            // Mengunci data murid selama proses pendaftaran
            $siswa = Siswa::where('id', $siswa->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Memeriksa kembali apakah NIS sudah memiliki akun
            if ($siswa->user_id != null) {
                return null;
            }

            // Membuat akun murid baru
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'murid',
            ]);

            // Menghubungkan akun dengan data murid dari Excel
            $siswa->update([
                'user_id' => $user->id,
            ]);

            return $user;
        });

        // Memeriksa apakah proses pendaftaran berhasil
        if (!$user) {
            return back()
                ->withErrors([
                    'nis' => 'NIS ini sudah memiliki akun. Silakan login.',
                ])
                ->withInput();
        }

        // Login otomatis setelah pendaftaran berhasil
        Auth::login($user);
        $request->session()->regenerate();

        // Mengarahkan murid ke halaman materi
        return redirect()->route('murid.dashboard')
            ->with('success', 'Pendaftaran berhasil. Akun kamu sudah terhubung dengan kelas.');
    }

    // Proses logout
    public function logout(Request $request)
    {
        // Mengeluarkan pengguna dari akun
        Auth::logout();

        // Menghapus session lama dan membuat token baru
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Kembali ke halaman login
        return redirect()->route('login');
    }
}
