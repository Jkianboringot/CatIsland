<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Manager Users
        User::create([
            'name' => 'Manager Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123'),
            'role' => 'manager',
        ]);

        User::create([
            'name' => 'John Manager',
            'email' => 'john.manager@dormitory.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
        ]);

        $students = [
            ['name' => 'Alice Johnson', 'email' => 'alice@student.com'],
            ['name' => 'Bob Smith', 'email' => 'bob@student.com'],
            ['name' => 'Charlie Brown', 'email' => 'charlie@student.com'],
            ['name' => 'Diana Prince', 'email' => 'diana@student.com'],
            ['name' => 'Ethan Hunt', 'email' => 'ethan@student.com'],
            ['name' => 'Fiona Green', 'email' => 'fiona@student.com'],
            ['name' => 'George Miller', 'email' => 'george@student.com'],
            ['name' => 'Hannah White', 'email' => 'hannah@student.com'],
            ['name' => 'Ian Black', 'email' => 'ian@student.com'],
            ['name' => 'Julia Roberts', 'email' => 'julia@student.com'],
        ];

        foreach ($students as $student) {
            User::create([
                'name' => $student['name'],
                'email' => $student['email'],
                'password' => Hash::make('password'),
                'role' => 'student',
            ]);
        }
    }
}