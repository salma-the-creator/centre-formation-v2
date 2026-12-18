{{-- Champs communs create / edit. Variable : $formateur (avec ->user en modification). --}}
@php($req = '<span style="color: red">*</span>')

<fieldset>
    <legend>Identité</legend>

    <p>
        <label for="nom">Nom {!! $req !!}</label><br>
        <input type="text" id="nom" name="nom" value="{{ old('nom', $formateur->nom) }}" required maxlength="100">
        @error('nom') <br><span style="color: red">{{ $message }}</span> @enderror
    </p>

    <p>
        <label for="prenom">Prénom {!! $req !!}</label><br>
        <input type="text" id="prenom" name="prenom" value="{{ old('prenom', $formateur->prenom) }}" required maxlength="100">
        @error('prenom') <br><span style="color: red">{{ $message }}</span> @enderror
    </p>

    <p>
        <label for="photo">Photo (JPG, PNG ou WEBP, 2 Mo maximum)</label><br>
        @if ($formateur->photo_url)
            <img src="{{ $formateur->photo_url }}" alt="Photo actuelle" width="80"><br>
        @endif
        <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">
        @error('photo') <br><span style="color: red">{{ $message }}</span> @enderror
    </p>
</fieldset>

<fieldset>
    <legend>Contact</legend>

    <p>
        <label for="email">Email {!! $req !!}</label><br>
        <input type="email" id="email" name="email" value="{{ old('email', $formateur->user?->email) }}" required maxlength="255">
        @error('email') <br><span style="color: red">{{ $message }}</span> @enderror
    </p>

    <p>
        <label for="telephone">Téléphone {!! $req !!}</label><br>
        <input type="tel" id="telephone" name="telephone" value="{{ old('telephone', $formateur->telephone) }}" required maxlength="20">
        @error('telephone') <br><span style="color: red">{{ $message }}</span> @enderror
    </p>
</fieldset>

<fieldset>
    <legend>Profil professionnel</legend>

    <p>
        <label for="specialite">Spécialité {!! $req !!}</label><br>
        <input type="text" id="specialite" name="specialite" value="{{ old('specialite', $formateur->specialite) }}" required maxlength="150" size="40">
        @error('specialite') <br><span style="color: red">{{ $message }}</span> @enderror
    </p>

    <p>
        <label for="diplome">Diplôme</label><br>
        <input type="text" id="diplome" name="diplome" value="{{ old('diplome', $formateur->diplome) }}" maxlength="150" size="40">
        @error('diplome') <br><span style="color: red">{{ $message }}</span> @enderror
    </p>

    <p>
        <label for="experience">Expérience (années) {!! $req !!}</label><br>
        <input type="number" id="experience" name="experience" value="{{ old('experience', $formateur->experience) }}" required min="0" max="60" step="1">
        @error('experience') <br><span style="color: red">{{ $message }}</span> @enderror
    </p>

    <p>
        <label for="tarif_horaire">Tarif horaire (DH) {!! $req !!}</label><br>
        <input type="number" id="tarif_horaire" name="tarif_horaire" value="{{ old('tarif_horaire', $formateur->tarif_horaire) }}" required min="0" step="0.01">
        @error('tarif_horaire') <br><span style="color: red">{{ $message }}</span> @enderror
    </p>

    <p>
        <label for="statut">Statut {!! $req !!}</label><br>
        <select id="statut" name="statut" required>
            @foreach (\App\Models\Formateur::STATUTS as $s)
                <option value="{{ $s }}" @selected(old('statut', $formateur->statut) === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        @error('statut') <br><span style="color: red">{{ $message }}</span> @enderror
    </p>
</fieldset>
