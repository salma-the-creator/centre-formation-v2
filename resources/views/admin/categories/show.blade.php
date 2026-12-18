@extends('layouts.espace')

@section('title', $categorie->nom)

@section('content')
    <h1>Catégorie « {{ $categorie->nom }} »</h1>

    <p>{{ $categorie->description ?: 'Pas de description.' }}</p>

    <h2>Formations de cette catégorie ({{ $categorie->formations->count() }})</h2>

    @if ($categorie->formations->isEmpty())
        <p>Aucune formation dans cette catégorie.</p>
    @else
        <table border="1" cellpadding="6" style="border-collapse: collapse; width: 100%;">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Intitulé</th>
                    <th>Prix</th>
                    <th>Disponible</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categorie->formations as $formation)
                    <tr>
                        <td>{{ $formation->code }}</td>
                        <td>{{ $formation->intitule }}</td>
                        <td>{{ number_format($formation->prix, 2, ',', ' ') }} DH</td>
                        <td>{{ $formation->disponible ? 'Oui' : 'Non' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <p>
        <a href="{{ route('admin.categories.edit', $categorie) }}">Modifier</a>
        | <a href="{{ route('admin.categories.index') }}">Retour à la liste</a>
    </p>
@endsection
