<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            AdminUserSeeder::class,
            OwnerUserSeeder::class,
            UserSeeder::class,
            PermissionSeeder::class,
            CountrySeeder::class,
            CitySeeder::class,
            GeoobjectSeeder::class,
            FacilityCategorySeeder::class,
            FacilitySeeder::class,
            PropertySeeder::class,
            PropertyFacilitySeeder::class,
            ApartmentTypeSeeder::class,
            ApartmentSeeder::class,
            ApartmentFacilitySeeder::class,
            ApartmentPriceSeeder::class,
            RoomTypeSeeder::class,
            RoomSeeder::class,
            BedTypeSeeder::class,
            BedSeeder::class,
            BookingSeeder::class
        ]);
    }
}
