
@extends('layouts.espace')

@section('title', 'Détail de la séance')

@section('content')
<h1>Détail de la séance</h1>

<div class="card">
    <p>
        <strong>Groupe :</strong>
        {{ $seance->groupe->nom }}
    </p>

    <p>
        <strong>Formation :</strong>
        {{ $seance->groupe->formation->code ?? '-' }}
        - {{ $seance->groupe->formation->intitule ?? '' }}
    </p>

    <p>
        <strong>Formateur :</strong>
        {{ $seance->groupe->formateur->nom_complet ?? '-' }}
    </p>

    <p>
        <strong>Salle :</strong>
        {{ $seance->salle->nom }}
    </p>

    <p>
        <strong>Date :</strong>
        {{ $seance->date->format('d/m/Y') }}
    </p>

    <p>
        <strong>Heure de début :</strong>
        {{ substr((string) $seance->heure_debut, 0, 5) }}
    </p>

    <p>
        <strong>Heure de fin :</strong>
        {{ substr((string) $seance->heure_fin, 0, 5) }}
    </p>

    <p>
        <strong>Contenu :</strong>
        {{ $seance->contenu ?: 'Non renseigné' }}
    </p>

    <p>
        <strong>Statut :</strong>
        {{ [
            'planifiee' => 'Planifiée',
            'realisee' => 'Réalisée',
            'annulee' => 'Annulée'
        ][$seance->statut] ?? $seance->statut }}
    </p>
</div>

<a href="{{ route('admin.seances.edit', $seance) }}" class="btn btn-primary">
    Modifier
</a>

<a href="{{ route('admin.seances.index') }}" class="btn">
    Retour à la liste
</a>
@endsection
