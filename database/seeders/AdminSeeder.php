<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin BookEase',
            'email' => 'admin@bookease.com',
            'password' => 'admin123',
            'role' => 'admin',

        ]);
    }
}
