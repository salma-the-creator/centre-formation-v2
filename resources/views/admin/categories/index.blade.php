@extends('layouts.espace')

@section('title', 'Catégories')

@section('content')
    <h1>Catégories</h1>

    <p><a href="{{ route('admin.categories.create') }}">+ Nouvelle catégorie</a></p>

    {{-- Recherche : formulaire GET, la valeur est gardée dans le champ --}}
    <form method="GET" action="{{ route('admin.categories.index') }}">
        <input type="search" name="recherche" value="{{ $recherche }}" placeholder="Nom ou description">
        <button type="submit">Rechercher</button>
        @if ($recherche !== '')
            <a href="{{ route('admin.categories.index') }}">Effacer</a>
        @endif
    </form>

    <table border="1" cellpadding="6" style="border-collapse: collapse; margin-top: 1rem; width: 100%;">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Description</th>
                <th>Formations</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $categorie)
                <tr>
                    <td>{{ $categorie->nom }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($categorie->description, 80) }}</td>
                    <td>{{ $categorie->formations_count }}</td>
                    <td>
                        <a href="{{ route('admin.categories.show', $categorie) }}">Voir</a>
                        | <a href="{{ route('admin.categories.edit', $categorie) }}">Modifier</a>
                        | <form method="POST" action="{{ route('admin.categories.destroy', $categorie) }}" style="display: inline"
                                onsubmit="return confirm(@js('Supprimer la catégorie « '.$categorie->nom.' » ?'))">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Aucune catégorie trouvée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $categories->links('pagination::bootstrap-5') }}
@endsection
