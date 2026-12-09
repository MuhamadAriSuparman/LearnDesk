
@extends('layouts.app')

@section('content')

<section class="container-fluid p-0 min-vh-100 d-flex flex-column">

    @include('partials.nav-guru', ['aktif' => 'kuis'])

    <div class="container py-4 flex-grow-1">

        {{-- Tombol Kembali --}}
        <div class="mb-3">
            <a href="{{ route('guru.kuis') }}" class="text-dark text-decoration-none">
                <i class="fa-solid fa-arrow-left me-2"></i> Kembali
            </a>
        </div>

        <span class="badge rounded-pill text-dark px-3 py-2 mb-3"
            style="background-color: #e2e2e2; font-weight: 400;">
            {{ $rombel->nama_rombel }}
        </span>

        @include('partials.alert')

        {{-- Link hasil Share terbaru --}}
        @if (session('link_baru'))
            <div class="alert alert-info rounded-4 shadow-sm">
                <div class="fw-semibold mb-2">
                    Link kuis siap dibagikan ke murid:
                </div>

                <div class="input-group">
                    <input type="text" class="form-control" id="linkBaru"
                        value="{{ session('link_baru') }}" readonly>

                    <button type="button" class="btn btn-primary"
                        onclick="salinLink('linkBaru')">
                        <i class="fa-regular fa-copy me-1"></i> Salin Link
                    </button>
                </div>

                <small class="text-secondary d-block mt-2">
                    Link berlaku selama 24 jam sejak dibagikan.
                </small>
            </div>
        @endif

        {{-- Form upload kuis --}}
        <form action="{{ route('guru.kuis.store') }}" method="POST"
            enctype="multipart/form-data">

            @csrf

            <input type="hidden" name="rombel_id" value="{{ $rombel->id }}">

            @if ($errors->any())
                <div class="alert alert-danger rounded-4">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="row g-4 align-items-start">

                {{-- Kiri: upload file soal --}}
                <div class="col-md-5 text-center">

                    <label for="fileSoal" class="d-inline-block bg-white p-3 mb-3"
                        style="cursor: pointer; border: 3px solid #e0e0e0; border-radius: 60px; width: 190px; box-shadow: 0 3px 6px rgba(0,0,0,0.1);">

                        <div>Upload</div>
                        <i class="fa-solid fa-download my-1"></i>
                        <div class="text-secondary small">Masukkan file soal</div>
                        <div id="namaFile" class="small text-primary text-break"></div>

                    </label>

                    <input type="file" id="fileSoal" name="file"
                        accept=".pdf,.docx" class="d-none"
                        onchange="document.getElementById('namaFile').textContent = this.files[0] ? this.files[0].name : ''">

                    <div class="mb-3">
                        <i class="fa-solid fa-file-pdf text-secondary me-2"
                            style="font-size: 65px;"></i>
                        <i class="fa-solid fa-file-word text-secondary"
                            style="font-size: 65px;"></i>
                    </div>

                    <p class="small text-secondary">
                        Format file: PDF atau DOCX
                    </p>

                </div>

                {{-- Kanan: judul, durasi, jenis kuis, dan catatan --}}
                <div class="col-md-7">

                    <div class="bg-white p-4"
                        style="border: 3px solid #e0e0e0; border-radius: 50px; box-shadow: 0 3px 8px rgba(0,0,0,0.1);">

                        <div class="row g-2 mb-3">

                            <div class="col-8">
                                <input type="text" name="judul"
                                    value="{{ old('judul') }}"
                                    class="form-control rounded-pill"
                                    placeholder="Judul kuis" required>
                            </div>

                            <div class="col-4">
                                <input type="number" name="durasi"
                                    value="{{ old('durasi') }}"
                                    min="1" class="form-control rounded-pill"
                                    placeholder="Durasi (menit)">
                            </div>

                        </div>

                        {{-- Batas pelanggaran --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Batas Pelanggaran
                            </label>

                            <input type="number"
                                name="batas_pelanggaran"
                                value="{{ old('batas_pelanggaran', 3) }}"
                                min="1"
                                max="20"
                                class="form-control rounded-pill"
                                placeholder="Contoh: 3"
                                required>

                            <small class="text-secondary">
                                Kuis akan otomatis dikumpulkan jika murid
                                mencapai batas pelanggaran.
                            </small>
                        </div>

                        {{-- Pilihan jenis kuis --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jenis Kuis</label>

                            <select name="jenis" id="jenisKuis"
                                class="form-select rounded-pill" required>

                                <option value="biasa"
                                    @selected(old('jenis', 'biasa') == 'biasa')>
                                    Kuis Biasa
                                </option>

                                <option value="remedial"
                                    @selected(old('jenis') == 'remedial')>
                                    Kuis Remedial
                                </option>

                            </select>
                        </div>

                        {{-- Pilihan kuis asal untuk remedial --}}
                        <div class="mb-3" id="pilihanKuisAsal"
                            style="display: none;">

                            <label class="form-label fw-semibold">
                                Pilih Kuis Asal
                            </label>

                            <select name="kuis_asal_id" id="kuisAsal"
                                class="form-select rounded-pill">

                                <option value="">-- Pilih kuis asal --</option>

                                @foreach ($kuisAsal as $asal)
                                    <option value="{{ $asal->id }}"
                                        @selected(old('kuis_asal_id') == $asal->id)>
                                        {{ $asal->judul }}
                                    </option>
                                @endforeach

                            </select>

                            <small class="text-secondary">
                                Kuis ini khusus untuk murid yang memperoleh nilai
                                di bawah 75 pada kuis asal.
                            </small>

                        </div>

                        <p class="text-center mb-2">
                            Catatan/quote dalam pengerjaan kuis
                        </p>

                        <textarea name="catatan" rows="4" maxlength="500"
                            class="form-control mb-3"
                            style="border: 3px solid #e0e0e0; border-radius: 35px;"
                            placeholder="Ketik disini......">{{ old('catatan') }}</textarea>

                        <div class="text-center">
                            <button type="submit"
                                class="btn btn-sm rounded-pill text-white px-4"
                                style="background-color: #7A4A12;">
                                Kirim
                            </button>
                        </div>

                    </div>

                </div>

            </div>
        </form>

        {{-- Kuis pada rombel ini --}}
        <h5 class="fw-bold mt-5 mb-3">
            Kuis {{ $rombel->nama_rombel }}
        </h5>

        <div class="list-group mb-4">

            @forelse ($kuisRombel as $kuis)

                <div class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2">

                    <div>
                        <strong>{{ $kuis->judul }}</strong>

                        {{-- Penanda kuis biasa atau remedial --}}
                        @if ($kuis->jenis == 'remedial')
                            <span class="badge bg-warning text-dark ms-1">
                                Remedial
                            </span>
                        @else
                            <span class="badge bg-secondary ms-1">
                                Biasa
                            </span>
                        @endif

                        <span class="text-secondary small ms-2">
                            {{ $kuis->soals_count }} soal,
                            {{ $kuis->durasi ? $kuis->durasi . ' menit' : 'Tanpa batas waktu' }}
                        </span>
                    </div>

                    <div class="d-flex gap-2">

                        {{-- Tombol Share --}}
                        <button type="button"
                            class="btn btn-sm btn-primary rounded-pill px-3 btn-share"
                            data-kuis="{{ $kuis->id }}"
                            data-bs-toggle="modal"
                            data-bs-target="#modalShare">
                            Share
                        </button>

                        <form action="{{ route('guru.kuis.destroy', $kuis->id) }}"
                            method="POST" class="m-0"
                            onsubmit="return confirm('Hapus kuis ini beserta soal dan link share-nya?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="btn btn-sm btn-danger rounded-pill px-3">
                                Hapus
                            </button>

                        </form>

                    </div>

                </div>

            @empty

                <div class="list-group-item text-muted">
                    Belum ada kuis di rombel ini.
                </div>

            @endforelse

        </div>

        {{-- Riwayat share --}}
        <h5 class="fw-bold mb-3">Riwayat Share</h5>

        <div class="table-responsive">

            <table class="table table-sm align-middle">

                <thead>
                    <tr>
                        <th>Kuis</th>
                        <th>Dibagikan ke</th>
                        <th>Waktu</th>
                        <th>Link</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($shares as $share)

                        @php
                            // Memeriksa apakah link masih berlaku.
                            $linkMasihAktif =
                                $share->aktif &&
                                $share->dibagikan_at &&
                                $share->dibagikan_at->copy()
                                    ->addHours(24)->isFuture();
                        @endphp

                        <tr>

                            <td>{{ $share->kuis->judul }}</td>

                            <td>{{ $share->rombel->nama_rombel }}</td>

                            <td>
                                {{ $share->dibagikan_at
                                    ? $share->dibagikan_at->format('d/m/Y H:i')
                                    : '-' }}
                            </td>

                            {{-- Link hanya bisa disalin jika masih aktif --}}
                            <td>

                                @if ($linkMasihAktif)

                                    <input type="hidden"
                                        id="link{{ $share->id }}"
                                        value="{{ route('murid.kuis.pengerjaan', $share->token) }}">

                                    <button type="button"
                                        class="btn btn-sm btn-outline-primary rounded-pill"
                                        onclick="salinLink('link{{ $share->id }}')">

                                        <i class="fa-regular fa-copy me-1"></i>
                                        Salin Link

                                    </button>

                                @else

                                    <span class="text-secondary small">
                                        Link kedaluwarsa
                                    </span>

                                @endif

                            </td>

                            {{-- Status otomatis berdasarkan waktu --}}
                            <td>

                                @if ($linkMasihAktif)

                                    <span class="badge rounded-pill bg-success">
                                        Aktif
                                    </span>

                                @else

                                    <span class="badge rounded-pill bg-secondary">
                                        Kedaluwarsa
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Belum ada kuis yang dibagikan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    @include('partials.footer')

    {{-- Pop-up Share --}}
    <div class="modal fade" id="modalShare" tabindex="-1"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content rounded-5 p-2">

                <form action="{{ route('guru.kuis.share') }}" method="POST">

                    @csrf

                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold">Bagikan Kuis</h5>

                        <button type="button" class="btn-close"
                            data-bs-dismiss="modal" aria-label="Tutup">
                        </button>
                    </div>

                    <div class="modal-body">

                        <label class="form-label">Pilih kuis</label>

                        <select name="kuis_id" id="pilihKuis"
                            class="form-select rounded-pill mb-3" required>

                            <option value="">-- pilih kuis --</option>

                            @foreach ($semuaKuis as $kuis)
                                <option value="{{ $kuis->id }}">
                                    {{ $kuis->judul }}
                                    ({{ $kuis->rombel_id == $rombel->id ? $rombel->nama_rombel : 'rombel lain' }})
                                </option>
                            @endforeach

                        </select>

                        <label class="form-label">Pilih rombel tujuan</label>

                        <select name="rombel_id"
                            class="form-select rounded-pill" required>

                            @foreach ($rombels as $r)
                                <option value="{{ $r->id }}"
                                    @selected($r->id == $rombel->id)>
                                    {{ $r->nama_rombel }}
                                </option>
                            @endforeach

                        </select>

                        <p class="small text-secondary mt-3 mb-0">
                            Setiap kali kamu menekan Bagikan, sistem membuat
                            link baru yang berbeda dan berlaku selama 24 jam.
                        </p>

                    </div>

                    <div class="modal-footer border-0">

                        <button type="button"
                            class="btn btn-secondary rounded-pill px-4"
                            data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button type="submit"
                            class="btn btn-primary rounded-pill px-4">
                            Bagikan
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    {{-- Notifikasi saat link berhasil disalin --}}
    <div class="toast-container position-fixed bottom-0 end-0 p-3">

        <div id="toastSalin" class="toast text-bg-success border-0"
            role="status" aria-live="polite">

            <div class="d-flex">

                <div class="toast-body">
                    Link berhasil disalin.
                </div>

                <button type="button"
                    class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast" aria-label="Tutup">
                </button>

            </div>

        </div>

    </div>

    <script>
        // Mengatur tampilan pilihan kuis asal.
        var jenisKuis = document.getElementById('jenisKuis');
        var pilihanKuisAsal = document.getElementById('pilihanKuisAsal');
        var kuisAsal = document.getElementById('kuisAsal');

        function tampilkanKuisAsal() {
            if (jenisKuis.value == 'remedial') {
                pilihanKuisAsal.style.display = 'block';
                kuisAsal.required = true;
            } else {
                pilihanKuisAsal.style.display = 'none';
                kuisAsal.required = false;
                kuisAsal.value = '';
            }
        }

        // Menjalankan fungsi saat jenis kuis berubah.
        jenisKuis.addEventListener('change', tampilkanKuisAsal);

        // Mempertahankan pilihan setelah validasi gagal.
        tampilkanKuisAsal();

        // Tombol Share pada daftar kuis mengisi pilihan kuis di pop-up.
        document.querySelectorAll('.btn-share').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                document.getElementById('pilihKuis').value = tombol.dataset.kuis;
            });
        });

        // Menyalin link ke clipboard, lalu menampilkan notifikasi.
        function salinLink(idInput) {
            var input = document.getElementById(idInput);
            var teks = input.value;

            function berhasil() {
                bootstrap.Toast.getOrCreateInstance(
                    document.getElementById('toastSalin')
                ).show();
            }

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(teks).then(berhasil);
            } else {
                input.type = 'text';
                input.select();
                document.execCommand('copy');
                input.type = idInput == 'linkBaru' ? 'text' : 'hidden';
                berhasil();
            }
        }
    </script>

</section>

@endsection
