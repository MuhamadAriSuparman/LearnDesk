
@extends('layouts.app')

@section('content')

<section class="container-fluid p-0 position-relative overflow-hidden min-vh-100 d-flex flex-column">

    @include('partials.nav-murid', ['aktif' => 'kuis'])

    <div class="position-absolute rounded-circle d-none d-md-block"
        style="background-color: #003366; width: 200px; height: 200px; right: -70px; top: 60px;"></div>

    <div class="container py-4 flex-grow-1 position-relative">

        <h2 class="fw-semibold mb-4">Kuis</h2>

        @include('partials.alert')

        {{-- Notifikasi pengingat dari guru --}}
        @foreach ($notifikasis as $notif)
            <div class="alert alert-info rounded-4 shadow-sm">
                <i class="fa-regular fa-bell me-2"></i> {{ $notif->pesan }}
            </div>
        @endforeach

        <div style="max-width: 640px;">

            {{-- Form untuk memasukkan link kuis dari guru --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">

                    <h5 class="fw-semibold mb-2">Masukkan Link Kuis</h5>

                    <p class="text-muted small">
                        Masukkan link kuis yang telah dibagikan oleh guru untuk mulai mengerjakan.
                    </p>

                    <form action="{{ route('murid.kuis.buka-link') }}" method="POST">
                        @csrf

                        <div class="input-group">
                            <input
                                type="text"
                                name="link_kuis"
                                class="form-control rounded-start-pill"
                                placeholder="Tempel link kuis di sini..."
                                value="{{ old('link_kuis') }}"
                                required
                            >

                            <button type="submit"
                                class="btn text-white rounded-end-pill px-4"
                                style="background-color: #2D19F8;">
                                Buka Kuis
                            </button>
                        </div>
                    </form>

                </div>
            </div>

            {{-- Daftar kuis yang dibagikan guru --}}
            @forelse ($shares as $share)

                @php($p = $pengerjaans->get($share->id))

                <div class="d-flex align-items-center gap-4 mb-4">

                    <div class="flex-grow-1 text-center py-3 px-3"
                        style="background-color: #E2E8F0; border-radius: 45px; color: #4b5563;">

                        <div class="fs-5">{{ $share->kuis->judul }}</div>
                        <div class="small">{{ $share->kuis->durasi }} menit</div>

                        {{-- Menampilkan nilai milik murid yang login --}}
                        @if ($p && $p->selesai_at)
                            <div class="mt-2 fw-semibold text-success">
                                Nilai Kamu: {{ $p->nilai ?? 0 }}
                            </div>
                        @endif

                    </div>

                    {{-- Jika kuis sudah selesai --}}
                    @if ($p && $p->selesai_at)

                        <span class="badge rounded-pill text-bg-success px-3 py-2">
                            Sudah Dikumpulkan
                        </span>

                    {{-- Jika kuis sudah pernah dimulai --}}
                    @elseif ($p && $p->mulai_at)

                        <a href="{{ route('murid.kuis.pengerjaan', $share->token) }}"
                            class="btn rounded-pill text-white px-4"
                            style="background-color: #2D19F8;">
                            Lanjutkan
                        </a>

                    {{-- Jika kuis belum dikerjakan --}}
                    @else

                        <span class="badge rounded-pill text-bg-secondary px-3 py-2">
                            Belum Dikerjakan
                        </span>

                    @endif

                </div>

            @empty

                <p class="text-muted">
                    Belum ada kuis yang dibagikan ke rombel kamu.
                </p>

            @endforelse

        </div>

    </div>

    @include('partials.footer')

</section>

@endsection
