@extends('layouts.app')

@section('title', 'Dashboard KursusKu')

@section('content')

<div class="container py-4">

    {{-- HEADER DASHBOARD --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-4">

            @if (auth()->user()->role === 'admin')

                <h2 class="fw-bold mb-2">
                    Dashboard Administrator
                </h2>

                <p class="text-muted mb-0">
                    Selamat datang, {{ auth()->user()->name }}.
                    Kelola seluruh kegiatan sistem KursusKu.
                </p>

            @elseif (auth()->user()->role === 'operator')

                <h2 class="fw-bold mb-2">
                    Dashboard Operator
                </h2>

                <p class="text-muted mb-0">
                    Selamat datang, {{ auth()->user()->name }}.
                    Silakan kelola data kursus, peserta, dan pendaftaran.
                </p>

            @endif

        </div>
    </div>


    {{-- MENU PENGELOLAAN --}}
    <h5 class="fw-bold mb-3">
        Menu Pengelolaan
    </h5>

    <div class="row g-3">

        {{-- KELOLA KURSUS --}}
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">

                    <h5 class="fw-bold">
                        Kelola Kursus
                    </h5>

                    <p class="text-muted">
                        Melihat, menambah, dan mengedit data kursus.
                    </p>

                    <a href="{{ route('courses.index') }}"
                       class="btn btn-primary">
                        Buka Kursus
                    </a>

                </div>
            </div>
        </div>


        {{-- KELOLA PESERTA --}}
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">

                    <h5 class="fw-bold">
                        Kelola Peserta
                    </h5>

                    <p class="text-muted">
                        Melihat dan mengelola data peserta kursus.
                    </p>

                    <a href="{{ route('participants.index') }}"
                       class="btn btn-success">
                        Buka Peserta
                    </a>

                </div>
            </div>
        </div>


        {{-- KELOLA PENDAFTARAN --}}
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">

                    <h5 class="fw-bold">
                        Kelola Pendaftaran
                    </h5>

                    <p class="text-muted">
                        Melihat dan mengelola data pendaftaran kursus.
                    </p>

                    <a href="{{ route('enrollments.index') }}"
                       class="btn btn-warning">
                        Buka Pendaftaran
                    </a>

                </div>
            </div>
        </div>


        {{-- MENU KHUSUS ADMIN --}}
        @if (auth()->user()->role === 'admin')

            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">

                        <h5 class="fw-bold">
                            Pengelolaan Admin
                        </h5>

                        <p class="text-muted">
                            Area khusus administrator.
                        </p>

                        <span class="badge bg-primary">
                            Hak akses Admin
                        </span>

                    </div>
                </div>
            </div>

        @endif

    </div>


    {{-- MENU AUDIT LOG DAN ANALYTICS --}}
    <div class="row g-3 mt-1">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100"><div class="card-body">
                <h5 class="fw-bold">Audit Log Aktivitas</h5>
                <p class="text-muted">Lihat riwayat CREATE, UPDATE, dan DELETE pada data sistem.</p>
                <a href="{{ route('audit-logs.index') }}" class="btn btn-primary">Buka Audit Log</a>
            </div></div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100"><div class="card-body">
                <h5 class="fw-bold">Advanced Analytics</h5>
                <p class="text-muted">Lihat KPI, enrollment per kursus, dan tren pendaftaran.</p>
                <a href="{{ route('analytics.index') }}" class="btn btn-primary">Buka Analytics</a>
            </div></div>
        </div>
    </div>

    {{-- INFORMASI AKUN --}}
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">
                Informasi Akun
            </h5>

            <table class="table table-borderless mb-0">

                <tr>
                    <th width="150">Nama</th>
                    <td>{{ auth()->user()->name }}</td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>{{ auth()->user()->email }}</td>
                </tr>

                <tr>
                    <th>Role</th>
                    <td>
                        @if (auth()->user()->role === 'admin')
                            <span class="badge bg-primary">Administrator</span>
                        @else
                            <span class="badge bg-success">Operator</span>
                        @endif
                    </td>
                </tr>

            </table>

        </div>
    </div>

</div>

@endsection
