<?php

namespace Database\Factories;
use App\Models\resenas;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\resenas>
 */
class resenasFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

     protected $model = resenas::class;
    
    public function definition(): array
    {
        return [
            'estrellas' => $this->faker->numberBetween(1, 5),
            'descripcion' => $this->faker->paragraph,
            'inmueble_id' => $this->faker->randomElement([1, 2, 3, 4, 5, 8, 9, 10, 11, 12, 13]),
            'propietarioarrendatario_id' => $this->faker->randomElement([1, 2, 3, 4, 5, 8, 9, 10, 11, 12, 13]),
        ];
    }
}
