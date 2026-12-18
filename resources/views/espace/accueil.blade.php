{{-- Page temporaire : chaque tableau de bord sera remplacé par son vrai contrôleur. --}}
@extends('layouts.espace')

@section('title', $titre)

@section('content')
    <h1>{{ $titre }}</h1>
    <p>Bienvenue, {{ auth()->user()->name }}.</p>
@endsection
