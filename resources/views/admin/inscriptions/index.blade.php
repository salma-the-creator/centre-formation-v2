@extends('layouts.espace')

@section('title', 'Inscriptions')

@section('content')
    <h1>Inscriptions</h1>

    <p><a href="{{ route('admin.inscriptions.create') }}">+ Nouvelle inscription</a></p>

    <form method="GET" action="{{ route('admin.inscriptions.index') }}">
        <input type="search" name="recherche" value="{{ $recherche }}" placeholder="Étudiant ou matricule">

        <select name="formation">
            <option value="">Toutes les formations</option>
            @foreach ($formations as $f)
                <option value="{{ $f->id }}" @selected($formationId === $f->id)>{{ $f->code }} — {{ $f->intitule }}</option>
            @endforeach
        </select>

        <select name="statut">
            <option value="">Tous les statuts</option>
            @foreach (\App\Models\Inscription::LIBELLES_STATUT as $valeur => $libelle)
                <option value="{{ $valeur }}" @selected($statut === $valeur)>{{ $libelle }}</option>
            @endforeach
        </select>

        <button type="submit">Filtrer</button>
        @if ($recherche !== '' || $statut || $formationId)
            <a href="{{ route('admin.inscriptions.index') }}">Effacer</a>
        @endif
    </form>

    <table border="1" cellpadding="6" style="border-collapse: collapse; margin-top: 1rem; width: 100%;">
        <thead>
            <tr>
                <th>Date</th>
                <th>Étudiant</th>
                <th>Formation</th>
                <th>Groupe</th>
                <th>Montant convenu</th>
                <th>Statut</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($inscriptions as $inscription)
                <tr>
                    <td>{{ $inscription->date_inscription->format('d/m/Y') }}</td>
                    <td>{{ $inscription->etudiant->matricule }} — {{ $inscription->etudiant->nom_complet }}</td>
                    <td>{{ $inscription->groupe->formation->code }}</td>
                    <td>{{ $inscription->groupe->nom }}</td>
                    <td>{{ number_format($inscription->montant_convenu, 2, ',', ' ') }} DH</td>
                    <td>{{ $inscription->statut_libelle }}</td>
                    <td><a href="{{ route('admin.inscriptions.show', $inscription) }}">Voir</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Aucune inscription trouvée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $inscriptions->links('pagination::bootstrap-5') }}
@endsection
