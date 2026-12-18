{{-- Champs communs create / edit. Variable : $etudiant (avec ->user en modification). --}}
@php($req = '<span style="color: red">*</span>')

<fieldset>
    <legend>Identité</legend>

    <p>
        <label for="matricule">Matricule {!! $req !!}</label><br>
        <input type="text" id="matricule" name="matricule" value="{{ old('matricule', $etudiant->matricule) }}" required maxlength="20">
        @error('matricule') <br><span style="color: red">{{ $message }}</span> @enderror
    </p>

    <p>
        <label for="nom">Nom {!! $req !!}</label><br>
        <input type="text" id="nom" name="nom" value="{{ old('nom', $etudiant->nom) }}" required maxlength="100">
        @error('nom') <br><span style="color: red">{{ $message }}</span> @enderror
    </p>

    <p>
        <label for="prenom">Prénom {!! $req !!}</label><br>
        <input type="text" id="prenom" name="prenom" value="{{ old('prenom', $etudiant->prenom) }}" required maxlength="100">
        @error('prenom') <br><span style="color: red">{{ $message }}</span> @enderror
    </p>

    <p>
        <label for="date_naissance">Date de naissance {!! $req !!}</label><br>
        <input type="date" id="date_naissance" name="date_naissance" required
               value="{{ old('date_naissance', $etudiant->date_naissance?->format('Y-m-d')) }}">
        @error('date_naissance') <br><span style="color: red">{{ $message }}</span> @enderror
    </p>

    <p>
        <label for="sexe">Sexe</label><br>
        <select id="sexe" name="sexe">
            <option value="">—</option>
            <option value="F" @selected(old('sexe', $etudiant->sexe) === 'F')>Féminin</option>
            <option value="M" @selected(old('sexe', $etudiant->sexe) === 'M')>Masculin</option>
        </select>
        @error('sexe') <br><span style="color: red">{{ $message }}</span> @enderror
    </p>

    <p>
        <label for="cin">CIN</label><br>
        <input type="text" id="cin" name="cin" value="{{ old('cin', $etudiant->cin) }}" maxlength="20">
        @error('cin') <br><span style="color: red">{{ $message }}</span> @enderror
    </p>

    <p>
        <label for="photo">Photo (JPG, PNG ou WEBP, 2 Mo maximum)</label><br>
        @if ($etudiant->photo_url)
            <img src="{{ $etudiant->photo_url }}" alt="Photo actuelle" width="80"><br>
        @endif
        <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">
        @error('photo') <br><span style="color: red">{{ $message }}</span> @enderror
    </p>
</fieldset>

<fieldset>
    <legend>Contact</legend>

    <p>
        <label for="email">Email {!! $req !!}</label><br>
        <input type="email" id="email" name="email" value="{{ old('email', $etudiant->user?->email) }}" required maxlength="255">
        @error('email') <br><span style="color: red">{{ $message }}</span> @enderror
    </p>

    <p>
        <label for="telephone">Téléphone {!! $req !!}</label><br>
        <input type="tel" id="telephone" name="telephone" value="{{ old('telephone', $etudiant->telephone) }}" required maxlength="20">
        @error('telephone') <br><span style="color: red">{{ $message }}</span> @enderror
    </p>

    <p>
        <label for="adresse">Adresse</label><br>
        <input type="text" id="adresse" name="adresse" value="{{ old('adresse', $etudiant->adresse) }}" maxlength="255" size="50">
        @error('adresse') <br><span style="color: red">{{ $message }}</span> @enderror
    </p>
</fieldset>

<fieldset>
    <legend>Dossier</legend>

    <p>
        <label for="date_inscription">Date d'inscription {!! $req !!}</label><br>
        <input type="date" id="date_inscription" name="date_inscription" required
               value="{{ old('date_inscription', $etudiant->date_inscription?->format('Y-m-d')) }}">
        @error('date_inscription') <br><span style="color: red">{{ $message }}</span> @enderror
    </p>

    <p>
        <label for="statut">Statut {!! $req !!}</label><br>
        <select id="statut" name="statut" required>
            @foreach (\App\Models\Etudiant::STATUTS as $s)
                <option value="{{ $s }}" @selected(old('statut', $etudiant->statut) === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        @error('statut') <br><span style="color: red">{{ $message }}</span> @enderror
    </p>
</fieldset>
