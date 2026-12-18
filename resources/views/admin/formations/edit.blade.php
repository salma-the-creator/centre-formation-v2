@extends('layouts.espace')

@section('title', 'Modifier une formation')

@section('content')
    <h1>Modifier la formation {{ $formation->code }}</h1>

    <form method="POST" action="{{ route('admin.formations.update', $formation) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.formations._form')

        <button type="submit">Enregistrer</button>
        <a href="{{ route('admin.formations.show', $formation) }}">Annuler</a>
    </form>
@endsection
