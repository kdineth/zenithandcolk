<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BranchResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'       => $this->id,
            'name'     => $this->name,
            'city'     => $this->city,
            'address'  => $this->address,
            'phone'    => $this->phone,
            'image_url'=> $this->image_url,
            'lat'      => (float) $this->lat,
            'lng'      => (float) $this->lng,
            'updated'  => $this->updated_at?->toIso8601String(),
        ];
    }
}
