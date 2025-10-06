<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\User;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id'        => User::factory(),
            'number'         => 'ZEN-' . $this->faker->unique()->numerify('2025-######'),
            'status'         => $this->faker->randomElement(['pending','paid','shipped','completed','cancelled']),
            'subtotal'       => 0, // will be updated in afterCreating
            'discount'       => 0,
            'shipping'       => $this->faker->randomFloat(2, 0, 1500),
            'tax'            => 0,
            'total'          => 0,
            'payment_status' => $this->faker->randomElement(['unpaid','paid','refunded']),
            'placed_at'      => $this->faker->optional(0.8)->dateTimeBetween('-30 days', 'now'),
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function ($order) {
            // Create 1–3 items and compute totals
            $items = \App\Models\OrderItem::factory(rand(1,3))->create(['order_id' => $order->id]);

            $subtotal = $items->sum('line_total');
            $tax      = round($subtotal * 0.0, 2); // keep 0 for now; adjust if you need VAT
            $total    = $subtotal - $order->discount + $order->shipping + $tax;

            $order->update([
                'subtotal' => $subtotal,
                'tax'      => $tax,
                'total'    => $total,
            ]);
        });
    }
}
