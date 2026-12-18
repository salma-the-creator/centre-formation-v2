@extends('layouts.espace')

@section('title', 'Nouvelle formation')

@section('content')
    <h1>Nouvelle formation</h1>

    @if ($categories->isEmpty())
        <p style="color: red">
            Créez d'abord une catégorie : <a href="{{ route('admin.categories.create') }}">nouvelle catégorie</a>.
        </p>
    @endif

    {{-- enctype obligatoire pour envoyer l'image --}}
    <form method="POST" action="{{ route('admin.formations.store') }}" enctype="multipart/form-data">
        @csrf

        @include('admin.formations._form')

        <button type="submit">Enregistrer</button>
        <a href="{{ route('admin.formations.index') }}">Annuler</a>
    </form>
@endsection
