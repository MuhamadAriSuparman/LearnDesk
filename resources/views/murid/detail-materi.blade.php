@extends('layouts.app')

@section('content')

<section class="container-fluid p-0 min-vh-100 d-flex flex-column">

    @include('partials.nav-murid', ['aktif' => 'materi'])

    <div class="container py-4 flex-grow-1" style="max-width: 760px;">

        <a href="{{ route('murid.dashboard') }}" class="text-dark text-decoration-none">
            <i class="fa-solid fa-arrow-left me-2"></i> Kembali
        </a>

        <div class="bg-white p-4 mt-3" style="border: 3px solid #e0e0e0; border-radius: 40px; box-shadow: 0 3px 8px rgba(0,0,0,0.1);">

            <h3 class="fw-bold">{{ $materi->judul }}</h3>
            <p class="text-secondary">{{ $materi->semester }} &middot; {{ $materi->rombel->nama_rombel }}</p>

            <p>{{ $materi->deskripsi ?: 'Tidak ada deskripsi.' }}</p>

            @if ($materi->file)
                <a href="{{ route('materi.file', $materi->id) }}" class="btn rounded-pill text-white px-4" style="background-color: #0000FF;">
                    <i class="fa-solid fa-download me-1"></i> Unduh Materi
                </a>
            @endif

        </div>

    </div>

    @include('partials.footer')

</section>

@endsection
