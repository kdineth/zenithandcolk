<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Http\Resources\ReviewResource;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $q = Review::with(['user','product'])->orderByDesc('id');

        if ($request->filled('product_id')) {
            $q->where('product_id', $request->integer('product_id'));
        }

        return ReviewResource::collection(
            $q->paginate($request->integer('per_page', 15))->withQueryString()
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id'    => ['required','integer','exists:users,id'],
            'product_id' => ['required','integer','exists:products,id'],
            'rating'     => ['required','integer','min:1','max:5'],
            'comment'    => ['nullable','string'],
        ]);

        // unique per user+product is enforced by DB; catch gracefully
        $existing = Review::where('user_id',$data['user_id'])
                          ->where('product_id',$data['product_id'])
                          ->first();
        if ($existing) {
            return response()->json(['message' => 'You already reviewed this product.'], 422);
        }

        $review = Review::create($data);
        return new ReviewResource($review->load(['user','product']));
    }

    public function update(Request $request, Review $review)
    {
        $data = $request->validate([
            'rating'     => ['sometimes','integer','min:1','max:5'],
            'comment'    => ['nullable','string'],
            'is_approved'=> ['sometimes','boolean'],
        ]);

        $review->update($data);
        return new ReviewResource($review);
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return response()->noContent();
    }
}
