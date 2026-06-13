<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductCategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'description' => $this->description,
            'icon'        => $this->icon,
            'products' => $this->whenLoaded('products', fn () =>
                ProductResource::collection($this->products)
            ),

            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
