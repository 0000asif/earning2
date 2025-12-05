<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'base_price',
        'daily_profit',
        'withdraw_amount',
        'content',
        'referral_bonus',
        'task_limit',
        'status',
    ];
}
