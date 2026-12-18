@extends('layouts.espace')

@section('title', 'Modifier un formateur')

@section('content')
    <h1>Modifier {{ $formateur->nom_complet }}</h1>

    <form method="POST" action="{{ route('admin.formateurs.update', $formateur) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.formateurs._form')

        <p><small><span style="color: red">*</span> champ obligatoire.
            Le mot de passe se réinitialise depuis <a href="{{ route('admin.comptes.edit', $formateur->user) }}">le compte</a>.</small></p>

        <button type="submit">Enregistrer</button>
        <a href="{{ route('admin.formateurs.show', $formateur) }}">Annuler</a>
    </form>
@endsection
