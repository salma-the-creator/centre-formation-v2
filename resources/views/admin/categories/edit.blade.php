@extends('layouts.espace')

@section('title', 'Modifier une catégorie')

@section('content')
    <h1>Modifier la catégorie « {{ $categorie->nom }} »</h1>

    <form method="POST" action="{{ route('admin.categories.update', $categorie) }}">
        @csrf
        @method('PUT')

        @include('admin.categories._form')

        <button type="submit">Enregistrer</button>
        <a href="{{ route('admin.categories.index') }}">Annuler</a>
    </form>
@endsection
