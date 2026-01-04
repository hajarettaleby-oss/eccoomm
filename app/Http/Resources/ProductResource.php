<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
public function toArray(Request $request): array
{
    return [
        'id' => $this->id,
        'name' => $this->name,
        'description' => $this->description,
        'production_date' => $this->production_date,
        'type' => $this->type,
        'price' => $this->price,
        'picture' => $this->picture,
        'cat_id' => $this->cat_id,
        'type_label' => $this->type === 'W' ? 'Weight' : 'Unit',
        'category_name' => $this->category?->name,
    ];
}
}
