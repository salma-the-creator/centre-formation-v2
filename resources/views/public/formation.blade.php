@extends('layouts.public')

@section('title', $formation->intitule)

@section('content')
    <p><a href="{{ route('catalogue') }}">← Catalogue</a></p>

    <h1>{{ $formation->intitule }}</h1>

    @if ($formation->image_url)
        <img src="{{ $formation->image_url }}" alt="{{ $formation->intitule }}" width="320">
    @endif

    <table cellpadding="4">
        <tr><th align="left">Catégorie</th><td>{{ $formation->categorie->nom }}</td></tr>
        <tr><th align="left">Niveau</th><td>{{ $formation->niveau_libelle }}</td></tr>
        <tr><th align="left">Durée</th><td>{{ $formation->duree }} heures</td></tr>
        <tr><th align="left">Prix</th><td><strong>{{ number_format($formation->prix, 2, ',', ' ') }} DH</strong></td></tr>
    </table>

    @if ($formation->description)
        <h2>Programme</h2>
        <p>{!! nl2br(e($formation->description)) !!}</p>
    @endif

    <h2>Prochains groupes</h2>

    @if ($groupes->isEmpty())
        <p>Aucun groupe ouvert pour le moment. <a href="{{ route('contact') }}">Contactez-nous</a> pour être informé des prochaines sessions.</p>
    @else
        <ul>
            @foreach ($groupes as $groupe)
                <li>
                    {{ $groupe->nom }}
                    @if ($groupe->formateur) — avec {{ $groupe->formateur->nom_complet }} @endif
                    —
                    @if ($groupe->places_restantes > 0)
                        {{ $groupe->places_restantes }} place{{ $groupe->places_restantes > 1 ? 's' : '' }} disponible{{ $groupe->places_restantes > 1 ? 's' : '' }}
                    @else
                        <strong>complet</strong>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif

    <p><a href="{{ route('contact') }}">Je suis intéressé(e) par cette formation</a></p>
@endsection
