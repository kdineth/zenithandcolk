<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Resources\ProductResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = Product::query()
            ->with(['tags', 'media'])
            ->when($request->boolean('active'), fn ($qq) => $qq->where('is_active', true))
            ->when($request->filled('tag_id'), fn ($qq) => $qq->whereHas('tags', fn ($t) => $t->where('tags.id', $request->integer('tag_id'))))
            ->orderByDesc('id');

        return ProductResource::collection(
            $request->boolean('paginate', true)
                ? $q->paginate($request->integer('per_page', 12))->withQueryString()
                : $q->get()
        );
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden – Admins only'], 403);
        }

        $data = $request->validate([
            'sku'         => ['nullable','string','max:64','regex:/^[A-Z0-9-]+$/','unique:products,sku'],
            'name'        => ['required','string','max:255'],
            'slug'        => ['required','string','max:255','unique:products,slug'],
            'description' => ['nullable','string'],
            'price'       => ['required','numeric','min:0'],
            'stock'       => ['required','integer','min:0'],
            'is_active'   => ['boolean'],
            'tag_ids'     => ['array'],
            'tag_ids.*'   => ['integer','exists:tags,id'],
        ]);

        $product = Product::create($data);
        if (!empty($data['tag_ids'])) {
            $product->tags()->sync($data['tag_ids']);
        }

        return new ProductResource($product->load(['tags','media']));
    }

    public function show(Product $product)
    {
        return new ProductResource($product->load(['tags','media','reviews.user']));
    }

    public function update(Request $request, Product $product)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden – Admins only'], 403);
        }

        $data = $request->validate([
            'sku'         => ['nullable','string','max:64','regex:/^[A-Z0-9-]+$/', Rule::unique('products','sku')->ignore($product->id)],
            'name'        => ['sometimes','string','max:255'],
            'slug'        => ['sometimes','string','max:255', Rule::unique('products','slug')->ignore($product->id)],
            'description' => ['nullable','string'],
            'price'       => ['sometimes','numeric','min:0'],
            'stock'       => ['sometimes','integer','min:0'],
            'is_active'   => ['sometimes','boolean'],
            'tag_ids'     => ['sometimes','array'],
            'tag_ids.*'   => ['integer','exists:tags,id'],
        ]);

        $product->update($data);
        if ($request->has('tag_ids')) {
            $product->tags()->sync($data['tag_ids'] ?? []);
        }

        return new ProductResource($product->load(['tags','media']));
    }

    public function destroy(Product $product)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden – Admins only'], 403);
        }

        $product->delete();
        return response()->noContent();
    }
}
