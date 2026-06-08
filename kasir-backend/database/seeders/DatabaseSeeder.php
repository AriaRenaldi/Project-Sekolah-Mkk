<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Super Admin',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'level' => 'super_admin',
            'status' => 'active'
        ]);

        User::create([
            'name' => 'Kasir',
            'username' => 'kasir', 
            'email' => 'kasir@example.com',
            'password' => Hash::make('password123'),
            'level' => 'kasir',
            'status' => 'active'
        ]);

        User::create([
            'name' => 'Aria Renaldi',
            'username' => 'aria',
            'email' => 'aria@gmail.com',
            'password' => Hash::make('123456'),
            'level' => 'super_admin',
            'status' => 'active'
        ]);

        User::create([
            'name' => 'Kepo User',
            'username' => 'kepo',
            'email' => 'kepo@gmail.com',
            'password' => Hash::make('123456'),
            'level' => 'kasir',
            'status' => 'active'
        ]);
    }
}