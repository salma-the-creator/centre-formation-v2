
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

                <a href="{{ route(auth()->user()->dashboardRoute()) }}">
                    Tableau de bord
                </a>

                @if (auth()->user()->isAdmin())
                    <span class="menu-heading">Administration</span>

                    <a href="{{ route('admin.comptes.index') }}">Comptes</a>
                    <a href="{{ route('admin.categories.index') }}">Catégories</a>
                    <a href="{{ route('admin.etudiants.index') }}">Étudiants</a>
                    <a href="{{ route('admin.formateurs.index') }}">Formateurs</a>
                    <a href="{{ route('admin.formations.index') }}">Formations</a>
                    <a href="{{ route('admin.groupes.index') }}">Groupes</a>
                    <a href="{{ route('admin.salles.index') }}">Salles</a>
                    <a href="{{ route('admin.seances.index') }}">Séances / Planning</a>
                    <a href="{{ route('admin.inscriptions.index') }}">Inscriptions</a>
                    <a href="{{ route('admin.paiements.index') }}">Paiements</a>
                @endif

                @if (auth()->user()->isFormateur())
                    <span class="menu-heading">Espace formateur</span>
                    <p class="menu-information">
                        Les autres fonctionnalités seront ajoutées
                        avec les modules de gestion des séances et présences.
                    </p>
                @endif

                @if (auth()->user()->isEtudiant())
                    <span class="menu-heading">Mon suivi</span>

                    <a href="{{ route('etudiant.formations') }}">Mes formations</a>
                    <a href="{{ route('etudiant.emploi-du-temps') }}">Emploi du temps</a>
                    <a href="{{ route('etudiant.absences') }}">Mes absences</a>
                    <a href="{{ route('etudiant.paiements') }}">Mes paiements</a>
                @endif

                <span class="menu-heading">Mon compte</span>

                <a href="{{ route('profil.edit') }}">Mon profil</a>
                <a href="{{ route('accueil') }}">Retour au site</a>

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
