<?php

namespace App\Http\Controllers;

use App\Models\{Order, OrderItem, Cart, Address, Product, Payment};
use App\Http\Resources\OrderResource;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $q = Order::with(['user','items.product','payments'])->orderByDesc('id');
        return OrderResource::collection($q->paginate($request->integer('per_page', 15))->withQueryString());
    }

    public function show(Order $order)
    {
        return new OrderResource($order->load(['user','items.product','payments']));
    }

    // POST /api/orders  { cart_id, shipping_address_id? }
    public function store(Request $request)
    {
        $data = $request->validate([
            'cart_id'              => ['required','integer','exists:carts,id'],
            'shipping_address_id'  => ['nullable','integer','exists:addresses,id'],
        ]);

        $cart = Cart::with('items.product')->findOrFail($data['cart_id']);
        if ($cart->items->isEmpty()) {
            return response()->json(['message' => 'Cart is empty'], 422);
        }

        return DB::transaction(function () use ($cart, $data) {
            $order = Order::create([
                'user_id'        => $cart->user_id,
                'number'         => 'ZEN-'.now()->format('Ymd').'-'.Str::padLeft((string) (Order::max('id') + 1), 6, '0'),
                'status'         => 'pending',
                'subtotal'       => 0,
                'discount'       => 0,
                'shipping'       => 0,
                'tax'            => 0,
                'total'          => 0,
                'payment_status' => 'unpaid',
                'placed_at'      => now(),
            ]);

            $subtotal = 0;
            foreach ($cart->items as $ci) {
                $line = $ci->quantity * $ci->unit_price;
                $subtotal += $line;

                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $ci->product_id,
                    'product_name' => $ci->product->name,
                    'unit_price'   => $ci->unit_price,
                    'quantity'     => $ci->quantity,
                    'line_total'   => $line,
                ]);

                // reduce stock (basic)
                Product::where('id', $ci->product_id)->decrement('stock', $ci->quantity);
            }

            $tax = 0; $shipping = 0; $discount = 0;
            $total = $subtotal - $discount + $shipping + $tax;

            $order->update(compact('subtotal','discount','shipping','tax','total'));

            // snapshot shipping address if provided
            if (!empty($data['shipping_address_id'])) {
                $a = Address::findOrFail($data['shipping_address_id']);
                Address::create([
                    'user_id'     => $order->user_id,
                    'order_id'    => $order->id,
                    'type'        => 'shipping',
                    'name'        => $a->name,
                    'line1'       => $a->line1,
                    'line2'       => $a->line2,
                    'city'        => $a->city,
                    'state'       => $a->state,
                    'postal_code' => $a->postal_code,
                    'country'     => $a->country,
                    'phone'       => $a->phone,
                ]);
            }

            // clear cart
            $cart->items()->delete();
            $cart->status = 'converted';
            $cart->save();

            return new OrderResource($order->load(['user','items.product','payments']));
        });
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status'         => ['sometimes','string'],
            'payment_status' => ['sometimes','string'],
        ]);

        $order->update($data);
        return new OrderResource($order);
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return response()->noContent();
    }
}
