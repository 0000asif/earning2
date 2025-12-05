<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        $roles = [
            'superadmin' => Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'admin']),
            'admin'      => Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'admin']),
            'manager'    => Role::firstOrCreate(['name' => 'manager', 'guard_name' => 'admin']),
        ];

        // Permission groups
        $groups = [
            'dashboard' => ['dashboard.view'],

            'admin' => ['admin.create', 'admin.view', 'admin.edit', 'admin.delete'],
            'role'  => ['role.create', 'role.view', 'role.edit', 'role.delete'],

            'user'  => ['user.create', 'user.view', 'user.edit', 'user.delete'],

            'referral' => ['referral.view'],

            'package'  => ['package.create', 'package.view', 'package.edit', 'package.delete'],

            'purchase' => ['purchase.view'],

            'withdraw' => ['withdraw.view', 'withdraw.approve', 'withdraw.reject'],

            'transaction' => ['transaction.view'],

            'bonus' => ['bonus.view', 'bonus.give', 'bonus.cut'],

            'notice' => ['notice.create', 'notice.view', 'notice.edit', 'notice.delete'],

            'blog' => ['blog.create', 'blog.view', 'blog.edit', 'blog.delete'],

            'page' => ['page.view'],

            'message' => ['message.view', 'message.reply'],

            'settings' => ['settings.view', 'settings.update'],
        ];

        // Create permissions
        foreach ($groups as $group => $perms) {
            foreach ($perms as $perm) {
                $permission = Permission::firstOrCreate([
                    'name' => $perm,
                    'group_name' => $group,
                    'guard_name' => 'admin'
                ]);

                // Superadmin gets all permissions
                $roles['superadmin']->givePermissionTo($permission);
                $permission->assignRole($roles['superadmin']);
            }
        }

        // Admins get limited access
        $roles['admin']->givePermissionTo([
            'dashboard.view',
            'user.view',
            'package.view',
            'purchase.view',
            'withdraw.view',
            'transaction.view',
            'bonus.view',
            'notice.view',
            'blog.view',
            'message.view'
        ]);

        // Managers get basic view-only rights
        $roles['manager']->givePermissionTo([
            'dashboard.view',
            'user.view',
            'package.view',
            'withdraw.view'
        ]);
    }
}
