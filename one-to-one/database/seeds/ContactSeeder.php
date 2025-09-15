<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
{
    DB::table('contacts')->insert([
        [
            'email' => 'yahoobaba@email.com',
            'phone' => '123456789',
            'address' => '#123 YB Road',
            'city' => 'Chandigarh',
            'student_id' => 1
        ],
        [
            'email' => 'salman@email.com',
            'phone' => '3344556677',
            'address' => '#345, SK Road',
            'city' => 'Mumbai',
            'student_id' => 2
        ],
        [
            'email' => 'akshay@email.com',
            'phone' => '8855662211',
            'address' => '#456, AK Road',
            'city' => 'Delhi',
            'student_id' => 3
        ],
        [
            'email' => 'kirti@email.com',
            'phone' => '99887744225',
            'address' => '#678, KS Road',
            'city' => 'Delhi',
            'student_id' => 4
        ],
        [
            'email' => 'deepika@email.com',
            'phone' => '7788554411',
            'address' => '#321, DP Road',
            'city' => 'Banglore',
            'student_id' => 5
        ],
    ]);
}

}
