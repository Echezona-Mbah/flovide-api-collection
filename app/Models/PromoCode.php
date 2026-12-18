<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model
{
    protected $fillable = [
        'code',
        'owner_type',
        'owner_id',
        'is_public',
        'reward_type',
        'reward_value',
        'minimum_spend_amount',
        'minimum_spend_currency',
        'reward_balance_id',
        'reward_currency',
        'status',
        'created_by_admin_id',
    ];

    protected $casts = [
        'is_public' => 'boolean',
    ];

    public function redemptions()
    {
        return $this->hasMany(PromoCodeRedemption::class);
    }

    public function ownerModel(): ?object
    {
        if ($this->is_public || !$this->owner_type || !$this->owner_id) {
            return null;
        }

        return $this->owner_type === 'business'
            ? User::find($this->owner_id)
            : Personal::find($this->owner_id);
    }

    public function calculateReward(float $transactionAmount): float
    {
        if ($this->reward_type === 'percent') {
            return round($transactionAmount * ((float) $this->reward_value / 100), 2);
        }

        return round((float) $this->reward_value, 2);
    }

    public function rewardBalance()
    {
        return $this->belongsTo(Balance::class, 'reward_balance_id');
    }
}