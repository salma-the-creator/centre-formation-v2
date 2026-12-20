
@extends('layouts.espace')

@section('title', 'Nouvelle séance')

@section('content')
<h1>Planifier une nouvelle séance</h1>

<div class="card">
    <form method="POST" action="{{ route('admin.seances.store') }}">
        @csrf

        @include('admin.seances._form')

        <button type="submit" class="btn btn-primary">
            Enregistrer la séance
        </button>

        <a href="{{ route('admin.seances.index') }}" class="btn">
            Annuler
        </a>
    </form>
</div>
@endsection
