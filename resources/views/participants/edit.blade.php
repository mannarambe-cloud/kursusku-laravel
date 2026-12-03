@extends('layouts.app')

@section('title', 'Edit Participant')

@section('content')

<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold">Edit Participant</h2>
        <p class="text-secondary">
            Perbarui informasi peserta KursusKu.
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

            <form
                action="{{ route('participants.update', $participant->id) }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Lengkap *
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $participant->name) }}"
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
                        value="{{ old('email', $participant->email) }}"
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
                        value="{{ old('phone', $participant->phone) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Foto Saat Ini
                    </label>

                    <div class="mb-3">
                        @if($participant->photo)
                            <img
                                src="{{ asset('storage/' . $participant->photo) }}"
                                alt="Foto Participant"
                                width="110"
                                height="110"
                                class="rounded-circle"
                                style="object-fit:cover">
                        @else
                            <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center"
                                 style="width:110px;height:110px;font-size:35px">
                                {{ strtoupper(substr($participant->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>

                    <label class="form-label">
                        Ganti Foto Participant
                    </label>

                    <input
                        type="file"
                        name="photo"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-secondary">
                        Kosongkan jika tidak ingin mengganti foto.
                        Format JPG, JPEG, PNG, WEBP maksimal 2 MB.
                    </small>
                </div>

                <div class="d-flex gap-2 mt-4">

                    <button type="submit" class="btn btn-dark">
                        Simpan Perubahan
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