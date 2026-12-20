
@extends('layouts.espace')

@section('title', 'Espace formateur')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h1 class="h3 mb-1">Bienvenue, {{ $formateur?->nom_complet ?? auth()->user()->name }}</h1>
        <p class="text-muted mb-0">
            Retrouvez vos groupes, vos séances et le suivi des présences.
        </p>
    </div>


    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Mes groupes</div>
                    <div class="fs-3 fw-bold">{{ $groupes->count() }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Mes séances</div>
                    <div class="fs-3 fw-bold">{{ $seances->count() }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Étudiants inscrits</div>
                    <div class="fs-3 fw-bold">
                        {{ $groupes->sum('inscriptions_confirmees_count') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h2 class="h5 mb-0">Mes groupes</h2>
        </div>

        <div class="card-body">
            @forelse($groupes as $groupe)
                <div class="border rounded p-3 mb-3">
                    <div class="d-flex flex-wrap justify-content-between gap-2">
                        <div>
                            <h3 class="h6 mb-1">{{ $groupe->nom }}</h3>
                            <div class="text-muted">
                                {{ $groupe->formation->code ?? '' }}
                                — {{ $groupe->formation->intitule ?? 'Formation non renseignée' }}
                            </div>
                        </div>

                        <span class="badge bg-primary align-self-start">
                            {{ $groupe->inscriptions_confirmees_count }}
                            étudiant(s)
                        </span>
                    </div>

                    <div class="small text-muted mt-2">
                        Du {{ $groupe->date_debut->format('d/m/Y') }}
                        au {{ $groupe->date_fin->format('d/m/Y') }}
                    </div>

                    <div class="mt-3">
                        <strong class="small">Séances du groupe</strong>

                        @forelse($groupe->seances as $seance)
                            <div class="d-flex flex-wrap justify-content-between align-items-center border-top py-2 gap-2">
                                <div class="small">
                                    {{ $seance->date->format('d/m/Y') }}
                                    — {{ substr($seance->heure_debut, 0, 5) }}
                                    à {{ substr($seance->heure_fin, 0, 5) }}
                                    <span class="text-muted">
                                        | {{ $seance->salle->nom ?? 'Salle non renseignée' }}
                                    </span>
                                </div>

                                @if($seance->statut === 'annulee')
                                    <span class="badge bg-danger">Annulée</span>
                                @else
                                    <a href="{{ route('formateur.seances.show', $seance) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Faire l'appel
                                    </a>
                                @endif
                            </div>
                        @empty
                            <p class="text-muted small mt-2 mb-0">
                                Aucune séance programmée.
                            </p>
                        @endforelse
                    </div>
                </div>
            @empty
                <p class="text-muted mb-0">
                    Aucun groupe ne vous est actuellement attribué.
                </p>
            @endforelse
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h2 class="h5 mb-0">Planning de mes séances</h2>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Horaire</th>
                        <th>Groupe</th>
                        <th>Formation</th>
                        <th>Salle</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($seances as $seance)
                        <tr>
                            <td>{{ $seance->date->format('d/m/Y') }}</td>
                            <td>
                                {{ substr($seance->heure_debut, 0, 5) }}
                                – {{ substr($seance->heure_fin, 0, 5) }}
                            </td>
                            <td>{{ $seance->groupe->nom }}</td>
                            <td>{{ $seance->groupe->formation->intitule ?? '-' }}</td>
                            <td>{{ $seance->salle->nom ?? '-' }}</td>
                            <td>
                                @if($seance->statut === 'realisee')
                                    <span class="badge bg-success">Réalisée</span>
                                @elseif($seance->statut === 'annulee')
                                    <span class="badge bg-danger">Annulée</span>
                                @else
                                    <span class="badge bg-warning text-dark">Planifiée</span>
                                @endif
                            </td>
                            <td>
                                @if($seance->statut !== 'annulee')
                                    <a href="{{ route('formateur.seances.show', $seance) }}"
                                       class="btn btn-sm btn-primary">
                                        Appel
                                    </a>
                                @else
                                    <span class="text-muted small">Indisponible</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                Aucune séance trouvée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
