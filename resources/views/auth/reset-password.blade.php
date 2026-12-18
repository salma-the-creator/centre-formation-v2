@extends('auth.layout')

@section('title', 'Nouveau mot de passe')

@section('content')
    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="champ">
            <label for="email">Email <span class="requis">*</span></label>
            <input type="email" id="email" name="email" value="{{ old('email', $email) }}" required
                   autocomplete="username" @class(['invalide' => $errors->has('email')])>
            @error('email') <div class="erreur">{{ $message }}</div> @enderror
        </div>

        <div class="champ">
            <label for="password">Nouveau mot de passe <span class="requis">*</span></label>
            <input type="password" id="password" name="password" required autocomplete="new-password"
                   @class(['invalide' => $errors->has('password')])>
            @error('password') <div class="erreur">{{ $message }}</div> @enderror
        </div>

        <div class="champ">
            <label for="password_confirmation">Confirmation <span class="requis">*</span></label>
            <input type="password" id="password_confirmation" name="password_confirmation" required
                   autocomplete="new-password">
        </div>

        <button type="submit">Enregistrer</button>
    </form>
@endsection
