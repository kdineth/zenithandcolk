<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'         => $this->id,
            'rating'     => (int) $this->rating,
            'comment'    => $this->comment,
            'is_approved'=> (bool) $this->is_approved,
            'created_at' => $this->created_at?->toISOString(),

            'user'    => new UserResource($this->whenLoaded('user')),
            'product' => new ProductResource($this->whenLoaded('product')),
        ];
    }
}
