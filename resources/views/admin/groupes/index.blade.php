@extends('layouts.espace')

@section('title', 'Gestion des groupes')

@section('content')
<div class="page-header">
    <div>
        <h1>Gestion des groupes</h1>
        <p>Consultez et gérez les groupes de formation.</p>
    </div>
    <a href="{{ route('admin.groupes.create') }}" class="btn btn-primary">
        + Nouveau groupe
    </a>
</div>

<form method="GET" action="{{ route('admin.groupes.index') }}" class="filter-form">
    <input
        type="text"
        name="recherche"
        value="{{ $recherche }}"
        placeholder="Rechercher un groupe ou une formation..."
    >

    <select name="statut">
        <option value="">Tous les statuts</option>
        @foreach($statuts as $valeur => $libelle)
            <option value="{{ $valeur }}" @selected($statut === $valeur)>
                {{ $libelle }}
            </option>
        @endforeach
    </select>

    <button type="submit" class="btn btn-primary">Filtrer</button>
    <a href="{{ route('admin.groupes.index') }}" class="btn">Réinitialiser</a>
</form>

<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>Groupe</th>
                <th>Formation</th>
                <th>Formateur</th>
                <th>Période</th>
                <th>Places</th>
                <th>Séances</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($groupes as $groupe)
                <tr>
                    <td>{{ $groupe->nom }}</td>
                    <td>
                        {{ $groupe->formation->code ?? '-' }}
                        - {{ $groupe->formation->intitule ?? '' }}
                    </td>
                    <td>{{ $groupe->formateur->nom_complet ?? '-' }}</td>
                    <td>
                        {{ $groupe->date_debut->format('d/m/Y') }}
                        au
                        {{ $groupe->date_fin->format('d/m/Y') }}
                    </td>
                    <td>
                        {{ $groupe->placesLibres() }} / {{ $groupe->capacite }}
                    </td>
                    <td>{{ $groupe->seances_count }}</td>
                    <td>
                        {{ $statuts[$groupe->statut] ?? $groupe->statut }}
                    </td>
                    <td>
                        <a href="{{ route('admin.groupes.show', $groupe) }}">Voir</a>
                        |
                        <a href="{{ route('admin.groupes.edit', $groupe) }}">Modifier</a>
                        |
                        <form
                            action="{{ route('admin.groupes.destroy', $groupe) }}"
                            method="POST"
                            style="display:inline"
                            onsubmit="return confirm('Confirmer la suppression de ce groupe ?')"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Aucun groupe trouvé.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $groupes->links() }}
@endsection
