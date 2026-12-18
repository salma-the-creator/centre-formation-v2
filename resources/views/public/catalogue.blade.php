@extends('layouts.public')

@section('title', 'Catalogue des formations')

@section('content')
    <h1>Catalogue des formations</h1>

    <form method="GET" action="{{ route('catalogue') }}">
        <input type="search" name="recherche" value="{{ $recherche }}" placeholder="Rechercher une formation">

        <select name="categorie">
            <option value="">Toutes les catégories</option>
            @foreach ($categories as $categorie)
                <option value="{{ $categorie->id }}" @selected($categorieId === $categorie->id)>{{ $categorie->nom }}</option>
            @endforeach
        </select>

        <button type="submit">Rechercher</button>
        @if ($recherche !== '' || $categorieId)
            <a href="{{ route('catalogue') }}">Effacer</a>
        @endif
    </form>

    <p>{{ $formations->total() }} formation{{ $formations->total() > 1 ? 's' : '' }}</p>

    @forelse ($formations as $formation)
        @include('public._carte-formation')
    @empty
        <p>Aucune formation ne correspond à votre recherche.</p>
    @endforelse

    {{ $formations->links('pagination::bootstrap-5') }}
@endsection
