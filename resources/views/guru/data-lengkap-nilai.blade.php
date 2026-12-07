@extends('layouts.app')

@section('content')

<section class="container-fluid p-0 min-vh-100 d-flex flex-column">

    @include('partials.nav-guru', ['aktif' => 'rekap'])

    <div class="container py-4 flex-grow-1">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">

            <h1 class="fw-bold mb-0">{{ $rombel->nama_rombel }} <small class="text-secondary fs-6">Data Lengkap</small></h1>

            {{-- Export rekap nilai ke Excel --}}
            <a href="{{ route('guru.rekap-nilai.export', $rombel->id) }}"
                class="btn rounded-pill text-white px-4" style="background-color: #10B981;">
                <i class="fa-solid fa-file-excel me-1"></i> Export Excel
            </a>

        </div>

        @include('partials.alert')

        {{-- Tabel nilai (DataTables menambah fitur cari dan urut) --}}
        <div class="table-responsive bg-white p-3 mb-5"
            style="border: 3px solid #e0e0e0; border-radius: 25px;">

            <table id="tabelNilai" class="table table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Murid</th>
                        <th>NIS</th>
                        <th>Kuis</th>
                        <th>Nilai</th>
                        <th>Pelanggaran</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rekap as $baris)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $baris['nama'] }}</td>
                            <td>{{ $baris['nis'] }}</td>
                            <td>{{ $baris['kuis'] }}</td>
                            <td>{{ $baris['nilai'] ?? '-' }}</td>
                            <td>
                                @if ($baris['pelanggaran'] > 0)
                                    <span class="badge text-bg-danger">{{ $baris['pelanggaran'] }}</span>
                                @else
                                    0
                                @endif
                            </td>
                            <td>{{ $baris['status'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if ($rekap->isEmpty())
                <p class="text-muted text-center mb-0">Belum ada murid atau nilai pada rombel ini.</p>
            @endif

        </div>

        {{-- Riwayat pelanggaran saat mengerjakan kuis --}}
        <h4 class="fw-bold mb-3">Riwayat Pelanggaran</h4>

        <div class="table-responsive bg-white p-3 mb-4"
            style="border: 3px solid #e0e0e0; border-radius: 25px;">

            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Murid</th>
                        <th>Kuis</th>
                        <th>Jenis</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pelanggarans as $p)
                        <tr>
                            <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $p->pengerjaan->murid->name }}</td>
                            <td>{{ $p->pengerjaan->share->kuis->judul }}</td>
                            <td>{{ $p->jenis == 'keluar_fullscreen' ? 'Keluar fullscreen' : 'Pindah tab' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">Belum ada pelanggaran tercatat.</td></tr>
                    @endforelse
                </tbody>
            </table>

        </div>

        <a href="{{ route('guru.detail-rekap-nilai', $rombel->id) }}" class="btn btn-sm btn-outline-secondary rounded-pill">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>

    </div>

    @include('partials.footer')

    {{-- DataTables (jQuery) untuk fitur cari, urut, dan halaman pada tabel nilai --}}
    @if (!$rekap->isEmpty())
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
        <script>
            window.addEventListener('load', function () {
                if (window.jQuery && jQuery.fn.DataTable) {
                    jQuery('#tabelNilai').DataTable({
                        pageLength: 10,
                        language: { search: 'Cari:', lengthMenu: 'Tampil _MENU_ data', info: 'Menampilkan _START_-_END_ dari _TOTAL_ data', paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }, zeroRecords: 'Data tidak ditemukan' }
                    });
                }
            });
        </script>
    @endif

</section>

@endsection
