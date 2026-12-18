<?php

namespace App\Mail;

use App\Models\PromoCodeRedemption;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PromoCodeUsedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public PromoCodeRedemption $redemption)
    {
    }

    public function build(): self
    {
        return $this->subject('Promo code used - approval required')
            ->view('email.promo-code-used');
    }
}
