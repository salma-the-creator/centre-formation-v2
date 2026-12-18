@extends('layouts.espace')

@section('title', 'Étudiants')

@section('content')
    <h1>Étudiants</h1>

    <p><a href="{{ route('admin.etudiants.create') }}">+ Nouvel étudiant</a></p>

    <form method="GET" action="{{ route('admin.etudiants.index') }}">
        <input type="search" name="recherche" value="{{ $recherche }}" placeholder="Nom, prénom ou matricule">

        <select name="formation">
            <option value="">Toutes les formations</option>
            @foreach ($formations as $formation)
                <option value="{{ $formation->id }}" @selected($formationId === $formation->id)>
                    {{ $formation->code }} — {{ $formation->intitule }}
                </option>
            @endforeach
        </select>

        <select name="statut">
            <option value="">Tous les statuts</option>
            @foreach (\App\Models\Etudiant::STATUTS as $s)
                <option value="{{ $s }}" @selected($statut === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>

        <button type="submit">Filtrer</button>
        @if ($recherche !== '' || $statut || $formationId)
            <a href="{{ route('admin.etudiants.index') }}">Effacer</a>
        @endif
    </form>

    <table border="1" cellpadding="6" style="border-collapse: collapse; margin-top: 1rem; width: 100%;">
        <thead>
            <tr>
                <th>Matricule</th>
                <th>Nom et prénom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($etudiants as $etudiant)
                <tr>
                    <td>{{ $etudiant->matricule }}</td>
                    <td>{{ $etudiant->nom }} {{ $etudiant->prenom }}</td>
                    <td>{{ $etudiant->user->email }}</td>
                    <td>{{ $etudiant->telephone }}</td>
                    <td>{{ ucfirst($etudiant->statut) }}</td>
                    <td>
                        <a href="{{ route('admin.etudiants.show', $etudiant) }}">Voir</a>
                        | <a href="{{ route('admin.etudiants.edit', $etudiant) }}">Modifier</a>
                        | <form method="POST" action="{{ route('admin.etudiants.destroy', $etudiant) }}" style="display: inline"
                                onsubmit="return confirm(@js('Supprimer le dossier de '.$etudiant->nom_complet.' ? (Il sera archivé s\'il a des inscriptions.)'))">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Aucun étudiant trouvé.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $etudiants->links('pagination::bootstrap-5') }}
@endsection
