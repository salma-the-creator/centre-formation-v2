@extends('layouts.espace')

@section('title', 'Nouvelle inscription')

@section('content')
    <h1>Nouvelle inscription</h1>

    {{-- ÉTAPE 1 : étudiant + formation (formulaire GET : recharge la page avec les groupes) --}}
    <fieldset>
        <legend>Étape 1 — Étudiant et formation</legend>

        <form method="GET" action="{{ route('admin.inscriptions.create') }}">
            <p>
                <label for="etudiant_id">Étudiant (actif) <span style="color: red">*</span></label><br>
                <select id="etudiant_id" name="etudiant_id" required>
                    <option value="">— Choisir —</option>
                    @foreach ($etudiants as $e)
                        <option value="{{ $e->id }}" @selected(old('etudiant_id', $etudiant?->id) == $e->id)>
                            {{ $e->matricule }} — {{ $e->nom }} {{ $e->prenom }}
                        </option>
                    @endforeach
                </select>
            </p>

            <p>
                <label for="formation_id">Formation (disponible) <span style="color: red">*</span></label><br>
                <select id="formation_id" name="formation_id" required>
                    <option value="">— Choisir —</option>
                    @foreach ($formations as $f)
                        <option value="{{ $f->id }}" @selected($formation?->id === $f->id)>
                            {{ $f->code }} — {{ $f->intitule }} ({{ number_format($f->prix, 2, ',', ' ') }} DH)
                        </option>
                    @endforeach
                </select>
            </p>

            <button type="submit">Voir les groupes</button>
            <a href="{{ route('admin.inscriptions.index') }}">Annuler</a>
        </form>
    </fieldset>

    {{-- ÉTAPE 2 : groupe + tarif --}}
    @if ($etudiant && $formation)
        <fieldset style="margin-top: 1rem;">
            <legend>Étape 2 — Groupe et tarif</legend>

            <p>
                <strong>{{ $etudiant->nom }} {{ $etudiant->prenom }}</strong> ({{ $etudiant->matricule }})
                → <strong>{{ $formation->code }} — {{ $formation->intitule }}</strong>
            </p>

            @if (! $groupesDisponibles)
                <p style="color: #b45309">
                    Le module Groupes n'est pas encore disponible : impossible de choisir un groupe pour le moment.
                </p>
            @elseif ($groupes->isEmpty())
                <p style="color: red">Aucun groupe ouvert pour cette formation.</p>
            @else
                <form method="POST" action="{{ route('admin.inscriptions.store') }}">
                    @csrf
                    <input type="hidden" name="etudiant_id" value="{{ $etudiant->id }}">

                    <p><strong>Groupe <span style="color: red">*</span></strong></p>
                    <table border="1" cellpadding="6" style="border-collapse: collapse;">
                        <thead>
                            <tr><th></th><th>Groupe</th><th>Formateur</th><th>Capacité</th><th>Places libres</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($groupes as $groupe)
                                <tr>
                                    <td>
                                        <input type="radio" name="groupe_id" id="groupe_{{ $groupe->id }}" value="{{ $groupe->id }}"
                                               @checked(old('groupe_id') == $groupe->id) @disabled($groupe->places_restantes === 0) required>
                                    </td>
                                    <td><label for="groupe_{{ $groupe->id }}">{{ $groupe->nom }}</label></td>
                                    <td>{{ $groupe->formateur?->nom_complet ?? '—' }}</td>
                                    <td>{{ $groupe->capacite }}</td>
                                    <td>{{ $groupe->places_restantes === 0 ? 'Complet' : $groupe->places_restantes }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @error('groupe_id') <p style="color: red">{{ $message }}</p> @enderror

                    <p>
                        <strong>Tarif (montant convenu) :</strong>
                        {{ number_format($formation->prix, 2, ',', ' ') }} DH
                        <br><small>Copié depuis le prix de la formation au moment de l'inscription.</small>
                    </p>

                    <p>
                        <label for="date_inscription">Date d'inscription <span style="color: red">*</span></label><br>
                        <input type="date" id="date_inscription" name="date_inscription" required
                               value="{{ old('date_inscription', now()->toDateString()) }}">
                        @error('date_inscription') <br><span style="color: red">{{ $message }}</span> @enderror
                    </p>

                    <p>
                        <label for="statut">Statut <span style="color: red">*</span></label><br>
                        <select id="statut" name="statut" required>
                            <option value="en_attente" @selected(old('statut', 'en_attente') === 'en_attente')>En attente</option>
                            <option value="confirmee" @selected(old('statut') === 'confirmee')>Confirmée</option>
                        </select>
                        @error('statut') <br><span style="color: red">{{ $message }}</span> @enderror
                    </p>

                    <p>
                        <label for="observation">Observation</label><br>
                        <textarea id="observation" name="observation" rows="3" cols="50" maxlength="1000">{{ old('observation') }}</textarea>
                        @error('observation') <br><span style="color: red">{{ $message }}</span> @enderror
                    </p>

                    @error('etudiant_id') <p style="color: red">{{ $message }}</p> @enderror

                    <button type="submit">Enregistrer l'inscription</button>
                </form>
            @endif
        </fieldset>
    @endif
@endsection
