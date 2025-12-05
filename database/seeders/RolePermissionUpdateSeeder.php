<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionUpdateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create roles with admin guard
        $roles = [
            'superadmin' => Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'admin']),
            'admin' => Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'admin']),
            'manager' => Role::firstOrCreate(['name' => 'manager', 'guard_name' => 'admin']),
            'user' => Role::firstOrCreate(['name' => 'user', 'guard_name' => 'admin']),
        ];

        // Define permission groups with related permissions
        $permissions = [

            // Dashboard
            ['group_name' => 'dashboard', 'permissions' => ['dashboard.view', 'dashboard.edit']],

            // Admin
            ['group_name' => 'admin', 'permissions' => ['admin.create', 'admin.view', 'admin.edit', 'admin.delete', 'admin.approved']],

            // Roles
            ['group_name' => 'role', 'permissions' => ['role.create', 'role.view', 'role.edit', 'role.delete', 'role.approved']],

            // Profile
            ['group_name' => 'profile', 'permissions' => ['profile.view', 'profile.edit']],

            // Category
            ['group_name' => 'category', 'permissions' => ['category.create', 'category.view', 'category.edit', 'category.delete', 'category.approved']],

            // Blog
            ['group_name' => 'blog', 'permissions' => ['blog.create', 'blog.view', 'blog.edit', 'blog.delete']],

            // Notices
            ['group_name' => 'notice', 'permissions' => ['notice.create', 'notice.view', 'notice.edit', 'notice.delete']],

            // Councilors
            ['group_name' => 'senior_councilor', 'permissions' => ['senior_councilor.create', 'senior_councilor.view']],
            ['group_name' => 'sub_councilor', 'permissions' => ['sub_councilor.create', 'sub_councilor.view']],

            // Leaders
            ['group_name' => 'senior_leader', 'permissions' => ['senior_leader.create', 'senior_leader.view']],
            ['group_name' => 'team_leader', 'permissions' => ['team_leader.create', 'team_leader.view']],

            // Trainers
            ['group_name' => 'trainer', 'permissions' => ['trainer.create', 'trainer.view']],

            // Team Members
            ['group_name' => 'team_member', 'permissions' => ['team_member.create', 'team_member.view', 'team_member.token']],

            // Course
            ['group_name' => 'course', 'permissions' => ['course.create', 'course.view']],

            // Commission & Transactions
            ['group_name' => 'commission', 'permissions' => ['commission.view']],
            ['group_name' => 'transaction', 'permissions' => ['transaction.view']],

            // Withdraws
            ['group_name' => 'withdraw', 'permissions' => ['withdraw.pending', 'withdraw.approve', 'withdraw.reject']],

            // FAQ
            ['group_name' => 'faq', 'permissions' => ['faq.manage']],

            // Pages
            ['group_name' => 'page', 'permissions' => [
                'page.about_us',
                'page.contact_us',
                'page.terms_conditions',
                'page.shipping_guide',
                'page.investor_relation',
                'page.company',
                'page.customer_service',
                'page.help_center',
                'page.faq',
            ]],

            // Web Settings
            ['group_name' => 'settings', 'permissions' => [
                'settings.basic_info',
                'settings.payment_icon',
                'settings.privacy_policy',
                'settings.return_policy',
                'settings.shipping',
                'settings.terms_conditions',
                'settings.cancel_policy',
                'settings.refund_policy',
            ]],
        ];

        // Loop through groups and assign permissions to superadmin
        foreach ($permissions as $group) {
            $groupName = $group['group_name'];
            foreach ($group['permissions'] as $perm) {
                $permission = Permission::firstOrCreate([
                    'name' => $perm,
                    'group_name' => $groupName,
                    'guard_name' => 'admin',
                ]);

                // Give all permissions to superadmin
                $roles['superadmin']->givePermissionTo($permission);
                $permission->assignRole($roles['superadmin']);
            }
        }
    }
}
