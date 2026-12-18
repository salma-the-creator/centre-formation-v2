<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Connexion') — {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 1rem;
               font-family: system-ui, sans-serif; background: #f1f5f9; color: #1e293b; }
        .carte { width: 100%; max-width: 400px; background: #fff; border-radius: 10px; padding: 2rem;
                 box-shadow: 0 4px 20px rgba(0,0,0,.08); }
        h1 { margin: 0 0 1.5rem; font-size: 1.4rem; text-align: center; }
        label { display: block; margin-bottom: .3rem; font-weight: 600; font-size: .9rem; }
        .requis { color: #dc2626; }
        input[type=email], input[type=password] { width: 100%; padding: .6rem .7rem; border: 1px solid #cbd5e1;
               border-radius: 6px; font-size: 1rem; }
        input.invalide { border-color: #dc2626; }
        .champ { margin-bottom: 1rem; }
        .erreur { color: #dc2626; font-size: .85rem; margin-top: .25rem; }
        .alerte { padding: .7rem .9rem; border-radius: 6px; margin-bottom: 1rem; font-size: .9rem; }
        .alerte-succes { background: #dcfce7; color: #166534; }
        .alerte-erreur { background: #fee2e2; color: #991b1b; }
        button { width: 100%; padding: .7rem; border: 0; border-radius: 6px; background: #1d4ed8; color: #fff;
                 font-size: 1rem; cursor: pointer; }
        button:hover { background: #1e40af; }
        .ligne { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; font-size: .9rem; }
        a { color: #1d4ed8; }
        .bas { text-align: center; margin-top: 1rem; font-size: .9rem; }
    </style>
</head>
<body>
    <main class="carte">
        <h1>@yield('title', 'Connexion')</h1>

        @if (session('success'))
            <div class="alerte alerte-succes">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
