<?php

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Product */
class ProductResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'price' => round($this->price_cents / 100, 2),
            'price_formatted' => $this->formattedPrice(),
            'stock' => $this->stock,
            'in_stock' => $this->isInStock(),
            'image_url' => $this->image_url,
            'category' => $this->whenLoaded(
                'category',
                fn () => $this->category !== null
                    ? new CategoryResource($this->category)
                    : null,
            ),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
