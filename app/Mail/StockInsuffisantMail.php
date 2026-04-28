<?php

namespace App\Mail;

use App\Models\Demande;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StockInsuffisantMail extends Mailable
{
    use Queueable, SerializesModels;

    public $demande;
    public $articlesInsuffisants;

    /**
     * Create a new message instance.
     */
    public function __construct(Demande $demande, array $articlesInsuffisants)
    {
        $this->demande = $demande;
        $this->articlesInsuffisants = $articlesInsuffisants;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Attention : Stock insuffisant pour votre demande #' . $this->demande->id,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.stock_insuffisant',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
