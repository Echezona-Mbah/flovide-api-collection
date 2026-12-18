<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoCodeRedemption extends Model
{
    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    protected $fillable = [
        'promo_code_id',
        'transaction_history_id',
        'redeemer_type',
        'redeemer_id',
        'transaction_amount',
        'transaction_currency',
        'fee_waived',
        'reward_amount',
        'reward_currency',
        'reward_balance_id',
        'reward_transaction_history_id',
        'status',
        'reviewed_by_admin_id',
        'reviewed_at',
    ];

    public function promoCode()
    {
        return $this->belongsTo(PromoCode::class);
    }

    public function transaction()
    {
        return $this->belongsTo(TransactionHistory::class, 'transaction_history_id');
    }

    public function rewardTransaction()
    {
        return $this->belongsTo(TransactionHistory::class, 'reward_transaction_history_id');
    }

    public function rewardBalance()
    {
        return $this->belongsTo(Balance::class, 'reward_balance_id');
    }

    public function redeemerModel(): ?object
    {
        return $this->redeemer_type === 'business'
            ? User::find($this->redeemer_id)
            : Personal::find($this->redeemer_id);
    }
}