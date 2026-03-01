<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\OrderItem;

class OrderItemResourse extends JsonResource
{
    public function toArray($request): array
    {
        /**
         * @var $res OrderItem
         */
        $res = $this->resource;

        return [
            'product' => ProductResource::make($res->product),
            'quantity' => $res->quantity,
            'unit_price' => $res->unit_price,
            'total_price' => $res->total_price,
        ];
    }
}
