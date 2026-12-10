<div id="course-results">
    <div class="row g-3">
        @forelse($courses as $course)
            <div class="col-md-6 col-xl-4">
                <div class="card h-100 border-0 shadow-sm overflow-hidden">
                    @if($course->cover_image)
                        <img src="{{ asset('storage/'.$course->cover_image) }}" alt="Cover {{ $course->name }}" style="height:170px;width:100%;object-fit:cover">
                    @else
                        <div class="d-flex align-items-center justify-content-center text-white position-relative" style="height:170px;background:radial-gradient(circle at 25% 20%,#9b7ae5 0,#7041c5 42%,#29145f 100%)"><div class="text-center"><div style="font-size:42px;line-height:1.2">@include('courses._icon', ['course' => $course])</div><span class="d-block fs-3 fw-bold mt-2">{{ $course->code }}</span></div></div>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            @include('courses._icon', ['course' => $course])
                            <span class="badge text-bg-light">{{ $course->code }}</span>
                            <span class="badge ms-auto {{ $course->status==='open'?'text-bg-success':($course->status==='closed'?'text-bg-danger':'text-bg-secondary') }}">{{ ucfirst($course->status) }}</span>
                        </div>
                        <h2 class="h5 fw-bold">{{ $course->name }}</h2>
                        <p class="text-muted small flex-grow-1">{{ \Illuminate\Support\Str::limit($course->description ?: 'Belum ada deskripsi.', 110) }}</p>
                        <div class="small text-muted mb-3">Rp {{ number_format($course->fee,0,',','.') }} · {{ $course->enrollments_count ?? $course->enrollments()->count() }} pendaftar</div>
                        <div class="d-flex gap-2 flex-wrap"><a href="{{ route('courses.show',$course) }}" class="btn btn-sm btn-primary">Detail</a><a href="{{ route('courses.edit',$course) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        @if(auth()->user()?->role==='admin')<form method="POST" action="{{ route('courses.destroy',$course) }}" onsubmit="return confirm('Hapus kursus ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>@endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-light text-center">Belum ada kursus yang sesuai dengan pencarian.</div></div>
        @endforelse
    </div>
    <div class="d-flex justify-content-center mt-4">{{ $courses->withQueryString()->links('pagination::bootstrap-5') }}</div>
</div>
