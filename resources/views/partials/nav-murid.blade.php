{{-- Navbar murid. $aktif menentukan menu yang digarisbawahi --}}
<nav class="navbar bg-white py-3" style="border-bottom: 2px solid #e0e0e0;">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center fw-bold fs-6 text-decoration-none" href="{{ route('murid.kuis') }}">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo LearnDesk" style="height: 45px;" class="me-2">
            LearnDesk
        </a>

        <div class="ms-auto d-flex align-items-center gap-4">

            <a href="{{ route('murid.dashboard') }}"
                class="text-decoration-none small {{ ($aktif ?? '') == 'materi' ? 'text-dark border-bottom border-2 border-dark pb-1' : 'text-secondary' }}">Materi</a>

            <a href="{{ route('murid.kuis') }}"
                class="text-decoration-none small {{ ($aktif ?? '') == 'kuis' ? 'text-dark border-bottom border-2 border-dark pb-1' : 'text-secondary' }}">Kuis</a>

            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3">Logout</button>
            </form>

        </div>

    </div>
</nav>
