@extends('layouts.app')
@section('title', 'Edit Kursus')
@section('content')
<div class="container py-4" style="max-width:850px">
    <div class="mb-4"><h1 class="h3 fw-bold">Edit Kursus: {{ $course->name }}</h1><p class="text-muted">Ubah data dan ganti media kursus jika diperlukan.</p></div>
    @if ($errors->any()) <div class="alert alert-danger"><strong>Periksa kembali data:</strong><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
    <form action="{{ route('courses.update', $course) }}" method="POST" enctype="multipart/form-data" class="card border-0 shadow-sm p-4">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Kode Kursus</label><input name="code" class="form-control" value="{{ old('code',$course->code) }}" maxlength="20" required>@error('code')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="col-md-6"><label class="form-label">Nama Kursus</label><input name="name" class="form-control" value="{{ old('name',$course->name) }}" maxlength="120" required>@error('name')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" rows="4" class="form-control">{{ old('description',$course->description) }}</textarea>@error('description')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="col-md-4"><label class="form-label">Biaya (Rp)</label><input type="number" name="fee" class="form-control" min="0" value="{{ old('fee',$course->fee) }}" required></div>
            <div class="col-md-4"><label class="form-label">Kuota</label><input type="number" name="quota" class="form-control" min="1" max="500" value="{{ old('quota',$course->quota) }}" required></div>
            <div class="col-md-4"><label class="form-label">Tanggal Mulai</label><input type="date" name="start_date" class="form-control" value="{{ old('start_date',$course->start_date?->format('Y-m-d')) }}" required></div>
            <div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select"><option value="draft" @selected(old('status',$course->status)==='draft')>Draft</option><option value="open" @selected(old('status',$course->status)==='open')>Open</option><option value="closed" @selected(old('status',$course->status)==='closed')>Closed</option></select></div>
            <div class="col-12"><hr><h5>Media Kursus</h5></div>
            <div class="col-md-6"><label class="form-label">Ganti Cover (JPG/PNG/WEBP, maks. 5 MB)</label>@if($course->cover_image)<img src="{{ asset('storage/'.$course->cover_image) }}" alt="Cover saat ini" class="d-block rounded mb-2" style="width:100%;max-height:150px;object-fit:cover"> <label class="form-check-label mb-2"><input type="checkbox" name="remove_cover_image" value="1" class="form-check-input"> Hapus cover saat ini</label>@endif<input type="file" name="cover_image" class="form-control" accept="image/jpeg,image/png,image/webp">@error('cover_image')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="col-md-6"><label class="form-label">Ganti Icon (JPG/PNG/WEBP, maks. 2 MB)</label>@if($course->icon_image)<img src="{{ asset('storage/'.$course->icon_image) }}" alt="Icon saat ini" class="d-block rounded mb-2" style="width:90px;height:90px;object-fit:contain"> <label class="form-check-label mb-2"><input type="checkbox" name="remove_icon_image" value="1" class="form-check-input"> Hapus icon saat ini</label>@endif<input type="file" name="icon_image" class="form-control" accept="image/jpeg,image/png,image/webp">@error('icon_image')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="col-12"><label class="form-label">Ganti Video (MP4/MOV/WEBM, maks. 50 MB)</label>@if($course->intro_video)<video controls class="d-block rounded mb-2" style="max-width:360px;width:100%"><source src="{{ asset('storage/'.$course->intro_video) }}"></video><label class="form-check-label mb-2"><input type="checkbox" name="remove_intro_video" value="1" class="form-check-input"> Hapus video saat ini</label>@endif<input type="file" name="intro_video" class="form-control" accept="video/mp4,video/quicktime,video/webm,video/ogg">@error('intro_video')<small class="text-danger">{{ $message }}</small>@enderror</div>
        </div>
        <div class="d-flex gap-2 mt-4"><button class="btn btn-primary">Simpan Perubahan</button><a href="{{ route('courses.show',$course) }}" class="btn btn-outline-secondary">Batal</a></div>
    </form>
</div>
@endsection
