{{--
    Layout public MINIMAL pour afficher les pages du site (A9),
    en attendant le layout public complet du Membre B (B2) : CSS responsive, pied de page, etc.
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — {{ config('app.name') }}</title>
</head>
<body>
    <header>
        <strong><a href="{{ route('accueil') }}">{{ config('app.name') }}</a></strong>
        <nav style="display: inline">
            | <a href="{{ route('accueil') }}">Accueil</a>
            | <a href="{{ route('presentation') }}">Le centre</a>
            | <a href="{{ route('catalogue') }}">Formations</a>
            | <a href="{{ route('contact') }}">Contact</a>
            |
            @auth
                <a href="{{ route(auth()->user()->dashboardRoute()) }}">Mon espace</a>
            @else
                <a href="{{ route('login') }}">Se connecter</a>
            @endauth
        </nav>
    </header>
    <hr>

    @if (session('success'))
        <p style="color: green">{{ session('success') }}</p>
    @endif

    <main>
        @yield('content')
    </main>

    <hr>
    <footer>
        <small>&copy; {{ date('Y') }} {{ config('app.name') }}</small>
    </footer>
</body>
</html>
