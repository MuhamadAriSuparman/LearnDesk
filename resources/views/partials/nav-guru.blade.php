{{-- Navbar guru. $aktif menentukan menu yang digarisbawahi --}}
<nav class="navbar bg-white py-3" style="border-bottom: 2px solid #e0e0e0;">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center fw-bold fs-6 text-decoration-none" href="{{ route('guru.dashboard') }}">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo LearnDesk" style="height: 45px;" class="me-2">
            LearnDesk
        </a>

        <div class="ms-auto d-flex align-items-center gap-4">

            @foreach (['rekap' => ['Rekap Nilai', 'guru.rekap-nilai'], 'materi' => ['Materi', 'guru.materi'], 'kuis' => ['Kuis', 'guru.kuis']] as $kunci => [$nama, $rute])
                <a href="{{ route($rute) }}"
                    class="text-dark text-decoration-none small {{ ($aktif ?? '') == $kunci ? 'border-bottom border-2 border-dark pb-1' : 'text-secondary' }}">
                    {{ $nama }}
                </a>
            @endforeach

            {{-- Tombol Logout berwarna merah --}}
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3">
                    Logout
                </button>
            </form>

        </div>

    </div>
</nav>
