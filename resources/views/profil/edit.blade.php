@extends('layouts.espace')

@section('title', 'Mon profil')

@section('content')
    <h1>Mon profil</h1>

    <p>
        <strong>Nom :</strong> {{ $user->name }}<br>
        <strong>Email :</strong> {{ $user->email }}<br>
        <strong>Rôle :</strong> {{ ucfirst($user->role) }}
    </p>

    <h2>Changer mon mot de passe</h2>

    <form method="POST" action="{{ route('profil.password') }}">
        @csrf
        @method('PUT')

        <p>
            <label for="current_password">Mot de passe actuel *</label><br>
            <input type="password" id="current_password" name="current_password" required autocomplete="current-password">
            @error('current_password') <br><span style="color: red">{{ $message }}</span> @enderror
        </p>

        <p>
            <label for="password">Nouveau mot de passe * (8 caractères minimum)</label><br>
            <input type="password" id="password" name="password" required autocomplete="new-password">
            @error('password') <br><span style="color: red">{{ $message }}</span> @enderror
        </p>

        <p>
            <label for="password_confirmation">Confirmation *</label><br>
            <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
        </p>

        <button type="submit">Modifier le mot de passe</button>
    </form>
@endsection
