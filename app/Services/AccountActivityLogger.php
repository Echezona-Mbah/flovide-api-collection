<?php

namespace App\Services;

use App\Models\AccountActivityLog;
use App\Models\Personal;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class AccountActivityLogger
{
    private const IGNORED_FIELDS = [
        'updated_at',
        'login_otp',
        'login_otp_expires_at',
        'email_verification_otp',
        'email_verification_otp_expires_at',
        'forget_verification_otp',
        'forgot_password_otp_expires_at',
        'reset_token',
        'reset_token_expires_at',
        'active_session_id',
        'device_token',
        'last_activity',
        'remember_token',
        'transaction_pin_attempts',
        'transaction_pin_locked_until',
    ];

    private const SECURITY_FIELDS = [
        'password',
        'transaction_pin',
    ];

    private const PROFILE_FIELDS = [
        'firstname',
        'lastname',
        'business_name',
        'email',
        'person_phone',
        'business_phone',
        'profile_picture',
        'street_address',
        'trading_address',
        'trading_street_address',
        'city',
        'trading_city',
        'state',
        'country',
        'date_of_birth',
    ];

    public function recordSignIn(User|Personal $account): void
    {
        $this->record($account, 'login_success', 'Successful sign-in');
    }

    public function recordModelCreation(Model $account): void
    {
        if (!$this->accountType($account)) {
            return;
        }

        $this->record($account, 'account_created', 'Account created');
    }

    public function recordModelChanges(Model $account): void
    {
        if (!$this->accountType($account)) {
            return;
        }

        $changedFields = array_values(array_diff(
            array_keys($account->getChanges()),
            self::IGNORED_FIELDS
        ));

        if ($changedFields === []) {
            return;
        }

        if (array_intersect(self::SECURITY_FIELDS, $changedFields)) {
            $event = 'security_updated';
            $description = 'Updated account security settings';
        } elseif (array_intersect(self::PROFILE_FIELDS, $changedFields)) {
            $event = 'profile_updated';
            $description = 'Updated profile information';
        } else {
            $event = 'account_updated';
            $description = 'Updated account settings';
        }

        $this->record($account, $event, $description, [
            'changed_fields' => $changedFields,
        ]);
    }

    private function record(
        User|Personal $account,
        string $event,
        string $description,
        array $metadata = []
    ): void {
        if (!Schema::hasTable('account_activity_logs')) {
            Log::warning('Account activity was not recorded because the activity-log migration is not applied', [
                'account_type' => $this->accountType($account),
                'account_id' => $account->getKey(),
                'event' => $event,
            ]);

            return;
        }

        $accountType = $this->accountType($account);
        $actor = Auth::guard('admin')->user();
        $actorType = $actor ? 'admin' : $accountType;
        $actorId = $actor?->getKey() ?? $account->getKey();

        AccountActivityLog::create([
            'account_type' => $accountType,
            'account_id' => (string) $account->getKey(),
            'actor_type' => $actorType,
            'actor_id' => (string) $actorId,
            'event' => $event,
            'description' => $description,
            'metadata' => $metadata ?: null,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    private function accountType(Model $account): ?string
    {
        return match (true) {
            $account instanceof User => 'business',
            $account instanceof Personal => 'personal',
            default => null,
        };
    }
}
