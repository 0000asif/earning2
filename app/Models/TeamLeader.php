<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamLeader extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'name',
        'position',
        'senior_leader_id',
        'trainer_id',
        'bio',
        'photo',
        'email',
        'phone',
        'department',
        'start_date',
        'team_size',
        'balance',
        'responsibilities',
        'active'
    ];

    protected $casts = [
        'responsibilities' => 'array',
        'start_date' => 'date',
        'active' => 'boolean'
    ];

    /**
     * Get the user associated with the team leader.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function leader()
    {
        return $this->belongsTo(Senior_leader::class, 'senior_leader_id', 'id');
    }
    public function trainer()
    {
        return $this->belongsTo(Trainer::class, 'trainer_id', 'id');
    }

    /**
     * Get the team members for this leader.
     */
}