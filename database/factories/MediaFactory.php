<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Product;

class MediaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'disk'       => 'public',
            'path'       => 'products/' . $this->faker->uuid() . '.jpg',
            'type'       => 'image',
            'is_primary' => $this->faker->boolean(30),
            'position'   => $this->faker->numberBetween(0, 5),
        ];
    }
}
