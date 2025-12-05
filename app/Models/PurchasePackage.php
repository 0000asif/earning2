<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchasePackage extends Model
{
    protected $table = 'purchase_packages';
    protected $fillable = [
        'user_id',
        'package_id',
        'amount',
        'payment_method',
        'number',
        'trans_id',
        'payment_status',
        'activated_at',
        'completed_at',
        'is_active',
        'total_earn',
        'current_task_index',
        'current_task_number',
        'next_task_at'
    ];

    protected $dates = ['activated_at', 'completed_at', 'next_task_at', 'created_at', 'updated_at'];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function dailyTasks()
    {
        return $this->hasMany(DailyTask::class, 'purchase_package_id');
    }

    public function completedTasksCount()
    {
        return $this->dailyTasks()->where('is_completed', true)->count();
    }

    public function pendingTasksCount()
    {
        return $this->package->task_limit - $this->completedTasksCount();
    }

    public function isComplete()
    {
        // package finished either by tasks done or by earnings
        return !$this->is_active;
    }


    //  public function isComplete()
    // {
    //     // package finished either by tasks done or by earnings
    //     return !$this->is_active || ($this->package && $this->current_task_number >= $this->package->task_limit) || ($this->package && $this->total_earn >= $this->package->withdraw_amount);
    // }
}
