<?php

namespace App\Mail;

use App\Models\Commande;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class FactureCommande extends Mailable
{
    use Queueable, SerializesModels;

    // On déclare les variables que le mail va recevoir
    public function __construct(
        public Commande $commande, 
        public $pdfContent
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Votre facture ISI BURGER - Commande #{$this->commande->id}",
        );
    }

    public function content(): Content
    {
        return new Content(
            // C'est ici qu'on définit le fichier HTML du corps du mail
            view: 'emails.notification', 
        );
    }

    public function attachments(): array
    {
        // C'est ici qu'on attache le PDF généré
        return [
            Attachment::fromData(fn () => $this->pdfContent, 'Facture-ISI-BURGER.pdf')
                ->withMime('application/pdf'),
        ];
    }
}