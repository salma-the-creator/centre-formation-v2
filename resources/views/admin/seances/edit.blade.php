
@extends('layouts.espace')

@section('title', 'Modifier une séance')

@section('content')
<h1>Modifier la séance</h1>

<div class="card">
    <form method="POST" action="{{ route('admin.seances.update', $seance) }}">
        @csrf
        @method('PUT')

        @include('admin.seances._form')

        <button type="submit" class="btn btn-primary">
            Enregistrer les modifications
        </button>

        <a href="{{ route('admin.seances.show', $seance) }}" class="btn">
            Annuler
        </a>
    </form>
</div>
@endsection
