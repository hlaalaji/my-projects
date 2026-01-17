<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Country::create([
            'name' => 'Syria',
            'lat' => 34.802075,
            'long' => 38.996815
        ]);

        Country::create([
            'name' => 'Lebanon',
            'lat' => 33.854721,
            'long' => 35.862285
        ]);

        Country::create([
            'name' => 'Jordan',
            'lat' => 30.585164,
            'long' => 36.238414
        ]);

        Country::create([
            'name' => 'Palestine',
            'lat' => 31.952162,
            'long' => 35.233154
        ]);
    }
}
