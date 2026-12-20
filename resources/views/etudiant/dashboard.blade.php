 @extends('layouts.espace')

@section('title', 'Mon espace étudiant')

@section('content')
    {{-- En-tête de bienvenue --}}
    <section class="student-welcome">
        <div>
            <span class="page-eyebrow">ESPACE ÉTUDIANT</span>
            <h1>Bonjour {{ $etudiant->prenom }} 👋</h1>
            <p>Bienvenue dans votre espace personnel. Retrouvez ici le suivi de votre formation.</p>
        </div>

        <div class="student-matricule">
            <span>Votre matricule</span>
            <strong>{{ $etudiant->matricule }}</strong>
        </div>
    </section>

    {{-- Statistiques --}}
    <section class="student-stats">

        <article class="student-stat-card">
            <div class="student-stat-icon student-blue">▤</div>
            <span>Formations suivies</span>
            <strong>{{ $nbFormations }}</strong>
            <a href="{{ route('etudiant.formations') }}">Voir mes formations →</a>
        </article>

        <article class="student-stat-card">
            <div class="student-stat-icon student-purple">◆</div>
            <span>Montant total</span>
            <strong>{{ number_format($finances->total, 2, ',', ' ') }} DH</strong>
            <small>Coût total de vos formations</small>
        </article>

        <article class="student-stat-card">
            <div class="student-stat-icon student-green">✓</div>
            <span>Déjà versé</span>
            <strong>
                {{ $modules['paiements'] ? number_format($finances->paye, 2, ',', ' ') . ' DH' : '—' }}
            </strong>
            @if ($modules['paiements'])
                <a href="{{ route('etudiant.paiements') }}">Consulter mes paiements →</a>
            @else
                <small>Suivi des paiements indisponible</small>
            @endif
        </article>

        <article class="student-stat-card">
            <div class="student-stat-icon student-orange">!</div>
            <span>Absences</span>
            <strong>{{ $modules['presences'] ? $nbAbsences : '—' }}</strong>
            @if ($modules['presences'])
                <a href="{{ route('etudiant.absences') }}">Voir mes absences →</a>
            @else
                <small>Suivi des présences indisponible</small>
            @endif
        </article>

    </section>

    {{-- Contenu principal --}}
    <section class="student-dashboard-grid">

        {{-- Prochaines séances --}}
        <article class="student-panel">
            <div class="student-panel-heading">
                <div>
                    <span class="page-eyebrow">ORGANISATION</span>
                    <h2>Mes prochaines séances</h2>
                </div>

                <div class="student-panel-icon">▦</div>
            </div>

            @if (! $modules['seances'])
                <div class="student-empty">
                    <span>◷</span>
                    <p>L'emploi du temps sera bientôt disponible.</p>
                </div>

            @elseif ($prochainesSeances->isEmpty())
                <div class="student-empty">
                    <span>✓</span>
                    <p>Aucune séance prévue pour le moment.</p>
                </div>

            @else
                <div class="student-session-list">
                    @foreach ($prochainesSeances as $seance)
                        <div class="student-session">
                            <div class="student-session-date">
                                <strong>{{ $seance->jour->translatedFormat('d') }}</strong>
                                <span>{{ $seance->jour->translatedFormat('M') }}</span>
                            </div>

                            <div class="student-session-details">
                                <strong>{{ $seance->groupe->formation->intitule }}</strong>

                                <span>
                                    {{ $seance->jour->translatedFormat('l') }}
                                    · {{ substr($seance->heure_debut, 0, 5) }}
                                    – {{ substr($seance->heure_fin, 0, 5) }}
                                </span>

                                @if ($seance->salle)
                                    <small>Salle : {{ $seance->salle->nom }}</small>
                                @endif
                            </div>

                            <span class="student-session-status">À venir</span>
                        </div>
                    @endforeach
                </div>

                <a class="student-panel-link" href="{{ route('etudiant.emploi-du-temps') }}">
                    Consulter tout mon emploi du temps →
                </a>
            @endif
        </article>

        {{-- Raccourcis --}}
        <article class="student-panel">
            <div class="student-panel-heading">
                <div>
                    <span class="page-eyebrow">ACCÈS RAPIDE</span>
                    <h2>Mes services</h2>
                </div>

                <div class="student-panel-icon">✦</div>
            </div>

            <div class="student-shortcuts">

                <a class="student-shortcut" href="{{ route('etudiant.formations') }}">
                    <span class="student-shortcut-icon student-blue">▤</span>
                    <span>
                        <strong>Mes formations</strong>
                        <small>Consulter mes formations suivies</small>
                    </span>
                    <b>→</b>
                </a>

                @if ($modules['seances'])
                    <a class="student-shortcut" href="{{ route('etudiant.emploi-du-temps') }}">
                        <span class="student-shortcut-icon student-purple">◷</span>
                        <span>
                            <strong>Mon emploi du temps</strong>
                            <small>Consulter mes prochaines séances</small>
                        </span>
                        <b>→</b>
                    </a>
                @endif

                @if ($modules['presences'])
                    <a class="student-shortcut" href="{{ route('etudiant.absences') }}">
                        <span class="student-shortcut-icon student-orange">!</span>
                        <span>
                            <strong>Mes absences</strong>
                            <small>Suivre mes présences et absences</small>
                        </span>
                        <b>→</b>
                    </a>
                @endif

                @if ($modules['paiements'])
                    <a class="student-shortcut" href="{{ route('etudiant.paiements') }}">
                        <span class="student-shortcut-icon student-green">◆</span>
                        <span>
                            <strong>Mes paiements</strong>
                            <small>
                                Reste à payer :
                                {{ number_format($finances->solde, 2, ',', ' ') }} DH
                            </small>
                        </span>
                        <b>→</b>
                    </a>
                @endif

                <a class="student-shortcut" href="{{ route('profil.edit') }}">
                    <span class="student-shortcut-icon student-blue">◎</span>
                    <span>
                        <strong>Mon profil</strong>
                        <small>Gérer mes informations personnelles</small>
                    </span>
                    <b>→</b>
                </a>

            </div>
        </article>

    </section>
@endsection