{{-- Navbar halaman publik: logo, tombol Login, dan Daftar --}}
<nav class="navbar bg-white py-3" style="border-bottom: 2px solid #e0e0e0;">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center fw-bold fs-6 text-decoration-none" href="{{ route('home') }}">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo LearnDesk" style="height: 45px;" class="me-2">
            LearnDesk
        </a>

        <div class="ms-auto d-flex align-items-center gap-4">
            <a href="{{ route('login') }}" class="btn rounded-pill text-white px-4" style="background-color: #5CD300;">
                Login
            </a>
            <a href="{{ route('register') }}" class="text-decoration-none text-dark">Daftar</a>
        </div>

    </div>
</nav>
