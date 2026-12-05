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
            'latitude' => fake()->latitude(22, 31.7),
            'longitude' => fake()->longitude(25, 36),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
