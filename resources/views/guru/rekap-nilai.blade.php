@extends('layouts.app')

@section('content')

<section class="container-fluid p-0 min-vh-100 d-flex flex-column">

    @include('partials.nav-guru', ['aktif' => 'rekap'])

    <div class="container py-4 flex-grow-1">

        <h1 class="fw-bold text-center mb-3">Rekap Nilai</h1>

        @include('partials.alert')

        {{-- Pencarian rombel dan tombol tambah rombel --}}
        <form action="{{ route('guru.rekap-nilai') }}" method="GET"
            class="d-flex justify-content-center align-items-center gap-2 mt-4 mb-5">

            <input type="text" name="q" value="{{ request('q') }}"
                class="form-control rounded-pill shadow px-4"
                style="max-width: 320px; border: 2px solid #e5e5e5;"
                placeholder="Cari Rombel">

            <a href="{{ route('guru.import-murid') }}"
                class="btn btn-light rounded-circle shadow fw-bold" title="Tambah rombel">
                <i class="fa-solid fa-plus"></i>
            </a>

        </form>

        {{-- Daftar rombel milik guru dari database --}}
        <div class="row g-4 justify-content-between align-items-start">

            <div class="col-md-6 col-lg-5">

                @forelse ($rombels as $rombel)

                    <div class="d-flex align-items-center gap-3 mb-3">

                        <div class="flex-grow-1 text-center bg-white py-2 px-3"
                            style="border: 3px solid #e0e0e0; border-radius: 40px; box-shadow: 0 3px 6px rgba(0,0,0,0.1);">
                            {{ $rombel->nama_rombel }}
                        </div>

                        <a href="{{ route('guru.detail-rekap-nilai', $rombel->id) }}"
                            class="btn btn-sm rounded-pill text-white px-3"
                            style="background-color: #1D4ED8;">
                            Lihat
                        </a>

                        {{-- Hapus rombel, dengan konfirmasi dulu --}}
                        <form action="{{ route('guru.rombels.destroy', $rombel->id) }}"
                            method="POST" class="m-0"
                            onsubmit="return confirm('Hapus rombel {{ $rombel->nama_rombel }}? Data murid, materi, dan kuis di rombel ini ikut terhapus.')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="btn btn-sm rounded-pill text-white px-3"
                                style="background-color: #EF4444;">
                                Hapus
                            </button>

                        </form>

                    </div>

                @empty

                    <p class="text-center text-muted py-5 mb-0">
                        {{ request('q') ? 'Rombel tidak ditemukan.' : 'Belum ada data rombel.' }}
                    </p>

                @endforelse

            </div>

        </div>

    </div>

    @include('partials.footer')

</section>

@endsection
