<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;
use App\Http\Resources\BranchResource;

class BranchController extends Controller
{
    // PUBLIC: list all branches
    public function index()
    {
        $branches = Branch::query()->orderBy('city')->get();
        return BranchResource::collection($branches);
    }

    // PUBLIC: one branch
    public function show(Branch $branch)
    {
        return new BranchResource($branch);
    }

    // PROTECTED: create
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'city'      => ['required', 'string', 'max:255'],
            'address'   => ['nullable', 'string', 'max:255'],
            'phone'     => ['nullable', 'string', 'max:50'],
            'image_url' => ['nullable', 'url', 'max:2048'],
            'lat'       => ['required', 'numeric'],
            'lng'       => ['required', 'numeric'],
        ]);

        $branch = Branch::create($data);
        return new BranchResource($branch);
    }

    // PROTECTED: update
    public function update(Request $request, Branch $branch)
    {
        $data = $request->validate([
            'name'      => ['sometimes', 'string', 'max:255'],
            'city'      => ['sometimes', 'string', 'max:255'],
            'address'   => ['nullable', 'string', 'max:255'],
            'phone'     => ['nullable', 'string', 'max:50'],
            'image_url' => ['nullable', 'url', 'max:2048'],
            'lat'       => ['sometimes', 'numeric'],
            'lng'       => ['sometimes', 'numeric'],
        ]);

        $branch->update($data);
        return new BranchResource($branch);
    }

    // PROTECTED: delete
    public function destroy(Branch $branch)
    {
        $branch->delete();
        return response()->noContent();
    }
}
