<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

use App\Models\{
    User, Role, Tag, Product, Media,
    Cart, CartItem, Order, OrderItem, Payment,
    Address, Review, WishlistItem
};

class DatabaseSeeder extends Seeder
{

    
    public function run(): void
    {
        // --- Roles (optional, useful fixtures)
        Role::factory()->create(['name' => 'Admin',    'slug' => 'admin']);
        Role::factory()->create(['name' => 'Customer', 'slug' => 'customer']);

        // --- Tags
        Tag::factory(8)->create();

        // --- Products + Media, then tag them
        Product::factory(30)
            ->has(Media::factory()->count(3))
            ->create()
            ->each(function (Product $p) {
                $tagIds = Tag::inRandomOrder()->take(rand(1, 3))->pluck('id');
                $p->tags()->attach($tagIds);
            });

        // --- Known admin account (login: admin@example.com / password)
        $admin = User::factory()->create([
            'name'     => 'Admin User',
            'email'    => 'admin@example.com',
            'role'     => 'admin',
            'password' => 'password', // hashed via casts
        ]);

        // --- Customers
        $users = User::factory(10)->create(['role' => 'customer']);

        // --- For each customer: addresses, cart+items, orders+payments, wishlist, review
        $productIds = Product::pluck('id');

        $this->call(BranchSeeder::class);

        $users->each(function (User $u) use ($productIds) {
            // Address book (shipping + optional billing)
            Address::factory()->create(['user_id' => $u->id, 'type' => 'shipping']);
            if (rand(0, 1)) {
                Address::factory()->create(['user_id' => $u->id, 'type' => 'billing']);
            }

            // Active cart with 1–3 items (use existing products)
            $cart = Cart::factory()->create(['user_id' => $u->id, 'status' => 'active']);
            $pick = $productIds->shuffle()->take(rand(1, 3));
            foreach ($pick as $pid) {
                $p = Product::find($pid);
                $qty = rand(1, 3);
                CartItem::create([
                    'cart_id'    => $cart->id,
                    'product_id' => $p->id,
                    'quantity'   => $qty,
                    'unit_price' => $p->price,
                    'line_total' => $p->price * $qty,
                ]);
            }

            // 1–2 orders (items and totals are auto-created by OrderFactory)
            Order::factory(rand(1, 2))->create(['user_id' => $u->id])
                ->each(function (Order $o) {
                    // Snap a shipping address to order if user has one
                    $addr = Address::where('user_id', $o->user_id)
                                   ->where('type', 'shipping')
                                   ->inRandomOrder()
                                   ->first();

                    if ($addr) {
                        Address::create([
                            'user_id'     => $o->user_id,
                            'order_id'    => $o->id,
                            'type'        => 'shipping',
                            'name'        => $addr->name,
                            'line1'       => $addr->line1,
                            'line2'       => $addr->line2,
                            'city'        => $addr->city,
                            'state'       => $addr->state,
                            'postal_code' => $addr->postal_code,
                            'country'     => $addr->country,
                            'phone'       => $addr->phone,
                        ]);
                    }

                    // One successful payment matching order total
                    Payment::factory()->create([
                        'order_id' => $o->id,
                        'amount'   => $o->total,
                        'status'   => 'succeeded',
                        'method'   => 'card',
                    ]);
                });

            // Wishlist: 1–4 products (unique by DB constraint)
            $wish = $productIds->shuffle()->take(rand(1, 4));
            foreach ($wish as $pid) {
                WishlistItem::firstOrCreate([
                    'user_id'    => $u->id,
                    'product_id' => $pid,
                ]);
            }

            // One review for a random product (unique per user+product)
            $rp = Product::inRandomOrder()->first();
            Review::firstOrCreate(
                ['user_id' => $u->id, 'product_id' => $rp->id],
                ['rating' => rand(3, 5), 'comment' => fake()->optional()->sentence(), 'is_approved' => true]
            );
        });

        $this->command->info('✅ Seed complete: roles, tags, products(+media), users, carts(+items), orders(+items & payments), wishlists, reviews, and order addresses.');
    }
}

