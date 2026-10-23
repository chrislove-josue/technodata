@extends('layouts.app')
@section('title', 'Nos Services')
@section('content')
@include('partials.page-hero', ['img' => 'service.jpg', 'title' => 'Nos Services'])
<section class="section">
    <div class="container">
        <div class="section-title"><h2>Services</h2></div>
        <div class="row g-4">
            @foreach (config('technodata.service_details') as $s)
                <div class="col-lg-6">
                    <div class="card card-td p-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="icon-circle flex-shrink-0"><i class="bi {{ $s['icon'] }}"></i></span>
                            <h3 class="h5 mb-0 text-uppercase">{{ $s['title'] }}</h3>
                        </div>
                        @if ($s['intro'])<p>{{ $s['intro'] }}</p>@endif
                        <ul class="list-check mb-0">
                            @foreach ($s['items'] as $item)<li>{{ $item }}</li>@endforeach
                        </ul>
                        @if ($s['title'] === 'Hébergement Web et Services Cloud')
                            <a class="btn btn-td-outline mt-3 align-self-start" href="{{ config('technodata.hosting_url') }}" target="_blank" rel="noopener">Découvrir l'hébergement</a>
                        @elseif (str_starts_with($s['title'], 'Formations'))
                            <a class="btn btn-td-outline mt-3 align-self-start" href="{{ config('technodata.training_url') }}" target="_blank" rel="noopener">Plateforme de formation</a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
