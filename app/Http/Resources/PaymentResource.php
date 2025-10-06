<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'             => $this->id,
            'amount'         => (float) $this->amount,
            'method'         => $this->method,
            'status'         => $this->status,
            'transaction_id' => $this->transaction_id,
            'meta'           => $this->meta,
            'created_at'     => $this->created_at?->toISOString(),
        ];
    }
}
