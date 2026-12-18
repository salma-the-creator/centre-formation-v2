{{-- Carte d'une formation (accueil et catalogue). Variable : $formation --}}
<article style="border: 1px solid #ccc; padding: .8rem; margin-bottom: .8rem;">
    @if ($formation->image_url)
        <img src="{{ $formation->image_url }}" alt="{{ $formation->intitule }}" width="160">
    @endif
    <h3 style="margin: .3rem 0;">
        <a href="{{ route('formation.detail', $formation) }}">{{ $formation->intitule }}</a>
    </h3>
    <p style="margin: .2rem 0;">
        {{ $formation->categorie->nom }} · {{ $formation->niveau_libelle }} · {{ $formation->duree }} h
        · <strong>{{ number_format($formation->prix, 2, ',', ' ') }} DH</strong>
    </p>
    @if ($formation->description)
        <p style="margin: .2rem 0;">{{ \Illuminate\Support\Str::limit($formation->description, 150) }}</p>
    @endif
</article>
