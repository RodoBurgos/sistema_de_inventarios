<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Producto>
 */
class ProductoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Relación con categoría existente
            'categoria_id' => Categoria::inRandomOrder()->first()->id,

            'codigo' => $this->faker->unique()->ean8(),
            'nombre' => $this->faker->word(),
            'descripcion' => $this->faker->sentence(),
            'imagen' => $this->faker->imageUrl(640, 480, 'products', true),
            'precio_compra' => $this->faker->randomFloat(2, 100, 1000),
            'precio_venta' => $this->faker->randomFloat(2, 150, 1500),
            'stock_minimo' => $this->faker->numberBetween(1, 10),
            'stock_maximo' => $this->faker->numberBetween(20, 100),
            'unidad_medida' => $this->faker->randomElement(['unidad', 'kg', 'litro', 'caja']),
            'estado' => $this->faker->boolean()
        ];
    }
}
