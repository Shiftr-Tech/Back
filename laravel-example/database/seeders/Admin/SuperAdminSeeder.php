<?php

namespace Database\Seeders\Admin;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'email' => 'superadmin@example.com',
            'phone' => '+15005550006',
            'password' => Hash::make('Password1#'),
            'email_verified_at' => now(),
        ]);

        $user->adminProfile()->create([
            'name' => 'Super Admin',
        ]);

        $user->assignRole('super_admin');
    }
}
