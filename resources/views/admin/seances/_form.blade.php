
<div class="form-group">
    <label for="groupe_id">Groupe *</label>

    <select name="groupe_id" id="groupe_id" required>
        <option value="">-- Sélectionner un groupe --</option>

        @foreach($groupes as $groupe)
            <option value="{{ $groupe->id }}"
                @selected((string) old('groupe_id', $seance->groupe_id) === (string) $groupe->id)>
                {{ $groupe->nom }}
                - {{ $groupe->formation->intitule ?? '' }}
                ({{ $groupe->formateur->nom_complet ?? 'Sans formateur' }})
            </option>
        @endforeach
    </select>

    @error('groupe_id')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="salle_id">Salle *</label>

    <select name="salle_id" id="salle_id" required>
        <option value="">-- Sélectionner une salle --</option>

        @foreach($salles as $salle)
            <option value="{{ $salle->id }}"
                @selected((string) old('salle_id', $seance->salle_id) === (string) $salle->id)>
                {{ $salle->nom }} - {{ $salle->capacite }} places
                ({{ $salle->type }})
            </option>
        @endforeach
    </select>

    @error('salle_id')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="date">Date *</label>

    <input
        type="date"
        id="date"
        name="date"
        value="{{ old('date', $seance->date ? $seance->date->format('Y-m-d') : '') }}"
        required
    >

    @error('date')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="heure_debut">Heure de début *</label>

    <input
        type="time"
        id="heure_debut"
        name="heure_debut"
        value="{{ old('heure_debut', $seance->heure_debut ? substr((string) $seance->heure_debut, 0, 5) : '09:00') }}"
        required
    >

    @error('heure_debut')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="heure_fin">Heure de fin *</label>

    <input
        type="time"
        id="heure_fin"
        name="heure_fin"
        value="{{ old('heure_fin', $seance->heure_fin ? substr((string) $seance->heure_fin, 0, 5) : '11:00') }}"
        required
    >

    @error('heure_fin')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="contenu">Contenu de la séance</label>

    <textarea
        id="contenu"
        name="contenu"
        rows="4"
        placeholder="Description du programme de la séance..."
    >{{ old('contenu', $seance->contenu) }}</textarea>

    @error('contenu')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="statut">Statut *</label>

    <select name="statut" id="statut" required>
        <option value="planifiee"
            @selected(old('statut', $seance->statut ?? 'planifiee') === 'planifiee')>
            Planifiée
        </option>

        <option value="realisee"
            @selected(old('statut', $seance->statut) === 'realisee')>
            Réalisée
        </option>

        <option value="annulee"
            @selected(old('statut', $seance->statut) === 'annulee')>
            Annulée
        </option>
    </select>

    @error('statut')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>
