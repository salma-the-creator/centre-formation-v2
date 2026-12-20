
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

                <a href="{{ route('accueil') }}"
                    class="{{ request()->routeIs('accueil') ? 'active' : '' }}">
                    <svg class="public-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1z"/>
                    </svg>
                    <span>Accueil</span>
                </a>

                <a href="{{ route('presentation') }}"
                    class="{{ request()->routeIs('presentation') ? 'active' : '' }}">
                    <svg class="public-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M3 21V5l9-3 9 3v16M3 10h18M8 10v11m8-11v11"/>
                    </svg>
                    <span>Le centre</span>
                </a>

                <a href="{{ route('catalogue') }}"
                    class="{{ request()->routeIs('catalogue') ? 'active' : '' }}">
                    <svg class="public-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5z"/>
                        <path d="M4 17.5A2.5 2.5 0 0 1 6.5 15H20"/>
                    </svg>
                    <span>Formations</span>
                </a>

                <a href="{{ route('contact') }}"
                    class="{{ request()->routeIs('contact') ? 'active' : '' }}">
                    <svg class="public-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path d="m3 7 9 6 9-6"/>
                    </svg>
                    <span>Contact</span>
                </a>

                @auth
                    <a class="nav-button"
                        href="{{ route(auth()->user()->dashboardRoute()) }}">
                        <svg class="public-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 21a8 8 0 0 1 16 0"/>
                        </svg>
                        <span>Mon espace</span>
                    </a>
                @else
                    <a class="nav-button" href="{{ route('login') }}">
                        <svg class="public-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M10 17l5-5-5-5m5 5H3"/>
                            <path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>
                        </svg>
                        <span>Se connecter</span>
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
