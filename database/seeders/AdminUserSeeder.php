<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // create or update by email
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Super Admin',
                'password' => 'password', // auto-hashed by casts in your User model
                'role'     => 'admin',
            ]
        );

        // Optional: create an API token with all abilities
        if ($admin->tokens()->where('name', 'admin_default')->doesntExist()) {
            $token = $admin->createToken('admin_default', ['*'])->plainTextToken;
            $this->command->warn('Admin API token: '.$token);
            $this->command->warn('Use as Authorization: Bearer <token> in Postman');
        }
    }
}
