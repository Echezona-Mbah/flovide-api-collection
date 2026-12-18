<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountActivityLog extends Model
{
    protected $fillable = [
        'account_type',
        'account_id',
        'actor_type',
        'actor_id',
        'event',
        'description',
        'metadata',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];
}
