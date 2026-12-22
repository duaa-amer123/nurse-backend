<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'me674897@gmail.com')],
            [
                'name' => 'Duaa Amer',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'change-me')),
            ]
        );

        $admin->forceFill([
            'role' => 'admin',
            'email_verified_at' => now(),
        ])->save();
    }
}
