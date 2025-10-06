<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'          => $this->id,
            'sku'         => $this->sku,
            'name'        => $this->name,
            'slug'        => $this->slug,
            'description' => $this->description,
            'price'       => (float) $this->price,
            'stock'       => (int) $this->stock,
            'is_active'   => (bool) $this->is_active,
            'created_at'  => $this->created_at?->toISOString(),

            'media'  => MediaResource::collection($this->whenLoaded('media')),
            'tags'   => TagResource::collection($this->whenLoaded('tags')),
            'reviews'=> ReviewResource::collection($this->whenLoaded('reviews')),
        ];
    }
}
