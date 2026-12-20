
@extends('layouts.espace')

@section('title', 'Gestion des séances')

@section('content')
<div class="page-header">
    <div>
        <h1>Gestion des séances</h1>
        <p>Consultez et gérez le planning des séances.</p>
    </div>
    <a href="{{ route('admin.seances.create') }}" class="btn btn-primary">
        + Nouvelle séance
    </a>
</div>

<form method="GET" action="{{ route('admin.seances.index') }}" class="filter-form">
    <input
        type="date"
        name="date"
        value="{{ request('date') }}"
    >

    <select name="groupe_id">
        <option value="">Tous les groupes</option>
        @foreach($groupes as $groupe)
            <option value="{{ $groupe->id }}"
                @selected((string) request('groupe_id') === (string) $groupe->id)>
                {{ $groupe->nom }}
            </option>
        @endforeach
    </select>

    <select name="statut">
        <option value="">Tous les statuts</option>
        @foreach($statuts as $valeur => $libelle)
            <option value="{{ $valeur }}"
                @selected(request('statut') === $valeur)>
                {{ $libelle }}
            </option>
        @endforeach
    </select>

    <button type="submit" class="btn btn-primary">Filtrer</button>
    <a href="{{ route('admin.seances.index') }}" class="btn">Réinitialiser</a>
</form>

<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Horaire</th>
                <th>Groupe</th>
                <th>Formation</th>
                <th>Formateur</th>
                <th>Salle</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($seances as $seance)
                <tr>
                    <td>{{ $seance->date->format('d/m/Y') }}</td>

                    <td>
                        {{ substr((string) $seance->heure_debut, 0, 5) }}
                        -
                        {{ substr((string) $seance->heure_fin, 0, 5) }}
                    </td>

                    <td>{{ $seance->groupe->nom }}</td>

                    <td>
                        {{ $seance->groupe->formation->code ?? '-' }}
                        -
                        {{ $seance->groupe->formation->intitule ?? '' }}
                    </td>

                    <td>{{ $seance->groupe->formateur->nom_complet ?? '-' }}</td>

                    <td>{{ $seance->salle->nom }}</td>

                    <td>
                        {{ $statuts[$seance->statut] ?? $seance->statut }}
                    </td>

                    <td>
                        <a href="{{ route('admin.seances.show', $seance) }}">Voir</a>
                        |
                        <a href="{{ route('admin.seances.edit', $seance) }}">Modifier</a>
                        |
                        <form
                            action="{{ route('admin.seances.destroy', $seance) }}"
                            method="POST"
                            style="display:inline"
                            onsubmit="return confirm('Confirmer la suppression de cette séance ?')"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Aucune séance trouvée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $seances->links() }}
@endsection
