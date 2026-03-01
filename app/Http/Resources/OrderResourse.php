<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Order;

class OrderResourse extends JsonResource
{
    public function toArray($request)
    {
        /**
         * @var $res Order
         */
        $res = $this->resource;

        return [
            'id' => $res->id,
            'customer' => CustomerResourse::make($res->customer),
            'status' => $res->status,
            'total_amount' => $res->total_amount,
            'confirmed_at' => $res->confirmed_at,
            'shipped_at' => $res->shipped_at,
            'items' => OrderItemResourse::collection($res->items)
        ];
    }
}
