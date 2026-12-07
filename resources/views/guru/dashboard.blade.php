@extends('layouts.app')

@section('content')

<section class="container-fluid p-0 position-relative overflow-hidden min-vh-100 d-flex flex-column">

    {{-- Navbar dashboard --}}
    <nav class="navbar bg-white py-3" style="border-bottom: 2px solid #e0e0e0;">
        <div class="container">

            <a class="navbar-brand d-flex align-items-center fw-bold fs-6 text-decoration-none" href="{{ route('guru.dashboard') }}">
                <img src="{{ asset('images/logo.jpg') }}" alt="Logo LearnDesk" style="height: 45px;" class="me-2">
                LearnDesk
            </a>

            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-danger rounded-pill px-4">
                    Logout
                </button>
            </form>

        </div>
    </nav>

    {{-- Hiasan background sebelah kiri --}}
    <div class="position-absolute rounded-4 d-none d-md-block"
        style="background-color: #2D19F8; width: 100px; height: 220px; left: -45px; top: 220px;"></div>

    {{-- Hiasan background sebelah kanan --}}
    <div class="position-absolute rounded-4 d-none d-md-block"
        style="background-color: #5CD300; width: 120px; height: 160px; right: -40px; bottom: 60px;"></div>

    <div class="container py-5 position-relative flex-grow-1">

        {{-- Menampilkan pesan berhasil atau error --}}
        @include('partials.alert')

        {{-- Baris pertama: Rekap Nilai di tengah --}}
        <div class="row justify-content-center g-4 mb-4">

            <div class="col-md-5 col-lg-4">
                @include('guru.partials.kartu-menu', [
                    'judul' => 'Rekap Nilai',
                    'tombol' => 'Masuk',
                    'rute' => route('guru.rekap-nilai')
                ])
            </div>

        </div>

        {{-- Baris kedua: Materi di kiri dan Kuis di kanan --}}
        <div class="row justify-content-center g-4">

            <div class="col-md-5 col-lg-4">
                @include('guru.partials.kartu-menu', [
                    'judul' => 'Materi',
                    'tombol' => 'Masuk',
                    'rute' => route('guru.materi')
                ])
            </div>

            <div class="col-md-5 col-lg-4">
                @include('guru.partials.kartu-menu', [
                    'judul' => 'Kuis',
                    'tombol' => 'Masuk',
                    'rute' => route('guru.kuis')
                ])
            </div>

        </div>

    </div>

    {{-- Footer dashboard --}}
    @include('partials.footer')

</section>

@endsection
