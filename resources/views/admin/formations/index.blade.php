@extends('layouts.espace')

@section('title', 'Formations')

@section('content')
    <h1>Formations</h1>

    <p><a href="{{ route('admin.formations.create') }}">+ Nouvelle formation</a></p>

    <form method="GET" action="{{ route('admin.formations.index') }}">
        <input type="search" name="recherche" value="{{ $recherche }}" placeholder="Code ou intitulé">

        <select name="categorie">
            <option value="">Toutes les catégories</option>
            @foreach ($categories as $categorie)
                <option value="{{ $categorie->id }}" @selected($categorieId === $categorie->id)>{{ $categorie->nom }}</option>
            @endforeach
        </select>

        <select name="etat">
            <option value="">Tous les états</option>
            @foreach ($etats as $valeur => $libelle)
                <option value="{{ $valeur }}" @selected($etat === $valeur)>{{ $libelle }}</option>
            @endforeach
        </select>

        <button type="submit">Filtrer</button>
        @if ($recherche !== '' || $categorieId || $etat)
            <a href="{{ route('admin.formations.index') }}">Effacer</a>
        @endif
    </form>

    <table border="1" cellpadding="6" style="border-collapse: collapse; margin-top: 1rem; width: 100%;">
        <thead>
            <tr>
                <th>Code</th>
                <th>Intitulé</th>
                <th>Catégorie</th>
                <th>Durée</th>
                <th>Prix</th>
                <th>Niveau</th>
                <th>État</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($formations as $formation)
                <tr>
                    <td>{{ $formation->code }}</td>
                    <td>{{ $formation->intitule }}</td>
                    <td>{{ $formation->categorie->nom }}</td>
                    <td>{{ $formation->duree }} h</td>
                    <td>{{ number_format($formation->prix, 2, ',', ' ') }} DH</td>
                    <td>{{ $formation->niveau_libelle }}</td>
                    <td>
                        @if ($formation->archivee)
                            Archivée
                        @elseif ($formation->disponible)
                            Disponible
                        @else
                            Indisponible
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.formations.show', $formation) }}">Voir</a>
                        | <a href="{{ route('admin.formations.edit', $formation) }}">Modifier</a>
                        @unless ($formation->archivee)
                            | <form method="POST" action="{{ route('admin.formations.destroy', $formation) }}" style="display: inline"
                                    onsubmit="return confirm(@js('Supprimer la formation '.$formation->code.' ? (Elle sera archivée si elle a des groupes.)'))">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Supprimer</button>
                            </form>
                        @endunless
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Aucune formation trouvée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $formations->links('pagination::bootstrap-5') }}
@endsection
