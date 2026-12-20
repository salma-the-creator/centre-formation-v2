
@extends('layouts.espace')

@section('title', 'Enregistrer un paiement')

@section('content')
    <h1>Enregistrer un paiement</h1>

    <p>
        <strong>Étudiant :</strong>
        {{ $inscription->etudiant->nom_complet }}
        ({{ $inscription->etudiant->matricule }})
    </p>

    <p>
        <strong>Formation :</strong>
        {{ $inscription->groupe->formation->intitule }}
    </p>

    <p>
        <strong>Groupe :</strong>
        {{ $inscription->groupe->nom }}
    </p>

    <p>
        <strong>Montant convenu :</strong>
        {{ number_format($inscription->montant_convenu, 2, ',', ' ') }} DH
    </p>

    <p>
        <strong>Solde restant :</strong>
        {{ number_format($inscription->solde(), 2, ',', ' ') }} DH
    </p>

    <hr>

    <form method="POST" action="{{ route('admin.paiements.store') }}">
        @csrf

        <input
            type="hidden"
            name="inscription_id"
            value="{{ $inscription->id }}"
        >

        <p>
            <label for="montant">Montant du paiement (DH) *</label><br>
            <input
                type="number"
                id="montant"
                name="montant"
                min="0.01"
                max="{{ $inscription->solde() }}"
                step="0.01"
                value="{{ old('montant') }}"
                required
            >
            @error('montant')
                <br><span style="color:red">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="date_paiement">Date du paiement *</label><br>
            <input
                type="date"
                id="date_paiement"
                name="date_paiement"
                value="{{ old('date_paiement', now()->toDateString()) }}"
                required
            >
            @error('date_paiement')
                <br><span style="color:red">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="mode">Mode de paiement *</label><br>
            <select id="mode" name="mode" required>
                <option value="">-- Choisir un mode --</option>
                <option value="especes" @selected(old('mode') === 'especes')>
                    Espèces
                </option>
                <option value="virement" @selected(old('mode') === 'virement')>
                    Virement bancaire
                </option>
                <option value="cheque" @selected(old('mode') === 'cheque')>
                    Chèque
                </option>
            </select>
            @error('mode')
                <br><span style="color:red">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="observation">Observation</label><br>
            <textarea
                id="observation"
                name="observation"
                rows="4"
                cols="50"
                maxlength="1000"
            >{{ old('observation') }}</textarea>
            @error('observation')
                <br><span style="color:red">{{ $message }}</span>
            @enderror
        </p>

        @error('inscription_id')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <button type="submit">Enregistrer le paiement</button>

        <a href="{{ route('admin.paiements.index') }}">
            Annuler
        </a>
    </form>
@endsection
