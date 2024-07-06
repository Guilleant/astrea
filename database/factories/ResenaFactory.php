<?php

namespace Database\Factories;

use App\Models\Resena;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\resenas>
 */
class ResenaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = Resena::class;

    public function definition(): array
    {
        return [
            'estrellas' => $this->faker->numberBetween(1, 5),
            'descripcion' => $this->faker->paragraph(2, true),
            'inmueble_id' => null,
            'habitacion_id' => $this->faker->randomElement([1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12]),
            'propietarioarrendatario_id' => null,
        ];
    }
}
