 @extends('layouts.espace')

@section('title', 'Espace formateur')

@section('content')

    {{-- Bienvenue --}}
    <section class="trainer-welcome">
        <div>
            <span class="page-eyebrow">ESPACE FORMATEUR</span>
            <h1>Bienvenue, {{ $formateur?->nom_complet ?? auth()->user()->name }} 👋</h1>
            <p>Retrouvez vos groupes, vos séances et le suivi des présences depuis votre espace personnel.</p>
        </div>

        <div class="trainer-welcome-icon">✦</div>
    </section>

    {{-- Statistiques --}}
    <section class="trainer-stats">

        <article class="trainer-stat-card">
            <div class="trainer-stat-icon trainer-blue">▤</div>
            <span>Mes groupes</span>
            <strong>{{ $groupes->count() }}</strong>
            <small>Groupes attribués</small>
        </article>

        <article class="trainer-stat-card">
            <div class="trainer-stat-icon trainer-purple">◷</div>
            <span>Mes séances</span>
            <strong>{{ $seances->count() }}</strong>
            <small>Séances programmées et réalisées</small>
        </article>

        <article class="trainer-stat-card">
            <div class="trainer-stat-icon trainer-green">◎</div>
            <span>Étudiants inscrits</span>
            <strong>{{ $groupes->sum('inscriptions_confirmees_count') }}</strong>
            <small>Total des inscriptions confirmées</small>
        </article>

    </section>

    {{-- Mes groupes --}}
    <section class="trainer-panel">
        <div class="trainer-panel-heading">
            <div>
                <span class="page-eyebrow">MES AFFECTATIONS</span>
                <h2>Mes groupes</h2>
                <p>Consultez les formations et les séances de vos groupes.</p>
            </div>
            <span class="trainer-panel-icon">▤</span>
        </div>

        <div class="trainer-groups-grid">
            @forelse($groupes as $groupe)

                <article class="trainer-group-card">

                    <div class="trainer-group-top">
                        <div class="trainer-group-symbol">G</div>
                        <span class="trainer-student-count">
                            {{ $groupe->inscriptions_confirmees_count }}
                            étudiant(s)
                        </span>
                    </div>

                    <h3>{{ $groupe->nom }}</h3>

                    <p class="trainer-group-formation">
                        {{ $groupe->formation->code ?? '' }}
                        — {{ $groupe->formation->intitule ?? 'Formation non renseignée' }}
                    </p>

                    <div class="trainer-group-dates">
                        <span>◷</span>
                        Du {{ $groupe->date_debut->format('d/m/Y') }}
                        au {{ $groupe->date_fin->format('d/m/Y') }}
                    </div>

                    <div class="trainer-group-sessions">
                        <h4>Séances du groupe</h4>

                        @forelse($groupe->seances as $seance)
                            <div class="trainer-group-session">

                                <div class="trainer-session-info">
                                    <strong>{{ $seance->date->format('d/m/Y') }}</strong>
                                    <span>
                                        {{ substr($seance->heure_debut, 0, 5) }}
                                        – {{ substr($seance->heure_fin, 0, 5) }}
                                    </span>
                                    <small>
                                        Salle : {{ $seance->salle->nom ?? 'Non renseignée' }}
                                    </small>
                                </div>

                                @if($seance->statut === 'annulee')
                                    <span class="trainer-status trainer-status-cancelled">
                                        Annulée
                                    </span>
                                @else
                                    <a href="{{ route('formateur.seances.show', $seance) }}"
                                       class="trainer-call-link">
                                        Faire l'appel →
                                    </a>
                                @endif

                            </div>
                        @empty
                            <p class="trainer-empty-small">
                                Aucune séance programmée.
                            </p>
                        @endforelse
                    </div>

                </article>

            @empty
                <div class="trainer-empty">
                    <span>▤</span>
                    <h3>Aucun groupe attribué</h3>
                    <p>Aucun groupe ne vous est actuellement attribué.</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- Planning --}}
    <section class="trainer-panel trainer-planning-panel">

        <div class="trainer-panel-heading">
            <div>
                <span class="page-eyebrow">ORGANISATION</span>
                <h2>Planning de mes séances</h2>
                <p>Retrouvez les horaires et les informations de vos séances.</p>
            </div>
            <span class="trainer-panel-icon">◷</span>
        </div>

        <div class="trainer-table-wrapper">
            <table class="trainer-table">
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
                            <td>
                                <strong>{{ $seance->date->format('d/m/Y') }}</strong>
                            </td>

                            <td>
                                {{ substr($seance->heure_debut, 0, 5) }}
                                – {{ substr($seance->heure_fin, 0, 5) }}
                            </td>

                            <td>{{ $seance->groupe->nom }}</td>

                            <td>{{ $seance->groupe->formation->intitule ?? '-' }}</td>

                            <td>{{ $seance->salle->nom ?? '-' }}</td>

                            <td>
                                @if($seance->statut === 'realisee')
                                    <span class="trainer-status trainer-status-done">
                                        Réalisée
                                    </span>
                                @elseif($seance->statut === 'annulee')
                                    <span class="trainer-status trainer-status-cancelled">
                                        Annulée
                                    </span>
                                @else
                                    <span class="trainer-status trainer-status-planned">
                                        Planifiée
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($seance->statut !== 'annulee')
                                    <a href="{{ route('formateur.seances.show', $seance) }}"
                                       class="trainer-action-button">
                                        Appel →
                                    </a>
                                @else
                                    <span class="trainer-unavailable">
                                        Indisponible
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="trainer-table-empty">
                                Aucune séance trouvée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

@endsection