@extends('layouts.app')

@section('title', 'Detail Participant')

@section('content')

<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold">Detail Participant</h2>
        <p class="text-secondary">
            Informasi lengkap peserta KursusKu.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="text-center mb-4">

                @if($participant->photo)
                    <img
                        src="{{ asset('storage/' . $participant->photo) }}"
                        alt="Foto {{ $participant->name }}"
                        width="130"
                        height="130"
                        class="rounded-circle shadow-sm"
                        style="object-fit:cover">
                @else
                    <div class="rounded-circle bg-secondary text-white mx-auto d-flex align-items-center justify-content-center"
                         style="width:130px;height:130px;font-size:45px">
                        {{ strtoupper(substr($participant->name, 0, 1)) }}
                    </div>
                @endif

                <h4 class="fw-bold mt-3">
                    {{ $participant->name }}
                </h4>

                <p class="text-secondary">
                    Participant KursusKu
                </p>

            </div>

            <hr>

            <div class="row mb-3">
                <div class="col-md-4 fw-semibold">Nama Lengkap</div>
                <div class="col-md-8">
                    {{ $participant->name }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 fw-semibold">Email</div>
                <div class="col-md-8">
                    {{ $participant->email }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 fw-semibold">Nomor HP</div>
                <div class="col-md-8">
                    {{ $participant->phone ?? '-' }}
                </div>
            </div>

            <hr>

            <h5 class="fw-bold mb-3">Course yang Diikuti</h5>

            @forelse($participant->enrollments as $enrollment)

                <div class="border rounded p-3 mb-2">
                    <div class="fw-semibold">
                        {{ $enrollment->course->name ?? 'Course tidak ditemukan' }}
                    </div>

                    <small class="text-secondary">
                        Status:
                        {{ $enrollment->status }}
                    </small>
                </div>

            @empty

                <p class="text-secondary">
                    Participant belum mengikuti Course.
                </p>

            @endforelse

            <div class="d-flex gap-2 mt-4">

                <a href="{{ route('participants.edit', $participant->id) }}"
                   class="btn btn-warning">
                    Edit Participant
                </a>

                <a href="{{ route('participants.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </div>

        </div>
    </div>

</div>

@endsection