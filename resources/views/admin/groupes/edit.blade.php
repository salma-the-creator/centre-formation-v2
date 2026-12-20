@extends('layouts.espace')

@section('title', 'Modifier le groupe')

@section('content')
<h1>Modifier le groupe : {{ $groupe->nom }}</h1>

<form action="{{ route('admin.groupes.update', $groupe) }}" method="POST">
    @csrf
    @method('PUT')
    @include('admin.groupes._form', ['bouton' => 'Enregistrer les modifications'])
</form>
@endsection
