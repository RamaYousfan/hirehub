<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        City::insert([
            ['name' => 'Damascus', 'country_id' => 1],
            ['name' => 'Cairo', 'country_id' => 2],
            ['name' => 'Dubai', 'country_id' => 3],
        ]);
    }
}