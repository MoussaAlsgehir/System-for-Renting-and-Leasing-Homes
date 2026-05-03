<?php

namespace Database\Factories;

use App\Models\Apartment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ApartmentImage>
 */
class ApartmentImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [

            'apartment_id' => Apartment::factory(),
            'image' => 'apartments/' . $this->faker->image(storage_path('app/public/apartments'), 640, 480, null, false),
        ];
    }
}
