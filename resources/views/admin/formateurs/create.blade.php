@extends('layouts.espace')

@section('title', 'Nouveau formateur')

@section('content')
    <h1>Nouveau formateur</h1>

    {{-- enctype obligatoire pour envoyer la photo --}}
    <form method="POST" action="{{ route('admin.formateurs.store') }}" enctype="multipart/form-data">
        @csrf

        @include('admin.formateurs._form')

        <fieldset>
            <legend>Compte de connexion</legend>

            <p>
                <label for="password">Mot de passe <span style="color: red">*</span> (8 caractères minimum)</label><br>
                <input type="password" id="password" name="password" required autocomplete="new-password">
                @error('password') <br><span style="color: red">{{ $message }}</span> @enderror
            </p>

            <p>
                <label for="password_confirmation">Confirmation <span style="color: red">*</span></label><br>
                <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
            </p>
        </fieldset>

        <p><small><span style="color: red">*</span> champ obligatoire</small></p>

        <button type="submit">Enregistrer</button>
        <a href="{{ route('admin.formateurs.index') }}">Annuler</a>
    </form>
@endsection
