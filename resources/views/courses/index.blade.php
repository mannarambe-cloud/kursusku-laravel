@extends('layouts.app')

@section('title', 'Daftar Kursus')

@section('content')

<style>
    .course-pagination .pagination {
        justify-content: center;
        align-items: center;
        gap: 6px;
        margin-bottom: 0;
    }

    .course-pagination .page-link {
        border: none;
        border-radius: 8px !important;
        color: #555;
        background: #f1f3f5;
        font-size: 13px;
        padding: 6px 10px;
        min-width: 32px;
        text-align: center;
        transition: 0.2s;
    }

    .course-pagination .page-link svg {
        width: 11px !important;
        height: 11px !important;
    }

    .course-pagination .page-link:hover {
        background: #7041c5;
        color: white;
    }

    .course-pagination .page-item.active .page-link {
        background: #7041c5;
        color: white;
    }

    .course-pagination .page-item.disabled .page-link {
        color: #aaa;
        background: #f5f5f5;
    }

    .course-icon-wrap{width:42px;height:42px;flex:0 0 42px;display:inline-flex;align-items:center;justify-content:center;border-radius:13px;background:linear-gradient(145deg,#f0eaff,#e1d5ff);box-shadow:0 4px 12px rgba(91,33,182,.12);overflow:hidden}
    .course-icon-img{width:100%;height:100%;object-fit:cover}
    .course-icon-emoji{font-size:23px;line-height:1}

</style>

<div class="container py-4">

    {{-- Judul halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <h1 class="h3 mb-1">Daftar Kursus</h1>
            <p class="text-muted mb-0">
                Data kursus yang terdaftar di sistem KursusKu.
            </p>
        </div>

        {{-- Route sesuai web.php --}}
        <a href="{{ route('courses.create') }}" class="btn btn-primary">
            + Tambah Kursus
        </a>

    </div>

    {{-- Pesan sukses --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    {{-- Pesan error --}}
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Form pencarian dan filter --}}
    <form id="course-filter-form"
          method="GET"
          action="{{ route('courses.index') }}"
          class="row g-2 mb-3">

        <div class="col-md-6">
            <input
                type="search"
                id="live-search"
                name="q"
                value="{{ $search }}"
                class="form-control"
                placeholder="Cari kode atau nama kursus">
        </div>

        <div class="col-md-3">
            <select id="status-filter"
                    name="status"
                    class="form-select">

                <option value="">Semua status</option>

                <option value="open" @selected($status === 'open')>
                    Open
                </option>

                <option value="closed" @selected($status === 'closed')>
                    Closed
                </option>

                <option value="draft" @selected($status === 'draft')>
                    Draft
                </option>

            </select>
        </div>

        <div class="col-md-3 d-flex gap-2">

            <button type="submit" class="btn btn-primary">
                Cari
            </button>

            <a href="{{ route('courses.index') }}"
               class="btn btn-outline-secondary">
                Reset
            </a>

        </div>

    </form>

    {{-- Hasil kursus --}}
    @include('courses._results', ['courses' => $courses])

</div>

@endsection


{{-- JAVASCRIPT AJAX --}}
@push('scripts')

<script>
$(document).ready(function () {

    let searchTimer;

    // Route utama tanpa prefix admin.
    const indexUrl = @json(route('courses.index'));

    // Memuat hasil kursus.
    function loadCourses(url = indexUrl) {

        const q = $('#live-search').val();
        const status = $('#status-filter').val();

        $.ajax({
            url: url,
            type: 'GET',

            data: {
                q: q,
                status: status,
                partial: 1
            },

            success: function (html) {

                $('#course-results').replaceWith(html);

            },

            error: function (xhr) {

                console.error(
                    'Gagal memuat kursus:',
                    xhr.responseText
                );

            }
        });
    }

    // Pencarian saat mengetik.
    $(document).on('input', '#live-search', function () {

        clearTimeout(searchTimer);

        searchTimer = setTimeout(function () {

            loadCourses(indexUrl);

        }, 300);

    });

    // Filter berdasarkan status.
    $(document).on('change', '#status-filter', function () {

        loadCourses(indexUrl);

    });

    // Tombol Cari dan Enter.
    $('#course-filter-form').on('submit', function (e) {

        e.preventDefault();

        clearTimeout(searchTimer);

        loadCourses(indexUrl);

    });

    // AJAX Pagination.
    $(document).on(
        'click',
        '#course-results .pagination a',
        function (e) {

            e.preventDefault();

            const url = $(this).attr('href');

            if (url) {
                loadCourses(url);
            }

        }
    );

});
</script>

@endpush
