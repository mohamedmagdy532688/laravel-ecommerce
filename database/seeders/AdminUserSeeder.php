<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'mohamedmagdy@admin.com'], // عشان لو السيدر اتشغل مرتين ميكررش يوزر
            [
                'name' => 'Admin',
                'email' => 'mohamedmagdy@admin.com',
                'password' => Hash::make('01202465288'), // باسورد مشفر Bcrypt
                'email_verified_at' => now(),
            ]
        );
    }
}
