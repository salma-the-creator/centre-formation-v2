@extends('layouts.espace')

@section('title', 'Inscription')

@section('content')
    <h1>Inscription de {{ $inscription->etudiant->nom_complet }}</h1>

    <table cellpadding="4">
        <tr>
            <th align="left">Étudiant</th>
            <td>
                <a href="{{ route('admin.etudiants.show', $inscription->etudiant) }}">
                    {{ $inscription->etudiant->matricule }} — {{ $inscription->etudiant->nom_complet }}
                </a>
            </td>
        </tr>
        <tr><th align="left">Formation</th><td>{{ $inscription->groupe->formation->code }} — {{ $inscription->groupe->formation->intitule }}</td></tr>
        <tr><th align="left">Groupe</th><td>{{ $inscription->groupe->nom }}</td></tr>
        <tr><th align="left">Formateur</th><td>{{ $inscription->groupe->formateur?->nom_complet ?? '—' }}</td></tr>
        <tr><th align="left">Date d'inscription</th><td>{{ $inscription->date_inscription->format('d/m/Y') }}</td></tr>
        <tr><th align="left">Montant convenu</th><td>{{ number_format($inscription->montant_convenu, 2, ',', ' ') }} DH</td></tr>
        <tr><th align="left">Statut</th><td><strong>{{ $inscription->statut_libelle }}</strong></td></tr>
        <tr><th align="left">Observation</th><td>{{ $inscription->observation ?? '—' }}</td></tr>
    </table>

    <h2>Changer le statut</h2>

    <form method="POST" action="{{ route('admin.inscriptions.statut', $inscription) }}"
          onsubmit="return this.statut.value !== 'annulee' || confirm('Annuler cette inscription ? La place sera libérée.')">
        @csrf
        @method('PATCH')

        <p>
            <label for="statut">Statut <span style="color: red">*</span></label><br>
            <select id="statut" name="statut" required>
                @foreach (\App\Models\Inscription::LIBELLES_STATUT as $valeur => $libelle)
                    <option value="{{ $valeur }}" @selected(old('statut', $inscription->statut) === $valeur)>{{ $libelle }}</option>
                @endforeach
            </select>
            @error('statut') <br><span style="color: red">{{ $message }}</span> @enderror
            @error('groupe_id') <br><span style="color: red">{{ $message }}</span> @enderror
        </p>

        <p>
            <label for="observation">Observation</label><br>
            <textarea id="observation" name="observation" rows="3" cols="50" maxlength="1000">{{ old('observation', $inscription->observation) }}</textarea>
        </p>

        <button type="submit">Enregistrer</button>
    </form>

    <p><a href="{{ route('admin.inscriptions.index') }}">Retour à la liste</a></p>
@endsection
