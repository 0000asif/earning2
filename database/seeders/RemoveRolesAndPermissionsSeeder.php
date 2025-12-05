<?php

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RemoveRolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // List of roles to delete
        $roles = ['superadmin', 'admin', 'manager', 'user'];

        // List of permissions to delete
        $permissions = [
            // dashboard
            'dashboard.view',
            'dashboard.edit',

            // admin
            'admin.create',
            'admin.view',
            'admin.edit',
            'admin.delete',
            'admin.approved',

            // role
            'role.create',
            'role.view',
            'role.edit',
            'role.delete',
            'role.approved',

            // profile
            'profile.view',
            'profile.edit',

            // category
            'category.create',
            'category.view',
            'category.edit',
            'category.delete',
            'category.approved',
        ];

        // Remove permissions
        foreach ($permissions as $permissionName) {
            $permission = Permission::where('name', $permissionName)->where('guard_name', 'admin')->first();
            if ($permission) {
                $permission->delete();
            }
        }

        // Remove roles
        foreach ($roles as $roleName) {
            $role = Role::where('name', $roleName)->where('guard_name', 'admin')->first();
            if ($role) {
                $role->delete();
            }
        }

        $this->command->info('Roles and permissions deleted successfully.');
    }
}
