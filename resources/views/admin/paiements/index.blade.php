
@extends('layouts.espace')

@section('title', 'Gestion des paiements')

@section('content')
    <h1>Gestion des paiements</h1>

    <p>Suivi des règlements et des soldes des inscriptions.</p>

    @if ($inscriptions->isNotEmpty())
        <h2>Inscriptions avec un solde restant</h2>

        <table>
            <thead>
                <tr>
                    <th>Étudiant</th>
                    <th>Formation</th>
                    <th>Groupe</th>
                    <th>Montant convenu</th>
                    <th>Solde restant</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($inscriptions as $inscription)
                    <tr>
                        <td>
                            {{ $inscription->etudiant->matricule }}
                            — {{ $inscription->etudiant->nom_complet }}
                        </td>
                        <td>
                            {{ $inscription->groupe->formation->code }}
                            — {{ $inscription->groupe->formation->intitule }}
                        </td>
                        <td>{{ $inscription->groupe->nom }}</td>
                        <td>
                            {{ number_format($inscription->montant_convenu, 2, ',', ' ') }} DH
                        </td>
                        <td>
                            <strong>
                                {{ number_format($inscription->solde(), 2, ',', ' ') }} DH
                            </strong>
                        </td>
                        <td>
                            <a href="{{ route('admin.paiements.create', ['inscription_id' => $inscription->id]) }}">
                                Enregistrer un paiement
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Aucune inscription ne présente de solde restant.</p>
    @endif

    <h2>Historique des paiements</h2>

    <form method="GET" action="{{ route('admin.paiements.index') }}">
        <label for="recherche">Rechercher un paiement ou un étudiant :</label>
        <input
            type="text"
            id="recherche"
            name="recherche"
            value="{{ $recherche }}"
            placeholder="N° reçu, nom ou matricule"
        >
        <button type="submit">Rechercher</button>
        <a href="{{ route('admin.paiements.index') }}">Réinitialiser</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>N° reçu</th>
                <th>Étudiant</th>
                <th>Formation</th>
                <th>Date</th>
                <th>Montant</th>
                <th>Mode</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($paiements as $paiement)
                <tr>
                    <td>{{ $paiement->numero_recu }}</td>
                    <td>{{ $paiement->inscription->etudiant->nom_complet }}</td>
                    <td>{{ $paiement->inscription->groupe->formation->intitule }}</td>
                    <td>{{ $paiement->date_paiement->format('d/m/Y') }}</td>
                    <td>
                        {{ number_format($paiement->montant, 2, ',', ' ') }} DH
                    </td>
                    <td>
                        @switch($paiement->mode)
                            @case('especes')
                                Espèces
                                @break
                            @case('virement')
                                Virement
                                @break
                            @case('cheque')
                                Chèque
                                @break
                        @endswitch
                    </td>
                    <td>
                        <a href="{{ route('admin.paiements.show', $paiement) }}">
                            Détails
                        </a>
                        |
                        <a href="{{ route('admin.paiements.recu', $paiement) }}">
                            Reçu PDF
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Aucun paiement enregistré.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $paiements->links() }}
@endsection
