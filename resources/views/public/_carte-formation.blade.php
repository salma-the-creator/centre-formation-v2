
{{-- Carte d'une formation (accueil et catalogue). Variable : $formation --}}

<article class="formation-card">
    <a href="{{ route('formation.detail', $formation) }}" class="formation-image">
        @if ($formation->image_url)
            <img src="{{ $formation->image_url }}"
                 alt="{{ $formation->intitule }}"
                 loading="lazy">
        @else
            <div class="formation-image-placeholder">
                <span>✦</span>
                <small>FORMATION PROFESSIONNELLE</small>
            </div>
        @endif
    </a>

    <div class="formation-card-body">
        <div class="formation-meta">
            <span>{{ $formation->categorie->nom }}</span>
            <span>{{ $formation->niveau_libelle }}</span>
        </div>

        <h3>
            <a href="{{ route('formation.detail', $formation) }}">
                {{ $formation->intitule }}
            </a>
        </h3>

        @if ($formation->description)
            <p class="formation-description">
                {{ \Illuminate\Support\Str::limit($formation->description, 130) }}
            </p>
        @endif

        <div class="formation-card-footer">
            <span class="formation-duration">
                ◷ {{ $formation->duree }} heures
            </span>

            <strong>
                {{ number_format($formation->prix, 2, ',', ' ') }} DH
            </strong>
        </div>

        <a href="{{ route('formation.detail', $formation) }}"
           class="formation-card-link">
            Découvrir la formation <span>→</span>
        </a>
    </div>
</article>
