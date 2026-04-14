<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create default admin user
        User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@fittrack.test',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Staff User',
            'email'    => 'staff@fittrack.test',
            'password' => Hash::make('password'),
            'role'     => 'staff',
        ]);

        $this->call([
            PlanSeeder::class,
            MemberSeeder::class,
        ]);
    }
}
