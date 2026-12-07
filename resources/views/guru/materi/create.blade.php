@extends('layouts.app')

@section('content')

<section class="container-fluid p-0 min-vh-100 d-flex flex-column">

    @include('partials.nav-guru', ['aktif' => 'materi'])

    <div class="container py-4 flex-grow-1">

        <div class="row justify-content-center">
            <div class="col-lg-7">

                {{-- Form ini dipakai untuk tambah materi dan edit materi --}}
                @php($edit = $materi->exists)

                <div class="text-center bg-white p-4 p-md-5"
                    style="border: 4px solid #cccccc; border-radius: 60px; box-shadow: 0 4px 12px rgba(0,0,0,0.12);">

                    <h4 class="fw-normal mb-4">
                        {{ $edit ? 'Edit materi' : 'Upload Materi disini dalam bentuk pdf/word' }}
                    </h4>

                    @if ($errors->any())
                        <div class="alert alert-danger rounded-4 text-start small">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ $edit ? route('guru.materi.update', $materi->id) : route('guru.materi.store') }}"
                        method="POST" enctype="multipart/form-data" class="text-start">
                        @csrf
                        @if ($edit)
                            @method('PUT')
                        @endif

                        <div class="text-center mb-3">
                            <label for="fileMateri" style="cursor: pointer;">
                                <i class="fa-solid fa-image" style="font-size: 70px;"></i>
                                <div>
                                    <span class="btn rounded-pill text-white px-4 mt-2" style="background-color: #1f3bb3;">Click In Here</span>
                                </div>
                                <div id="namaFile" class="text-muted small mt-2">
                                    {{ $edit && $materi->file ? 'File saat ini tersimpan (pilih file baru untuk mengganti)' : '' }}
                                </div>
                            </label>
                            <input type="file" id="fileMateri" name="file" accept=".pdf,.doc,.docx,.ppt,.pptx" class="d-none"
                                onchange="document.getElementById('namaFile').textContent = this.files[0] ? this.files[0].name : ''">
                        </div>

                        <input type="text" name="judul" value="{{ old('judul', $materi->judul) }}"
                            class="form-control rounded-pill mb-3 px-4" placeholder="Judul materi" required>

                        <input type="text" name="semester" value="{{ old('semester', $materi->semester) }}"
                            class="form-control rounded-pill mb-3 px-4" placeholder="Masukan semester materi tersebut" required>

                        <select name="rombel_id" class="form-select rounded-pill mb-3 px-4" required>
                            <option value="">Pilih rombel tujuan</option>
                            @foreach ($rombels as $r)
                                <option value="{{ $r->id }}" @selected(old('rombel_id', $materi->rombel_id) == $r->id)>{{ $r->nama_rombel }}</option>
                            @endforeach
                        </select>

                        <textarea name="deskripsi" rows="3" class="form-control mb-4 px-4"
                            style="border-radius: 25px;" placeholder="Deskripsi materi (boleh kosong)">{{ old('deskripsi', $materi->deskripsi) }}</textarea>

                        <div class="text-center">
                            <a href="{{ route('guru.materi') }}" class="btn btn-secondary rounded-pill px-4 me-2">Batal</a>
                            <button type="submit" class="btn rounded-pill text-white px-5" style="background-color: #1f3bb3;">
                                Kirim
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
