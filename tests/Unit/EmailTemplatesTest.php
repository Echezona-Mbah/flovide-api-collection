<?php

namespace Tests\Unit;

use App\Mail\ContactReceivedMail;
use App\Mail\AdminAccountMail;
use App\Mail\RefundProcessedMail;
use App\Mail\RegisterOtpMail;
use App\Mail\InteracEmailMismatchMail;
use App\Mail\TransactionSentMail;
use App\Models\ContactUs;
use App\Models\TransactionHistory;
use App\Models\User;
use Tests\TestCase;

class EmailTemplatesTest extends TestCase
{
    public function test_contact_confirmation_renders_the_message_and_branding(): void
    {
        $contact = new ContactUs([
            'first_name' => 'Taylor',
            'message' => 'Please contact me about my account.',
        ]);

        $html = (new ContactReceivedMail($contact))->render();

        $this->assertStringContainsString('We received your message', $html);
        $this->assertStringContainsString('Please contact me about my account.', $html);
        $this->assertStringNotContainsString('your-facebook-page', $html);
    }

    public function test_refund_confirmation_uses_an_existing_renderable_view(): void
    {
        $transaction = new TransactionHistory([
            'reference' => 'REF-123',
            'currency' => 'CAD',
        ]);

        $html = (new RefundProcessedMail($transaction, 25.50, 100.00))->render();

        $this->assertStringContainsString('Your refund has been processed', $html);
        $this->assertStringContainsString('REF-123', $html);
        $this->assertStringContainsString('CAD', $html);
    }

    public function test_registration_code_email_renders_as_a_standalone_template(): void
    {
        $user = new User(['business_name' => 'Example business']);

        $html = (new RegisterOtpMail('482913', $user))->render();

        $this->assertStringContainsString('Verify your email address', $html);
        $this->assertStringContainsString('482913', $html);
        $this->assertStringContainsString('Flovide', $html);
    }

    public function test_admin_account_email_does_not_include_a_password(): void
    {
        $html = (new AdminAccountMail('Alex Admin', 'alex@example.test', 'Administrator'))->render();

        $this->assertStringContainsString('Alex Admin', $html);
        $this->assertStringNotContainsString('Temporary password', $html);
    }

    public function test_transfer_email_does_not_include_a_placeholder_link(): void
    {
        $mail = new TransactionSentMail([
            'status' => 'success',
            'name' => 'Alex',
            'amount_sent' => '10.00',
            'sending_currency' => 'CAD',
            'recipient_amount' => '10.00',
            'recipient_currency' => 'CAD',
            'fee' => '0.00',
            'total_amount' => '10.00',
            'current_balance' => '20.00',
            'reference' => 'REF-456',
        ]);

        $html = $mail->render();

        $this->assertStringContainsString('Transfer completed', $html);
        $this->assertStringNotContainsString('href="#"', $html);
    }

    public function test_interac_mismatch_alert_renders_escaped_transaction_details(): void
    {
        $mail = new InteracEmailMismatchMail(
            'REF-789',
            'tx-123',
            '<script>alert(1)</script>',
            'received@example.test',
        );

        $html = $mail->render();

        $this->assertStringContainsString('The webhook was not applied', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
        $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
    }
}
