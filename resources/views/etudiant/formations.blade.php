@extends('layouts.espace')

@section('title', 'Mes formations')

@section('content')
    <h1>Mes formations</h1>

    @if ($inscriptions->isEmpty())
        <p>Vous n'êtes inscrit(e) à aucune formation pour le moment.</p>
        <p><a href="{{ route('catalogue') }}">Découvrir le catalogue</a></p>
    @else
        <table border="1" cellpadding="6" style="border-collapse: collapse; width: 100%;">
            <thead>
                <tr>
                    <th>Formation</th>
                    <th>Groupe</th>
                    <th>Formateur</th>
                    <th>Inscrit(e) le</th>
                    <th>Montant</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($inscriptions as $inscription)
                    <tr>
                        <td>{{ $inscription->groupe->formation->code }} — {{ $inscription->groupe->formation->intitule }}</td>
                        <td>{{ $inscription->groupe->nom }}</td>
                        <td>{{ $inscription->groupe->formateur?->nom_complet ?? '—' }}</td>
                        <td>{{ $inscription->date_inscription->format('d/m/Y') }}</td>
                        <td>{{ number_format($inscription->montant_convenu, 2, ',', ' ') }} DH</td>
                        <td>{{ $inscription->statut_libelle }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
