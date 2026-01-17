<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        City::create([
            'country_id' => 1,
            'name' => 'Damascus',
            'lat' => 33.5138073,
            'long' => 36.2765279,
        ]);

        City::create([
            'country_id' => 1,
            'name' => 'Aleppo',
            'lat' => 36.2021047,
            'long' => 37.1342603,
        ]);

        City::create([
            'country_id' => 1,
            'name' => 'Homs',
            'lat' => 34.7324275,
            'long' => 36.7130674,
        ]);

        City::create([
            'country_id' => 1,
            'name' => 'Latakia',
            'lat' => 35.515576,
            'long' => 35.780509,
        ]);

        City::create([
            'country_id' => 1,
            'name' => 'Tartus',
            'lat' => 34.88945,
            'long' => 35.88665,
        ]);

        City::create([
            'country_id' => 2,
            'name' => 'Beirut',
            'lat' => 33.893791,
            'long' => 35.5017767,
        ]);

        City::create([
            'country_id' => 2,
            'name' => 'Tripoli',
            'lat' => 34.437247,
            'long' => 35.8497277,
        ]);

        City::create([
            'country_id' => 3,
            'name' => 'Amman',
            'lat' => 31.945367,
            'long' => 35.928372,
        ]);

        City::create([
            'country_id' => 3,
            'name' => 'Zarqa',
            'lat' => 32.071782,
            'long' => 36.097243,
        ]);

        City::create([
            'country_id' => 4,
            'name' => 'Jerusalem',
            'lat' => 31.768319,
            'long' => 35.21371,
        ]);

        City::create([
            'country_id' => 4,
            'name' => 'Gaza',
            'lat' => 31.501694,
            'long' => 34.466928,
        ]);
    }
}
