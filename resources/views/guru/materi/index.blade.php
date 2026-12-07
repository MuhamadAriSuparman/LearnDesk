@extends('layouts.app')

@section('content')

<section class="container-fluid p-0 min-vh-100 d-flex flex-column position-relative overflow-hidden">

    @include('partials.nav-guru', ['aktif' => 'materi'])

    {{-- Foto gedung sekolah di pojok kanan bawah (aset dari ZIP) --}}
    <img src="{{ asset('images/school-wikrama.jpg') }}" alt="Foto Gedung Sekolah"
        class="position-absolute d-none d-lg-block"
        style="width: 520px; height: 520px; bottom: -160px; right: -120px; object-fit: cover; border-radius: 50%; opacity: .9;">

    <div class="container py-4 flex-grow-1 position-relative">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h1 class="fw-bold mb-0">Materi</h1>

            <a href="{{ route('guru.materi.create') }}" class="btn rounded-pill text-white px-4" style="background-color: #1f3bb3;">
                <i class="fa-solid fa-plus me-1"></i> Upload Materi
            </a>
        </div>

        @include('partials.alert')

        {{-- Filter rombel dan urutan --}}
        <form action="{{ route('guru.materi') }}" method="GET" class="row g-2 mb-4" style="max-width: 560px;">
            <div class="col-7">
                <select name="rombel_id" class="form-select rounded-pill" onchange="this.form.submit()">
                    <option value="">Semua rombel</option>
                    @foreach ($rombels as $r)
                        <option value="{{ $r->id }}" @selected(request('rombel_id') == $r->id)>{{ $r->nama_rombel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-5">
                <select name="urut" class="form-select rounded-pill" onchange="this.form.submit()">
                    <option value="baru" @selected(request('urut') != 'lama')>Terbaru</option>
                    <option value="lama" @selected(request('urut') == 'lama')>Terlama</option>
                </select>
            </div>
        </form>

        <div style="max-width: 760px;">
            @forelse ($materis as $materi)

                <div class="d-flex align-items-center gap-3 mb-3">

                    <div class="flex-grow-1 py-3 px-4" style="background-color: #E2E8F0; border-radius: 40px;">
                        <div class="fw-semibold">{{ $materi->judul }}</div>
                        <div class="text-secondary small">
                            {{ $materi->semester }} &middot; {{ $materi->rombel->nama_rombel }}
                        </div>
                    </div>

                    <a href="{{ route('materi.file', $materi->id) }}" class="btn btn-sm rounded-pill text-white px-3" style="background-color: #0000FF;">
                        Lihat
                    </a>

                    <a href="{{ route('guru.materi.edit', $materi->id) }}" class="btn btn-sm btn-warning rounded-pill px-3">Edit</a>

                    <form action="{{ route('guru.materi.destroy', $materi->id) }}" method="POST" class="m-0"
                        onsubmit="return confirm('Hapus materi ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm rounded-pill text-white px-3" style="background-color: #EF4444;">Hapus</button>
                    </form>

                </div>

            @empty
                <p class="text-muted py-4">Belum ada materi. Tekan Upload Materi untuk menambahkan.</p>
            @endforelse
        </div>

    </div>

    @include('partials.footer')

</section>

@endsection
