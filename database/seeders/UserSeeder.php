<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // User 1: Administrator
        User::create([
            'nama' => 'Administrator',
            'email' => 'admin@gmail.com',
            'role' => 1,
            'status' => 1,
            'password' => Hash::make('12345678'), 
            'hp' => '0812345678901',
            'foto' => null,
        ]);

        // User 2: Sopian Aji
        User::create([
            'nama' => 'Sopian Aji',
            'email' => 'sopian4ji@gmail.com',
            'role' => 0,
            'status' => 1,
            'password' => Hash::make('12345678'),
            'hp' => '081234567892',
            'foto' => null,
        ]);
    }
}