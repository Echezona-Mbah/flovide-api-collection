<?php

namespace App\Services;

use App\Models\Balance;
use App\Models\Admin;
use App\Models\ExchangeRate;
use App\Models\PromoCode;
use App\Models\PromoCodeRedemption;
use App\Models\TransactionHistory;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class PromoCodeRewardService
{
    public function convertAmount(float $amount, string $fromCurrency, string $toCurrency): float
    {
        $fromCurrency = strtoupper($fromCurrency);
        $toCurrency = strtoupper($toCurrency);

        if ($fromCurrency === $toCurrency) {
            return $amount;
        }

        $rate = ExchangeRate::query()
            ->whereHas('fromCurrency', fn ($query) => $query->where('code', $fromCurrency))
            ->whereHas('toCurrency', fn ($query) => $query->where('code', $toCurrency))
            ->first();

        if ($rate && (float) $rate->rate > 0) {
            return $amount * (float) $rate->rate;
        }

        $reverseRate = ExchangeRate::query()
            ->whereHas('fromCurrency', fn ($query) => $query->where('code', $toCurrency))
            ->whereHas('toCurrency', fn ($query) => $query->where('code', $fromCurrency))
            ->first();

        if ($reverseRate && (float) $reverseRate->rate > 0) {
            return $amount / (float) $reverseRate->rate;
        }

        Log::warning('Promo code reward conversion rate is unavailable', [
            'from' => $fromCurrency,
            'to' => $toCurrency,
        ]);

        throw new RuntimeException("No exchange rate is available to convert {$fromCurrency} to {$toCurrency}.");
    }

    public function previewReward(
        PromoCode $promoCode,
        float $transactionAmount,
        string $transactionCurrency,
        ?string $redeemerType = null,
        ?string $redeemerId = null
    ): array {
        $qualifyingAmount = $this->qualifyingAmount($promoCode, $transactionAmount, $transactionCurrency);
        $minimumSpend = (float) $promoCode->minimum_spend_amount;

        if ($minimumSpend > 0 && $qualifyingAmount < $minimumSpend) {
            return [
                'eligible' => false,
                'qualifying_amount' => $qualifyingAmount,
                'balance' => null,
                'reward_amount' => 0.0,
            ];
        }

        $balanceQuery = Balance::query()->where('mode', 'live');

        if ($promoCode->is_public) {
            if (!$redeemerType || !$redeemerId || !$promoCode->reward_currency) {
                throw new RuntimeException('The public promo code reward configuration is incomplete.');
            }

            $redeemerColumn = $redeemerType === 'business' ? 'user_id' : 'personal_id';
            $balanceQuery
                ->where($redeemerColumn, $redeemerId)
                ->where('currency', strtoupper($promoCode->reward_currency))
                ->where('is_locked', false);
        } else {
            $ownerColumn = $promoCode->owner_type === 'business' ? 'user_id' : 'personal_id';
            $balanceQuery->where($ownerColumn, $promoCode->owner_id);
        }

        if (!$promoCode->is_public && $promoCode->reward_balance_id) {
            $balanceQuery->whereKey($promoCode->reward_balance_id);
        } elseif (!$promoCode->is_public) {
            $balanceQuery->where('currency', strtoupper($transactionCurrency));
        }

        $balance = $balanceQuery->first();

        if (!$balance) {
            throw new RuntimeException('The promo code reward wallet is no longer available.');
        }

        $rewardAmount = $promoCode->reward_type === 'percent'
            ? round($this->convertAmount($transactionAmount, $transactionCurrency, $balance->currency)
                * ((float) $promoCode->reward_value / 100), 2)
            : round((float) $promoCode->reward_value, 2);

        return [
            'eligible' => true,
            'qualifying_amount' => $qualifyingAmount,
            'balance' => $balance,
            'reward_amount' => $rewardAmount,
        ];
    }

    public function qualifyingAmount(PromoCode $promoCode, float $amount, string $transactionCurrency): float
    {
        if (!$promoCode->minimum_spend_amount || !$promoCode->minimum_spend_currency) {
            return $amount;
        }

        return $this->convertAmount(
            $amount,
            $transactionCurrency,
            $promoCode->minimum_spend_currency
        );
    }

    public function recordPendingReward(
        PromoCode $promoCode,
        TransactionHistory $transaction,
        string $redeemerType,
        string $redeemerId,
        float $transactionAmount,
        string $transactionCurrency
    ): ?PromoCodeRedemption {
        if (PromoCodeRedemption::where('transaction_history_id', $transaction->id)->exists()) {
            return null;
        }

        $preview = $this->previewReward(
            $promoCode,
            $transactionAmount,
            $transactionCurrency,
            $redeemerType,
            $redeemerId
        );
        if (!$preview['eligible']) {
            return null;
        }

        $rewardOwnerColumn = $promoCode->is_public
            ? ($redeemerType === 'business' ? 'user_id' : 'personal_id')
            : ($promoCode->owner_type === 'business' ? 'user_id' : 'personal_id');
        $rewardOwnerId = $promoCode->is_public ? $redeemerId : $promoCode->owner_id;
        $balance = Balance::query()
            ->whereKey($preview['balance']->id)
            ->where($rewardOwnerColumn, $rewardOwnerId)
            ->where('mode', 'live')
            ->lockForUpdate()
            ->first();

        if (!$balance) {
            Log::warning('Promo code owner reward wallet disappeared during redemption', [
                'promo_code_id' => $promoCode->id,
                'reward_balance_id' => $promoCode->reward_balance_id,
            ]);

            throw new RuntimeException('The promo code reward wallet is no longer available.');
        }

        $rewardAmount = $preview['reward_amount'];

        if ($rewardAmount <= 0) {
            return null;
        }

        $balance->amount = (float) $balance->amount + $rewardAmount;
        $balance->promo_locked_amount = (float) $balance->promo_locked_amount + $rewardAmount;
        $balance->save();

        $rewardTransaction = TransactionHistory::create([
            $rewardOwnerColumn => $rewardOwnerId,
            'balance_id' => $balance->id,
            'amount' => $rewardAmount,
            'currency' => $balance->currency,
            'status' => 'pending',
            'type' => 'credit',
            'method' => 'credit',
            'payment_provider' => 'promo_reward',
            'transaction_type' => 'promo_reward',
            'reference' => 'promo-' . Str::uuid(),
            'sender' => 'Promo Code Reward',
            'recipient_account_name' => $balance->name,
            'mode' => 'live',
        ]);

        $redemption = PromoCodeRedemption::create([
            'promo_code_id' => $promoCode->id,
            'transaction_history_id' => $transaction->id,
            'redeemer_type' => $redeemerType,
            'redeemer_id' => $redeemerId,
            'transaction_amount' => $transactionAmount,
            'transaction_currency' => strtoupper($transactionCurrency),
            'fee_waived' => (float) $transaction->promo_fee_waived,
            'reward_amount' => $rewardAmount,
            'reward_currency' => $balance->currency,
            'reward_balance_id' => $balance->id,
            'reward_transaction_history_id' => $rewardTransaction->id,
            'status' => 'pending',
        ]);

        DB::afterCommit(function () use ($redemption) {
            $this->notifyAdminsOfUsage($redemption);
        });

        return $redemption;
    }

    public function notifyAdminsOfUsage(PromoCodeRedemption $redemption): void
    {
        $recipients = collect(explode(',', (string) config('mail.admin_email')))
            ->map(fn ($email) => trim($email))
            ->filter()
            ->values();

        if (Schema::hasTable('admins') && Schema::hasColumn('admins', 'email')) {
            $recipients = $recipients
                ->merge(Admin::query()->whereNotNull('email')->pluck('email'))
                ->map(fn ($email) => trim((string) $email))
                ->filter();
        }

        $recipients = $recipients->unique()->values()->all();
        if ($recipients === []) {
            Log::warning('Promo code usage was not emailed because no admin recipients are configured.', [
                'redemption_id' => $redemption->id,
                'promo_code_id' => $redemption->promo_code_id,
            ]);

            return;
        }

        try {
            $redemption->loadMissing(['promoCode', 'transaction', 'rewardBalance']);
            Mail::to($recipients)->send(new \App\Mail\PromoCodeUsedMail($redemption));
        } catch (\Throwable $exception) {
            Log::error('Failed to email admin promo code usage alert.', [
                'redemption_id' => $redemption->id,
                'promo_code_id' => $redemption->promo_code_id,
                'error' => $exception->getMessage(),
            ]);
        }
    }
}
