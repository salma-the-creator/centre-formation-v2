@extends('layouts.espace')

@section('title', 'Détail du groupe')

@section('content')
<h1>Détail du groupe {{ $groupe->nom }}</h1>

<div class="card">
    <p><strong>Nom :</strong> {{ $groupe->nom }}</p>
    <p><strong>Formation :</strong>
        {{ $groupe->formation->code }} - {{ $groupe->formation->intitule }}
    </p>
    <p><strong>Formateur :</strong> {{ $groupe->formateur->nom_complet }}</p>
    <p><strong>Date de début :</strong> {{ $groupe->date_debut->format('d/m/Y') }}</p>
    <p><strong>Date de fin :</strong> {{ $groupe->date_fin->format('d/m/Y') }}</p>
    <p><strong>Capacité :</strong> {{ $groupe->capacite }}</p>
    <p><strong>Places libres :</strong> {{ $groupe->placesLibres() }}</p>
    <p><strong>Inscriptions :</strong> {{ $groupe->inscriptions_count }}</p>
    <p><strong>Séances :</strong> {{ $groupe->seances_count }}</p>
    <p><strong>Statut :</strong> {{ $groupe->statut }}</p>
</div>

<a href="{{ route('admin.groupes.edit', $groupe) }}" class="btn btn-primary">
    Modifier
</a>
<a href="{{ route('admin.groupes.index') }}" class="btn">
    Retour à la liste
</a>
@endsection
