<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Tala',
            'email' => 'tala@example.com',
            'password' => 'password123',
            'role' => 'agent',
        ]);

        User::create([
            'name' => 'Sara',
            'email' => 'sara@example.com',
            'password' => 'password123',
            'role' => 'agent',
        ]);

        User::create([
            'name' => 'Ahmad',
            'email' => 'ahmad@example.com',
            'password' => 'password123',
            'role' => 'manager',
        ]);
    }
}
