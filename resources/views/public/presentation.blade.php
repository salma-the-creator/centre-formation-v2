@extends('layouts.public')

@section('title', 'Présentation du centre')

@section('content')
    {{-- Texte de présentation : à adapter avec les informations réelles du cahier des charges. --}}
    <h1>Le centre</h1>

    <p>
        {{ config('app.name') }} propose des formations professionnelles en informatique,
        en langues et en gestion, destinées aux étudiants comme aux salariés.
    </p>

    <h2>Notre approche</h2>
    <ul>
        <li>Des groupes à effectif limité pour un vrai suivi de chaque apprenant.</li>
        <li>Des formateurs issus du terrain, choisis pour leur expérience.</li>
        <li>Des salles équipées : salles informatiques, salles de cours et de conférence.</li>
        <li>Un espace en ligne pour consulter son emploi du temps, ses absences et ses paiements.</li>
    </ul>

    <h2>Comment s'inscrire ?</h2>
    <ol>
        <li>Choisissez une formation dans le <a href="{{ route('catalogue') }}">catalogue</a>.</li>
        <li>Contactez-nous ou passez au centre : nous vous proposons un groupe et ses dates.</li>
        <li>Après votre inscription, vous recevez vos identifiants pour accéder à votre espace étudiant.</li>
    </ol>

    <p><a href="{{ route('contact') }}">Une question ? Contactez-nous.</a></p>
@endsection
