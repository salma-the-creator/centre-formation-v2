@extends('layouts.espace')

@section('title', 'Emploi du temps')

@section('content')
    <h1>Mon emploi du temps</h1>

    @if (! $disponible)
        <p><em>L'emploi du temps sera bientôt disponible.</em></p>
    @else
        <p>
            @if ($avenir)
                <strong>Séances à venir</strong> | <a href="{{ route('etudiant.emploi-du-temps', ['periode' => 'passees']) }}">Séances passées</a>
            @else
                <a href="{{ route('etudiant.emploi-du-temps') }}">Séances à venir</a> | <strong>Séances passées</strong>
            @endif
        </p>

        @forelse ($seancesParJour as $jour => $seances)
            <h2>{{ \Illuminate\Support\Carbon::parse($jour)->translatedFormat('l d F Y') }}</h2>
            <table border="1" cellpadding="6" style="border-collapse: collapse; width: 100%;">
                <thead>
                    <tr><th>Horaire</th><th>Formation</th><th>Groupe</th><th>Salle</th><th>Contenu</th></tr>
                </thead>
                <tbody>
                    @foreach ($seances as $seance)
                        <tr>
                            <td>{{ substr($seance->heure_debut, 0, 5) }}–{{ substr($seance->heure_fin, 0, 5) }}</td>
                            <td>{{ $seance->groupe->formation->intitule }}</td>
                            <td>{{ $seance->groupe->nom }}</td>
                            <td>{{ $seance->salle?->nom ?? '—' }}</td>
                            <td>{{ $seance->contenu ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @empty
            <p>Aucune séance {{ $avenir ? 'prévue' : 'passée' }}.</p>
        @endforelse
    @endif
@endsection
