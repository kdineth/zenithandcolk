<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'           => $this->id,
            'product_id'   => $this->product_id,
            'product_name' => $this->product_name,
            'unit_price'   => (float) $this->unit_price,
            'quantity'     => (int) $this->quantity,
            'line_total'   => (float) $this->line_total,

            'product' => new ProductResource($this->whenLoaded('product')),
        ];
    }
}
