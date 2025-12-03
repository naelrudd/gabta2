<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin (Anda)
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@gabta.app',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '+62812345678',
        ]);

        // Teachers
        User::create([
            'name' => 'Prof. John Smith',
            'email' => 'teacher@gabta.app',
            'password' => Hash::make('teacher123'),
            'role' => 'teacher',
            'phone' => '+62812345679',
        ]);

        // More teachers
        User::factory(4)->create(['role' => 'teacher']);

        // Students
        User::factory(20)->create(['role' => 'student']);
    }
}
