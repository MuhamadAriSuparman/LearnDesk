@extends('layouts.app')

@section('content')

<section class="container-fluid p-0 min-vh-100 d-flex flex-column">

    @include('partials.nav-admin')

    <div class="container py-5 flex-grow-1">

        <h1 class="fw-bold text-center mb-4">Dashboard Admin</h1>

        @include('partials.alert')

        {{-- Ringkasan jumlah data --}}
        <div class="row g-3 justify-content-center mb-4">
            @foreach (['guru' => 'Guru', 'murid' => 'Murid', 'rombel' => 'Rombel', 'kuis' => 'Kuis'] as $kunci => $nama)
                <div class="col-6 col-md-3">
                    <div class="bg-white text-center py-3"
                        style="border: 3px solid #e0e0e0; border-radius: 40px; box-shadow: 0 3px 6px rgba(0,0,0,0.1);">
                        <div class="fs-2 fw-bold">{{ $jumlah[$kunci] }}</div>
                        <div class="text-secondary">{{ $nama }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center">
            <a href="{{ route('admin.users.index') }}" class="btn rounded-pill text-white px-5" style="background-color: #1D63FF;">
                Kelola Pengguna
            </a>
        </div>

    </div>

    @include('partials.footer')

</section>

@endsection
