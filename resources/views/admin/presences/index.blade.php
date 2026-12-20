
@extends('layouts.espace')

@section('title', 'Gestion des présences')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h1>Gestion des présences</h1>
        <p class="text-muted">
            Consultez les séances et suivez la présence des étudiants.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header">
            <h3>Séances de formation</h3>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Groupe</th>
                        <th>Formation</th>
                        <th>Formateur</th>
                        <th>Salle</th>
                        <th>Présences saisies</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($seances as $seance)
                        <tr>
                            <td>{{ $seance->date->format('d/m/Y') }}</td>

                            <td>{{ $seance->groupe->nom }}</td>

                            <td>
                                {{ $seance->groupe->formation->intitule }}
                            </td>

                            <td>
                                {{ $seance->groupe->formateur->nom_complet }}
                            </td>

                            <td>{{ $seance->salle->nom }}</td>

                            <td>{{ $seance->presences_count }}</td>

                            <td>
                                <a
                                    href="{{ route('admin.presences.show', $seance) }}"
                                    class="btn btn-primary btn-sm"
                                >
                                    Faire l'appel
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Aucune séance disponible.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $seances->links() }}
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Historique des présences</h3>
        </div>

        <div class="card-body">

            <form method="GET" class="mb-3">
                <div class="d-flex gap-2">
                    <input
                        type="text"
                        name="recherche"
                        class="form-control"
                        placeholder="Rechercher un étudiant..."
                        value="{{ request('recherche') }}"
                    >

                    <button class="btn btn-primary">
                        Rechercher
                    </button>

                    <a
                        href="{{ route('admin.presences.index') }}"
                        class="btn btn-secondary"
                    >
                        Réinitialiser
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Étudiant</th>
                            <th>Groupe</th>
                            <th>Date séance</th>
                            <th>État</th>
                            <th>Observation</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($presences as $presence)
                            <tr>
                                <td>
                                    {{ $presence->inscription->etudiant->prenom }}
                                    {{ $presence->inscription->etudiant->nom }}
                                </td>

                                <td>{{ $presence->seance->groupe->nom }}</td>

                                <td>
                                    {{ $presence->seance->date->format('d/m/Y') }}
                                </td>

                                <td>
                                    @switch($presence->etat)
                                        @case('present')
                                            <span class="badge bg-success">Présent</span>
                                            @break

                                        @case('absent')
                                            <span class="badge bg-danger">Absent</span>
                                            @break

                                        @case('retard')
                                            <span class="badge bg-warning text-dark">Retard</span>
                                            @break

                                        @case('absence_justifiee')
                                            <span class="badge bg-info">Absence justifiée</span>
                                            @break
                                    @endswitch
                                </td>

                                <td>{{ $presence->observation ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    Aucune présence enregistrée.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $presences->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
