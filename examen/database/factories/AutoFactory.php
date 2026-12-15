<?php

namespace Database\Factories;

use App\Models\Auto;
use Illuminate\Database\Eloquent\Factories\Factory;

class AutoFactory extends Factory
{
    protected $model = Auto::class;

    public function definition(): array
    {
        return [
            'codigo' => 'AUTO-' . fake()->unique()->numerify('####'),
            'marca' => fake()->randomElement(['Toyota', 'Honda', 'Ford', 'Chevrolet', 'BMW', 'Mercedes']),
            'modelo' => fake()->randomElement(['Camry', 'Civic', 'Focus', 'Silverado', 'X3', 'C-Class']),
            'anio' => fake()->numberBetween(2010, 2023),
            'precio' => fake()->randomFloat(2, 10000, 50000),
            'trasmision' => fake()->randomElement(['manual', 'automatico']),
            'estado' => fake()->randomElement(['disponible', 'vendido']),
        ];
    }
}