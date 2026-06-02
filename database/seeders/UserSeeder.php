<?php
// database/seeders/UserSeeder.php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('nama_role', 'admin')->first();

        User::firstOrCreate(
            ['email' => 'admin@gkjwonogiri.id'],
            [
                'role_id'  => $adminRole->id,
                'name'     => 'Administrator',
                'password' => bcrypt('password'),
            ]
        );
    }
}