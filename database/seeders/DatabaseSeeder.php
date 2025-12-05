<?php

namespace Database\Seeders;

use Database\Seeders\RolePermissionSeeder;
use Illuminate\Database\Seeder;
use RemoveRolesAndPermissionsSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(RolePermissionSeeder::class);
        // $this->call(AdminSeeder::class);
        // $this->call(InformationSeeder::class);
        // $this->call(UserSeeder::class);
        // $this->call(RolePermissionSeeder::class);
        // $this->call(UserRolePermissionSeeder::class);
        // \App\Models\User::factory(10)->create();
        // \App\Models\Basicinfo::factory(1)->create();
        // \App\Models\Addbanner::factory(4)->create();

    }
}
