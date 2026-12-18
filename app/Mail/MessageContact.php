<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Message envoyé depuis le formulaire de contact du site public.
 */
class MessageContact extends Mailable
{
    /**
     * @param  array{nom: string, email: string, telephone: ?string, sujet: string, message: string}  $donnees
     */
    public function __construct(public array $donnees) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Contact site : '.$this->donnees['sujet'],
            replyTo: [new Address($this->donnees['email'], $this->donnees['nom'])],
        );
    }

    public function content(): Content
    {
        return new Content(text: 'emails.contact');
    }
}
