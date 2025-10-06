<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Order;
use App\Models\Product;

class OrderItemFactory extends Factory
{
    public function definition(): array
    {
        $product   = Product::factory()->create();
        $qty       = $this->faker->numberBetween(1, 3);
        $unitPrice = $product->price;
        $lineTotal = $unitPrice * $qty;

        return [
            'order_id'     => Order::factory(),
            'product_id'   => $product->id,
            'product_name' => $product->name, // snapshot
            'unit_price'   => $unitPrice,
            'quantity'     => $qty,
            'line_total'   => $lineTotal,
        ];
    }
}
