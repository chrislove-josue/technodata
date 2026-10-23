@extends('layouts.app')
@section('content')
@php($c = config('technodata'))

{{-- Carrousel --}}
<div id="introCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
    <div class="carousel-inner">
        @foreach ($c['slides'] as $i => $s)
            <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                <div class="hero-slide fallback-bg" style="background-image: url('{{ asset('img/' . $s['img']) }}'), var(--td-gradient);">
                    <div class="container">
                        <h1>{{ $s['title'] }}</h1>
                        <p>{{ $s['text'] }}</p>
                        <a href="{{ route('services') }}" class="btn btn-light rounded-pill px-4 fw-semibold text-primary">Nos services</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <button class="carousel-control-prev" data-bs-target="#introCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
    <button class="carousel-control-next" data-bs-target="#introCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
</div>

{{-- À propos --}}
<section class="section">
    <div class="container">
        <div class="section-title"><h2>À propos</h2></div>
        <p class="lead text-center mx-auto" style="max-width:920px;font-size:1.05rem">{!! $c['about'] !!}</p>
    </div>
</section>

{{-- Mission / Valeurs / Vision --}}
<section class="section section-soft">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card card-td">
                    <img class="card-top-img" src="{{ asset('img/img-mission.jpg') }}" alt="">
                    <div class="card-body p-4"><h3 class="h4 text-gradient">Notre Mission</h3><p class="mb-0">{{ $c['mission'] }}</p></div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card card-td">
                    <img class="card-top-img" src="{{ asset('img/img-strategie.jpg') }}" alt="">
                    <div class="card-body p-4">
                        <h3 class="h4 text-gradient">Nos Valeurs</h3>
                        @foreach ($c['values'] as $k => $v)
                            <p class="mb-2"><strong>{{ $k }}</strong> — {{ $v }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card card-td">
                    <img class="card-top-img" src="{{ asset('img/img-objectif.jpg') }}" alt="">
                    <div class="card-body p-4"><h3 class="h4 text-gradient">Notre Vision</h3><p class="mb-0">{{ $c['vision'] }}</p></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Services --}}
<section class="section">
    <div class="container">
        <div class="section-title"><h2>Services</h2></div>
        <div class="row g-4">
            @foreach ($c['home_services'] as [$title, $icon, $link])
                @php($href = str_starts_with($link, 'route:') ? route(substr($link, 6)) : $link)
                <div class="col-6 col-lg-4">
                    <a class="service-tile" href="{{ $href }}" @if(!str_starts_with($link, 'route:')) target="_blank" rel="noopener" @endif>
                        <span class="icon-circle"><i class="bi {{ $icon }}"></i></span>
                        <h4>{{ $title }}</h4>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Urgence --}}
<section class="cta">
    <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 text-center text-md-start">
        <div>
            <h3 class="mb-1">Besoin d'un service en urgence ?</h3>
            <p class="mb-0 fs-5">(229) 21-33-57-30 / 01 91-43-55-55</p>
        </div>
        <a href="tel:+2290191435555" class="btn"><i class="bi bi-telephone-fill me-2"></i>Appelez maintenant</a>
    </div>
</section>

{{-- Stats --}}
<section class="section stats">
    <div class="container">
        <div class="section-title"><h2 class="text-white">Statistiques réussies à notre sujet</h2><p class="text-white-50">Ce que nous avons accompli jusqu'à présent</p></div>
        <div class="row text-center g-4">
            @foreach ($c['stats'] as [$n, $label])
                <div class="col-6 col-md-3"><div class="stat-num">{{ $n }}</div><div class="stat-label">{{ $label }}</div></div>
            @endforeach
        </div>
    </div>
</section>

{{-- Portfolio --}}
<section class="section">
    <div class="container">
        <div class="section-title"><h2>Notre Portfolio</h2></div>
        @include('partials.portfolio')
        <div class="text-center mt-4"><a href="{{ route('achievements') }}" class="btn btn-td-outline">Voir plus</a></div>
    </div>
</section>

{{-- Clients --}}
<section class="section section-soft">
    <div class="container">
        <div class="section-title"><h2>Ils nous ont fait confiance</h2></div>
        <div class="row g-4 align-items-center">
            @foreach ($c['clients'] as $logo)
                <div class="col-4 col-md-3 col-lg-2"><img class="client-logo" src="{{ asset('img/clients/' . $logo) }}" alt="{{ pathinfo($logo, PATHINFO_FILENAME) }}"></div>
            @endforeach
        </div>
    </div>
</section>

{{-- Témoignages --}}
<section class="section">
    <div class="container">
        <div class="section-title"><h2>Témoignages</h2></div>
        <div class="row g-4">
            @foreach ($c['testimonials'] as [$name, $role, $text])
                <div class="col-md-6 col-lg-4">
                    <div class="testimonial">
                        <p class="fst-italic"><i class="bi bi-quote fs-3 text-primary"></i> {{ $text }}</p>
                        <div class="d-flex align-items-center gap-3 mt-3">
                            <span class="avatar">{{ collect(explode(' ', $name))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('') }}</span>
                            <div><h3 class="h6 mb-0">{{ $name }}</h3><small class="text-muted">{{ $role }}</small></div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
