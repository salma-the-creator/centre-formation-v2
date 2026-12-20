
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reçu de paiement</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #222;
            line-height: 1.6;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        h1 {
            font-size: 22px;
            margin-bottom: 5px;
        }

        .numero {
            text-align: right;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            width: 35%;
            background: #f2f2f2;
        }

        .montant {
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            margin: 30px 0;
            padding: 15px;
            border: 1px solid #333;
        }

        .footer {
            margin-top: 60px;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Centre de Formation</h1>
        <p>Reçu de paiement</p>
    </div>

    <div class="numero">
        <strong>N° :</strong> {{ $paiement->numero_recu }}<br>
        <strong>Date :</strong>
        {{ $paiement->date_paiement->format('d/m/Y') }}
    </div>

    <h3>Informations de l'étudiant</h3>

    <table>
        <tr>
            <th>Matricule</th>
            <td>{{ $paiement->inscription->etudiant->matricule }}</td>
        </tr>
        <tr>
            <th>Nom complet</th>
            <td>{{ $paiement->inscription->etudiant->nom_complet }}</td>
        </tr>
        <tr>
            <th>Formation</th>
            <td>{{ $paiement->inscription->groupe->formation->intitule }}</td>
        </tr>
        <tr>
            <th>Groupe</th>
            <td>{{ $paiement->inscription->groupe->nom }}</td>
        </tr>
    </table>

    <h3>Détails du règlement</h3>

    <table>
        <tr>
            <th>Mode de paiement</th>
            <td>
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
            </td>
        </tr>
        <tr>
            <th>Montant convenu</th>
            <td>
                {{ number_format($paiement->inscription->montant_convenu, 2, ',', ' ') }} DH
            </td>
        </tr>
        <tr>
            <th>Montant de ce règlement</th>
            <td>
                {{ number_format($paiement->montant, 2, ',', ' ') }} DH
            </td>
        </tr>
        <tr>
            <th>Solde restant</th>
            <td>
                {{ number_format($paiement->inscription->solde(), 2, ',', ' ') }} DH
            </td>
        </tr>
    </table>

    <div class="montant">
        Montant reçu :
        {{ number_format($paiement->montant, 2, ',', ' ') }} DH
    </div>

    @if ($paiement->observation)
        <p>
            <strong>Observation :</strong>
            {{ $paiement->observation }}
        </p>
    @endif

    <div class="footer">
        <p>Signature et cachet de l'administration</p>
        <br><br>
        __________________________
    </div>
</body>
</html>
