<?php

namespace App\Http\Resources;

use App\Models\Product;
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
        /**
         * @var $res Product
         */
        $res = $this->resource;

        return [
            'id' => $res->id,
            'name' => $res->name,
            'sku' => $res->sku,
            'price' => $res->price,
            'stock_quantity' => $res->stock_quantity,
            'category' => $res->category,
        ];
    }
}
