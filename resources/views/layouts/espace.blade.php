
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Mon espace') — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="dashboard-body">

    <header class="dashboard-header">
        <a class="brand" href="{{ route(auth()->user()->dashboardRoute()) }}">
            {{ config('app.name') }}
        </a>

        <div class="user-info">
            <span>{{ auth()->user()->name }}</span>
            <span class="role-badge">{{ ucfirst(auth()->user()->role) }}</span>
        </div>
    </header>

    <div class="dashboard-container">

        <aside class="sidebar">
            <h2 class="sidebar-title">Menu principal</h2>

            <nav class="sidebar-nav" aria-label="Menu de l'espace personnel">

                <a href="{{ route(auth()->user()->dashboardRoute()) }}"
                    class="{{ request()->routeIs(auth()->user()->dashboardRoute()) ? 'active' : '' }}">
                    <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="3" y="3" width="8" height="8" rx="2"/>
                        <rect x="13" y="3" width="8" height="5" rx="2"/>
                        <rect x="13" y="10" width="8" height="11" rx="2"/>
                        <rect x="3" y="13" width="8" height="8" rx="2"/>
                    </svg>
                    <span>Tableau de bord</span>
                </a>

                @if (auth()->user()->isAdmin())

                    <span class="menu-heading">Administration</span>

                    <a href="{{ route('admin.comptes.index') }}" class="{{ request()->routeIs('admin.comptes.*') ? 'active' : '' }}">
                        <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="9" cy="8" r="4"/>
                            <path d="M2 21v-2a7 7 0 0 1 14 0v2M19 8v6m-3-3h6"/>
                        </svg>
                        <span>Comptes</span>
                    </a>

                    <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M20 13 13 20 3 10V3h7l10 10Z"/>
                            <circle cx="7.5" cy="7.5" r="1"/>
                        </svg>
                        <span>Catégories</span>
                    </a>

                    <a href="{{ route('admin.etudiants.index') }}" class="{{ request()->routeIs('admin.etudiants.*') ? 'active' : '' }}">
                        <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="m2 10 10-5 10 5-10 5-10-5Z"/>
                            <path d="M6 12v5c3 3 9 3 12 0v-5m4-2v7"/>
                        </svg>
                        <span>Étudiants</span>
                    </a>

                    <a href="{{ route('admin.formateurs.index') }}" class="{{ request()->routeIs('admin.formateurs.*') ? 'active' : '' }}">
                        <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="16" rx="2"/>
                            <circle cx="9" cy="10" r="2"/>
                            <path d="M5 17a4 4 0 0 1 8 0m2-7h3m-3 4h3"/>
                        </svg>
                        <span>Formateurs</span>
                    </a>

                    <a href="{{ route('admin.formations.index') }}" class="{{ request()->routeIs('admin.formations.*') ? 'active' : '' }}">
                        <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5z"/>
                            <path d="M4 17.5A2.5 2.5 0 0 1 6.5 15H20M8 7h8m-8 4h6"/>
                        </svg>
                        <span>Formations</span>
                    </a>

                    <a href="{{ route('admin.groupes.index') }}" class="{{ request()->routeIs('admin.groupes.*') ? 'active' : '' }}">
                        <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="9" cy="8" r="3"/>
                            <circle cx="17" cy="9" r="2.5"/>
                            <path d="M2.5 20a6.5 6.5 0 0 1 13 0m1-5a5 5 0 0 1 5 5"/>
                        </svg>
                        <span>Groupes</span>
                    </a>

                    <a href="{{ route('admin.salles.index') }}" class="{{ request()->routeIs('admin.salles.*') ? 'active' : '' }}">
                        <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M3 21V5l9-3 9 3v16M3 10h18M8 10v11m8-11v11"/>
                            <path d="M10 6h4"/>
                        </svg>
                        <span>Salles</span>
                    </a>

                    <a href="{{ route('admin.seances.index') }}" class="{{ request()->routeIs('admin.seances.*') ? 'active' : '' }}">
                        <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="17" rx="2"/>
                            <path d="M16 2v4M8 2v4M3 9h18m-13 4h3m-3 4h7"/>
                        </svg>
                        <span>Séances / Planning</span>
                    </a>

                    <a href="{{ route('admin.inscriptions.index') }}" class="{{ request()->routeIs('admin.inscriptions.*') ? 'active' : '' }}">
                        <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M8 3h8l4 4v14H4V3h4Zm0 0v5h8V3m-8 10h8m-8 4h8"/>
                        </svg>
                        <span>Inscriptions</span>
                    </a>

                    <a href="{{ route('admin.paiements.index') }}" class="{{ request()->routeIs('admin.paiements.*') ? 'active' : '' }}">
                        <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="2" y="5" width="20" height="14" rx="2"/>
                            <path d="M2 10h20m-15 5h4"/>
                        </svg>
                        <span>Paiements</span>
                    </a>

                    <a href="{{ route('admin.presences.index') }}" class="{{ request()->routeIs('admin.presences.*') ? 'active' : '' }}">
                        <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="m5 12 4 4L19 6"/>
                            <circle cx="12" cy="12" r="10"/>
                        </svg>
                        <span>Présences</span>
                    </a>

                @endif

                @if (auth()->user()->isEtudiant())

                    <span class="menu-heading">Mon suivi</span>

                    <a href="{{ route('etudiant.formations') }}" class="{{ request()->routeIs('etudiant.formations') ? 'active' : '' }}">
                        <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5z"/>
                            <path d="M4 17.5A2.5 2.5 0 0 1 6.5 15H20"/>
                        </svg>
                        <span>Mes formations</span>
                    </a>

                    <a href="{{ route('etudiant.emploi-du-temps') }}" class="{{ request()->routeIs('etudiant.emploi-du-temps') ? 'active' : '' }}">
                        <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="17" rx="2"/>
                            <path d="M16 2v4M8 2v4M3 9h18m3 4h3m-3 4h3"/>
                        </svg>
                        <span>Emploi du temps</span>
                    </a>

                    <a href="{{ route('etudiant.absences') }}" class="{{ request()->routeIs('etudiant.absences') ? 'active' : '' }}">
                        <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 7v6m0 4h.01"/>
                        </svg>
                        <span>Mes absences</span>
                    </a>

                    <a href="{{ route('etudiant.paiements') }}" class="{{ request()->routeIs('etudiant.paiements') ? 'active' : '' }}">
                        <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="2" y="5" width="20" height="14" rx="2"/>
                            <path d="M2 10h20m-15 5h4"/>
                        </svg>
                        <span>Mes paiements</span>
                    </a>

                @endif

                <span class="menu-heading">Mon compte</span>

                <a href="{{ route('profil.edit') }}" class="{{ request()->routeIs('profil.*') ? 'active' : '' }}">
                    <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21a8 8 0 0 1 16 0"/>
                    </svg>
                    <span>Mon profil</span>
                </a>

                <a href="{{ route('accueil') }}">
                    <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1z"/>
                    </svg>
                    <span>Retour au site</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-button">
                        <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M10 17l5-5-5-5m5 5H3"/>
                            <path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>
                        </svg>
                        <span>Déconnexion</span>
                    </button>
                </form>

            </nav>
        </aside>

        <main class="dashboard-main">
            <div class="page-heading">
                <h1>@yield('heading', 'Tableau de bord')</h1>
                @yield('description')
            </div>

            @include('partials.alerts')

            <section class="page-content-inner">
                @yield('content')
            </section>
        </main>

    </div>

    <footer class="site-footer dashboard-footer">
        <p>&copy; {{ date('Y') }} {{ config('app.name') }}. Tous droits réservés.</p>
    </footer>

</body>
</html>
