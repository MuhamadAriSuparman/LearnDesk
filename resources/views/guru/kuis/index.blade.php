@extends('layouts.app')

@section('content')

<section class="container-fluid p-0 min-vh-100 d-flex flex-column position-relative overflow-hidden">

    @include('partials.nav-guru', ['aktif' => 'kuis'])

    <div class="container py-4 flex-grow-1">

        <h1 class="fw-bold text-center mb-3">Kuis</h1>

        @include('partials.alert')

        {{-- Pencarian rombel --}}
        <form action="{{ route('guru.kuis') }}" method="GET"
            class="d-flex justify-content-center mt-4 mb-5">

            <input type="text" name="q" value="{{ request('q') }}"
                class="form-control rounded-pill shadow px-4 text-center"
                style="max-width: 360px; border: 2px solid #e5e5e5;"
                placeholder="Cari Rombel">
        </form>

        <div class="row g-4 justify-content-between align-items-start">

            {{-- Daftar rombel dengan tombol Upload kuis --}}
            <div class="col-md-6 col-lg-5">

                @forelse ($rombels as $rombel)
                    <div class="d-flex align-items-center gap-3 mb-3">

                        <div class="flex-grow-1 text-center bg-white py-2 px-3"
                            style="border: 3px solid #e0e0e0; border-radius: 40px; box-shadow: 0 3px 6px rgba(0,0,0,0.1);">
                            {{ $rombel->nama_rombel }}
                        </div>

                        <a href="{{ route('guru.kuis.upload', $rombel->id) }}"
                            class="btn btn-sm btn-light rounded-pill shadow-sm px-3 text-secondary small">
                            Upload kuis
                        </a>

                    </div>
                @empty
                    <p class="text-center text-muted mb-0">
                        {{ request('q') ? 'Rombel tidak ditemukan.' : 'Belum ada rombel.' }}

                        @unless (request('q'))
                            <a href="{{ route('guru.import-murid') }}">Tambah rombel</a>
                        @endunless
                    </p>
                @endforelse

            </div>

            {{-- Ilustrasi kuis --}}
            <div class="col-md-6 col-lg-3 ms-auto d-flex justify-content-end align-items-center pe-0"
                style="min-height: 420px;">

                <img src="{{ asset('images/kuis.jpg') }}"
                    class="img-fluid"
                    style="max-height: 320px;"
                    alt="Ilustrasi kuis">

            </div>

        </div>

    </div>

    @include('partials.footer')

</section>

@endsection
