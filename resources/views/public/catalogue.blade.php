@extends('layouts.public')

@section('title', 'Catalogue des formations')

@section('content')
<section class="catalogue-hero">
    <span class="section-eyebrow">DÉVELOPPEZ VOTRE AVENIR</span>
    <h1>Catalogue des formations</h1>
    <p class="catalogue-subtitle">Explorez nos formations et trouvez le programme adapté à vos objectifs.</p>
    <p>
        Trouvez le programme adapté à vos objectifs et faites évoluer
        vos compétences avec {{ config('app.name') }}.
    </p>
</section>

<section class="catalogue-content">
    <form method="GET" action="{{ route('catalogue') }}" class="catalogue-filter">
        <div class="filter-field">
            <label for="recherche">Rechercher une formation</label>
            <input
                type="search"
                id="recherche"
                name="recherche"
                value="{{ $recherche }}"
                placeholder="Ex. Développement web, informatique...">
        </div>

        <div class="filter-field">
            <label for="categorie">Domaine de formation</label>
            <select name="categorie" id="categorie">
                <option value="">Toutes les catégories</option>
                @foreach ($categories as $categorie)
                <option value="{{ $categorie->id }}"
                    @selected($categorieId===$categorie->id)>
                    {{ $categorie->nom }}
                </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn-primary">
            Rechercher
        </button>

        @if ($recherche !== '' || $categorieId)
        <a href="{{ route('catalogue') }}" class="filter-reset">
            Effacer
        </a>
        @endif
    </form>

    <div class="catalogue-results-heading">
        <div>
            <h2>Nos programmes</h2>
            <p>
                {{ $formations->total() }}
                formation{{ $formations->total() > 1 ? 's' : '' }}
                disponible{{ $formations->total() > 1 ? 's' : '' }}
            </p>
        </div>
    </div>

    <div class="formation-grid">
        @forelse ($formations as $formation)
        @include('public._carte-formation')
        @empty
        <div class="public-empty">
            <span>⌕</span>
            <h3>Aucun résultat trouvé</h3>
            <p>Essayez une autre recherche ou choisissez une autre catégorie.</p>
            <a href="{{ route('catalogue') }}" class="btn-primary">
                Voir toutes les formations
            </a>
        </div>
        @endforelse
    </div>

    <div class="catalogue-pagination">
        {{ $formations->links('pagination::bootstrap-5') }}
    </div>
</section>
@endsection