<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'title'          => $this->title,
            'description'    => $this->description,
            'price'          => (float) $this->price,
            'rating'         => (float) $this->rating,
            'rating_class'   => $this->rating_class,
            'thumbnail'      => $this->thumbnail,
            'file_path'      => $this->file_path,
            'download_count' => $this->download_count,
            'status'         => $this->status,
            'category' => $this->whenLoaded('category', fn () => [
                'id'   => $this->category->id,
                'name' => $this->category->name,
            ]),
            'seller' => $this->whenLoaded('seller', fn () => [
                'id'   => $this->seller->id,
                'name' => $this->seller->name,
            ]),

            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}