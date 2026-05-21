<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'=>'Admin',
            'email'=>'admin@gmail.com',
            'password'=>bcrypt('password'),
            'role'=>'admin'
        ]);

        User::create([
            'name'=>'Manager',
            'email'=>'manager@gmail.com',
            'password'=>bcrypt('password'),
            'role'=>'manager'
        ]);
    }
}