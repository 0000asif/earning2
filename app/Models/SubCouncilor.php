<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubCouncilor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'photo',
        'email',
        'phone',
        'balance',
        'start_date',
        'active',
    ];
}