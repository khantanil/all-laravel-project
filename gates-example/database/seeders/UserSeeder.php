<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        DB::table('users')->insert([
            [
                'name' => 'Yahoo Baba',
                'email' => 'yb@email.com',
                'password' => Hash::make('123'),
                'age' => 20,
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Akshay Kumar',
                'email' => 'akshay@email.com',
                'password' => Hash::make('123'),
                'age' => 18,
                'role' => 'author',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Katrina Kaif',
                'email' => 'katrina@email.com',
                'password' => Hash::make('123'),
                'age' => 19,
                'role' => 'author',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
