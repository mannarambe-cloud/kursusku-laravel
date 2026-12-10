@extends('layouts.app')
@section('title', 'Detail Kursus - '.$course->name)
@section('content')
<div class="container py-4" style="max-width:1050px">
    <a href="{{ route('courses.index') }}" class="text-decoration-none">← Kembali ke daftar kursus</a>
    @if(session('success'))<div class="alert alert-success mt-3">{{ session('success') }}</div>@endif
    <div class="card border-0 shadow-sm overflow-hidden mt-3">
        @if($course->cover_image)
            <img src="{{ asset('storage/'.$course->cover_image) }}" alt="Cover {{ $course->name }}" style="width:100%;height:300px;object-fit:cover">
        @else
            <div class="d-flex align-items-center justify-content-center text-white" style="height:180px;background:linear-gradient(120deg,#512b9c,#9872df)"><h2 class="mb-0">{{ $course->name }}</h2></div>
        @endif
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-3 mb-3">
                <span style="width:64px;height:64px;display:inline-flex;align-items:center;justify-content:center;border-radius:18px;background:#f0eaff;overflow:hidden">@include('courses._icon', ['course' => $course])</span>
                <div><span class="badge text-bg-light">{{ $course->code }}</span><h1 class="h3 fw-bold mb-0">{{ $course->name }}</h1></div>
                <span class="badge ms-auto {{ $course->status==='open'?'text-bg-success':($course->status==='closed'?'text-bg-danger':'text-bg-secondary') }}">{{ strtoupper($course->status) }}</span>
            </div>
            <p class="text-muted" style="white-space:pre-line">{{ $course->description ?: 'Belum ada deskripsi kursus.' }}</p>
            <div class="row g-3 my-3">
                <div class="col-md-3"><div class="bg-light rounded p-3"><small class="text-muted">Biaya</small><div class="fw-bold">Rp {{ number_format($course->fee,0,',','.') }}</div></div></div>
                <div class="col-md-3"><div class="bg-light rounded p-3"><small class="text-muted">Kuota</small><div class="fw-bold">{{ $course->quota }} peserta</div></div></div>
                <div class="col-md-3"><div class="bg-light rounded p-3"><small class="text-muted">Tanggal mulai</small><div class="fw-bold">{{ $course->start_date?->format('d-m-Y') ?? '-' }}</div></div></div>
                <div class="col-md-3"><div class="bg-light rounded p-3"><small class="text-muted">Pendaftar</small><div class="fw-bold">{{ $course->enrollments_count }}</div></div></div>
            </div>
            @if($course->intro_video)
                <hr><h2 class="h5 fw-bold">Video Pengenalan Materi</h2>
                <video controls preload="metadata" style="width:100%;max-height:480px;background:#111;border-radius:12px"><source src="{{ asset('storage/'.$course->intro_video) }}">Browser kamu tidak mendukung pemutar video.</video>
            @else
                <div class="alert alert-light border mt-3">Belum ada video pengenalan untuk kursus ini.</div>
            @endif
            <div class="d-flex gap-2 mt-4"><a href="{{ route('courses.edit',$course) }}" class="btn btn-primary">Edit Detail & Media</a><a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Kembali</a></div>
        </div>
    </div>
</div>
@endsection
