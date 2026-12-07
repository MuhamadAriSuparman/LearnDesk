@extends('layouts.app')

@section('content')

<section class="container-fluid p-0 min-vh-100 d-flex flex-column">

    @include('partials.nav-guru', ['aktif' => 'rekap'])

    <div class="container py-4 flex-grow-1" style="max-width: 760px;">

        <h1 class="fw-bold mb-2">{{ $rombel->nama_rombel }}</h1>

        <a href="{{ route('guru.data-lengkap-nilai', $rombel->id) }}"
            class="text-secondary text-decoration-none d-inline-block mb-4">
            <i class="fa-regular fa-folder-open fs-4 me-2 align-middle text-dark"></i>
            Lihat data lengkap
        </a>

        @include('partials.alert')

        {{-- Grafik rata-rata nilai kuis --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-1">Grafik Rata-rata Nilai Kuis</h5>

                <p class="text-muted small mb-4">
                    Rata-rata nilai murid yang sudah menyelesaikan setiap kuis.
                </p>

                @if ($rataRataKuis->isNotEmpty())

                    <div style="height: 300px;">
                        <canvas id="grafikNilaiKuis"></canvas>
                    </div>

                @else

                    <p class="text-muted text-center py-4 mb-0">
                        Belum ada kuis yang dibagikan ke rombel ini.
                    </p>

                @endif

            </div>
        </div>

        {{-- Daftar murid dalam rombel --}}
        <h5 class="fw-bold mb-3">Daftar Murid</h5>

        @forelse ($siswas as $siswa)

            <div class="d-flex align-items-center gap-3 mb-3">

                <span class="rounded-circle border text-center small bg-white"
                    style="width: 28px; height: 28px; line-height: 26px;">
                    {{ $loop->iteration }}
                </span>

                <div class="flex-grow-1 bg-white py-1 px-3 small"
                    style="border: 2px solid #e0e0e0; border-radius: 30px; max-width: 340px;">
                    {{ $siswa->nama_siswa }}
                </div>

                {{-- Kirim notifikasi --}}
                <form action="{{ route('guru.rekap-nilai.notif', [$rombel->id, $siswa->id]) }}"
                    method="POST" class="m-0">

                    @csrf

                    <button type="submit"
                        class="btn btn-sm rounded-pill text-white px-3"
                        style="background-color: #10B981;">
                        Notif
                    </button>

                </form>

            </div>

        @empty

            <p class="text-muted py-4">
                Belum ada murid di rombel ini. Tambahkan lewat
                <a href="{{ route('guru.import-murid') }}">Import Data Murid</a>.
            </p>

        @endforelse

        <a href="{{ route('guru.rekap-nilai') }}"
            class="btn btn-sm btn-outline-secondary rounded-pill mt-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>

    </div>

    @include('partials.footer')

</section>

{{-- Library Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@if ($rataRataKuis->isNotEmpty())

<script>
    const dataKuis = @json($rataRataKuis);

    const labelsKuis = dataKuis.map(item => item.judul);
    const nilaiKuis = dataKuis.map(item => item.rata_rata);

    const canvas = document.getElementById('grafikNilaiKuis');

    new Chart(canvas, {
        type: 'bar',

        data: {
            labels: labelsKuis,

            datasets: [{
                label: 'Rata-rata Nilai',
                data: nilaiKuis,
                backgroundColor: '#1D4ED8',
                borderRadius: 8,
                maxBarThickness: 55
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    title: {
                        display: true,
                        text: 'Nilai'
                    }
                },

                x: {
                    title: {
                        display: true,
                        text: 'Nama Kuis'
                    }
                }
            },

            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
</script>

@endif

@endsection
