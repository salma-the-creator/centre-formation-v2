<div class="form-group">
    <label for="nom">Nom du groupe</label>
    <input
        type="text"
        id="nom"
        name="nom"
        value="{{ old('nom', $groupe->nom) }}"
        required
    >
    @error('nom') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="form-group">
    <label for="formation_id">Formation</label>
    <select id="formation_id" name="formation_id" required>
        <option value="">Sélectionner une formation</option>
        @foreach($formations as $formation)
            <option value="{{ $formation->id }}"
                @selected(old('formation_id', $groupe->formation_id) == $formation->id)>
                {{ $formation->code }} - {{ $formation->intitule }}
            </option>
        @endforeach
    </select>
    @error('formation_id') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="form-group">
    <label for="formateur_id">Formateur</label>
    <select id="formateur_id" name="formateur_id" required>
        <option value="">Sélectionner un formateur</option>
        @foreach($formateurs as $formateur)
            <option value="{{ $formateur->id }}"
                @selected(old('formateur_id', $groupe->formateur_id) == $formateur->id)>
                {{ $formateur->nom_complet }}
            </option>
        @endforeach
    </select>
    @error('formateur_id') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="form-group">
    <label for="date_debut">Date de début</label>
    <input
        type="date"
        id="date_debut"
        name="date_debut"
        value="{{ old('date_debut', $groupe->date_debut?->format('Y-m-d')) }}"
        required
    >
    @error('date_debut') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="form-group">
    <label for="date_fin">Date de fin</label>
    <input
        type="date"
        id="date_fin"
        name="date_fin"
        value="{{ old('date_fin', $groupe->date_fin?->format('Y-m-d')) }}"
        required
    >
    @error('date_fin') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="form-group">
    <label for="capacite">Capacité maximale</label>
    <input
        type="number"
        id="capacite"
        name="capacite"
        min="1"
        value="{{ old('capacite', $groupe->capacite) }}"
        required
    >
    @error('capacite') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="form-group">
    <label for="statut">Statut</label>
    <select id="statut" name="statut" required>
        <option value="planifie" @selected(old('statut', $groupe->statut) === 'planifie')>
            Planifié
        </option>
        <option value="en_cours" @selected(old('statut', $groupe->statut) === 'en_cours')>
            En cours
        </option>
        <option value="termine" @selected(old('statut', $groupe->statut) === 'termine')>
            Terminé
        </option>
    </select>
    @error('statut') <p class="error">{{ $message }}</p> @enderror
</div>

<button type="submit" class="btn btn-primary">{{ $bouton }}</button>
<a href="{{ route('admin.groupes.index') }}" class="btn">Annuler</a>
