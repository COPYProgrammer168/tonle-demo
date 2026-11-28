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
            ['email' => 'admin@tonleverdeg.example'],
            [
                'name' => 'Demo Admin',
                'password' => Hash::make('ChangeMe123!'),
                'role' => 'admin',
            ],
        );
    }
}