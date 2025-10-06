<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'    => $this->id,
            'name'  => $this->name,
            'email' => $this->email,
            'role'  => $this->role,
            'created_at' => $this->created_at?->toISOString(),

            // relations (only if loaded)
            'addresses'      => AddressResource::collection($this->whenLoaded('addresses')),
            'cart'           => new CartResource($this->whenLoaded('cart')),
            'orders'         => OrderResource::collection($this->whenLoaded('orders')),
            'reviews'        => ReviewResource::collection($this->whenLoaded('reviews')),
            'wishlist_items' => WishlistItemResource::collection($this->whenLoaded('wishlistItems')),
        ];
    }
}
