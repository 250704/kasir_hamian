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
                'name'=>'owner',
                'email'=>'owner@example.com',
                'password'=>Hash::make('password'),
                'role'=>'owner',
                
            ],
            [
                'name'=>'admin',
                'email'=>'admin@example.com',
                'password'=>Hash::make('password'),
                'role'=>'admin',
                
            ],
            [
                'name'=>'kasir',
                'email'=>'kasir@example.com',
                'password'=>Hash::make('password'),
                'role'=>'kasir',
                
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
