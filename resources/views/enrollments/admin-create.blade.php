php
@extends('layouts.app')

@section('title', 'Tambah Enrollment')

@section('content')

<style>
    .enrollment-page {
        min-height: 85vh;
        padding: 45px 15px;
        background: linear-gradient(135deg, #667eea, #764ba2);
    }

    .enrollment-card {
        max-width: 700px;
        margin: auto;
        padding: 35px;
        background: white;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(0,0,0,.2);
    }

    .enrollment-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .enrollment-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 15px;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #eeeaff;
        border-radius: 20px;
        font-size: 38px;
    }

    .enrollment-header h2 {
        color: #312e81;
        font-weight: bold;
    }

    .enrollment-header p {
        color: #888;
    }

    .enrollment-card .form-label {
        font-weight: 600;
        color: #333;
    }

    .enrollment-card .form-select {
        padding: 14px;
        border-radius: 10px;
    }

    .enrollment-card .form-select:focus {
        border-color: #764ba2;
        box-shadow: 0 0 5px rgba(118,75,162,.2);
    }

    .btn-save {
        width: 100%;
        padding: 15px;
        border: none;
        border-radius: 10px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: .3s;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 15px rgba(102,126,234,.3);
    }

    .btn-save:disabled {
        opacity: .6;
        cursor: not-allowed;
    }

    .back-link {
        display: block;
        text-align: center;
        margin-top: 22px;
        color: #764ba2;
        text-decoration: none;
    }

    .back-link:hover {
        text-decoration: underline;
    }

    @media(max-width: 576px) {
        .enrollment-card {
            padding: 23px 18px;
        }
    }
</style>

<div class="enrollment-page">

    <div class="enrollment-card">

        <!-- HEADER -->
        <div class="enrollment-header">

            <div class="enrollment-icon">
                📚
            </div>

            <p class="fw-bold text-success">
                ADMINISTRATION
            </p>

            <h2>Tambah Enrollment</h2>

            <p>
                Silakan pilih participant dan course
                yang ingin didaftarkan.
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
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FORM ENROLLMENT -->
        <form action="{{ route('enrollments.admin.store') }}"
              method="POST">

            @csrf

            <!-- PARTICIPANT -->
            <div class="mb-4">

                <label for="participant_id" class="form-label">
                    👤 Pilih Participant *
                </label>

                <select name="participant_id"
                        id="participant_id"
                        class="form-select @error('participant_id') is-invalid @enderror"
                        required>

                    <option value="">
                        -- Pilih Participant --
                    </option>

                    @foreach($participants as $participant)
                        <option value="{{ $participant->id }}"
                            @selected(old('participant_id') == $participant->id)>
                            {{ $participant->name }}
                        </option>
                    @endforeach

                </select>

                @error('participant_id')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

                @if($participants->isEmpty())
                    <div class="alert alert-warning mt-2">
                        Belum ada participant.
                        Tambahkan participant terlebih dahulu.
                    </div>
                @endif

            </div>

            <!-- COURSE -->
            <div class="mb-4">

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
                        Belum ada course yang berstatus open.
                        Silakan tambahkan atau buka course terlebih dahulu.
                    </div>
                @endif

            </div>

            <!-- INFORMASI -->
            <div class="alert alert-light border">
                <strong>Informasi:</strong>

                <p class="mb-0 mt-1">
                    Pastikan participant dan course sudah benar
                    sebelum menyimpan enrollment.
                </p>
            </div>

            <!-- TOMBOL SIMPAN -->
            <button type="submit"
                    class="btn-save"
                    {{ ($participants->isEmpty() || $courses->isEmpty()) ? 'disabled' : '' }}>
                + Simpan Enrollment
            </button>

        </form>

        <!-- KEMBALI -->
        <a href="{{ route('enrollments.index') }}"
           class="back-link">
            ← Kembali ke Daftar Enrollment
        </a>

    </div>

</div>

@endsection