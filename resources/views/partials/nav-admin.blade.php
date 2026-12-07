{{-- Navbar admin --}}
<nav class="navbar bg-white py-3" style="border-bottom: 2px solid #e0e0e0;">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center fw-bold fs-6 text-decoration-none" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo LearnDesk" style="height: 45px;" class="me-2">
            LearnDesk Admin
        </a>

        <div class="ms-auto d-flex align-items-center gap-4">

            <a href="{{ route('admin.users.index') }}" class="text-dark text-decoration-none small">
                Pengguna
            </a>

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
