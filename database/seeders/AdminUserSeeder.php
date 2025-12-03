<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@lawfirm.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '+1234567890',
        ]);

        User::create([
            'name' => 'John Lawyer',
            'email' => 'lawyer@lawfirm.com',
            'password' => Hash::make('password'),
            'role' => 'lawyer',
            'phone' => '+1234567891',
        ]);

        User::create([
            'name' => 'Jane Staff',
            'email' => 'staff@lawfirm.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'phone' => '+1234567892',
        ]);
    }
}
