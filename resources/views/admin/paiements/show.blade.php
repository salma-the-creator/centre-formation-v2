
@extends('layouts.espace')

@section('title', 'Détail du paiement')

@section('content')
    <h1>Détail du paiement</h1>

    <p>
        <strong>Numéro du reçu :</strong>
        {{ $paiement->numero_recu }}
    </p>

    <p>
        <strong>Étudiant :</strong>
        {{ $paiement->inscription->etudiant->matricule }}
        — {{ $paiement->inscription->etudiant->nom_complet }}
    </p>

    <p>
        <strong>Formation :</strong>
        {{ $paiement->inscription->groupe->formation->intitule }}
    </p>

    <p>
        <strong>Groupe :</strong>
        {{ $paiement->inscription->groupe->nom }}
    </p>

    <p>
        <strong>Date :</strong>
        {{ $paiement->date_paiement->format('d/m/Y') }}
    </p>

    <p>
        <strong>Montant payé :</strong>
        {{ number_format($paiement->montant, 2, ',', ' ') }} DH
    </p>

    <p>
        <strong>Mode :</strong>
        @switch($paiement->mode)
            @case('especes')
                Espèces
                @break
            @case('virement')
                Virement bancaire
                @break
            @case('cheque')
                Chèque
                @break
        @endswitch
    </p>

    <p>
        <strong>Observation :</strong>
        {{ $paiement->observation ?: 'Aucune observation' }}
    </p>

    <hr>

    <p>
        <strong>Montant convenu :</strong>
        {{ number_format($paiement->inscription->montant_convenu, 2, ',', ' ') }} DH
    </p>

    <p>
        <strong>Solde restant :</strong>
        {{ number_format($paiement->inscription->solde(), 2, ',', ' ') }} DH
    </p>

    <p>
        <strong>État du paiement :</strong>
        {{ $paiement->inscription->etatPaiement() }}
    </p>

    <p>
        <a href="{{ route('admin.paiements.recu', $paiement) }}">
            Télécharger le reçu PDF
        </a>
    </p>

    <p>
        <a href="{{ route('admin.paiements.index') }}">
            Retour à la liste des paiements
        </a>
    </p>
@endsection
