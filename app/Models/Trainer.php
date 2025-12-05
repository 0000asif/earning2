<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trainer extends Model
{
    use HasFactory;


    protected $fillable = [
        'user_id',
        'senior_leader_id',
        'name',
        'specialization',
        'bio',
        'photo',
        'email',
        'phone',
        'certification',
        'experience_years',
        'skills',
        'balance',
        'active'
    ];

    protected $casts = [
        'skills' => 'array',
        'active' => 'boolean'
    ];

    /**
     * Get the user associated with the trainer.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function leader()
    {
        return $this->belongsTo(Senior_leader::class, 'senior_leader_id', 'id');
    }

    /**
     * Get the team leaders associated with this trainer.
     */
    public function teamLeaders()
    {
        return $this->hasMany(TeamLeader::class, 'trainer_id', 'id');
    }
}