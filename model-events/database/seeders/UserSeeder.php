<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Yahoo Baba',
                'email' => 'yahoobaba@email.com'
            ],
            [
                'name' => 'Salman Khan',
                'email' => 'salman@email.com'
            ],
            [
                'name' => 'Deepika Padukone',
                'email' => 'deepika@email.com'
            ],
            [
                'name' => 'Abhishek Bachan',
                'email' => 'abhishek@email.com'
            ],
        ]);
    }
}
