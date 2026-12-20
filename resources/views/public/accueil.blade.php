@extends('layouts.public')

@section('title', 'Accueil')

@section('content')
<section class="home-hero">
    <div class="home-hero-content">
        <span class="section-eyebrow">
            Bienvenue au {{ config('app.name') }}
        </span>
        <h1>
            Développez vos compétences.
            <span>Construisez votre avenir.</span>
        </h1>

        <p>
            {{ config('app.name') }} vous accompagne avec des formations
            professionnelles, pratiques et adaptées aux exigences du marché.
            Apprenez auprès de formateurs expérimentés et progressez à votre rythme.
        </p>

        <div class="hero-actions">
            <a href="{{ route('catalogue') }}" class="btn-primary">
                Découvrir nos formations
                <span aria-hidden="true">→</span>
            </a>

            <a href="{{ route('contact') }}" class="btn-secondary">
                Nous contacter
            </a>
        </div>

        <div class="hero-trust">
            <span class="trust-icon">✓</span>
            Un accompagnement personnalisé tout au long de votre parcours
        </div>
    </div>

    <div class="home-hero-visual">
        <div class="hero-visual-main">
            <div class="hero-visual-icon">✦</div>
            <span>APPRENDRE · PROGRESSER · RÉUSSIR</span>
            <strong>Votre réussite commence ici.</strong>
            <p>Des compétences concrètes pour un avenir professionnel.</p>
        </div>

        <div class="hero-floating-card">
            <span class="floating-icon">↗</span>
            <div>
                <strong>Votre potentiel</strong>
                <small>À développer chaque jour</small>
            </div>
        </div>
    </div>
</section>

@if ($categories->isNotEmpty())
<section class="public-section">
    <div class="section-heading">
        <div>
            <span class="section-eyebrow">NOS DOMAINES</span>
            <h2>Explorez nos domaines de formation</h2>
            <p>Découvrez les compétences que vous pouvez développer.</p>
        </div>
        <a href="{{ route('catalogue') }}" class="text-link">
            Toutes les formations →
        </a>
    </div>

    <div class="category-grid">
        @foreach ($categories as $categorie)
        <a class="category-card"
            href="{{ route('catalogue', ['categorie' => $categorie->id]) }}">
            <span class="category-symbol">✦</span>
            <h3>{{ $categorie->nom }}</h3>
            <p>
                {{ $categorie->formations_count }}
                formation{{ $categorie->formations_count > 1 ? 's' : '' }}
            </p>
            <span class="category-arrow">↗</span>
        </a>
        @endforeach
    </div>
</section>
@endif

<section class="public-section">
    <div class="section-heading">
        <div>
            <span class="section-eyebrow">APPRENEZ AVEC NOUS</span>
            <h2>Nos dernières formations</h2>
            <p>Des programmes conçus pour développer vos compétences.</p>
        </div>

        <a href="{{ route('catalogue') }}" class="text-link">
            Voir le catalogue →
        </a>
    </div>

    <div class="formation-grid">
        @forelse ($formations as $formation)
        @include('public._carte-formation')
        @empty
        <div class="public-empty">
            <span>✦</span>
            <h3>Aucune formation disponible</h3>
            <p>Nos prochaines formations seront bientôt publiées.</p>
        </div>
        @endforelse
    </div>
</section>

<section class="home-cta">
    <div>
        <span class="section-eyebrow">PRÊT À COMMENCER ?</span>
        <h2>Investissez dans vos compétences.</h2>
        <p>Contactez notre équipe pour trouver la formation qui vous correspond.</p>
    </div>

    <a href="{{ route('contact') }}" class="btn-light">
        Parler à notre équipe →
    </a>
</section>
@endsection