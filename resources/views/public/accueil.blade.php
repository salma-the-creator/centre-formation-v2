@extends('layouts.public')

@section('title', 'Accueil')

@section('content')
    <section>
        <h1>Bienvenue au {{ config('app.name') }}</h1>
        <p>
            Des formations courtes et pratiques, encadrées par des formateurs expérimentés,
            en petits groupes et avec un suivi personnalisé.
        </p>
        <p>
            <a href="{{ route('catalogue') }}">Voir toutes les formations</a>
            | <a href="{{ route('contact') }}">Nous contacter</a>
        </p>
    </section>

    @if ($categories->isNotEmpty())
        <section>
            <h2>Nos domaines</h2>
            <ul>
                @foreach ($categories as $categorie)
                    <li>
                        <a href="{{ route('catalogue', ['categorie' => $categorie->id]) }}">{{ $categorie->nom }}</a>
                        ({{ $categorie->formations_count }} formation{{ $categorie->formations_count > 1 ? 's' : '' }})
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <section>
        <h2>Dernières formations</h2>

        @forelse ($formations as $formation)
            @include('public._carte-formation')
        @empty
            <p>Aucune formation n'est proposée pour le moment.</p>
        @endforelse
    </section>
@endsection
