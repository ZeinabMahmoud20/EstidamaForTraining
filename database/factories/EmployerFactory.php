<?php

namespace Database\Factories;

use App\Models\Employer;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Employer> */
class EmployerFactory extends Factory
{
    protected $model = Employer::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->company(),
            'phone' => fake()->numerify('01#########'),
            'address' => fake()->city().' - '.fake()->streetName(),
            // Demo employers stay inside Kafr El-Sheikh governorate.
            'latitude' => fake()->latitude(31.0, 31.6),
            'longitude' => fake()->longitude(30.45, 31.25),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
