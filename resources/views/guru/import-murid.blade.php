@extends('layouts.app')

@section('content')

<section class="container-fluid p-0 min-vh-100 d-flex flex-column">

    @include('partials.nav-guru', ['aktif' => 'rekap'])

    <div class="container py-4 flex-grow-1">

        <h1 class="text-center fw-bold mb-4">Import Data Murid</h1>

        @include('partials.alert')

        @if ($errors->any())
            <div class="alert alert-danger rounded-4">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- Satu form: nama rombel di kiri dan file Excel di kanan dikirim bersamaan --}}
        <form action="{{ route('guru.rombels.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row justify-content-center g-4">

                {{-- Kiri: nama rombel + tombol Input --}}
                <div class="col-md-5">
                    <div class="bg-white p-4 text-center h-100"
                        style="border: 3px solid #e0e0e0; border-radius: 50px; box-shadow: 0 3px 8px rgba(0,0,0,0.1);">

                        <p class="mb-3 text-start">
                            Masukan nama rombel lalu masukan data rombel tersebut disebelah kanan
                        </p>

                        <input type="text" name="nama_rombel" value="{{ old('nama_rombel') }}"
                            class="form-control rounded-pill mb-3 text-center"
                            placeholder="Masukan..................." required>

                        <button type="submit" class="btn btn-sm rounded-pill text-white px-4" style="background-color: #10B981;">
                            Input
                        </button>

                    </div>
                </div>

                {{-- Kanan: file Excel data murid --}}
                <div class="col-md-5">
                    <div class="bg-white p-4 text-center h-100"
                        style="border: 3px solid #e0e0e0; border-radius: 50px; box-shadow: 0 3px 8px rgba(0,0,0,0.1);">

                        <p class="mb-2 text-start">Masukan data murid menggunakan file Excel</p>

                        <label for="fileMurid" class="d-block" style="cursor: pointer;">
                            <i class="fa-regular fa-file-lines" style="font-size: 52px;"></i>
                            <div>
                                <span class="btn btn-sm rounded-pill text-white px-4 mt-2" style="background-color: #10B981;">Here</span>
                            </div>
                            <div id="namaFile" class="small text-secondary mt-1"></div>
                        </label>

                        <input type="file" id="fileMurid" name="file" accept=".xlsx,.xls,.csv" class="d-none"
                            onchange="document.getElementById('namaFile').textContent = this.files[0] ? this.files[0].name : ''">

                        <a href="{{ route('guru.import-murid.template') }}" class="small d-block mt-2">
                            Unduh template Excel (kolom: nama, nis)
                        </a>

                    </div>
                </div>

            </div>

        </form>

        <p class="text-center text-secondary small mt-4 mb-0">
            Setiap murid yang diimpor otomatis dibuatkan akun: username dan password awal = NIS.
        </p>

    </div>

    @include('partials.footer')

</section>

@endsection
