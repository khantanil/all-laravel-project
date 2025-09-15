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
    public function run()
    {
        $json = File::get('database/json/student.json');
        $students = collect(json_decode($json));

        $students->each(function($student){
            Student::create([
                'name'=>$student->name,
                'email'=>$student->email,
                'age'=>$student->age,
                'city'=>$student->city,
            ]);
        });
    }
}
