<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Refferel extends Model
{
    use HasFactory;


    protected $fillable = [
        'user_id',
        'team_member_id',
        'referral_code',
        'status',
        'notes',
        'approved_at'
    ];
    protected $casts = [
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function member()
    {
        return $this->belongsTo(TeamMember::class, 'team_member_id');
    }
}