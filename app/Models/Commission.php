<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commission extends Model
{
    use HasFactory;

    protected $fillable = [
        'team_member_id',
        'senior_leader_amount',
        'trainer_amount',
        'team_leader_amount',
        'admin_amount',
        'refference_amount',
        'refference_amount',
        'sub_councilor_amount',
        'senior_councilor_amount',
    ];

    public function teamMember()
    {
        return $this->belongsTo(TeamMember::class, 'team_member_id');
    }
}
