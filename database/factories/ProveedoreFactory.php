<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Proveedore>
 */
class ProveedoreFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'empresa'   => $this->faker->company(),
            'nombre'    => $this->faker->firstName(),
            'apellido'  => $this->faker->lastName(),
            'direccion' => $this->faker->address(),
            'celular'   => $this->faker->unique()->phoneNumber(),
            'telefono'  => $this->faker->phoneNumber(),
            'email'     => $this->faker->unique()->safeEmail(),
        ];
    }
}
