<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'senior_leader_id',
        'trainer_id',
        'team_leader_id',
        'name',
        'position',
        'bio',
        'photo',
        'email',
        'phone',
        'token',
        'department',
        'join_date',
        'skills',
        'balance',
        'active'
    ];

    protected $casts = [
        'skills' => 'array',
        'join_date' => 'date',
        'active' => 'boolean'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function seniorLeader()
    {
        return $this->belongsTo(Senior_leader::class);
    }

    public function trainer()
    {
        return $this->belongsTo(Trainer::class);
    }

    public function teamLeader()
    {
        return $this->belongsTo(TeamLeader::class);
    }
    public function refferels()
    {
        return $this->hasOne(Refferel::class, 'team_member_id');
    }

    public function commission()
    {
        return $this->hasOne(Commission::class);
    }
}