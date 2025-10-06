<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Cart;
use App\Models\Product;

class CartItemFactory extends Factory
{
    public function definition(): array
    {
        $product   = Product::factory()->create();
        $quantity  = $this->faker->numberBetween(1, 5);
        $unitPrice = $product->price;
        $lineTotal = $unitPrice * $quantity;

        return [
            'cart_id'    => Cart::factory(),
            'product_id' => $product->id,
            'quantity'   => $quantity,
            'unit_price' => $unitPrice,
            'line_total' => $lineTotal,
        ];
    }
}
