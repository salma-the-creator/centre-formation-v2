@extends('layouts.espace')

@section('title', 'Nouvelle catégorie')

@section('content')
    <h1>Nouvelle catégorie</h1>

    <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf

        @include('admin.categories._form')

        <button type="submit">Enregistrer</button>
        <a href="{{ route('admin.categories.index') }}">Annuler</a>
    </form>
@endsection
