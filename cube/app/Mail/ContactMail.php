<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;

class ContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data; // Contiendra les infos du formulaire (nom, message, etc.)

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nouveau message CUBE : ' . $this->data['objet'],
            replyTo: [
                new Address($this->data['email'], $this->data['nom'] . ' ' . $this->data['prenom'])
            ]
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact', // On va créer cette vue à l'étape 3
        );
    }

    public function attachments(): array
    {
        return [];
    }
}