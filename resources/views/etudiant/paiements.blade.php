@extends('layouts.espace')

@section('title', 'Mes paiements')

@section('content')
    <h1>Mes versements et mon solde</h1>

    @if (! $disponible)
        <p><em>Le détail des versements sera bientôt disponible.</em></p>
        <p>Total à payer : <strong>{{ number_format($finances->total, 2, ',', ' ') }} DH</strong></p>
    @else
        <p>
            Total à payer : <strong>{{ number_format($finances->total, 2, ',', ' ') }} DH</strong>
            · Déjà versé : <strong>{{ number_format($finances->paye, 2, ',', ' ') }} DH</strong>
            · Reste à payer : <strong>{{ number_format($finances->solde, 2, ',', ' ') }} DH</strong>
        </p>

        @forelse ($lignes as $ligne)
            <h2>{{ $ligne->inscription->groupe->formation->intitule }} ({{ $ligne->inscription->groupe->nom }})</h2>
            <p>
                Montant convenu : {{ number_format($ligne->inscription->montant_convenu, 2, ',', ' ') }} DH
                · Versé : {{ number_format($ligne->paye, 2, ',', ' ') }} DH
                · Solde : <strong>{{ number_format($ligne->solde, 2, ',', ' ') }} DH</strong>
                @if ($ligne->inscription->statut === 'annulee') <em>(inscription annulée)</em> @endif
            </p>

            @if ($ligne->versements->isEmpty())
                <p>Aucun versement.</p>
            @else
                <table border="1" cellpadding="6" style="border-collapse: collapse;">
                    <thead>
                        <tr><th>Date</th><th>Reçu n°</th><th>Mode</th><th>Montant</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($ligne->versements as $paiement)
                            <tr>
                                <td>{{ \Illuminate\Support\Carbon::parse($paiement->date_paiement)->format('d/m/Y') }}</td>
                                <td>{{ $paiement->numero_recu ?? '—' }}</td>
                                <td>{{ ucfirst($paiement->mode) }}</td>
                                <td>{{ number_format($paiement->montant, 2, ',', ' ') }} DH</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        @empty
            <p>Aucune inscription.</p>
        @endforelse
    @endif
@endsection
