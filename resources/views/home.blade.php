@extends('layouts.app')

@section('title', $siteName)

@section('content')
<style>
    .kk-home-hero{display:grid;grid-template-columns:1.15fr .85fr;gap:28px;align-items:center;padding:44px 38px;margin:18px 0 34px;border-radius:28px;background:linear-gradient(125deg,#201052,#5730a6 62%,#8a69d1);color:#fff;overflow:hidden;box-shadow:0 18px 42px rgba(58,35,116,.18)}
    .kk-home-hero h1{font-size:clamp(2rem,4vw,3.2rem);font-weight:800;line-height:1.1;margin:0 0 14px}.kk-home-hero p{color:#e8ddff;max-width:520px;font-size:1.05rem}
    .kk-home-hero .kk-hero-actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:22px}.kk-home-hero .kk-hero-actions a{display:inline-block;text-decoration:none;padding:12px 20px;border-radius:13px;font-weight:700;background:#fff;color:#4d2b91}.kk-home-hero .kk-hero-actions a.secondary{background:rgba(255,255,255,.13);color:#fff;border:1px solid rgba(255,255,255,.28)}
    .kk-hero-art{width:100%;max-width:360px;justify-self:center;border-radius:26px;box-shadow:0 18px 45px rgba(13,7,40,.28);border:5px solid rgba(255,255,255,.2)}
    .kk-section-head{display:flex;align-items:end;justify-content:space-between;gap:14px;margin:0 0 18px}.kk-section-head h2{font-weight:800;color:#28145d;margin:0}.kk-section-head p{color:#786b95;margin:5px 0 0}
    .kk-feature-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px;padding-bottom:34px}.kk-feature-card{background:#fff;border:1px solid #ece5fa;border-radius:22px;padding:14px;box-shadow:0 8px 24px rgba(59,36,112,.07);transition:transform .2s,box-shadow .2s}.kk-feature-card:hover{transform:translateY(-5px);box-shadow:0 16px 32px rgba(59,36,112,.14)}
    .kk-feature-art{height:150px;border-radius:16px;background:linear-gradient(145deg,#f0eaff,#ded1ff);display:flex;align-items:center;justify-content:center;overflow:hidden;margin-bottom:14px}.kk-feature-art img{width:100%;height:100%;object-fit:cover}.kk-feature-code{display:inline-flex;align-items:center;gap:8px;font-size:.78rem;font-weight:800;letter-spacing:.04em;color:#5834a0;background:#f2edff;border-radius:999px;padding:6px 10px;margin-bottom:10px}.kk-feature-code img{width:22px;height:22px;border-radius:7px;object-fit:cover}.kk-feature-card h3{font-size:1.08rem;font-weight:800;color:#25134f;margin:0 0 7px}.kk-feature-card p{font-size:.9rem;color:#756b89;min-height:48px;margin:0 0 14px}.kk-feature-card a{color:#623db0;text-decoration:none;font-weight:800;font-size:.9rem}.kk-feature-card a:hover{color:#32156f}
    @media(max-width:900px){.kk-feature-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.kk-home-hero{grid-template-columns:1fr}.kk-hero-art{max-width:280px}}
    @media(max-width:560px){.kk-feature-grid{grid-template-columns:1fr}.kk-home-hero{padding:30px 22px}.kk-section-head{align-items:start;flex-direction:column}.kk-feature-art{height:180px}}
</style>

<section class="kk-home-hero">
    <div>
        <div class="small fw-bold text-uppercase mb-2" style="letter-spacing:.16em;color:#d7c6ff">Learning Management</div>
        <h1>Belajar lebih terarah bersama KursusKu.</h1>
        <p>Temukan kelas yang sesuai dengan tujuanmu, pelajari materi pilihan, dan kembangkan kemampuanmu selangkah demi selangkah.</p>
        <div class="kk-hero-actions">
            <a href="{{ route('enrollments.create') }}">Jelajahi &amp; Daftar →</a>
            <a class="secondary" href="#kursus-unggulan">Lihat kursus unggulan</a>
        </div>
    </div>
    <img class="kk-hero-art" src="{{ asset('images/hero-kursus.png') }}" alt="Ilustrasi belajar KursusKu" onerror="this.style.display='none'">
</section>

<section id="kursus-unggulan">
    <div class="kk-section-head">
        <div><div class="small fw-bold text-uppercase" style="letter-spacing:.15em;color:#8065b5">Mulai perjalananmu</div><h2>Kursus Unggulan</h2><p>Pilih kelas yang membantumu melangkah lebih jauh.</p></div>
    </div>
    <div class="kk-feature-grid">
        @foreach ($featured as $course)
            <article class="kk-feature-card">
                <div class="kk-feature-art"><img src="{{ asset($course['icon']) }}" alt="Ilustrasi {{ $course['name'] }}"></div>
                <span class="kk-feature-code"><img src="{{ asset($course['icon']) }}" alt="">{{ $course['code'] }}</span>
                <h3>{{ $course['name'] }}</h3>
                <p>{{ $course['description'] }}</p>
                <a href="{{ route('enrollments.create') }}">Daftar kelas&nbsp; →</a>
            </article>
        @endforeach
    </div>
</section>
@endsection
