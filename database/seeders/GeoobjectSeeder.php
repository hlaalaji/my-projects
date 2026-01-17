<?php

namespace Database\Seeders;

use App\Models\Geoobject;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GeoobjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Geoobject::create([
            'city_id' => 1,
            'name' => 'Damascus Citadel',
            'lat' => 33.512528,
            'long' => 36.299324
        ]);

        Geoobject::create([
            'city_id' => 1,
            'name' => 'Umayyad Mosque',
            'lat' => 33.511258,
            'long' => 36.306369
        ]);

        Geoobject::create([
            'city_id' => 2,
            'name' => 'Aleppo Citadel',
            'lat' => 36.199548,
            'long' => 37.162018
        ]);

        Geoobject::create([
            'city_id' => 3,
            'name' => 'Saint Sergius and Bacchus Church',
            'lat' => 34.732427,
            'long' => 36.713067
        ]);

        Geoobject::create([
            'city_id' => 4,
            'name' => 'Roman Theatre at Bosra',
            'lat' => 32.516667,
            'long' => 36.483333
        ]);
    }
}
