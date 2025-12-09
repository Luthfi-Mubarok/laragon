<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | SEED ADMIN
        |--------------------------------------------------------------------------
        */
        User::updateOrCreate(
            ['email' => 'admin123@gmail.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),  // password: admin123
                'role' => 'admin'
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | SEED CUSTOMER
        |--------------------------------------------------------------------------
        */
        User::updateOrCreate(
            ['email' => 'pelanggan@gmail.com'],
            [
                'name' => 'pelanggan',
                'password' => Hash::make('pelanggan123'), // password: customer123
                'role' => 'user'
            ]
        );

        // Tambah beberapa customer lagi (opsional)
        for ($i = 1; $i <= 3; $i++) {
            User::updateOrCreate(
                ['email' => "user$i@example.com"],
                [
                    'name' => "User Customer $i",
                    'password' => Hash::make('password123'),
                    'role' => 'user'
                ]
            );
        }
    }
}
