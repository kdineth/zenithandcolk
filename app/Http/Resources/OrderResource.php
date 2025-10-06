<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'             => $this->id,
            'number'         => $this->number,
            'status'         => $this->status,
            'subtotal'       => (float) $this->subtotal,
            'discount'       => (float) $this->discount,
            'shipping'       => (float) $this->shipping,
            'tax'            => (float) $this->tax,
            'total'          => (float) $this->total,
            'payment_status' => $this->payment_status,
            'placed_at'      => optional($this->placed_at)->toISOString(),
            'created_at'     => $this->created_at?->toISOString(),

            'user'      => new UserResource($this->whenLoaded('user')),
            'items'     => OrderItemResource::collection($this->whenLoaded('items')),
            'payments'  => PaymentResource::collection($this->whenLoaded('payments')),
            'addresses' => AddressResource::collection($this->whenLoaded('addresses')), // if you add relation later
        ];
    }
}
