<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([
             [
                'name' => 'Yahoo Baba',
                'email' => 'yahoobaba@gmail.com',
                'age' => 20,
                'city' => 'Delhi',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Salman Khan',
                'email' => 'salman@gmail.com',
                'age' => 21,
                'city' => 'Mumbai',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Abhishek Bachan',
                'email' => 'amitabh@gmail.com',
                'age' => 18,
                'city' => 'Goa',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Shahid Kapoor',
                'email' => 'shahid@gmail.com',
                'age' => 17,
                'city' => 'Delhi',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'John Abraham',
                'email' => null,
                'age' => 20,
                'city' => 'Chandigarh',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Amir Khan',
                'email' => 'amir@gmail.com',
                'age' => 19,
                'city' => 'Chennai',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Hrithik Roshan',
                'email' => 'hrithik@gmail.com',
                'age' => 22,
                'city' => 'Mumbai',
                'created_at' => now(),
                'updated_at' => now()

            ],
            [
                'name' => 'Akshay Kumar',
                'email' => 'akshay@gmail.com',
                'age' => 21,
                'city' => 'Goa',
                'created_at' => now(),
                'updated_at' => now()
            ]   
        ]);
    }
}
