@extends('layouts.app')

@section('content')

<section class="container-fluid p-0 position-relative overflow-hidden min-vh-100 d-flex flex-column">

    @include('partials.nav-murid', ['aktif' => 'materi'])

    {{-- Hiasan background sesuai desain --}}
    <div class="position-absolute rounded-circle d-none d-md-block"
        style="background-color: #003366; width: 200px; height: 200px; right: -70px; top: 60px;"></div>

    <div class="position-absolute rounded-pill d-none d-md-block"
        style="background-color: #5CD300; width: 240px; height: 80px; left: 45%; bottom: -25px;"></div>

    <div class="container py-4 flex-grow-1 position-relative">

        <h2 class="fw-semibold mb-4">Materi {{ $siswa && $siswa->rombel ? $siswa->rombel->nama_rombel : '' }}</h2>

        @include('partials.alert')

        <div style="max-width: 640px;">

            @forelse ($materis as $materi)

                <div class="d-flex align-items-center gap-4 mb-4">

                    <div class="flex-grow-1 text-center py-4 px-3" style="background-color: #E2E8F0; border-radius: 45px; color: #6b7280;">
                        <div class="fs-5">{{ $materi->judul }}</div>
                        <div class="fs-5">{{ $materi->semester }}</div>
                    </div>

                    <a href="{{ route('murid.materi.show', $materi->id) }}"
                        class="btn rounded-pill text-white px-4" style="background-color: #0000FF;">
                        Lihat
                    </a>

                </div>

            @empty

                <p class="text-muted">
                    @if (!$siswa)
                        Kamu belum dimasukkan ke rombel. Hubungi gurumu.
                    @else
                        Belum ada materi untuk rombel kamu.
                    @endif
                </p>

            @endforelse

        </div>

    </div>

    @include('partials.footer')

</section>

@endsection
