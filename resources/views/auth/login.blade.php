@extends('layouts.app')

@section('title', 'Login - KursusKu')

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <h2 class="fw-bold">Selamat datang 👋</h2>

                    <p class="text-muted">
                        Masuk dengan username atau email untuk melanjutkan.
                    </p>

                    {{-- PESAN ERROR LOGIN --}}
                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{-- FORM LOGIN --}}
                    <form method="POST" action="{{ route('login.process') }}">
                        @csrf

                        {{-- USERNAME / EMAIL --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Username / Email
                            </label>

                            <input
                                type="text"
                                name="login"
                                value="{{ old('login') }}"
                                class="form-control @error('login') is-invalid @enderror"
                                placeholder="Masukkan username atau email"
                                autocomplete="username"
                                autofocus
                                required
                            >

                            @error('login')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- PASSWORD --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Password
                            </label>

                            <div class="input-group">
                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Masukkan password"
                                    autocomplete="current-password"
                                    required
                                >

                                <button
                                    type="button"
                                    class="btn btn-outline-secondary"
                                    id="togglePassword">
                                    Lihat
                                </button>
                            </div>

                            @error('password')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- INGAT SAYA DAN LUPA PASSWORD --}}
                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <div class="form-check">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="remember"
                                    id="remember"
                                    value="1"
                                >

                                <label class="form-check-label" for="remember">
                                    Ingat saya
                                </label>
                            </div>

                            <a href="{{ route('password.request') }}">
                                Lupa password?
                            </a>

                        </div>

                        {{-- TOMBOL MASUK --}}
                        <button
                            class="btn btn-success w-100"
                            type="submit">
                            Masuk
                        </button>

                    </form>

                    {{-- KEMBALI KE BERANDA --}}
                    <div class="text-center mt-4">
                        <a href="{{ route('home') }}">
                            ← Kembali ke Beranda
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const password = document.getElementById('password');
    const toggle = document.getElementById('togglePassword');

    if (password && toggle) {

        toggle.addEventListener('click', function () {

            if (password.type === 'password') {
                password.type = 'text';
                toggle.textContent = 'Sembunyi';
            } else {
                password.type = 'password';
                toggle.textContent = 'Lihat';
            }

        });

    }

});
</script>
@endpush