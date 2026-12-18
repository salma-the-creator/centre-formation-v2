@extends('layouts.espace')

@section('title', 'Formateurs')

@section('content')
    <h1>Formateurs</h1>

    <p><a href="{{ route('admin.formateurs.create') }}">+ Nouveau formateur</a></p>

    <form method="GET" action="{{ route('admin.formateurs.index') }}">
        <input type="search" name="recherche" value="{{ $recherche }}" placeholder="Nom, prénom ou spécialité">

        <select name="statut">
            <option value="">Tous les statuts</option>
            @foreach (\App\Models\Formateur::STATUTS as $s)
                <option value="{{ $s }}" @selected($statut === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>

        <button type="submit">Filtrer</button>
        @if ($recherche !== '' || $statut)
            <a href="{{ route('admin.formateurs.index') }}">Effacer</a>
        @endif
    </form>

    <table border="1" cellpadding="6" style="border-collapse: collapse; margin-top: 1rem; width: 100%;">
        <thead>
            <tr>
                <th>Nom et prénom</th>
                <th>Spécialité</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Tarif horaire</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($formateurs as $formateur)
                <tr>
                    <td>{{ $formateur->nom }} {{ $formateur->prenom }}</td>
                    <td>{{ $formateur->specialite }}</td>
                    <td>{{ $formateur->user->email }}</td>
                    <td>{{ $formateur->telephone }}</td>
                    <td>{{ number_format($formateur->tarif_horaire, 2, ',', ' ') }} DH</td>
                    <td>{{ ucfirst($formateur->statut) }}</td>
                    <td>
                        <a href="{{ route('admin.formateurs.show', $formateur) }}">Voir</a>
                        | <a href="{{ route('admin.formateurs.edit', $formateur) }}">Modifier</a>
                        | <form method="POST" action="{{ route('admin.formateurs.destroy', $formateur) }}" style="display: inline"
                                onsubmit="return confirm(@js('Supprimer '.$formateur->nom_complet.' ? (Il sera archivé s\'il a des groupes.)'))">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Aucun formateur trouvé.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $formateurs->links('pagination::bootstrap-5') }}
@endsection
