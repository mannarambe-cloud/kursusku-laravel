@extends('layouts.app')
@section('title', 'Tambah Kursus')
@section('content')
<div class="container py-4" style="max-width:850px">
    <div class="mb-4"><h1 class="h3 fw-bold text-purple">Tambah Kursus</h1><p class="text-muted">Isi informasi kursus, gambar cover, icon, dan video pengenalan.</p></div>
    @if ($errors->any()) <div class="alert alert-danger"><strong>Periksa kembali data:</strong><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
    <form method="POST" action="{{ route('courses.store') }}" enctype="multipart/form-data" class="card border-0 shadow-sm p-4">
        @csrf
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Kode Kursus</label><input name="code" class="form-control" value="{{ old('code') }}" maxlength="20" required placeholder="WEB-101">@error('code')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="col-md-6"><label class="form-label">Nama Kursus</label><input name="name" class="form-control" value="{{ old('name') }}" maxlength="120" required>@error('name')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="col-12"><label class="form-label">Deskripsi Kursus</label><textarea name="description" rows="4" class="form-control" placeholder="Jelaskan materi dan tujuan kursus">{{ old('description') }}</textarea>@error('description')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="col-md-4"><label class="form-label">Biaya (Rp)</label><input type="number" name="fee" class="form-control" min="0" value="{{ old('fee',0) }}" required></div>
            <div class="col-md-4"><label class="form-label">Kuota</label><input type="number" name="quota" class="form-control" min="1" max="500" value="{{ old('quota',20) }}" required></div>
            <div class="col-md-4"><label class="form-label">Tanggal Mulai</label><input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}" required></div>
            <div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select" required><option value="draft">Draft</option><option value="open" @selected(old('status')==='open')>Open</option><option value="closed" @selected(old('status')==='closed')>Closed</option></select></div>
            <div class="col-md-6"><label class="form-label">Foto Cover (JPG/PNG/WEBP, maks. 5 MB)</label><input type="file" name="cover_image" class="form-control" accept="image/jpeg,image/png,image/webp">@error('cover_image')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="col-md-6"><label class="form-label">Icon Kursus (opsional, JPG/PNG/WEBP, maks. 2 MB)</label><input type="file" name="icon_image" class="form-control" accept="image/jpeg,image/png,image/webp">@error('icon_image')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="col-md-6"><label class="form-label">Video Pengenalan (opsional, MP4/MOV/WEBM, maks. 50 MB)</label><input type="file" name="intro_video" class="form-control" accept="video/mp4,video/quicktime,video/webm,video/ogg">@error('intro_video')<small class="text-danger">{{ $message }}</small>@enderror</div>
        </div>
        <div class="d-flex gap-2 mt-4"><button class="btn btn-primary">Simpan Kursus</button><a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Batal</a></div>
    </form>
</div>
@endsection
