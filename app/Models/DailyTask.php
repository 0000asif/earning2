<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyTask extends Model
{
    protected $table = 'daily_tasks';
    protected $fillable = [
        'user_id',
        'purchase_package_id',
        'task_amount',
        'task_date',
        'assigned_at',
        'expired_at',
        'is_completed',
        'complete_at',
        'task_index'
    ];

    protected $dates = ['task_date', 'assigned_at', 'expired_at', 'complete_at', 'created_at', 'updated_at'];

    public function purchasePackage()
    {
        return $this->belongsTo(PurchasePackage::class, 'purchase_package_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function status()
    {
        if ($this->is_completed) return 'Completed';
        if ($this->expired_at && now()->greaterThan($this->expired_at)) return 'Expired';
        return 'In Progress'; // assigned and not yet expired/completed
    }
}
