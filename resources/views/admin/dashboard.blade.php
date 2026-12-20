@extends('layouts.espace')

@section('title', 'Tableau de bord')

@section('heading', 'Tableau de bord')

@section('description')
<p class="dashboard-subtitle">
    Bienvenue {{ auth()->user()->name }}. Voici un aperçu de votre centre de formation.
</p>
@endsection

@section('content')

@php
$totalInscriptions = array_sum($inscriptions);
$totalPresences = array_sum($presences);

$totalFinances = $finances['encaisse'] + $finances['solde_restant'];

$pourcentageEncaisse = $totalFinances > 0
? ($finances['encaisse'] / $totalFinances) * 100
: 0;

$pourcentagePresent = $totalPresences > 0
? ($presences['present'] / $totalPresences) * 100
: 0;

$pourcentageAbsent = $totalPresences > 0
? ($presences['absent'] / $totalPresences) * 100
: 0;

$pourcentageRetard = $totalPresences > 0
? ($presences['retard'] / $totalPresences) * 100
: 0;

$pourcentageJustifie = $totalPresences > 0
? ($presences['absence_justifiee'] / $totalPresences) * 100
: 0;

$pourcentageConfirme = $totalInscriptions > 0
? ($inscriptions['confirmees'] / $totalInscriptions) * 100
: 0;

$pourcentageAttente = $totalInscriptions > 0
? ($inscriptions['en_attente'] / $totalInscriptions) * 100
: 0;

$pourcentageAnnule = $totalInscriptions > 0
? ($inscriptions['annulees'] / $totalInscriptions) * 100
: 0;
@endphp

<div class="dashboard-overview">

    {{-- Cartes statistiques --}}
    <section class="stats-grid">

        <article class="stat-card">
            <div class="stat-card-top">
                <span class="stat-icon icon-blue">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="10" cy="7" r="4" />
                        <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </span>
                <span class="stat-label">Étudiants actifs</span>
            </div>
            <strong class="stat-number">{{ $stats['etudiants'] }}</strong>
            <span class="stat-caption">Étudiants inscrits</span>
        </article>

        <article class="stat-card">
            <div class="stat-card-top">
                <span class="stat-icon icon-purple">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M5 21v-2a7 7 0 0 1 14 0v2" />
                        <path d="m16 11 2 2 4-4" />
                    </svg>
                </span>
                <span class="stat-label">Formateurs actifs</span>
            </div>
            <strong class="stat-number">{{ $stats['formateurs'] }}</strong>
            <span class="stat-caption">Équipe pédagogique</span>
        </article>

        <article class="stat-card">
            <div class="stat-card-top">
                <span class="stat-icon icon-cyan">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z" />
                        <path d="M8 7h8M8 11h6" />
                    </svg>
                </span>
                <span class="stat-label">Formations</span>
            </div>
            <strong class="stat-number">{{ $stats['formations'] }}</strong>
            <span class="stat-caption">Formations disponibles</span>
        </article>

        <article class="stat-card">
            <div class="stat-card-top">
                <span class="stat-icon icon-orange">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="4" width="18" height="16" rx="2" />
                        <path d="M3 10h18M9 4v16" />
                    </svg>
                </span>
                <span class="stat-label">Groupes</span>
            </div>
            <strong class="stat-number">{{ $stats['groupes'] }}</strong>
            <span class="stat-caption">Actifs ou planifiés</span>
        </article>

        <article class="stat-card">
            <div class="stat-card-top">
                <span class="stat-icon icon-green">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="4" width="18" height="17" rx="2" />
                        <path d="M16 2v4M8 2v4M3 10h18M8 14h3M8 17h6" />
                    </svg>
                </span>
                <span class="stat-label">Total des séances</span>
            </div>
            <strong class="stat-number">{{ $stats['seances'] }}</strong>
            <span class="stat-caption">Séances programmées</span>
        </article>

        <article class="stat-card stat-card-highlight">
            <div class="stat-card-top">
                <span class="stat-icon icon-white">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg>
                </span>
                <span class="stat-label">Séances à venir</span>
            </div>
            <strong class="stat-number">{{ $stats['seances_a_venir'] }}</strong>
            <span class="stat-caption">Prochainement</span>
        </article>

    </section>

    {{-- Graphiques --}}
    <section class="dashboard-charts">

        {{-- Répartition des inscriptions --}}
        <article class="dashboard-panel">
            <div class="panel-heading">
                <div>
                    <h2>Répartition des inscriptions</h2>
                    <p>État actuel des inscriptions</p>
                </div>
                <span class="panel-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M21 12a9 9 0 1 1-9-9v9z" />
                        <path d="M16 3.5A9 9 0 0 1 20.5 8H12V3" />
                    </svg>
                </span>
            </div>

            <div class="donut-layout">
                <div class="donut-chart"
                    @style([ 'background'=> $totalInscriptions > 0
                    ? 'conic-gradient(#315fce 0% '.$pourcentageConfirme.'%, #f0ad36 '.$pourcentageConfirme.'% '.($pourcentageConfirme + $pourcentageAttente).'%, #e45d68 '.($pourcentageConfirme + $pourcentageAttente).'% 100%)'
                    : '#edf1f7'
                    ])>

                    <div class="chart-legend">
                        <div>
                            <span class="legend-dot dot-blue"></span>
                            <span>Confirmées</span>
                            <strong>{{ $inscriptions['confirmees'] }}</strong>
                        </div>
                        <div>
                            <span class="legend-dot dot-yellow"></span>
                            <span>En attente</span>
                            <strong>{{ $inscriptions['en_attente'] }}</strong>
                        </div>
                        <div>
                            <span class="legend-dot dot-red"></span>
                            <span>Annulées</span>
                            <strong>{{ $inscriptions['annulees'] }}</strong>
                        </div>
                    </div>
                </div>
        </article>

        {{-- Présences --}}
        <article class="dashboard-panel">
            <div class="panel-heading">
                <div>
                    <h2>Suivi des présences</h2>
                    <p>Répartition des enregistrements</p>
                </div>
                <span class="panel-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M9 11l3 3L22 4" />
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                    </svg>
                </span>
            </div>

            <div class="attendance-chart">

                <div class="bar-item">
                    <div class="bar-label">
                        <span>Présents</span>
                        <strong>{{ $presences['present'] }}</strong>
                    </div>
                    <div class="bar-track">
                        <div class="bar-fill bar-green"
                            @style(['width'=> $pourcentagePresent.'%'])>
                        </div>
                    </div>
                </div>

                <div class="bar-item">
                    <div class="bar-label">
                        <span>Absents</span>
                        <strong>{{ $presences['absent'] }}</strong>
                    </div>
                    <div class="bar-track">
                        <div class="bar-fill bar-red"
    @style(['width' => $pourcentageAbsent.'%'])>
</div>
                    </div>
                </div>

                <div class="bar-item">
                    <div class="bar-label">
                        <span>En retard</span>
                        <strong>{{ $presences['retard'] }}</strong>
                    </div>
                    <div class="bar-track">
                        <<div class="bar-fill bar-orange"
    @style(['width' => $pourcentageRetard.'%'])>
</div>
                    </div>
                </div>

                <div class="bar-item">
                    <div class="bar-label">
                        <span>Absences justifiées</span>
                        <strong>{{ $presences['absence_justifiee'] }}</strong>
                    </div>
                    <div class="bar-track">
                        <div class="bar-fill bar-blue"
    @style(['width' => $pourcentageJustifie.'%'])>
</div>
                    </div>
                </div>

                <div class="attendance-total">
                    <span>Total des enregistrements</span>
                    <strong>{{ $totalPresences }}</strong>
                </div>
            </div>
        </article>

    </section>

    {{-- Situation financière --}}
    <section class="dashboard-panel finance-panel">
        <div class="panel-heading">
            <div>
                <h2>Situation financière</h2>
                <p>Suivi des encaissements et des soldes</p>
            </div>
            <span class="panel-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="2" y="5" width="20" height="14" rx="2" />
                    <path d="M2 10h20M16 15h2" />
                </svg>
            </span>
        </div>

        <div class="finance-grid">
            <div class="finance-card">
                <span class="finance-label">Total encaissé</span>
                <strong class="finance-value finance-green">
                    {{ number_format($finances['encaisse'], 2, ',', ' ') }} DH
                </strong>
            </div>

            <div class="finance-card">
                <span class="finance-label">Solde restant à payer</span>
                <strong class="finance-value finance-orange">
                    {{ number_format($finances['solde_restant'], 2, ',', ' ') }} DH
                </strong>
            </div>
        </div>

        <div class="finance-progress-heading">
            <span>Progression des encaissements</span>
            <strong>{{ number_format($pourcentageEncaisse, 1, ',', ' ') }} %</strong>
        </div>

        <div class="finance-progress">
            <div @style(['width' => $pourcentageEncaisse.'%'])></div>
        </div>
    </section>

    {{-- Activité récente --}}
    <section class="recent-grid">

        <article class="dashboard-panel table-panel">
            <div class="panel-heading">
                <div>
                    <h2>Derniers paiements</h2>
                    <p>Les opérations financières récentes</p>
                </div>
                <span class="panel-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 8v4l3 2" />
                        <circle cx="12" cy="12" r="9" />
                    </svg>
                </span>
            </div>

            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>Étudiant</th>
                            <th>Date</th>
                            <th>Montant</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($derniersPaiements as $paiement)
                        <tr>
                            <td>{{ $paiement->inscription?->etudiant?->nom_complet ?? 'Étudiant inconnu' }}</td>
                            <td>{{ $paiement->date_paiement?->format('d/m/Y') ?? '—' }}</td>
                            <td class="table-amount">
                                {{ number_format((float) $paiement->montant, 2, ',', ' ') }} DH
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="empty-state">Aucun paiement enregistré.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

        <article class="dashboard-panel table-panel">
            <div class="panel-heading">
                <div>
                    <h2>Dernières inscriptions</h2>
                    <p>Les inscriptions les plus récentes</p>
                </div>
                <span class="panel-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="10" cy="7" r="4" />
                        <path d="M20 8v6M17 11h6" />
                    </svg>
                </span>
            </div>

            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>Étudiant</th>
                            <th>Groupe</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dernieresInscriptions as $inscription)
                        <tr>
                            <td>{{ $inscription->etudiant?->nom_complet ?? 'Étudiant inconnu' }}</td>
                            <td>{{ $inscription->groupe?->nom ?? '—' }}</td>
                            <td>
                                @if ($inscription->statut === \App\Models\Inscription::STATUT_CONFIRMEE)
                                <span class="status-pill status-confirmed">Confirmée</span>
                                @elseif ($inscription->statut === \App\Models\Inscription::STATUT_EN_ATTENTE)
                                <span class="status-pill status-pending">En attente</span>
                                @else
                                <span class="status-pill status-cancelled">Annulée</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="empty-state">Aucune inscription enregistrée.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

    </section>

</div>
@endsection