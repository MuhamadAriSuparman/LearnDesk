
@extends('layouts.app')

@section('content')

<section class="container-fluid p-0 min-vh-100 d-flex flex-column">

    @include('partials.nav-public')

    <div class="container py-4 flex-grow-1">

        <h1 class="text-center fw-normal fs-3 mb-4">Buat Akun</h1>

        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">

                <div class="p-4 p-md-5 bg-white"
                    style="border: 4px solid #e3e3e3; border-radius: 45px; box-shadow: 0 4px 10px rgba(0,0,0,0.12);">

                    <form action="{{ route('register.store') }}" method="POST">
                        @csrf

                        {{-- Menampilkan pesan kesalahan validasi --}}
                        @if ($errors->any())
                            <div class="alert alert-danger rounded-4 py-2 small">
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        {{-- Nama lengkap sesuai data Excel --}}
                        <div class="mb-3">
                            <input type="text" name="name"
                                class="form-control rounded-pill py-2 px-4 shadow-sm"
                                placeholder="Masukan Nama Lengkap"
                                value="{{ old('name') }}" required>
                        </div>

                        {{-- NIS untuk mencocokkan data murid --}}
                        <div class="mb-3">
                            <input type="text" name="nis"
                                class="form-control rounded-pill py-2 px-4 shadow-sm"
                                placeholder="Nomor Induk Siswa (NIS)"
                                value="{{ old('nis') }}" required>
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <input type="email" name="email"
                                class="form-control rounded-pill py-2 px-4 shadow-sm"
                                placeholder="Email"
                                value="{{ old('email') }}" required>
                        </div>

                        {{-- Password --}}
                        <div class="mb-4">
                            <input type="password" name="password"
                                class="form-control rounded-pill py-2 px-4 shadow-sm"
                                placeholder="Password (minimal 6 karakter)" required>
                        </div>

                        {{-- Tombol daftar --}}
                        <div class="text-center">
                            <button type="submit"
                                class="btn btn-sm rounded-pill text-white px-4"
                                style="background-color: #1D4ED8;">
                                Create
                            </button>
                        </div>

                    </form>

                </div>

            </div>
        </div>

    </div>

    @include('partials.footer')

</section>

@endsection
