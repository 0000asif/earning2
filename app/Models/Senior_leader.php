<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Senior_leader extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'position',
        'bio',
        'photo',
        'email',
        'phone',
        'balance',
        'department',
        'start_date',
        'active'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function teamLeaders()
    {
        return $this->hasMany(TeamLeader::class, 'senior_leader_id');
    }
    public function trainers()
    {
        return $this->hasMany(Trainer::class, 'senior_leader_id');
    }
}