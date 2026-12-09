@extends('layouts.app')

@section('content')

<section class="container-fluid p-0 min-vh-100 d-flex flex-column">

    @include('partials.nav-admin')

    <div class="container py-4 flex-grow-1">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="fw-bold mb-0">Data Pengguna</h2>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.users.export', request()->query()) }}"
                    class="btn rounded-pill text-white px-4"
                    style="background-color: #198754;">
                    <i class="fa-solid fa-file-excel me-1"></i> Export Excel
                </a>

                <a href="{{ route('admin.users.create') }}"
                    class="btn rounded-pill text-white px-4"
                    style="background-color: #1D63FF;">
                    <i class="fa-solid fa-plus me-1"></i> Tambah
                </a>
            </div>
        </div>

        @include('partials.alert')

        {{-- Pencarian, filter role, dan pengurutan --}}
        <form action="{{ route('admin.users.index') }}" method="GET" class="row g-2 mb-3">

            <div class="col-md-4">
                <input type="text" name="q" value="{{ request('q') }}"
                    class="form-control rounded-pill"
                    placeholder="Cari nama / username">
            </div>

            <div class="col-md-2">
                <select name="role" class="form-select rounded-pill">
                    <option value="">Semua role</option>
                    @foreach (['admin', 'guru', 'murid'] as $role)
                        <option value="{{ $role }}" @selected(request('role') == $role)>
                            {{ ucfirst($role) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <select name="urut" class="form-select rounded-pill">
                    <option value="name" @selected(request('urut') == 'name')>Urut nama</option>
                    <option value="role" @selected(request('urut') == 'role')>Urut role</option>
                    <option value="created_at" @selected(request('urut') == 'created_at')>Urut tanggal</option>
                </select>
            </div>

            <div class="col-md-2">
                <select name="arah" class="form-select rounded-pill">
                    <option value="asc" @selected(request('arah') != 'desc')>A - Z</option>
                    <option value="desc" @selected(request('arah') == 'desc')>Z - A</option>
                </select>
            </div>

            <div class="col-md-2">
                <button class="btn btn-outline-primary rounded-pill w-100" type="submit">
                    Terapkan
                </button>
            </div>

        </form>

        <div class="table-responsive bg-white p-3"
            style="border: 3px solid #e0e0e0; border-radius: 25px;">

            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->username }}</td>
                            <td>
                                <span class="badge text-bg-secondary">
                                    {{ $user->role }}
                                </span>
                            </td>

                            <td class="text-end">
                                <a href="{{ route('admin.users.edit', $user->id) }}"
                                    class="btn btn-sm btn-warning rounded-pill px-3">
                                    Edit
                                </a>

                                <form action="{{ route('admin.users.destroy', $user->id) }}"
                                    method="POST" class="d-inline"
                                    onsubmit="return confirm('Hapus pengguna {{ $user->name }}?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger rounded-pill px-3"
                                        type="submit">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                Data tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

        <div class="mt-3">
            {{ $users->links() }}
        </div>

    </div>

    @include('partials.footer')

</section>

@endsection
