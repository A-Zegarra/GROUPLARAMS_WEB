<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@weblarams.com'],
            [
                'name' => 'Administrador',
                'role' => 'admin',
                'is_active' => true,
                'password' => Hash::make('Admin12345*'),
            ]
        );
    }
}