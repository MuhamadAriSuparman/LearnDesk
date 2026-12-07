
@extends('layouts.app')

@section('content')

<section class="container-fluid p-0 min-vh-100 d-flex flex-column">

    @include('partials.nav-public')

    <div class="container py-4 flex-grow-1">

        <div class="row align-items-center justify-content-center g-4">

            {{-- Ilustrasi login --}}
            <div class="col-lg-5 text-center">
                <img src="{{ asset('images/login-illustration.jpg') }}"
                    class="img-fluid"
                    alt="Ilustrasi Login LearnDesk">
            </div>

            {{-- Form login --}}
            <div class="col-lg-5">

                {{-- Judul login di atas card --}}
                <h1 class="text-center fw-normal mb-4">LOGIN</h1>

                @include('partials.alert')

                <div class="p-4 bg-white"
                    style="border: 4px solid #d9d9d9; border-radius: 45px; box-shadow: 0 4px 10px rgba(0,0,0,0.12);">

                    <form action="{{ route('login.store') }}" method="POST">
                        @csrf

                        {{-- Pesan error --}}
                        @error('email')
                            <div class="alert alert-danger rounded-4 py-2">
                                {{ $message }}
                            </div>
                        @enderror

                        {{-- Input email --}}
                        <div class="mb-3">
                            <input type="email" name="email"
                                class="form-control rounded-pill py-2 px-4 shadow-sm"
                                placeholder="Email"
                                value="{{ old('email') }}" required autofocus>
                        </div>

                        {{-- Input password --}}
                        <div class="mb-2">
                            <input type="password" name="password"
                                class="form-control rounded-pill py-2 px-4 shadow-sm"
                                placeholder="Password" required>
                        </div>

                        {{-- Ingat saya --}}
                        <div class="form-check mb-4 text-end">
                            <label class="form-check-label small text-secondary" for="remember">
                                Ingatkan Saya
                            </label>

                            <input type="checkbox" name="remember"
                                class="form-check-input float-none ms-1"
                                id="remember" value="1">
                        </div>

                        {{-- Tombol masuk --}}
                        <div class="text-center">
                            <button type="submit"
                                class="btn rounded-pill text-white px-5"
                                style="background-color: #0000FF;">
                                Masuk
                            </button>
                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

    @include('partials.footer')

</section>

@endsection
