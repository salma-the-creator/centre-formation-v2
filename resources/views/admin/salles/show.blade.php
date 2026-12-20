@extends('layouts.espace')

@section('title', 'Détail de la salle')

@section('content')
<h1>Détail de la salle {{ $salle->nom }}</h1>

<div class="card">
    <p><strong>Nom :</strong> {{ $salle->nom }}</p>
    <p><strong>Capacité :</strong> {{ $salle->capacite }} personnes</p>
    <p><strong>Type :</strong> {{ $salle->type }}</p>

    <p><strong>Équipements :</strong>
        {{ is_array($salle->equipements)
            ? implode(', ', $salle->equipements)
            : ($salle->equipements ?? 'Non renseignés') }}
    </p>

    <p><strong>Nombre de séances :</strong> {{ $salle->seances_count }}</p>
    <p><strong>Statut :</strong> {{ $salle->statut }}</p>
</div>

<a href="{{ route('admin.salles.edit', $salle) }}" class="btn btn-primary">
    Modifier
</a>

<a href="{{ route('admin.salles.index') }}" class="btn">
    Retour à la liste
</a>
@endsection
