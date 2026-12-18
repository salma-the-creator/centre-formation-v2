@extends('layouts.espace')

@section('title', 'Modifier un étudiant')

@section('content')
    <h1>Modifier {{ $etudiant->nom_complet }} ({{ $etudiant->matricule }})</h1>

    <form method="POST" action="{{ route('admin.etudiants.update', $etudiant) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.etudiants._form')

        <p><small><span style="color: red">*</span> champ obligatoire.
            Le mot de passe se réinitialise depuis <a href="{{ route('admin.comptes.edit', $etudiant->user) }}">le compte</a>.</small></p>

        <button type="submit">Enregistrer</button>
        <a href="{{ route('admin.etudiants.show', $etudiant) }}">Annuler</a>
    </form>
@endsection
