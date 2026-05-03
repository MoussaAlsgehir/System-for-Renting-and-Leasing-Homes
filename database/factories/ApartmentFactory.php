<?php

namespace Database\Factories;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Apartment>
 */
class ApartmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {


        return [
            'title'=> fake()->sentence(3),
            'description'=> fake()->paragraph(3),
            'payment_information'=>fake()->sentence(3),
            'price'=>fake()->numberBetween(1000,10000),
            'bedrooms'=>fake()->numberBetween(1,10),
            'bathrooms'=>fake()->numberBetween(1,5),
            'area'=>fake()->numberBetween(50,5000),
            'owner_id'=>User::factory(),
            'address_id'=>Address::factory(),
        ];
    }
}
