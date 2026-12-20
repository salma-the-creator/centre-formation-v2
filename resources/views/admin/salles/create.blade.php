@extends('layouts.espace')

@section('title', 'Nouvelle salle')

@section('content')
<h1>Créer une salle</h1>

<form action="{{ route('admin.salles.store') }}" method="POST">
    @csrf
    @include('admin.salles._form', ['bouton' => 'Créer la salle'])
</form>
@endsection
