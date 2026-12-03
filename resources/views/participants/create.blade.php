@extends('layouts.app')

@section('title', 'Tambah Participant')

@section('content')

<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold">Tambah Participant</h2>
        <p class="text-secondary">
            Masukkan data peserta baru KursusKu.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('participants.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Lengkap *
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Email *
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="contoh@email.com"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nomor HP
                    </label>

                    <input
                        type="text"
                        name="phone"
                        class="form-control"
                        value="{{ old('phone') }}"
                        placeholder="Masukkan nomor HP">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Foto Participant
                    </label>

                    <input
                        type="file"
                        name="photo"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-secondary">
                        Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                    </small>
                </div>

                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-dark">
                        Simpan Participant
                    </button>

                    <a href="{{ route('participants.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection