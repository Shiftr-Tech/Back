<?php

namespace Database\Seeders\RolesPermissions;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('roles')->insert([
            ['name' => 'super_admin', 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'company_admin', 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'individual_professional', 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'company_professional', 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'client', 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
