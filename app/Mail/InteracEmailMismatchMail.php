<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InteracEmailMismatchMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $reference,
        public string $transactionId,
        public string $expectedEmail,
        public string $receivedEmail,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Interac collection email mismatch - ' . $this->reference,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'email.interac-email-mismatch',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
