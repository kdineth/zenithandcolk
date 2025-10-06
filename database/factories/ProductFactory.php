<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->unique()->words(3, true);

        return [
            'sku'         => strtoupper($this->faker->bothify('ZTH-#####')),
            'name'        => $name,
            'slug'        => Str::slug($name) . '-' . $this->faker->unique()->numberBetween(1000, 9999),
            'description' => $this->faker->paragraph(),
            'price'       => $this->faker->randomFloat(2, 1000, 250000), // LKR style range
            'stock'       => $this->faker->numberBetween(0, 500),
            'is_active'   => $this->faker->boolean(90),
        ];
    }
}
