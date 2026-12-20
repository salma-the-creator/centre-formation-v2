@extends('layouts.espace')

@section('title', 'Modifier la salle')

@section('content')
<h1>Modifier la salle : {{ $salle->nom }}</h1>

<form action="{{ route('admin.salles.update', $salle) }}" method="POST">
    @csrf
    @method('PUT')
    @include('admin.salles._form', ['bouton' => 'Enregistrer les modifications'])
</form>
@endsection
