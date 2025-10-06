<?php

namespace Database\Seeders;

use Database\Seeders\Admin\SuperAdminSeeder;
use Database\Seeders\RolesPermissions\RoleSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            SuperAdminSeeder::class
        ]);
    }
}
