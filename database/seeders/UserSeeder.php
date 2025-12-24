<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin User
        $admin = User::create([
            'name' => 'Admin Pool',
            'email' => 'admin@nickelflow.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('admin');

        // Manager - Level 1 Approver
        $manager = User::create([
            'name' => 'Manager Operasional',
            'email' => 'manager@nickelflow.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $manager->assignRole('manager');

        // Director - Level 2 Approver
        $director = User::create([
            'name' => 'Direktur Operasional',
            'email' => 'director@nickelflow.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $director->assignRole('director');
    }
}
