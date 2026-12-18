@extends('layouts.espace')

@section('title', $formateur->nom_complet)

@section('content')
    <h1>{{ $formateur->nom_complet }}</h1>

    @if ($formateur->photo_url)
        <img src="{{ $formateur->photo_url }}" alt="Photo de {{ $formateur->nom_complet }}" width="120">
    @endif

    <table cellpadding="4">
        <tr><th align="left">Statut</th><td>{{ ucfirst($formateur->statut) }}</td></tr>
        <tr><th align="left">Spécialité</th><td>{{ $formateur->specialite }}</td></tr>
        <tr><th align="left">Diplôme</th><td>{{ $formateur->diplome ?? '—' }}</td></tr>
        <tr><th align="left">Expérience</th><td>{{ $formateur->experience }} an(s)</td></tr>
        <tr><th align="left">Tarif horaire</th><td>{{ number_format($formateur->tarif_horaire, 2, ',', ' ') }} DH</td></tr>
        <tr><th align="left">Email</th><td>{{ $formateur->user->email }}</td></tr>
        <tr><th align="left">Téléphone</th><td>{{ $formateur->telephone }}</td></tr>
    </table>

    <h2>Groupes attribués ({{ $groupes->count() }})</h2>

    @if ($groupes->isEmpty())
        <p>Aucun groupe attribué pour le moment.</p>
    @else
        <ul>
            @foreach ($groupes as $groupe)
                <li>{{ $groupe->nom }} — {{ $groupe->formation->intitule }}</li>
            @endforeach
        </ul>
    @endif

    <p>
        <a href="{{ route('admin.formateurs.edit', $formateur) }}">Modifier</a>
        | <a href="{{ route('admin.formateurs.index') }}">Retour à la liste</a>
    </p>
@endsection
