<?php

namespace App\Http\Controllers\Api\Mongo;

use App\Http\Controllers\Controller;
use App\Models\Mongo\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // Public: list reviews (with optional filters)
    public function index(Request $request)
    {
        $q = Review::query();

        if ($request->filled('product_id')) {
            $q->where('product_id', (string)$request->product_id);
        }
        if ($request->filled('user_id')) {
            $q->where('user_id', (string)$request->user_id);
        }
        if ($request->filled('min_rating')) {
            $q->where('rating', '>=', (int)$request->min_rating);
        }

        return response()->json($q->latest()->paginate(20));
    }

    // Public: show a single review
    public function show(string $id)
    {
        return response()->json(Review::findOrFail($id));
    }

    // Authenticated: create a review
    public function store(Request $request)
{
    $data = $request->validate([
        'product_id' => 'required|string|max:120',
        'rating'     => 'required|integer|min:1|max:5',
        'title'      => 'nullable|string|max:120',
        'body'       => 'nullable|string|max:2000',
    ]);

    // Automatically assign user ID from the authenticated token
    $data['user_id'] = (string) $request->user()->id;

    $review = Review::create($data);
    return response()->json($review, 201);
}


    // Authenticated: update (only owner can update)
    public function update(Request $request, string $id)
    {
        $review = Review::findOrFail($id);

        if ((string)$review->user_id !== (string)Auth::id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $request->validate([
            'rating' => 'sometimes|integer|min:1|max:5',
            'title'  => 'sometimes|nullable|string|max:120',
            'body'   => 'sometimes|nullable|string|max:2000',
        ]);

        $review->update($data);
        return response()->json($review);
    }

    // Authenticated: delete (only owner can delete)
    public function destroy(string $id)
    {
        $review = Review::findOrFail($id);

        if ((string)$review->user_id !== (string)Auth::id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $review->delete();
        return response()->json(['deleted' => true]);
    }
}
