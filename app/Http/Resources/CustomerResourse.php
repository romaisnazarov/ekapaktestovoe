<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Customer;

class CustomerResourse extends JsonResource
{
    public function toArray($request)
    {
        /**
         * @var $res Customer
         */
        $res = $this->resource;

        return [
            'id' => $res->id,
            'name' => $res->name,
            'email' => $res->email,
            'phone' => $res->phone,
        ];
    }
}
