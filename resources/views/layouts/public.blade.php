
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Accueil') — {{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <div class="container header-content">
            <a class="brand" href="{{ route('accueil') }}">
                {{ config('app.name') }}
            </a>

            <nav class="main-nav" aria-label="Navigation principale">
                <a href="{{ route('accueil') }}">Accueil</a>
                <a href="{{ route('presentation') }}">Le centre</a>
                <a href="{{ route('catalogue') }}">Formations</a>
                <a href="{{ route('contact') }}">Contact</a>

                @auth
                    <a class="nav-button"
                       href="{{ route(auth()->user()->dashboardRoute()) }}">
                        Mon espace
                    </a>
                @else
                    <a class="nav-button" href="{{ route('login') }}">
                        Se connecter
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="container page-content">
        @include('partials.alerts')

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>
                &copy; {{ date('Y') }} {{ config('app.name') }}.
                Tous droits réservés.
            </p>
        </div>
    </footer>
</body>
</html>
