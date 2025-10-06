<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Http\Resources\TagResource;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class TagController extends Controller
{
    public function index()
    {
        return TagResource::collection(Tag::orderBy('name')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:120','unique:tags,name'],
            'slug' => ['nullable','string','max:140','unique:tags,slug'],
        ]);

        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        $tag = Tag::create($data);

        return new TagResource($tag);
    }

    public function show(Tag $tag)
    {
        return new TagResource($tag->load('products'));
    }

    public function update(Request $request, Tag $tag)
    {
        $data = $request->validate([
            'name' => ['sometimes','string','max:120', Rule::unique('tags','name')->ignore($tag->id)],
            'slug' => ['sometimes','string','max:140', Rule::unique('tags','slug')->ignore($tag->id)],
        ]);

        if (empty($data['slug']) && !empty($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $tag->update($data);
        return new TagResource($tag);
    }

    public function destroy(Tag $tag)
    {
        $tag->delete();
        return response()->noContent();
    }
}
