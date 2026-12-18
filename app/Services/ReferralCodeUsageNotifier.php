<?php

namespace App\Services;

use App\Mail\ReferralCodeUsedMail;
use App\Models\Admin;
use App\Models\Personal;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

class ReferralCodeUsageNotifier
{
    public function notifyForRegistration(Personal|User $referredAccount): void
    {
        if (!$referredAccount->referred_by) {
            return;
        }

        $accountType = $referredAccount instanceof Personal ? 'personal' : 'business';
        $referrer = $accountType === 'personal'
            ? Personal::find($referredAccount->referred_by)
            : User::find($referredAccount->referred_by);

        if (!$referrer) {
            Log::warning('Referral code signup email skipped because its referrer could not be found.', [
                'referred_type' => $accountType,
                'referred_id' => $referredAccount->id,
                'referrer_id' => $referredAccount->referred_by,
            ]);

            return;
        }

        try {
            $recipients = collect(explode(',', (string) config('mail.admin_email')))
                ->map(fn ($email) => trim($email))
                ->filter();

            if (Schema::hasTable('admins') && Schema::hasColumn('admins', 'email')) {
                $recipients = $recipients
                    ->merge(Admin::query()->whereNotNull('email')->pluck('email'))
                    ->map(fn ($email) => trim((string) $email))
                    ->filter();
            }
        } catch (\Throwable $exception) {
            Log::error('Failed to resolve admin recipients for referral code usage alert.', [
                'referred_type' => $accountType,
                'referred_id' => $referredAccount->id,
                'referrer_id' => $referrer->id,
                'error' => $exception->getMessage(),
            ]);

            return;
        }

        $recipients = $recipients->unique()->values()->all();
        if ($recipients === []) {
            Log::warning('Referral code usage was not emailed because no admin recipients are configured.', [
                'referred_type' => $accountType,
                'referred_id' => $referredAccount->id,
                'referrer_id' => $referrer->id,
            ]);

            return;
        }

        try {
            Mail::to($recipients)->send(
                new ReferralCodeUsedMail($referredAccount, $referrer, $accountType)
            );
        } catch (\Throwable $exception) {
            Log::error('Failed to email admin referral code usage alert.', [
                'referred_type' => $accountType,
                'referred_id' => $referredAccount->id,
                'referrer_id' => $referrer->id,
                'error' => $exception->getMessage(),
            ]);
        }
    }
}
