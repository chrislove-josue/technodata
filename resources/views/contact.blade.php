@extends('layouts.app')
@section('title', 'Nous Contacter')
@section('content')
@php($c = config('technodata'))
@include('partials.page-hero', ['img' => 'contact.jpg', 'title' => 'Nous contacter'])
<section class="section">
    <div class="container">
        <div class="section-title"><h2>Contactez-nous</h2></div>
        <div class="row g-5">
            <div class="col-lg-5">
                <div class="d-flex gap-3 mb-4"><span class="icon-circle flex-shrink-0"><i class="bi bi-geo-alt"></i></span><div><h3 class="h5">Adresse</h3><p class="mb-0">{{ $c['address'] }}</p></div></div>
                <div class="d-flex gap-3 mb-4"><span class="icon-circle flex-shrink-0"><i class="bi bi-telephone"></i></span><div><h3 class="h5">Téléphone</h3>@foreach ($c['phones'] as $p)<p class="mb-0">{{ $p }}</p>@endforeach</div></div>
                <div class="d-flex gap-3"><span class="icon-circle flex-shrink-0"><i class="bi bi-envelope"></i></span><div><h3 class="h5">Email</h3><p class="mb-0">{{ $c['email'] }}</p></div></div>
            </div>
            <div class="col-lg-7">
                @include('partials.flash')
                <form method="POST" action="{{ route('contact.send') }}" class="card card-td p-4">
                    @csrf
                    @foreach ([['name','Nom et Prénom','text'],['email','Email','email'],['subject','Objet','text']] as [$f,$l,$t])
                        <div class="mb-3">
                            <label class="form-label" for="{{ $f }}">{{ $l }}</label>
                            <input id="{{ $f }}" type="{{ $t }}" name="{{ $f }}" value="{{ old($f) }}" class="form-control @error($f) is-invalid @enderror">
                            @error($f)<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    @endforeach
                    <div class="mb-3">
                        <label class="form-label" for="message">Message</label>
                        <textarea id="message" name="message" rows="5" class="form-control @error('message') is-invalid @enderror">{{ old('message') }}</textarea>
                        @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="reset" class="btn btn-td-outline">Annuler</button>
                        <button class="btn btn-td">Envoyer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
