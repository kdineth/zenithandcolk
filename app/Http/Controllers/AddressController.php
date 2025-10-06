<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Http\Resources\AddressResource;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['user_id' => ['required','integer','exists:users,id']]);

        $list = Address::where('user_id', $request->integer('user_id'))
            ->orderByDesc('id')->get();

        return AddressResource::collection($list);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id'     => ['required','integer','exists:users,id'],
            'type'        => ['required','string','in:shipping,billing'],
            'name'        => ['required','string','max:255'],
            'line1'       => ['required','string','max:255'],
            'line2'       => ['nullable','string','max:255'],
            'city'        => ['required','string','max:120'],
            'state'       => ['nullable','string','max:120'],
            'postal_code' => ['nullable','string','max:30'],
            'country'     => ['required','string','max:2'],
            'phone'       => ['nullable','string','max:50'],
        ]);

        $addr = Address::create($data);
        return new AddressResource($addr);
    }

    public function update(Request $request, Address $address)
    {
        $data = $request->validate([
            'type'        => ['sometimes','string','in:shipping,billing'],
            'name'        => ['sometimes','string','max:255'],
            'line1'       => ['sometimes','string','max:255'],
            'line2'       => ['nullable','string','max:255'],
            'city'        => ['sometimes','string','max:120'],
            'state'       => ['nullable','string','max:120'],
            'postal_code' => ['nullable','string','max:30'],
            'country'     => ['sometimes','string','max:2'],
            'phone'       => ['nullable','string','max:50'],
        ]);

        $address->update($data);
        return new AddressResource($address);
    }

    public function destroy(Address $address)
    {
        $address->delete();
        return response()->noContent();
    }
}
