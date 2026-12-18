<?php

namespace App\Services;

use App\Models\AccountActivityLog;
use App\Models\LoginActivity;
use App\Models\TransactionHistory;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AdminAccountActivityTimelineService
{
    public function forAccount(string $accountType, int|string $accountId): Collection
    {
        abort_unless(in_array($accountType, ['business', 'personal'], true), 404);

        $timeline = collect();
        $this->appendAccountEvents($timeline, $accountType, $accountId);
        $this->appendLegacySignIns($timeline, $accountType, $accountId);
        $this->appendTransactions($timeline, $accountType, $accountId);

        return $timeline
            ->sortByDesc(fn (array $event) => $event['occurred_at']?->getTimestamp() ?? 0)
            ->take(50)
            ->values();
    }

    private function appendAccountEvents(Collection $timeline, string $accountType, int|string $accountId): void
    {
        if (!Schema::hasTable('account_activity_logs')) {
            return;
        }

        AccountActivityLog::query()
            ->where('account_type', $accountType)
            ->where('account_id', (string) $accountId)
            ->latest()
            ->limit(50)
            ->get()
            ->each(function (AccountActivityLog $activity) use ($timeline) {
                $timeline->push([
                    'category' => $this->eventCategory($activity->event),
                    'title' => $this->eventTitle($activity->event),
                    'description' => $activity->description,
                    'occurred_at' => $activity->created_at,
                    'status' => null,
                    'amount' => null,
                    'currency' => null,
                    'reference' => null,
                    'actor' => $activity->actor_type
                        ? ucfirst($activity->actor_type) . ($activity->actor_id ? ' #' . $activity->actor_id : '')
                        : null,
                    'ip_address' => $activity->ip_address,
                    'details' => $this->formatMetadata($activity->metadata ?? []),
                ]);
            });
    }

    private function appendLegacySignIns(Collection $timeline, string $accountType, int|string $accountId): void
    {
        if (!Schema::hasTable('login_activities')) {
            return;
        }

        $accountColumn = $accountType === 'business' ? 'user_id' : 'personal_id';
        if (!Schema::hasColumn('login_activities', $accountColumn)) {
            return;
        }

        LoginActivity::query()
            ->where($accountColumn, $accountId)
            ->latest('login_time')
            ->limit(50)
            ->get()
            ->each(function (LoginActivity $activity) use ($timeline) {
                $timeline->push([
                    'category' => 'security',
                    'title' => 'Successful sign-in',
                    'description' => 'Account sign-in recorded',
                    'occurred_at' => $activity->login_time
                        ? Carbon::parse($activity->login_time)
                        : null,
                    'status' => null,
                    'amount' => null,
                    'currency' => null,
                    'reference' => null,
                    'actor' => 'Account owner',
                    'ip_address' => $activity->ip_address,
                    'details' => $this->formatMetadata([
                        'Device' => $activity->device,
                        'Browser' => $activity->browser,
                        'Operating system' => $activity->os,
                        'Location' => $activity->location,
                    ]),
                ]);
            });
    }

    private function appendTransactions(Collection $timeline, string $accountType, int|string $accountId): void
    {
        $accountColumn = $accountType === 'business' ? 'user_id' : 'personal_id';

        TransactionHistory::query()
            ->where($accountColumn, $accountId)
            ->latest()
            ->limit(50)
            ->get()
            ->each(function (TransactionHistory $transaction) use ($timeline) {
                $metadata = array_filter([
                    'Method' => $transaction->method,
                    'Mode' => $transaction->mode,
                    'Source' => $transaction->api_source ? 'API' : 'Dashboard',
                ]);

                $timeline->push([
                    'category' => 'transaction',
                    'title' => $transaction->display_type,
                    'description' => 'Transaction ' . Str::lower((string) $transaction->status),
                    'occurred_at' => $transaction->created_at,
                    'status' => $transaction->status,
                    'amount' => $transaction->amount,
                    'currency' => $transaction->currency,
                    'reference' => $transaction->reference,
                    'actor' => null,
                    'ip_address' => null,
                    'details' => $this->formatMetadata($metadata),
                ]);
            });
    }

    private function eventCategory(string $event): string
    {
        if (str_starts_with($event, 'login_')) {
            return 'security';
        }

        return match ($event) {
            'profile_updated' => 'profile',
            'security_updated' => 'security',
            'account_created', 'account_updated' => 'account',
            default => 'account',
        };
    }

    private function eventTitle(string $event): string
    {
        return match ($event) {
            'login_success' => 'Successful sign-in',
            'profile_updated' => 'Profile updated',
            'security_updated' => 'Security settings updated',
            'account_created' => 'Account created',
            'account_updated' => 'Account settings updated',
            default => Str::headline($event),
        };
    }

    private function formatMetadata(array $metadata): array
    {
        return collect($metadata)
            ->map(function ($value) {
                if (is_array($value)) {
                    return collect($value)
                        ->filter(fn ($item) => is_scalar($item))
                        ->map(fn ($item) => Str::headline((string) $item))
                        ->join(', ');
                }

                return $value;
            })
            ->filter(fn ($value) => is_scalar($value) && (string) $value !== '')
            ->map(fn ($value, $key) => [
                'label' => Str::headline((string) $key),
                'value' => (string) $value,
            ])
            ->values()
            ->all();
    }
}
