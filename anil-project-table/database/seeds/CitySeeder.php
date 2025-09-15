<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use App\City;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
    $json = File::get('database/json/city.json');
        $cities = collect(json_decode($json));

        $cities->each(function($city){
            City::create([
                'city_name'=>$city->city_name,
            ]);
        });
    }
}
