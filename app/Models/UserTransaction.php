<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserTransaction extends Model
{
    use HasFactory;


    protected $fillable = [
        'date',
        'debit',
        'credit',
        'transaction_id',
        'status',
        'naration',
        'user_id',
        'referral_id',
        'package_id',
        'task_id',
        'admin_id',
        'type',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function package()
    {
        return $this->belongsTo(PurchasePackage::class, 'package_id');
    }
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }
    public function task()
    {
        return $this->belongsTo(DailyTask::class, 'task_id');
    }
    public function referral()
    {
        return $this->belongsTo(User::class, 'referral_id');
    }
}
