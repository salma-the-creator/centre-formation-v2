@extends('layouts.public')

@section('title', 'Contact')

@section('content')
    <h1>Contact</h1>

    <p>Une question sur une formation, une inscription ou un paiement ? Écrivez-nous.</p>

    <form method="POST" action="{{ route('contact.envoyer') }}">
        @csrf

        <p>
            <label for="nom">Nom complet <span style="color: red">*</span></label><br>
            <input type="text" id="nom" name="nom" value="{{ old('nom') }}" required maxlength="100">
            @error('nom') <br><span style="color: red">{{ $message }}</span> @enderror
        </p>

        <p>
            <label for="email">Email <span style="color: red">*</span></label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required maxlength="255">
            @error('email') <br><span style="color: red">{{ $message }}</span> @enderror
        </p>

        <p>
            <label for="telephone">Téléphone</label><br>
            <input type="tel" id="telephone" name="telephone" value="{{ old('telephone') }}" maxlength="20">
            @error('telephone') <br><span style="color: red">{{ $message }}</span> @enderror
        </p>

        <p>
            <label for="sujet">Sujet <span style="color: red">*</span></label><br>
            <input type="text" id="sujet" name="sujet" value="{{ old('sujet') }}" required maxlength="150" size="50">
            @error('sujet') <br><span style="color: red">{{ $message }}</span> @enderror
        </p>

        <p>
            <label for="message">Message <span style="color: red">*</span></label><br>
            <textarea id="message" name="message" rows="6" cols="60" required minlength="10" maxlength="3000">{{ old('message') }}</textarea>
            @error('message') <br><span style="color: red">{{ $message }}</span> @enderror
        </p>

        <p><small><span style="color: red">*</span> champ obligatoire</small></p>

        <button type="submit">Envoyer</button>
    </form>
@endsection
