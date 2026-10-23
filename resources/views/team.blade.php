@extends('layouts.app')
@section('title', 'Notre équipe')
@section('content')
@include('partials.page-hero', ['img' => 'Group.jpg', 'title' => 'Notre équipe'])
<section class="section">
    <div class="container">
        <div class="section-title"><h2>Équipe</h2></div>
        <div class="row g-4 justify-content-center">
            @foreach (config('technodata.team') as [$name, $role])
                <div class="col-sm-6 col-lg-3">
                    <div class="card card-td team-card">
                        <span class="avatar mx-auto">{{ collect(explode(' ', $name))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('') }}</span>
                        <h3 class="h5">{{ $name }}</h3>
                        <p class="text-muted mb-0">{{ $role }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
