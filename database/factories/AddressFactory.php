<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Address>
 */
class AddressFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

    $syrianCities = [
        ['name' => 'Damascus', 'lat' => 33.5138, 'lng' => 36.2765],
        ['name' => 'Aleppo', 'lat' => 36.2021, 'lng' => 37.1343],
        ['name' => 'Homs', 'lat' => 34.7298, 'lng' => 36.7165],
        ['name' => 'Latakia', 'lat' => 35.5268, 'lng' => 35.7925],
        ['name' => 'Hama', 'lat' => 35.1324, 'lng' => 36.7505],
        ['name' => 'Raqqa', 'lat' => 35.9500, 'lng' => 39.0088],
        ['name' => 'Tartus', 'lat' => 34.8900, 'lng' => 35.8867],
    ];

    $city = fake()->randomElement($syrianCities);

    return [

        'city' => $city['name'],

        'longitude' => $city['lng'] + fake()->randomFloat(4, -0.1, 0.1),
        'latitude' => $city['lat'] + fake()->randomFloat(4, -0.1, 0.1),
    
    ];
    }
}
