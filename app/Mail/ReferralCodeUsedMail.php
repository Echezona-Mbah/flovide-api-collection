<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReferralCodeUsedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public object $referredAccount,
        public object $referrer,
        public string $accountType
    ) {
    }

    public function build(): self
    {
        return $this->subject('Referral code used - new signup')
            ->view('email.referral-code-used');
    }
}
