@extends('layouts.espace')

@section('title', 'Modifier un compte')

@section('content')
    <h1>Modifier le compte de {{ $user->name }}</h1>

    <form method="POST" action="{{ route('admin.comptes.update', $user) }}">
        @csrf
        @method('PUT')

        @include('admin.comptes._champs')

        <button type="submit">Enregistrer</button>
        <a href="{{ route('admin.comptes.index') }}">Retour à la liste</a>
    </form>

    <hr>

    <h2>Réinitialiser le mot de passe</h2>

    <form method="POST" action="{{ route('admin.comptes.password', $user) }}"
          onsubmit="return confirm('Réinitialiser le mot de passe de ce compte ?')">
        @csrf
        @method('PUT')

        <p>
            <label for="password">Nouveau mot de passe * (8 caractères minimum)</label><br>
            <input type="password" id="password" name="password" required autocomplete="new-password">
            @error('password') <br><span style="color: red">{{ $message }}</span> @enderror
        </p>

        <p>
            <label for="password_confirmation">Confirmation *</label><br>
            <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
        </p>

        <button type="submit">Réinitialiser le mot de passe</button>
    </form>
@endsection
