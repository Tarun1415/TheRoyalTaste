<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MenuItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => (float) $this->price,
            'category' => $this->category,
            'image_url' => $this->image_url,
            'is_veg' => (bool) $this->is_veg,
            'is_available' => (bool) $this->is_available,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
