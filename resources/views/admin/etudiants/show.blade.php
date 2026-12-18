@extends('layouts.espace')

@section('title', $etudiant->nom_complet)

@section('content')
    <h1>{{ $etudiant->nom_complet }} <small>({{ $etudiant->matricule }})</small></h1>

    @if ($etudiant->photo_url)
        <img src="{{ $etudiant->photo_url }}" alt="Photo de {{ $etudiant->nom_complet }}" width="120">
    @endif

    <table cellpadding="4">
        <tr><th align="left">Statut</th><td>{{ ucfirst($etudiant->statut) }}</td></tr>
        <tr><th align="left">Date de naissance</th><td>{{ $etudiant->date_naissance->format('d/m/Y') }}</td></tr>
        <tr><th align="left">Sexe</th><td>{{ ['F' => 'Féminin', 'M' => 'Masculin'][$etudiant->sexe] ?? '—' }}</td></tr>
        <tr><th align="left">CIN</th><td>{{ $etudiant->cin ?? '—' }}</td></tr>
        <tr><th align="left">Email</th><td>{{ $etudiant->user->email }}</td></tr>
        <tr><th align="left">Téléphone</th><td>{{ $etudiant->telephone }}</td></tr>
        <tr><th align="left">Adresse</th><td>{{ $etudiant->adresse ?? '—' }}</td></tr>
        <tr><th align="left">Date d'inscription</th><td>{{ $etudiant->date_inscription->format('d/m/Y') }}</td></tr>
    </table>

    <h2>Inscriptions ({{ $etudiant->inscriptions->count() }})</h2>

    @if ($etudiant->inscriptions->isEmpty())
        <p>Aucune inscription pour le moment.</p>
    @else
        <table border="1" cellpadding="6" style="border-collapse: collapse;">
            <thead>
                <tr><th>Date</th><th>Formation</th><th>Groupe</th><th>Montant convenu</th><th>Statut</th></tr>
            </thead>
            <tbody>
                @foreach ($etudiant->inscriptions as $inscription)
                    <tr>
                        <td>{{ $inscription->date_inscription->format('d/m/Y') }}</td>
                        <td>{{ $inscription->groupe->formation->intitule }}</td>
                        <td>{{ $inscription->groupe->nom }}</td>
                        <td>{{ number_format($inscription->montant_convenu, 2, ',', ' ') }} DH</td>
                        <td>{{ str_replace('_', ' ', $inscription->statut) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <p>
        <a href="{{ route('admin.etudiants.edit', $etudiant) }}">Modifier</a>
        | <a href="{{ route('admin.etudiants.index') }}">Retour à la liste</a>
    </p>
@endsection
