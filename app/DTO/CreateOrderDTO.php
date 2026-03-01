<?php

namespace App\DTO;

readonly class CreateOrderDTO
{
    /**
     * @param int $customerId
     * @param OrderItemDTO[] $items
     */
    public function __construct(
        public int $customerId,
        public array $items,
    ) {}
}
