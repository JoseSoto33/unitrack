<?php

namespace Database\Factories;

use App\Models\Career;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Career>
 */
class CareerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => 'Carrera '.fake()->unique()->numberBetween(1, 1000000),
            'area_conocimiento' => null,
            'grado_academico' => null,
            'created_by' => User::factory(),
        ];
    }
}
