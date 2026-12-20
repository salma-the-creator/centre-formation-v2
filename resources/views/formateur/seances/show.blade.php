
@extends('layouts.espace')

@section('title', 'Gestion des présences')

@section('content')
<div class="container-fluid">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 mb-1">Gestion des présences</h1>
            <p class="text-muted mb-0">
                {{ $seance->groupe->nom }}
                — {{ $seance->groupe->formation->intitule ?? '' }}
            </p>
        </div>

        <a href="{{ route('formateur.dashboard') }}"
           class="btn btn-outline-secondary">
            Retour au tableau de bord
        </a>
    </div>

    @include('partials.alerts')

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <div class="text-muted small">Date</div>
                    <strong>{{ $seance->date->format('d/m/Y') }}</strong>
                </div>

                <div class="col-md-3">
                    <div class="text-muted small">Horaire</div>
                    <strong>
                        {{ substr($seance->heure_debut, 0, 5) }}
                        – {{ substr($seance->heure_fin, 0, 5) }}
                    </strong>
                </div>

                <div class="col-md-3">
                    <div class="text-muted small">Salle</div>
                    <strong>{{ $seance->salle->nom ?? '-' }}</strong>
                </div>

                <div class="col-md-3">
                    <div class="text-muted small">Statut</div>
                    <strong>
                        {{ $seance->statut === 'realisee' ? 'Réalisée' : 'Planifiée' }}
                    </strong>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h2 class="h5 mb-0">Liste des étudiants et appel</h2>
        </div>

        <div class="card-body">

            @if($inscriptions->isEmpty())
                <div class="alert alert-info mb-0">
                    Aucun étudiant avec une inscription confirmée dans ce groupe.
                </div>
            @else

                <form method="POST"
                      action="{{ route('formateur.presences.enregistrer', $seance) }}">
                    @csrf

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Matricule</th>
                                    <th>Étudiant</th>
                                    <th>État de présence</th>
                                    <th>Observation</th>
                                    <th>Absences</th>
                                    <th>Absences justifiées</th>
                                    <th>Taux d'absence</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($inscriptions as $inscription)
                                    @php
                                        $presence = $presences->get($inscription->id);
                                        $stat = $statistiques[$inscription->id] ?? [
                                            'total_seances' => 0,
                                            'absences' => 0,
                                            'absences_justifiees' => 0,
                                            'pourcentage_absence' => 0,
                                        ];
                                    @endphp

                                    <tr>
                                        <td>
                                            {{ $inscription->etudiant->matricule ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $inscription->etudiant->prenom ?? '' }}
                                            {{ $inscription->etudiant->nom ?? '' }}
                                        </td>

                                        <td style="min-width: 180px;">
                                            <select
                                                name="presences[{{ $inscription->id }}][etat]"
                                                class="form-select"
                                                required>
                                                <option value="present"
                                                    @selected(old("presences.{$inscription->id}.etat", $presence?->etat ?? 'present') === 'present')>
                                                    Présent
                                                </option>

                                                <option value="absent"
                                                    @selected(old("presences.{$inscription->id}.etat", $presence?->etat) === 'absent')>
                                                    Absent
                                                </option>

                                                <option value="retard"
                                                    @selected(old("presences.{$inscription->id}.etat", $presence?->etat) === 'retard')>
                                                    En retard
                                                </option>

                                                <option value="absence_justifiee"
                                                    @selected(old("presences.{$inscription->id}.etat", $presence?->etat) === 'absence_justifiee')>
                                                    Absence justifiée
                                                </option>
                                            </select>
                                        </td>

                                        <td style="min-width: 180px;">
                                            <input
                                                type="text"
                                                name="presences[{{ $inscription->id }}][observation]"
                                                class="form-control"
                                                maxlength="1000"
                                                value="{{ old("presences.{$inscription->id}.observation", $presence?->observation) }}"
                                                placeholder="Observation facultative">
                                        </td>

                                        <td>
                                            {{ $stat['absences'] }}
                                            / {{ $stat['total_seances'] }}
                                        </td>

                                        <td>{{ $stat['absences_justifiees'] }}</td>

                                        <td>
                                            <span class="badge bg-{{ $stat['pourcentage_absence'] >= 20 ? 'danger' : 'success' }}">
                                                {{ $stat['pourcentage_absence'] }} %
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        <button type="submit" class="btn btn-primary">
                            Enregistrer les présences
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <p class="text-muted small mt-3">
        Le taux d'absence est calculé sur les séances réalisées.
        Les absences justifiées sont affichées séparément.
    </p>

</div>
@endsection
