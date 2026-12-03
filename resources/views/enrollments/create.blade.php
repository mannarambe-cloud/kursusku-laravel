php
@extends('layouts.app')

@section('title', 'Daftar Course')

@section('content')

<style>
    .registration-page {
        min-height: 85vh;
        padding: 45px 15px;
        background: linear-gradient(135deg, #667eea, #764ba2);
    }

    .registration-card {
        max-width: 750px;
        margin: auto;
        padding: 35px;
        background: white;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(0,0,0,.2);
    }

    .registration-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .registration-icon {
        width: 75px;
        height: 75px;
        margin: 0 auto 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eeeaff;
        border-radius: 20px;
        font-size: 35px;
    }

    .registration-header h2 {
        color: #312e81;
        font-weight: bold;
    }

    .registration-header p {
        color: #888;
    }

    .registration-card .form-label {
        font-weight: 600;
        color: #333;
    }

    .registration-card .form-control,
    .registration-card .form-select {
        padding: 13px;
        border-radius: 10px;
    }

    .registration-card .form-control:focus,
    .registration-card .form-select:focus {
        border-color: #764ba2;
        box-shadow: 0 0 5px rgba(118,75,162,.2);
    }

    .btn-registration {
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 10px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        font-weight: bold;
        transition: .3s;
    }

    .btn-registration:hover {
        transform: translateY(-2px);
        color: white;
    }

    .btn-registration:disabled {
        opacity: .6;
        cursor: not-allowed;
    }

    @media(max-width: 576px) {
        .registration-card {
            padding: 23px 18px;
        }
    }
</style>

<div class="registration-page">

    <div class="registration-card">

        <!-- HEADER -->
        <div class="registration-header">

            <div class="registration-icon">
                📚
            </div>

            <p class="fw-bold text-success">
                PUBLIC REGISTRATION
            </p>

            <h2>Daftar Course KursusKu</h2>

            <p>
                Pilih course yang masih open,
                lalu lengkapi data diri kamu.
            </p>

        </div>

        <!-- PESAN BERHASIL -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- PESAN ERROR -->
        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Pendaftaran belum berhasil!</strong>

                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FORM PENDAFTARAN -->
        <form action="{{ route('enrollments.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <!-- COURSE -->
            <div class="mb-3">

                <label for="course_id" class="form-label">
                    📖 Pilih Course *
                </label>

                <select name="course_id"
                        id="course_id"
                        class="form-select @error('course_id') is-invalid @enderror"
                        required>

                    <option value="">
                        -- Pilih Course --
                    </option>

                    @foreach($courses as $course)
                        <option value="{{ $course->id }}"
                            @selected(old('course_id') == $course->id)>

                            {{ $course->code }} - {{ $course->name }}

                        </option>
                    @endforeach

                </select>

                @error('course_id')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

                @if($courses->isEmpty())
                    <div class="alert alert-warning mt-2">
                        Belum ada course yang tersedia.
                        Silakan coba kembali nanti.
                    </div>
                @endif

            </div>

            <!-- NAMA -->
            <div class="mb-3">

                <label for="name" class="form-label">
                    👤 Nama Lengkap *
                </label>

                <input type="text"
                       name="name"
                       id="name"
                       class="form-control @error('name') is-invalid @enderror"
                       placeholder="Masukkan nama lengkap"
                       value="{{ old('name') }}"
                       required>

                @error('name')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

            </div>

            <!-- EMAIL -->
            <div class="mb-3">

                <label for="email" class="form-label">
                    ✉️ Email *
                </label>

                <input type="email"
                       name="email"
                       id="email"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="contoh@email.com"
                       value="{{ old('email') }}"
                       required>

                @error('email')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

            </div>

            <!-- NOMOR HP -->
            <div class="mb-3">

                <label for="phone" class="form-label">
                    📱 Nomor HP
                </label>

                <input type="text"
                       name="phone"
                       id="phone"
                       class="form-control @error('phone') is-invalid @enderror"
                       placeholder="Masukkan nomor HP"
                       value="{{ old('phone') }}">

                @error('phone')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

            </div>

            <!-- FOTO PARTICIPANT -->
            <div class="mb-3">

                <label for="photo" class="form-label">
                    🖼️ Foto Participant
                </label>

                <input type="file"
                       name="photo"
                       id="photo"
                       class="form-control @error('photo') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png,.webp">

                @error('photo')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

                <small class="text-muted">
                    Format foto: JPG, JPEG, PNG, atau WEBP.
                </small>

            </div>

            <!-- INFORMASI PENDAFTARAN -->
            <div class="alert alert-light border">
                <strong>Informasi Pendaftaran</strong>

                <p class="mb-0 mt-1">
                    Pendaftaran hanya menerima course dengan
                    status <b>open</b>. Sistem akan memeriksa
                    pendaftaran ganda agar participant tidak
                    mendaftar course yang sama dua kali.
                </p>
            </div>

            <!-- TOMBOL DAFTAR -->
            <button type="submit"
                    class="btn-registration"
                    {{ $courses->isEmpty() ? 'disabled' : '' }}>

                + Daftar Sekarang

            </button>

        </form>

        <!-- KEMBALI KE BERANDA -->
        <div class="text-center mt-4">

            <a href="{{ route('home') }}"
               class="text-decoration-none"
               style="color:#764ba2">

                ← Kembali ke Beranda

            </a>

        </div>

    </div>

</div>

@endsection