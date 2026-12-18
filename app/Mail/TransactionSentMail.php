<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TransactionSentMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function build()
    {
        $status = strtolower((string) ($this->data['status'] ?? 'completed'));
        $subject = $status === 'failed'
            ? 'Transfer update: unsuccessful'
            : 'Transfer update: completed';

        return $this->subject($subject)
            ->view('email.transaction_sent')
            ->with($this->data);
    }
}
