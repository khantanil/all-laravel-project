<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

 use App\Student;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run():void
    {
        // Student::create([
        //     'name'=> 'Anil',
        //     'email'=> 'test123@gmail.com'
        // ]);



        // $students = collect([
        //     ['name' => 'John', 'email' => 'john@example.com'],
        //     ['name' => 'Sara', 'email' => 'sara@example.com'],
        //     ['name' => 'David', 'email' => 'david@example.com'],
        // ]);

        // // Loop through each record and insert it
        // $students->each(function ($student) {
        //     Student::insert($student);
        // });



        // $json = File::get('database/json/student.json');
        // $students = collect(json_decode($json));

        // $students->each(function($student){
        //     student::create([
        //         'name'=>$student->name,
        //         'email'=>$student->email,
        //     ]);
        // });

        

        $faker = \Faker\Factory::create();

        for ($i=0; $i < 10; $i++) { 
            Student::create([
                'name' => $faker->name,
                'email' => $faker->email
            ]);
        }

    }
}
