<?php

namespace App\DTO;

use App\Enums\OrderStatusEnum;

readonly class OrderUpdateStatusDTO
{
    public function __construct(
        public int $orderId,
        public OrderStatusEnum $status,
    ) {}
}
