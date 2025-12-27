<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Wallet;

class Transaction extends Model
{
    protected $fillable = [
        'wallet_id','type','amount','idempotency_key','related_wallet_id'
    ];
}
