@extends('auth.layout')

@section('title', 'Connexion')

@section('content')
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="champ">
            <label for="email">Email <span class="requis">*</span></label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                   autocomplete="username" @class(['invalide' => $errors->has('email')])>
            @error('email') <div class="erreur">{{ $message }}</div> @enderror
        </div>

        <div class="champ">
            <label for="password">Mot de passe <span class="requis">*</span></label>
            <input type="password" id="password" name="password" required autocomplete="current-password"
                   @class(['invalide' => $errors->has('password')])>
            @error('password') <div class="erreur">{{ $message }}</div> @enderror
        </div>

        <div class="ligne">
            <label style="font-weight: normal; margin: 0;">
                <input type="checkbox" name="remember" @checked(old('remember'))> Se souvenir de moi
            </label>
            <a href="{{ route('password.request') }}">Mot de passe oublié ?</a>
        </div>

        <button type="submit">Se connecter</button>
    </form>

    <p class="bas"><a href="{{ route('accueil') }}">← Retour au site</a></p>
@endsection
