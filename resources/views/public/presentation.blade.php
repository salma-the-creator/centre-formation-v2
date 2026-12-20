@extends('layouts.public')

@section('title', 'Présentation du centre')

@section('content')
<section class="presentation-hero">
    <span class="section-eyebrow">Le centre</span>
    <h1>Former aujourd'hui, réussir demain.</h1>
    <p>
        {{ config('app.name') }} propose des formations professionnelles
        en informatique, en langues et en gestion, destinées aux étudiants
        comme aux salariés.
    </p>
</section>

<section class="presentation-section">
    <div class="presentation-intro">
        <span class="section-eyebrow">NOTRE APPROCHE</span>
        <h2>Une formation centrée sur votre réussite.</h2>
        <p>
            Nous privilégions l'apprentissage pratique, l'encadrement
            personnalisé et le développement de compétences utiles
            dans le monde professionnel.
        </p>
    </div>

    <div class="presentation-features">
        <article class="presentation-feature">
            <span>01</span>
            <h3>Un suivi personnalisé</h3>
            <p>Des groupes à effectif limité pour un vrai suivi de chaque apprenant.</p>
        </article>

        <article class="presentation-feature">
            <span>02</span>
            <h3>Des formateurs expérimentés</h3>
            <p>Des formateurs issus du terrain, choisis pour leur expérience.</p>
        </article>

        <article class="presentation-feature">
            <span>03</span>
            <h3>Des espaces adaptés</h3>
            <p>Des salles équipées : salles informatiques, salles de cours et de conférence.</p>
        </article>

        <article class="presentation-feature">
            <span>04</span>
            <h3>Un espace en ligne</h3>
            <p>Consultez votre emploi du temps, vos absences et vos paiements en ligne.</p>
        </article>
    </div>
</section>

<section class="presentation-steps">
    <span class="section-eyebrow">COMMENT NOUS REJOINDRE ?</span>
    <h2>Votre parcours en trois étapes</h2>

    <div class="steps-grid">
        <article>
            <span>01</span>
            <h3>Choisissez</h3>
            <p>Choisissez une formation dans notre catalogue.</p>
        </article>

        <article>
            <span>02</span>
            <h3>Contactez-nous</h3>
            <p>Nous vous proposons un groupe et ses dates.</p>
        </article>

        <article>
            <span>03</span>
            <h3>Commencez</h3>
            <p>Après votre inscription, recevez vos identifiants pour accéder à votre espace étudiant.</p>
        </article>
    </div>

    <a href="{{ route('catalogue') }}" class="btn-primary">
        Découvrir nos formations →
    </a>
    <a href="{{ route('contact') }}" class="text-link">
        Une question ? Contactez-nous.
    </a>
</section>
@endsection