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
        $users = [
            [
                'name' => 'Owner',
                'email' => 'owner@example.com',
                'password' => Hash::make('12345678'),
                'role' => 'owner'
            ],
            [
                'name' => 'admin',
                'email' => 'admin@example.com',
                'password' => Hash::make('12345678'),
                'role' => 'admin'
            ],
            [
                'name' => 'kasir',
                'email' => 'kasir@example.com',
                'password' => Hash::make('12345678'),
                'role' => 'kasir'
            ],
        ];
        foreach ($users as $user){
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
