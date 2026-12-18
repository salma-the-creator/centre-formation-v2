@extends('layouts.espace')

@section('title', $formation->intitule)

@section('content')
    <h1>{{ $formation->code }} — {{ $formation->intitule }}</h1>

    @if ($formation->archivee)
        <p style="color: #b45309"><strong>Formation archivée</strong> : elle n'apparaît plus dans le catalogue.</p>
    @endif

    @if ($formation->image_url)
        <img src="{{ $formation->image_url }}" alt="{{ $formation->intitule }}" width="240">
    @endif

    <table cellpadding="4">
        <tr><th align="left">Catégorie</th><td>{{ $formation->categorie->nom }}</td></tr>
        <tr><th align="left">Durée</th><td>{{ $formation->duree }} heures</td></tr>
        <tr><th align="left">Prix</th><td>{{ number_format($formation->prix, 2, ',', ' ') }} DH</td></tr>
        <tr><th align="left">Niveau</th><td>{{ $formation->niveau_libelle }}</td></tr>
        <tr><th align="left">Disponible</th><td>{{ $formation->disponible ? 'Oui' : 'Non' }}</td></tr>
    </table>

    <h2>Description</h2>
    <p>{!! nl2br(e($formation->description ?: 'Pas de description.')) !!}</p>

    <h2>Groupes associés ({{ $groupes->count() }})</h2>

    @if ($groupes->isEmpty())
        <p>Aucun groupe pour cette formation.</p>
    @else
        <table border="1" cellpadding="6" style="border-collapse: collapse;">
            <thead>
                <tr><th>Groupe</th><th>Formateur</th><th>Inscriptions</th></tr>
            </thead>
            <tbody>
                @foreach ($groupes as $groupe)
                    <tr>
                        <td>{{ $groupe->nom }}</td>
                        <td>{{ $groupe->formateur?->nom_complet ?? '—' }}</td>
                        <td>{{ $groupe->inscriptions_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <p>
        <a href="{{ route('admin.formations.edit', $formation) }}">Modifier</a>
        | <a href="{{ route('admin.formations.index') }}">Retour à la liste</a>
    </p>
@endsection
