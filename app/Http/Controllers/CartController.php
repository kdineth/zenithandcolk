<?php

namespace App\Http\Controllers;

use App\Models\{Cart, CartItem, Product, User};
use App\Http\Resources\CartResource;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // GET /api/carts/{cart}
    public function show(Cart $cart)
    {
        return new CartResource($cart->load(['user','items.product']));
    }

    // GET /api/users/{user}/cart  (helper to get-or-create)
    public function userCart(User $user)
    {
        $cart = Cart::firstOrCreate(['user_id' => $user->id], ['status' => 'active']);
        return new CartResource($cart->load(['user','items.product']));
    }

    // POST /api/carts/add-item
    public function addItem(Request $request)
    {
        $data = $request->validate([
            'cart_id'    => ['required','integer','exists:carts,id'],
            'product_id' => ['required','integer','exists:products,id'],
            'quantity'   => ['required','integer','min:1'],
        ]);

        $cart = Cart::findOrFail($data['cart_id']);
        $product = Product::findOrFail($data['product_id']);

        $item = CartItem::firstOrNew([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
        ]);

        $item->quantity   = ($item->exists ? $item->quantity : 0) + $data['quantity'];
        $item->unit_price = $product->price;
        $item->line_total = $item->quantity * $item->unit_price;
        $item->save();

        return new CartResource($cart->load(['user','items.product']));
    }

    // PATCH /api/carts/update-item
    public function updateItem(Request $request)
    {
        $data = $request->validate([
            'cart_item_id' => ['required','integer','exists:cart_items,id'],
            'quantity'     => ['required','integer','min:1'],
        ]);

        $item = CartItem::findOrFail($data['cart_item_id']);
        $item->quantity  = $data['quantity'];
        $item->line_total = $item->quantity * $item->unit_price;
        $item->save();

        return new CartResource($item->cart->load(['user','items.product']));
    }

    // DELETE /api/carts/remove-item/{cartItem}
    public function removeItem(CartItem $cartItem)
    {
        $cart = $cartItem->cart;
        $cartItem->delete();

        return new CartResource($cart->load(['user','items.product']));
    }

    // DELETE /api/carts/{cart}/clear
    public function clear(Cart $cart)
    {
        $cart->items()->delete();
        return new CartResource($cart->load(['user','items.product']));
    }
}
