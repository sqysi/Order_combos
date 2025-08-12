<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Manager 1',
            'email' => 'manager@example.com',
            'password' => bcrypt('123456'),
            'role' => 'manager'
        ]);

        User::create([
            'name' => 'Staff 1',
            'email' => 'staff@example.com',
            'password' => bcrypt('123456'),
            'role' => 'staff'
        ]);
    }
}
