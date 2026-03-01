<?php

namespace App\Http\Repositories;

use App\Models\OrderItem;

class OrderItemRepository extends BaseRepository
{
    public function __construct(OrderItem $order)
    {
        parent::__construct($order);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }
}
