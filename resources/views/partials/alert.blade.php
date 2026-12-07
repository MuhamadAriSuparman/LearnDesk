{{-- Pesan sukses, error, dan daftar kesalahan impor yang dikirim dari controller --}}
@if (session('success'))
    <div class="alert alert-success rounded-4 shadow-sm">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger rounded-4 shadow-sm">{{ session('error') }}</div>
@endif

@foreach (['galat_import' => 'Baris yang dilewati', 'galat_soal' => 'Soal belum bisa disimpan'] as $kunci => $judul)
    @if (session($kunci) && count(session($kunci)) > 0)
        <div class="alert alert-warning rounded-4 shadow-sm">
            <strong>{{ $judul }}:</strong>
            <ul class="mb-0 small">
                @foreach (session($kunci) as $pesan)
                    <li>{{ $pesan }}</li>
                @endforeach
            </ul>
        </div>
    @endif
@endforeach
