<?php

namespace App\Observers;

use App\Services\AccountActivityLogger;
use Illuminate\Database\Eloquent\Model;

class AccountActivityObserver
{
    public function __construct(private AccountActivityLogger $activityLogger)
    {
    }

    public function created(Model $account): void
    {
        $this->activityLogger->recordModelCreation($account);
    }

    public function updated(Model $account): void
    {
        $this->activityLogger->recordModelChanges($account);
    }
}
