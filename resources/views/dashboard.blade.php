@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<style>
    .kk-dashboard {
        --purple: #7041c5;
        --purple-dark: #512b9c;
        --purple-light: #f1ebfc;
        color: #29243a;
    }

    .kk-dashboard .welcome {
        background: linear-gradient(120deg, #7041c5, #9872df);
        color: white;
        padding: 28px;
        border-radius: 16px;
        margin-bottom: 24px;
        box-shadow: 0 5px 18px rgba(112,65,197,.15);
    }

    .kk-dashboard .welcome h3 {
        font-weight: 700;
        margin-bottom: 8px;
    }

    .kk-dashboard .welcome p {
        margin-bottom: 0;
        opacity: .9;
    }

    .kk-dashboard .stat-card {
        background: white;
        border: 1px solid #eee8f8;
        border-radius: 14px;
        padding: 22px;
        height: 100%;
        box-shadow: 0 3px 12px rgba(40,20,70,.04);
        transition: .2s;
    }

    .kk-dashboard .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 7px 20px rgba(40,20,70,.09);
    }

    .kk-dashboard .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--purple-light);
        color: var(--purple);
        font-size: 23px;
        margin-bottom: 16px;
    }

    .kk-dashboard .stat-card h6 {
        color: #77718a;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .kk-dashboard .stat-card h3 {
        font-size: 23px;
        font-weight: 700;
        margin: 0;
        color: #29243a;
    }

    .kk-dashboard .section-card {
        background: white;
        border: 1px solid #eee8f8;
        border-radius: 14px;
        padding: 24px;
        height: 100%;
        box-shadow: 0 3px 12px rgba(40,20,70,.04);
    }

    .kk-dashboard .section-title {
        font-weight: 700;
        font-size: 17px;
        margin-bottom: 18px;
    }

    .kk-dashboard .menu-link {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 15px;
        border-radius: 10px;
        background: #faf9fd;
        border: 1px solid #f0ebf8;
        text-decoration: none;
        color: #393248;
        margin-bottom: 12px;
        transition: .2s;
    }

    .kk-dashboard .menu-link:hover {
        background: var(--purple-light);
        border-color: #d8c7f5;
        color: var(--purple-dark);
    }

    .kk-dashboard .menu-icon {
        width: 40px;
        height: 40px;
        background: #eee6fc;
        color: var(--purple);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .kk-dashboard .menu-link strong {
        display: block;
        font-size: 14px;
    }

    .kk-dashboard .menu-link small {
        color: #898398;
        font-size: 12px;
    }

    .kk-dashboard .profile-button {
        background: white;
        color: var(--purple);
        border: 1px solid white;
        padding: 9px 17px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-block;
        font-weight: 600;
    }

    .kk-dashboard .profile-button:hover {
        background: var(--purple-light);
        color: var(--purple-dark);
    }

    .kk-dashboard .logout-button {
        border: 1px solid rgba(255,255,255,.7);
        color: white;
        background: transparent;
        padding: 9px 17px;
        border-radius: 8px;
        font-weight: 600;
    }

    .kk-dashboard .logout-button:hover {
        background: white;
        color: var(--purple);
    }

    @media(max-width: 576px) {
        .kk-dashboard .welcome {
            padding: 20px;
        }
    }
</style>

<div class="kk-dashboard">

    {{-- WELCOME --}}
    <div class="welcome">
        <h3>
            Halo,
            {{ auth()->user()->name ?? auth()->user()->username ?? 'Pengguna' }}
            👋
        </h3>

        <p>
            Selamat datang kembali di Sistem Informasi KursusKu.
            Kelola aktivitas kursus dengan mudah melalui dashboard ini.
        </p>

        <div class="mt-3 d-flex flex-wrap gap-2">

            <a href="{{ route('profile.index') }}"
               class="profile-button">
                Profil Saya
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="logout-button">
                    Logout
                </button>
            </form>

        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon">📚</div>
                <h6>Manajemen Kursus</h6>
                <h3>Kelola Kursus</h3>
                <small class="text-muted">Data program pelatihan</small>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <h6>Data Peserta</h6>
                <h3>Kelola Peserta</h3>
                <small class="text-muted">Informasi peserta kursus</small>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon">📝</div>
                <h6>Pendaftaran</h6>
                <h3>Kelola Pendaftaran</h3>
                <small class="text-muted">Informasi pendaftaran kursus</small>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon">📊</div>
                <h6>Aktivitas Sistem</h6>
                <h3>Audit Logs</h3>
                <small class="text-muted">Riwayat aktivitas pengguna</small>
            </div>
        </div>

    </div>

    {{-- MENU --}}
    <div class="row g-3">

        <div class="col-12 col-lg-7">
            <div class="section-card">

                <h5 class="section-title">
                    Menu Pengelolaan
                </h5>

                <a href="{{ route('courses.index') }}"
                   class="menu-link">

                    <div class="menu-icon">📚</div>

                    <div>
                        <strong>Kelola Kursus</strong>
                        <small>Tambah, lihat, dan edit data kursus</small>
                    </div>

                </a>

                <a href="{{ route('participants.index') }}"
                   class="menu-link">

                    <div class="menu-icon">👥</div>

                    <div>
                        <strong>Kelola Peserta</strong>
                        <small>Kelola informasi peserta kursus</small>
                    </div>

                </a>

                <a href="{{ route('enrollments.index') }}"
                   class="menu-link">

                    <div class="menu-icon">📝</div>

                    <div>
                        <strong>Kelola Pendaftaran</strong>
                        <small>Lihat data pendaftaran peserta</small>
                    </div>

                </a>

            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="section-card">

                <h5 class="section-title">
                    Informasi Pengguna
                </h5>

                <p class="text-muted small mb-2">
                    Akun yang sedang digunakan
                </p>

                <h5 class="fw-bold">
                    {{ auth()->user()->name ?? auth()->user()->username ?? 'Pengguna' }}
                </h5>

                <p class="text-muted">
                    Role:
                    <span class="badge"
                          style="background:#eee6fc;color:#7041c5;">
                        {{ strtoupper(auth()->user()->role ?? 'USER') }}
                    </span>
                </p>

                <hr>

                <a href="{{ route('profile.index') }}"
                   class="btn btn-sm text-white"
                   style="background:#7041c5;">
                    Lihat Profil
                </a>

            </div>
        </div>

    </div>

</div>

@endsection