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
            <span class="role-badge">
                {{ ucfirst(auth()->user()->role) }}
            </span>
        </div>
    </header>

    <div class="dashboard-container">

        <aside class="sidebar">
            <h2 class="sidebar-title">Menu principal</h2>

            <nav class="sidebar-nav" aria-label="Menu de l'espace personnel">

                <a href="{{ route(auth()->user()->dashboardRoute()) }}"
                    class="{{ request()->routeIs(auth()->user()->dashboardRoute()) ? 'active' : '' }}">
                    <svg class="menu-icon" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="8" height="8" rx="2" />
                        <rect x="13" y="3" width="8" height="5" rx="2" />
                        <rect x="13" y="10" width="8" height="11" rx="2" />
                        <rect x="3" y="13" width="8" height="8" rx="2" />
                    </svg>
                    <span>Tableau de bord</span>
                </a>
                @if (auth()->user()->isAdmin())

                <span class="menu-heading">Administration</span>

                <a href="{{ route('admin.comptes.index') }}"
                    class="{{ request()->routeIs('admin.comptes.*') ? 'active' : '' }}">
                    <svg class="menu-icon" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8">
                        <circle cx="9" cy="8" r="4" />
                        <path d="M2 21v-2a7 7 0 0 1 14 0v2" />
                        <path d="M19 8v6m-3-3h6" />
                    </svg>
                    Comptes
                </a>

                <a href="{{ route('admin.categories.index') }}"
                    class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    Catégories
                </a>

                <a href="{{ route('admin.etudiants.index') }}"
                    class="{{ request()->routeIs('admin.etudiants.*') ? 'active' : '' }}">
                    <svg class="menu-icon" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8">
                        <path d="M22 10 12 5 2 10l10 5 10-5Z" />
                        <path d="M6 12v5c3 3 9 3 12 0v-5" />
                    </svg>
                    Étudiants
                </a>

                <a href="{{ route('admin.formateurs.index') }}"
                    class="{{ request()->routeIs('admin.formateurs.*') ? 'active' : '' }}">
                    <svg class="menu-icon" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="4" width="18" height="16" rx="2" />
                        <circle cx="9" cy="10" r="2" />
                        <path d="M5 17a4 4 0 0 1 8 0m2-7h3m-3 4h3" />
                    </svg>
                    Formateurs
                </a>

                <a href="{{ route('admin.formations.index') }}"
                    class="{{ request()->routeIs('admin.formations.*') ? 'active' : '' }}">
                    <svg class="menu-icon" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8">
                        <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5z" />
                        <path d="M4 17.5A2.5 2.5 0 0 1 6.5 15H20" />
                        <path d="M8 7h8m-8 4h6" />
                    </svg>
                    Formations
                </a>

                <a href="{{ route('admin.groupes.index') }}"
                    class="{{ request()->routeIs('admin.groupes.*') ? 'active' : '' }}">
                    Groupes
                </a>

                <a href="{{ route('admin.salles.index') }}"
                    class="{{ request()->routeIs('admin.salles.*') ? 'active' : '' }}">
                    Salles
                </a>

                <a href="{{ route('admin.seances.index') }}"
                    class="{{ request()->routeIs('admin.seances.*') ? 'active' : '' }}">
                    Séances / Planning
                </a>

                <a href="{{ route('admin.inscriptions.index') }}"
                    class="{{ request()->routeIs('admin.inscriptions.*') ? 'active' : '' }}">
                    Inscriptions
                </a>

                <a href="{{ route('admin.paiements.index') }}"
                    class="{{ request()->routeIs('admin.paiements.*') ? 'active' : '' }}">
                    Paiements
                </a>

                <a href="{{ route('admin.presences.index') }}"
                    class="{{ request()->routeIs('admin.presences.*') ? 'active' : '' }}">
                    Présences
                </a>

                @endif

                @if (auth()->user()->isEtudiant())

                <span class="menu-heading">Mon suivi</span>

                <a href="{{ route('etudiant.formations') }}"
                    class="{{ request()->routeIs('etudiant.formations') ? 'active' : '' }}">
                    Mes formations
                </a>

                <a href="{{ route('etudiant.emploi-du-temps') }}"
                    class="{{ request()->routeIs('etudiant.emploi-du-temps') ? 'active' : '' }}">
                    Emploi du temps
                </a>

                <a href="{{ route('etudiant.absences') }}"
                    class="{{ request()->routeIs('etudiant.absences') ? 'active' : '' }}">
                    Mes absences
                </a>

                <a href="{{ route('etudiant.paiements') }}"
                    class="{{ request()->routeIs('etudiant.paiements') ? 'active' : '' }}">
                    Mes paiements
                </a>

                @endif

                <span class="menu-heading">Mon compte</span>

                <a href="{{ route('profil.edit') }}"
                    class="{{ request()->routeIs('profil.*') ? 'active' : '' }}">
                    Mon profil
                </a>

                <a href="{{ route('accueil') }}">
                    Retour au site
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="logout-button">
                        Déconnexion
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
        <p>
            &copy; {{ date('Y') }} {{ config('app.name') }}.
            Tous droits réservés.
        </p>
    </footer>

</body>

</html>