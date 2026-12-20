
@extends('layouts.public')

@section('title', 'Contact')

@section('content')
    <section class="contact-hero">
        <span class="section-eyebrow">PARLONS DE VOTRE PROJET</span>
        <h1>Nous sommes à votre écoute.</h1>
        <p>
            Une question sur une formation, une inscription ou un paiement ?
            Notre équipe est là pour vous accompagner.
        </p>
    </section>

    <section class="contact-layout">
        <div class="contact-info">
            <span class="section-eyebrow">CONTACTEZ-NOUS</span>
            <h2>Comment pouvons-nous vous aider ?</h2>
            <p>
                Envoyez-nous votre message. Nous prendrons connaissance
                de votre demande et vous répondrons dès que possible.
            </p>

            <div class="contact-info-card">
                <span class="contact-info-icon">✉</span>
                <div>
                    <strong>Votre demande</strong>
                    <small>Posez vos questions sur nos formations.</small>
                </div>
            </div>

            <div class="contact-info-card">
                <span class="contact-info-icon">✓</span>
                <div>
                    <strong>Accompagnement</strong>
                    <small>Nous vous orientons vers la bonne formation.</small>
                </div>
            </div>
        </div>

        <div class="contact-form-card">
            <h2>Envoyez-nous un message</h2>
            <p class="contact-form-description">
                Les champs marqués d'un * sont obligatoires.
            </p>

            <form method="POST" action="{{ route('contact.envoyer') }}">
                @csrf

                <div class="contact-form-grid">
                    <div class="contact-field">
                        <label for="nom">Nom complet *</label>
                        <input type="text" id="nom" name="nom"
                               value="{{ old('nom') }}" required maxlength="100"
                               placeholder="Votre nom complet">
                        @error('nom')
                            <span class="contact-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="contact-field">
                        <label for="email">Adresse email *</label>
                        <input type="email" id="email" name="email"
                               value="{{ old('email') }}" required maxlength="255"
                               placeholder="exemple@email.com">
                        @error('email')
                            <span class="contact-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="contact-field">
                        <label for="telephone">Téléphone</label>
                        <input type="tel" id="telephone" name="telephone"
                               value="{{ old('telephone') }}" maxlength="20"
                               placeholder="Votre numéro">
                        @error('telephone')
                            <span class="contact-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="contact-field">
                        <label for="sujet">Sujet *</label>
                        <input type="text" id="sujet" name="sujet"
                               value="{{ old('sujet') }}" required maxlength="150"
                               placeholder="Objet de votre demande">
                        @error('sujet')
                            <span class="contact-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="contact-field contact-field-full">
                        <label for="message">Votre message *</label>
                        <textarea id="message" name="message" rows="6"
                                  required minlength="10" maxlength="3000"
                                  placeholder="Écrivez votre message ici...">{{ old('message') }}</textarea>
                        @error('message')
                            <span class="contact-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn-primary contact-submit">
                    Envoyer mon message <span>→</span>
                </button>
            </form>
        </div>
    </section>
@endsection
