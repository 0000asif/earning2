<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Permission\Models\Permission;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    use HasRoles;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'uid',
        'email',
        'password',
        'country',
        'phone',
        'status',
        'plain_password',
        'referral_code',
        'username',
        'role',
        'balance',
        'referred_by'
    ];

    protected static function booted()
    {
        static::created(function ($user) {
            if (!$user->uid) {
                $user->uid = 1000 + $user->id;
                $user->save();
            }
        });
    }


    //user who referred this user
    public function referrer()
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    //how many users has been referred by this user
    public function referrals()
    {
        return $this->hasMany(User::class, 'referred_by');
    }
    public function teamMembers()
    {
        return $this->hasMany(TeamMember::class, 'user_id');
    }
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public static function getPermissionGroups()
    {
        $permission_group = Permission::select('group_name as name')->groupBy('group_name')->where('guard_name', 'web')->get();
        return $permission_group;
    }
    public static function getPermissionsByGroupName($name)
    {
        $permissions = Permission::where('group_name', $name)->where('guard_name', 'web')->get();
        return $permissions;
    }

    public static function roleHasPermissions($role, $permissions)
    {
        $hasPermission = true;
        foreach ($permissions as $permission) {
            if (!$role->hasPermissionTo($permission->name)) {
                $hasPermission = false;
                return $hasPermission;
            }
        }
        return $hasPermission;
    }
}
