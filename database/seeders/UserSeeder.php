<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'adminWitchen@gmail.com'],
            [
                'username' => 'Anwar Widi',
                'email' => 'adminWitchen@gmail.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );
    }
}
