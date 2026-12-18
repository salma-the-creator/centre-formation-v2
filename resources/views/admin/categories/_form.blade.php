{{--
    Champs communs à create et edit. Variable : $categorie.
    old('champ', valeur) : réaffiche la saisie après une erreur de validation,
    sinon la valeur enregistrée (en modification).
--}}
<p>
    <label for="nom">Nom <span style="color: red">*</span></label><br>
    <input type="text" id="nom" name="nom" value="{{ old('nom', $categorie->nom) }}" required maxlength="100">
    @error('nom') <br><span style="color: red">{{ $message }}</span> @enderror
</p>

<p>
    <label for="description">Description</label><br>
    <textarea id="description" name="description" rows="4" cols="50" maxlength="1000">{{ old('description', $categorie->description) }}</textarea>
    @error('description') <br><span style="color: red">{{ $message }}</span> @enderror
</p>

<p><small><span style="color: red">*</span> champ obligatoire</small></p>
