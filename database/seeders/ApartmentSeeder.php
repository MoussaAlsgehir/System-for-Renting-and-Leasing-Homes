<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Apartment;
use App\Models\ApartmentImage;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ApartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Apartment::factory()
            ->count(50)
            ->for(Address::factory(), 'address')
            ->has(ApartmentImage::factory()->count(5), 'images')
            ->for(
                User::where('role', 'rental')->inRandomOrder()->first(),
                'owner'
            )
            ->create();
    }
}
