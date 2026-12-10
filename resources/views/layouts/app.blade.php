<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'KursusKu')</title>

    {{-- BOOTSTRAP CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    {{-- CSS KUSTOM --}}
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
<style>
        :root { --bs-primary: #7041c5; --bs-primary-rgb: 112,65,197; }
        .btn-primary { --bs-btn-bg:#7041c5; --bs-btn-border-color:#7041c5; --bs-btn-hover-bg:#512b9c; --bs-btn-hover-border-color:#512b9c; --bs-btn-active-bg:#512b9c; --bs-btn-active-border-color:#512b9c; }
        .text-purple { color:#512b9c; }
        .form-control:focus, .form-select:focus { border-color:#9872df; box-shadow:0 0 0 .25rem rgba(112,65,197,.18); }
    </style>
</head>

<body class="bg-light">

    {{-- NAVBAR --}}
    @include('partials.navbar')

    {{-- KONTEN --}}
    <main class="container py-3">

        {{-- PESAN SUKSES --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mt-3">
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>
            </div>
        @endif

        {{-- PESAN ERROR --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mt-3">
                {{ session('error') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>
            </div>
        @endif

        {{-- ISI HALAMAN --}}
        @yield('content')

    </main>

    {{-- JQUERY --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    {{-- BOOTSTRAP JAVASCRIPT --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- JAVASCRIPT TAMBAHAN DARI HALAMAN --}}
    @stack('scripts')

</body>
</html>
