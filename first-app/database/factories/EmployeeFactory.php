<?php

use Faker\Generator as Faker;

$factory->define(App\Employee::class, function (Faker $faker) {
    return [
        'name'=> $faker->name,
        'email'=>$faker->unique()->safeEmail,
        'position'=>$faker->jobTitle,
        'salary'=>$faker->numberBetween(10000,100000),
        'phone'=>$faker->phoneNumber,
        'address'=>$faker->address,
        'created_at' => now(),
        'updated_at' => now()
    ];
});
