@extends('layouts.espace')

@section('title', 'Mon espace')

@section('content')
    <h1>Bonjour {{ $etudiant->prenom }}</h1>
    <p>Matricule : <strong>{{ $etudiant->matricule }}</strong></p>

    <table border="1" cellpadding="8" style="border-collapse: collapse;">
        <tr>
            <th>Formations suivies</th>
            <th>Total à payer</th>
            <th>Déjà versé</th>
            <th>Reste à payer</th>
            <th>Absences</th>
        </tr>
        <tr>
            <td><a href="{{ route('etudiant.formations') }}">{{ $nbFormations }}</a></td>
            <td>{{ number_format($finances->total, 2, ',', ' ') }} DH</td>
            <td>{{ $modules['paiements'] ? number_format($finances->paye, 2, ',', ' ').' DH' : '—' }}</td>
            <td>
                @if ($modules['paiements'])
                    <a href="{{ route('etudiant.paiements') }}"><strong>{{ number_format($finances->solde, 2, ',', ' ') }} DH</strong></a>
                @else
                    —
                @endif
            </td>
            <td>
                @if ($modules['presences'])
                    <a href="{{ route('etudiant.absences') }}">{{ $nbAbsences }}</a>
                @else
                    —
                @endif
            </td>
        </tr>
    </table>

    <h2>Mes prochaines séances</h2>

    @if (! $modules['seances'])
        <p><em>L'emploi du temps sera bientôt disponible.</em></p>
    @elseif ($prochainesSeances->isEmpty())
        <p>Aucune séance prévue.</p>
    @else
        <ul>
            @foreach ($prochainesSeances as $seance)
                <li>
                    {{ $seance->jour->translatedFormat('l d/m/Y') }},
                    {{ substr($seance->heure_debut, 0, 5) }}–{{ substr($seance->heure_fin, 0, 5) }} :
                    {{ $seance->groupe->formation->intitule }}
                    @if ($seance->salle) (salle {{ $seance->salle->nom }}) @endif
                </li>
            @endforeach
        </ul>
        <p><a href="{{ route('etudiant.emploi-du-temps') }}">Tout l'emploi du temps</a></p>
    @endif
@endsection
