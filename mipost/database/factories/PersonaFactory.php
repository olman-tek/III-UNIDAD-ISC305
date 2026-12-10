<?php

namespace Database\Factories;

use App\Models\Departamento;
use App\Models\Persona;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Persona>
 */
class PersonaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'dni' => sprintf('0801%09d', fake()->unique()->numberBetween(0, 999_999_999)),
            'nombre' => fake()->name(),
            'fecha_nacimiento' => fake()->dateTimeBetween('-70 years', '-18 years')->format('Y-m-d'),
            'departamento_id' => Departamento::factory(),
        ];
    }
}
