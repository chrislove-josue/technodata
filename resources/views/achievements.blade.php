@extends('layouts.app')
@section('title', 'Nos Réalisations')
@section('content')
@include('partials.page-hero', ['img' => 'achievement.jpg', 'title' => 'Nos Réalisations'])
<section class="section">
    <div class="container">
        <div class="section-title"><h2>Notre Portfolio</h2></div>
        @include('partials.portfolio')
    </div>
</section>
@endsection
