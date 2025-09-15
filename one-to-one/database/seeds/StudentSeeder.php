<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
         DB::table('students')->insert([
        ['name' => 'Yahoo Baba', 'age' => 20, 'gender' => 'M'],
        ['name' => 'Salman Khan', 'age' => 22, 'gender' => 'M'],
        ['name' => 'Akshay Kumar', 'age' => 23, 'gender' => 'M'],
        ['name' => 'Kirti', 'age' => 20, 'gender' => 'F'],
        ['name' => 'Deepika', 'age' => 20, 'gender' => 'F'],
    ]);
    }
}
