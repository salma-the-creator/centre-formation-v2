@extends('layouts.espace')

@section('title', 'Nouveau compte')

@section('content')
    <h1>Nouveau compte</h1>

    <form method="POST" action="{{ route('admin.comptes.store') }}">
        @csrf

        @include('admin.comptes._champs')

        <p>
            <label for="password">Mot de passe * (8 caractères minimum)</label><br>
            <input type="password" id="password" name="password" required autocomplete="new-password">
            @error('password') <br><span style="color: red">{{ $message }}</span> @enderror
        </p>

        <p>
            <label for="password_confirmation">Confirmation du mot de passe *</label><br>
            <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
        </p>

        <button type="submit">Créer le compte</button>
        <a href="{{ route('admin.comptes.index') }}">Annuler</a>
    </form>
@endsection
