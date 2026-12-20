
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Connexion') — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-body">
    <main class="auth-card">
        <a href="{{ route('accueil') }}" class="auth-brand">
            <span class="auth-brand-icon">CF</span>
            <span>{{ config('app.name') }}</span>
        </a>

        <div class="auth-heading">
            <span class="auth-eyebrow">ESPACE PERSONNEL</span>
            <h1>@yield('title', 'Connexion')</h1>
            <p>Accédez à votre espace et retrouvez vos informations.</p>
        </div>

        @if (session('success'))
            <div class="alerte alerte-succes">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alerte alerte-erreur">
                Veuillez vérifier les informations saisies.
            </div>
        @endif

        @yield('content')

        <div class="auth-footer">
            <a href="{{ route('accueil') }}">← Retour au site</a>
            <span>© {{ date('Y') }} {{ config('app.name') }}</span>
        </div>
    </main>
</body>
</html>
