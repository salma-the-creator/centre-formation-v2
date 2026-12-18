@extends('auth.layout')

@section('title', 'Mot de passe oublié')

@section('content')
    <p style="font-size: .9rem; color: #475569;">
        Indiquez l'adresse email de votre compte : nous vous enverrons un lien pour choisir un nouveau mot de passe.
    </p>

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="champ">
            <label for="email">Email <span class="requis">*</span></label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                   @class(['invalide' => $errors->has('email')])>
            @error('email') <div class="erreur">{{ $message }}</div> @enderror
        </div>

        <button type="submit">Envoyer le lien</button>
    </form>

    <p class="bas"><a href="{{ route('login') }}">← Retour à la connexion</a></p>
@endsection
