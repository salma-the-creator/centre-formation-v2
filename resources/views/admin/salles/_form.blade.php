<div class="form-group">
    <label for="nom">Nom de la salle</label>
    <input
        type="text"
        id="nom"
        name="nom"
        value="{{ old('nom', $salle->nom) }}"
        required
    >
    @error('nom') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="form-group">
    <label for="capacite">Capacité maximale</label>
    <input
        type="number"
        id="capacite"
        name="capacite"
        min="1"
        max="65535"
        value="{{ old('capacite', $salle->capacite) }}"
        required
    >
    @error('capacite') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="form-group">
    <label for="type">Type de salle</label>
    <select id="type" name="type" required>
        <option value="">Sélectionner un type</option>
        <option value="informatique" @selected(old('type', $salle->type) === 'informatique')>
            Informatique
        </option>
        <option value="cours" @selected(old('type', $salle->type) === 'cours')>
            Salle de cours
        </option>
        <option value="conference" @selected(old('type', $salle->type) === 'conference')>
            Conférence
        </option>
    </select>
    @error('type') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="form-group">
    <label for="equipements">Équipements</label>
    <textarea
        id="equipements"
        name="equipements"
        rows="3"
        placeholder="Exemple : vidéoprojecteur, ordinateurs, tableau..."
    >{{ old('equipements', is_array($salle->equipements) ? implode(', ', $salle->equipements ?? []) : $salle->equipements) }}</textarea>
    @error('equipements') <p class="error">{{ $message }}</p> @enderror
    <small>Sépare les équipements par des virgules.</small>
</div>

<div class="form-group">
    <label for="statut">Statut</label>
    <select id="statut" name="statut" required>
        <option value="en_service" @selected(old('statut', $salle->statut) === 'en_service')>
            En service
        </option>
        <option value="hors_service" @selected(old('statut', $salle->statut) === 'hors_service')>
            Hors service
        </option>
    </select>
    @error('statut') <p class="error">{{ $message }}</p> @enderror
</div>

<button type="submit" class="btn btn-primary">{{ $bouton }}</button>
<a href="{{ route('admin.salles.index') }}" class="btn">Annuler</a>
