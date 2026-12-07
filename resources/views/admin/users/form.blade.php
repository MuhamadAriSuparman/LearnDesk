@extends('layouts.app')

@section('content')

<section class="container-fluid p-0 min-vh-100 d-flex flex-column">

    @include('partials.nav-admin')

    <div class="container py-4 flex-grow-1">

        @php($edit = $user->exists)

        <h2 class="fw-bold text-center mb-4">{{ $edit ? 'Edit Pengguna' : 'Tambah Pengguna' }}</h2>

        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">

                <div class="bg-white p-4 p-md-5" style="border: 4px solid #e3e3e3; border-radius: 45px; box-shadow: 0 4px 10px rgba(0,0,0,0.12);">

                    @if ($errors->any())
                        <div class="alert alert-danger rounded-4 py-2 small">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ $edit ? route('admin.users.update', $user->id) : route('admin.users.store') }}" method="POST">
                        @csrf
                        @if ($edit)
                            @method('PUT')
                        @endif

                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control rounded-pill mb-3 px-4" placeholder="Nama" required>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" class="form-control rounded-pill mb-3 px-4" placeholder="Username" required>

                        <select name="role" class="form-select rounded-pill mb-3 px-4" required>
                            @foreach (['admin', 'guru', 'murid'] as $role)
                                <option value="{{ $role }}" @selected(old('role', $user->role ?: 'murid') == $role)>{{ ucfirst($role) }}</option>
                            @endforeach
                        </select>

                        <input type="password" name="password" class="form-control rounded-pill mb-4 px-4"
                            placeholder="{{ $edit ? 'Password baru (kosongkan jika tidak diganti)' : 'Password (minimal 6 karakter)' }}"
                            {{ $edit ? '' : 'required' }}>

                        <div class="text-center">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary rounded-pill px-4 me-2">Batal</a>
                            <button type="submit" class="btn rounded-pill text-white px-4" style="background-color: #1D63FF;">Simpan</button>
                        </div>
                    </form>

                </div>

            </div>
        </div>

    </div>

    @include('partials.footer')

</section>

@endsection
