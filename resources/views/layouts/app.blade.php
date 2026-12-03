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
