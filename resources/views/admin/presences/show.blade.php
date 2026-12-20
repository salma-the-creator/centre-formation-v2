
@extends('layouts.espace')

@section('title', 'Faire l’appel')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h1>Feuille de présence</h1>

        <p class="text-muted">
            {{ $seance->groupe->nom }} —
            {{ $seance->groupe->formation->intitule }}
        </p>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <p>
                <strong>Date :</strong>
                {{ $seance->date->format('d/m/Y') }}
            </p>

            <p>
                <strong>Horaire :</strong>
                {{ substr($seance->heure_debut, 0, 5) }}
                -
                {{ substr($seance->heure_fin, 0, 5) }}
            </p>

            <p>
                <strong>Formateur :</strong>
                {{ $seance->groupe->formateur->nom_complet }}
            </p>

            <p>
                <strong>Salle :</strong>
                {{ $seance->salle->nom }}
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('admin.presences.enregistrer', $seance) }}"
    >
        @csrf

        <div class="card">
            <div class="card-header">
                <h3>Liste des étudiants</h3>
            </div>

            <div class="card-body table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>Matricule</th>
                            <th>Étudiant</th>
                            <th>État de présence</th>
                            <th>Observation</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($inscriptions as $inscription)
                            @php
                                $presence = $presences->get($inscription->id);
                            @endphp

                            <tr>
                                <td>
                                    {{ $inscription->etudiant->matricule }}
                                </td>

                                <td>
                                    {{ $inscription->etudiant->prenom }}
                                    {{ $inscription->etudiant->nom }}
                                </td>

                                <td>
                                    <select
                                        name="presences[{{ $inscription->id }}][etat]"
                                        class="form-select"
                                        required
                                    >
                                        <option value="present"
                                            @selected(($presence?->etat ?? 'present') === 'present')>
                                            Présent
                                        </option>

                                        <option value="absent"
                                            @selected(($presence?->etat ?? '') === 'absent')>
                                            Absent
                                        </option>

                                        <option value="retard"
                                            @selected(($presence?->etat ?? '') === 'retard')>
                                            Retard
                                        </option>

                                        <option value="absence_justifiee"
                                            @selected(($presence?->etat ?? '') === 'absence_justifiee')>
                                            Absence justifiée
                                        </option>
                                    </select>
                                </td>

                                <td>
                                    <input
                                        type="text"
                                        name="presences[{{ $inscription->id }}][observation]"
                                        class="form-control"
                                        value="{{ $presence?->observation }}"
                                        placeholder="Observation facultative"
                                    >
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">
                                    Aucun étudiant confirmé dans ce groupe.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer d-flex justify-content-between">
                <a
                    href="{{ route('admin.presences.index') }}"
                    class="btn btn-secondary"
                >
                    Retour
                </a>

                @if($inscriptions->isNotEmpty())
                    <button type="submit" class="btn btn-success">
                        Enregistrer les présences
                    </button>
                @endif
            </div>
        </div>
    </form>

</div>
@endsection
