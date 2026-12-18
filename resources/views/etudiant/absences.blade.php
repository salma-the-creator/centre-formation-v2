@extends('layouts.espace')

@section('title', 'Mes absences')

@section('content')
    <h1>Mes absences</h1>

    @if (! $disponible)
        <p><em>Le suivi des absences sera bientôt disponible.</em></p>
    @else
        <p>
            Absences : <strong>{{ $nbAbsences }}</strong> (dont {{ $nbJustifiees }} justifiée{{ $nbJustifiees > 1 ? 's' : '' }})
            · Retards : <strong>{{ $nbRetards }}</strong>
        </p>

        @if ($absences->isEmpty())
            <p>Aucune absence ni retard enregistré. Bravo !</p>
        @else
            <table border="1" cellpadding="6" style="border-collapse: collapse; width: 100%;">
                <thead>
                    <tr><th>Date</th><th>Formation</th><th>Horaire</th><th>État</th><th>Observation</th></tr>
                </thead>
                <tbody>
                    @foreach ($absences as $presence)
                        <tr>
                            <td>{{ $presence->jour->format('d/m/Y') }}</td>
                            <td>{{ $presence->seance->groupe->formation->intitule }}</td>
                            <td>{{ substr($presence->seance->heure_debut, 0, 5) }}–{{ substr($presence->seance->heure_fin, 0, 5) }}</td>
                            <td>{{ $libelles[$presence->etat] ?? $presence->etat }}</td>
                            <td>{{ $presence->observation ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    @endif
@endsection
