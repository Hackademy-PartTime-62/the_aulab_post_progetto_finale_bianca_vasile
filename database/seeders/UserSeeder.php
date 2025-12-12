<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@aulab.it'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'revisor@aulab.it'],
            [
                'name' => 'Revisore',
                'password' => Hash::make('password'),
                'role' => 'revisor',
            ]
        );

        User::firstOrCreate(
            ['email' => 'author@aulab.it'],
            [
                'name' => 'Autore',
                'password' => Hash::make('password'),
                'role' => 'author',
            ]
        );
    }
}
