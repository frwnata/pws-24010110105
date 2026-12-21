<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => 'admin123',
            ]
        );

        $admin->forceFill(['role' => 'admin'])->save();

        $operator = User::updateOrCreate(
            ['email' => 'operator@example.com'],
            [
                'name' => 'Operator',
                'password' => 'operator123',
            ]
        );

        $operator->forceFill(['role' => 'operator'])->save();

        $user = User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'User',
                'password' => 'user123',
            ]
        );

        $user->forceFill(['role' => 'user'])->save();
    }
}
