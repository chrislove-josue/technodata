@extends('layouts.app')
@section('title', 'Nous Rejoindre')
@section('content')
@include('partials.page-hero', ['img' => 'experience3.jpg', 'title' => 'Nous Rejoindre'])
<section class="section">
    <div class="container" style="max-width:860px">
        <div class="section-title"><h2>Rejoignez Notre Équipe Innovante !</h2></div>
        <p class="text-center mb-5">Créé en 2017, <strong>TECHNODATA</strong> est une entreprise de services numériques qui s'inscrit aujourd'hui comme un pilier du développement du numérique au Bénin et dans la sous-région. Nos domaines d'intervention : la transformation digitale, le développement de solutions innovantes en génie logiciel, la cybersécurité, l'infrastructure réseaux informatiques et télécoms, les services cloud, le conseil, et les formations professionnelles en informatique.</p>
        <h3 class="h4 text-center mb-4">Déposez votre candidature et rejoignez-nous !</h3>
        @include('partials.flash')
        <form method="POST" action="{{ route('join.send') }}" enctype="multipart/form-data" class="card card-td p-4">
            @csrf
            <div class="mb-3">
                <label class="form-label" for="name">Nom et Prénom(s)</label>
                <input id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="subject">Objet</label>
                <select id="subject" name="subject" class="form-select @error('subject') is-invalid @enderror">
                    <option value="">Choisir l'objet</option>
                    @foreach ($subjects as $s)<option @selected(old('subject') === $s)>{{ $s }}</option>@endforeach
                </select>
                @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="motivation">Motivation</label>
                <textarea id="motivation" name="motivation" rows="5" class="form-control @error('motivation') is-invalid @enderror">{{ old('motivation') }}</textarea>
                @error('motivation')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="cv">Ajoutez votre CV (PDF, DOC, DOCX — 5 Mo max)</label>
                <input id="cv" type="file" name="cv" accept=".pdf,.doc,.docx" class="form-control @error('cv') is-invalid @enderror">
                @error('cv')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button class="btn btn-td align-self-start">Envoyer</button>
        </form>
    </div>
</section>
@endsection
