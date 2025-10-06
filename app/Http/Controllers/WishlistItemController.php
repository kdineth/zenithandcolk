<?php

namespace App\Http\Controllers;

use App\Models\WishlistItem;
use App\Http\Resources\WishlistItemResource;
use Illuminate\Http\Request;

class WishlistItemController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['user_id' => ['required','integer','exists:users,id']]);

        $items = WishlistItem::with('product')->where('user_id', $request->integer('user_id'))
            ->orderByDesc('id')->get();

        return WishlistItemResource::collection($items);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id'    => ['required','integer','exists:users,id'],
            'product_id' => ['required','integer','exists:products,id'],
        ]);

        $item = WishlistItem::firstOrCreate($data);
        return new WishlistItemResource($item->load('product'));
    }

    public function destroy(WishlistItem $wishlistItem)
    {
        $wishlistItem->delete();
        return response()->noContent();
    }
}
