@extends('layouts.espace')

@section('title', 'Gestion des salles')

@section('content')
<div class="page-header">
    <div>
        <h1>Gestion des salles</h1>
        <p>Consultez et gérez les salles du centre de formation.</p>
    </div>
    <a href="{{ route('admin.salles.create') }}" class="btn btn-primary">
        + Nouvelle salle
    </a>
</div>

<form method="GET" action="{{ route('admin.salles.index') }}" class="filter-form">
    <input
        type="text"
        name="recherche"
        value="{{ $recherche }}"
        placeholder="Rechercher une salle..."
    >

    <select name="type">
        <option value="">Tous les types</option>
        @foreach($types as $valeur => $libelle)
            <option value="{{ $valeur }}" @selected($type === $valeur)>
                {{ $libelle }}
            </option>
        @endforeach
    </select>

    <select name="statut">
        <option value="">Tous les statuts</option>
        @foreach($statuts as $valeur => $libelle)
            <option value="{{ $valeur }}" @selected($statut === $valeur)>
                {{ $libelle }}
            </option>
        @endforeach
    </select>

    <button type="submit" class="btn btn-primary">Filtrer</button>
    <a href="{{ route('admin.salles.index') }}" class="btn">Réinitialiser</a>
</form>

<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Capacité</th>
                <th>Type</th>
                <th>Équipements</th>
                <th>Séances</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($salles as $salle)
                <tr>
                    <td>{{ $salle->nom }}</td>
                    <td>{{ $salle->capacite }} personnes</td>
                    <td>{{ $types[$salle->type] ?? $salle->type }}</td>
                    <td>
                        {{ is_array($salle->equipements)
                            ? implode(', ', $salle->equipements)
                            : ($salle->equipements ?? '-') }}
                    </td>
                    <td>{{ $salle->seances_count }}</td>
                    <td>{{ $statuts[$salle->statut] ?? $salle->statut }}</td>
                    <td>
                        <a href="{{ route('admin.salles.show', $salle) }}">Voir</a>
                        |
                        <a href="{{ route('admin.salles.edit', $salle) }}">Modifier</a>
                        |
                        <form
                            action="{{ route('admin.salles.destroy', $salle) }}"
                            method="POST"
                            style="display:inline"
                            onsubmit="return confirm('Confirmer la suppression de cette salle ?')"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Aucune salle trouvée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $salles->links() }}
@endsection
