<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Bienvenue sur le site officiel de TECHNODATA')</title>
    <meta name="description" content="TECHNODATA — consultance IT, génie logiciel, infrastructure réseaux, hébergement, matériels et formations au Bénin.">
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/technodata.css') }}" rel="stylesheet">
</head>
<body>
@php($c = config('technodata'))
<div class="topbar d-none d-md-block">
    <div class="container d-flex justify-content-between">
        <span><i class="bi bi-geo-alt me-1"></i> Cotonou, Bénin</span>
        <span>
            <a href="mailto:{{ $c['email'] }}"><i class="bi bi-envelope me-1"></i>{{ $c['email'] }}</a>
            <span class="mx-2">|</span>
            <a href="tel:+22991435555"><i class="bi bi-telephone me-1"></i>{{ $c['phones'][1] }}</a>
        </span>
    </div>
</div>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}"><img src="{{ asset('img/logo.png') }}" alt="TECHNODATA"></a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse justify-content-end" id="nav">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ $c['training_url'] }}" target="_blank" rel="noopener">Formation</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}" href="{{ route('services') }}">Service</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('achievements') ? 'active' : '' }}" href="{{ route('achievements') }}">Réalisation</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('join') ? 'active' : '' }}" href="{{ route('join') }}">Nous rejoindre</a></li>
            </ul>
        </div>
    </div>
</nav>
<div class="gradient-bar"></div>

@yield('content')

<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <img src="{{ asset('img/logo.png') }}" alt="TECHNODATA" style="height:70px;background:#fff;border-radius:10px;padding:4px 10px" class="mb-3">
                <p>{{ $c['tagline'] }} Services informatiques pour entreprises, PME et particuliers depuis 2017.</p>
                <div class="social">
                    <a href="{{ $c['social']['twitter'] }}" target="_blank" rel="noopener" aria-label="X / Twitter"><i class="bi bi-twitter-x"></i></a>
                    <a href="{{ $c['social']['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="{{ $c['social']['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="{{ $c['social']['linkedin'] }}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <h5>Liens</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home') }}">Accueil</a></li>
                    <li><a href="{{ $c['training_url'] }}" target="_blank" rel="noopener">Formation</a></li>
                    <li><a href="{{ route('services') }}">Service</a></li>
                    <li><a href="{{ route('team') }}">Équipe</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                    <li><a href="{{ route('join') }}">Nous rejoindre</a></li>
                </ul>
            </div>
            <div class="col-lg-5">
                <h5>Nous contacter</h5>
                <p class="mb-1"><i class="bi bi-geo-alt me-2"></i>{{ $c['address'] }}</p>
                <p class="mb-1"><i class="bi bi-telephone me-2"></i>{{ $c['phones'][1] }} / {{ $c['phones'][0] }}</p>
                <p><i class="bi bi-envelope me-2"></i>{{ $c['email'] }}</p>
                <h5 class="mt-4">Newsletter</h5>
                <form class="input-group" onsubmit="event.preventDefault();this.querySelector('input').value='';alert('Merci pour votre inscription !')">
                    <input type="email" class="form-control" placeholder="Votre e-mail" required>
                    <button class="btn btn-td">S'abonner</button>
                </form>
            </div>
        </div>
        <div class="copy text-center">© {{ date('Y') }} Copyright <strong>TECHNODATA</strong>. Tous droits réservés.</div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
