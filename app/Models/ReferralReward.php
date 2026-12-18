<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferralReward extends Model
{
    protected $fillable = [
        'referrer_type',
        'referrer_id',
        'referred_type',
        'referred_id',
        'trigger_transaction_id',
        'reward_amount',
        'reward_currency',
        'reward_balance_id',
        'reward_transaction_history_id',
        'status',
        'reviewed_by_admin_id',
        'reviewed_at',
    ];

    protected $casts = [
        'reward_amount' => 'decimal:4',
        'reviewed_at' => 'datetime',
    ];

    public function referrer(): ?object
    {
        return $this->referrer_type === 'business'
            ? User::find($this->referrer_id)
            : Personal::find($this->referrer_id);
    }

    public function referred(): ?object
    {
        return $this->referred_type === 'business'
            ? User::find($this->referred_id)
            : Personal::find($this->referred_id);
    }

    public function rewardBalance()
    {
        return $this->belongsTo(Balance::class, 'reward_balance_id');
    }

    public function rewardTransaction()
    {
        return $this->belongsTo(TransactionHistory::class, 'reward_transaction_history_id');
    }
}
