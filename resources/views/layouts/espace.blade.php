{{--
    Layout MINIMAL (étape 0 #5) pour afficher les pages en attendant
    le layout complet du Membre B (B2) : menus par rôle, alertes, CSS responsive.
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — {{ config('app.name') }}</title>
</head>
<body>
    <nav>
        <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }})
        | <a href="{{ route(auth()->user()->dashboardRoute()) }}">Tableau de bord</a>
        @if (auth()->user()->isAdmin())
            | <a href="{{ route('admin.comptes.index') }}">Comptes</a>
            | <a href="{{ route('admin.categories.index') }}">Catégories</a>
            | <a href="{{ route('admin.etudiants.index') }}">Étudiants</a>
            | <a href="{{ route('admin.formateurs.index') }}">Formateurs</a>
            | <a href="{{ route('admin.formations.index') }}">Formations</a>
            | <a href="{{ route('admin.inscriptions.index') }}">Inscriptions</a>
        @endif
        @if (auth()->user()->isEtudiant())
            | <a href="{{ route('etudiant.formations') }}">Mes formations</a>
            | <a href="{{ route('etudiant.emploi-du-temps') }}">Emploi du temps</a>
            | <a href="{{ route('etudiant.absences') }}">Absences</a>
            | <a href="{{ route('etudiant.paiements') }}">Paiements</a>
        @endif
        | <a href="{{ route('accueil') }}">Site</a>
        | <a href="{{ route('profil.edit') }}">Mon profil</a>
        | <form method="POST" action="{{ route('logout') }}" style="display:inline">
            @csrf
            <button type="submit">Déconnexion</button>
        </form>
    </nav>
    <hr>

    @if (session('success'))
        <p style="color: green">{{ session('success') }}</p>
    @endif
    @if (session('error'))
        <p style="color: red">{{ session('error') }}</p>
    @endif

    <main>
        @yield('content')
    </main>
</body>
</html>
