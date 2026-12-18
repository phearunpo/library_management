<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@library.rupp.edu.kh'],
            [
                'name' => 'Library Admin',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
            ]
        );

        User::updateOrCreate(
            ['email' => 'librarian@library.rupp.edu.kh'],
            [
                'name' => 'Library Staff',
                'password' => Hash::make('password'),
                'role' => User::ROLE_LIBRARIAN,
            ]
        );
    }
}
