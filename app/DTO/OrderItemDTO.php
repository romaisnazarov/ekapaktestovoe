<?php

namespace App\DTO;

readonly class OrderItemDTO
{
    /**
     * @param int $productId
     * @param int $quantity
     */
    public function __construct(
        public int $productId,
        public int $quantity,
    ) {}
}
