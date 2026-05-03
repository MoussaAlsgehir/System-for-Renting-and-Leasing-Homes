<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'phone'         => '09' . $this->faker->unique()->numberBetween(10000000, 99999999),
            'email'         => $this->faker->unique()->userName() . '@gmail.com',
            'password'      => Hash::make('password'), // أو fake password
            'role'          => $this->faker->randomElement(['tenant', 'rental']),
            'status'        => $this->faker->randomElement(['active', 'inactive']),
            'is_verified'   => $this->faker->boolean(),
            'remember_token'=> Str::random(10),
        ];
    }
}
