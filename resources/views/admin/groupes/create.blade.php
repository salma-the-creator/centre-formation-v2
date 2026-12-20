@extends('layouts.espace')

@section('title', 'Nouveau groupe')

@section('content')
<h1>Créer un groupe</h1>

<form action="{{ route('admin.groupes.store') }}" method="POST">
    @csrf
    @include('admin.groupes._form', ['bouton' => 'Créer le groupe'])
</form>
@endsection
