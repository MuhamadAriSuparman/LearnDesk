<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Exports\UserExport;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

// CRUD data master pengguna (tabel users, tanpa relasi)
class UserController extends Controller
{
    // Menampilkan daftar pengguna, bisa dicari, difilter role, dan diurutkan
    public function index(Request $request)
    {
        $query = User::query();

        // Filter berdasarkan nama atau username
        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%')
                    ->orWhere('username', 'like', '%' . $request->q . '%');
            });
        }

        // Filter berdasarkan role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Pengurutan (hanya kolom yang diizinkan)
        $urut = in_array($request->urut, ['name', 'role', 'created_at'])
            ? $request->urut
            : 'name';

        $arah = $request->arah == 'desc' ? 'desc' : 'asc';

        $query->orderBy($urut, $arah);

        $users = $query->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    // Menampilkan form tambah pengguna
    public function create()
    {
        return view('admin.users.form', ['user' => new User()]);
    }

    // Menyimpan pengguna baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|alpha_dash|unique:users,username',
            'role' => ['required', Rule::in(['admin', 'guru', 'murid'])],
            'password' => 'required|string|min:6',
        ]);

        $data['email'] = $data['username'] . '@learndesk.test';

        User::create($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    // Menampilkan form edit pengguna
    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view('admin.users.form', compact('user'));
    }

    // Memperbarui pengguna (password hanya diganti jika diisi)
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($user->id)
            ],
            'role' => ['required', Rule::in(['admin', 'guru', 'murid'])],
            'password' => 'nullable|string|min:6',
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna berhasil diperbarui.');
    }

    // Menghapus pengguna (akun sendiri tidak boleh dihapus)
    public function destroy(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($user->id == $request->user()->id) {
            return back()->with('error', 'Akun yang sedang dipakai tidak bisa dihapus.');
        }

        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    // Export data pengguna sesuai pencarian dan filter
    public function export(Request $request)
    {
        $query = User::query();

        // Filter berdasarkan nama atau username
        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%')
                    ->orWhere('username', 'like', '%' . $request->q . '%');
            });
        }

        // Filter berdasarkan role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Pengurutan data
        $urut = in_array($request->urut, ['name', 'role', 'created_at'])
            ? $request->urut
            : 'name';

        $arah = $request->arah == 'desc' ? 'desc' : 'asc';

        $users = $query->orderBy($urut, $arah)->get();

        return Excel::download(
            new UserExport($users),
            'data-pengguna.xlsx'
        );
    }
}
