{{-- Champs communs create / edit. Variables : $formation, $categories. --}}
@php($req = '<span style="color: red">*</span>')

<p>
    <label for="code">Code {!! $req !!}</label><br>
    <input type="text" id="code" name="code" value="{{ old('code', $formation->code) }}" required maxlength="20">
    @error('code') <br><span style="color: red">{{ $message }}</span> @enderror
</p>

<p>
    <label for="intitule">Intitulé {!! $req !!}</label><br>
    <input type="text" id="intitule" name="intitule" value="{{ old('intitule', $formation->intitule) }}" required maxlength="150" size="50">
    @error('intitule') <br><span style="color: red">{{ $message }}</span> @enderror
</p>

<p>
    <label for="categorie_id">Catégorie {!! $req !!}</label><br>
    <select id="categorie_id" name="categorie_id" required>
        <option value="">— Choisir —</option>
        @foreach ($categories as $categorie)
            <option value="{{ $categorie->id }}" @selected((int) old('categorie_id', $formation->categorie_id) === $categorie->id)>
                {{ $categorie->nom }}
            </option>
        @endforeach
    </select>
    @error('categorie_id') <br><span style="color: red">{{ $message }}</span> @enderror
</p>

<p>
    <label for="description">Description</label><br>
    <textarea id="description" name="description" rows="5" cols="60" maxlength="5000">{{ old('description', $formation->description) }}</textarea>
    @error('description') <br><span style="color: red">{{ $message }}</span> @enderror
</p>

<p>
    <label for="duree">Durée (heures) {!! $req !!}</label><br>
    <input type="number" id="duree" name="duree" value="{{ old('duree', $formation->duree) }}" required min="1" max="2000" step="1">
    @error('duree') <br><span style="color: red">{{ $message }}</span> @enderror
</p>

<p>
    <label for="prix">Prix (DH) {!! $req !!}</label><br>
    <input type="number" id="prix" name="prix" value="{{ old('prix', $formation->prix) }}" required min="0" step="0.01">
    @error('prix') <br><span style="color: red">{{ $message }}</span> @enderror
</p>

<p>
    <label for="niveau">Niveau {!! $req !!}</label><br>
    <select id="niveau" name="niveau" required>
        @foreach (['debutant' => 'Débutant', 'intermediaire' => 'Intermédiaire', 'avance' => 'Avancé'] as $valeur => $libelle)
            <option value="{{ $valeur }}" @selected(old('niveau', $formation->niveau) === $valeur)>{{ $libelle }}</option>
        @endforeach
    </select>
    @error('niveau') <br><span style="color: red">{{ $message }}</span> @enderror
</p>

<p>
    <label for="image">Image (JPG, PNG ou WEBP, 2 Mo maximum)</label><br>
    @if ($formation->image_url)
        <img src="{{ $formation->image_url }}" alt="Image actuelle" width="160"><br>
    @endif
    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
    @error('image') <br><span style="color: red">{{ $message }}</span> @enderror
</p>

<p>
    {{-- Le champ caché envoie 0 quand la case n'est pas cochée --}}
    <input type="hidden" name="disponible" value="0">
    <label>
        <input type="checkbox" name="disponible" value="1" @checked(old('disponible', $formation->disponible))>
        Disponible (ouverte aux inscriptions et visible dans le catalogue)
    </label>
</p>

<p>
    <input type="hidden" name="archivee" value="0">
    <label>
        <input type="checkbox" name="archivee" value="1" @checked(old('archivee', $formation->archivee))>
        Archivée (retirée du catalogue, historique conservé)
    </label>
</p>

<p><small>{!! $req !!} champ obligatoire</small></p>
