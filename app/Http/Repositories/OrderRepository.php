<?php

namespace App\Http\Repositories;

use App\Http\Filters\QueryAbstractFilter;
use App\Models\Order;
use App\Http\Filters\OrderFilter;

class OrderRepository extends BaseRepository
{
    public function __construct(Order $order)
    {
        parent::__construct($order);
    }

    public function getByFilter(OrderFilter|QueryAbstractFilter $filter)
    {
        return $this->model->with(
            [
                'customer',
                'items.product'
            ]
        )->filter($filter)->paginate();
    }

    /**
     * @param int $id
     * @return Order
     */
    public function getById(int $id): Order
    {
        return $this->model->where('id', $id)->with(
            [
                'customer',
                'items.product'
            ]
        )->firstOrFail();
    }

    /**
     * @param int $customerId
     * @return Order
     */
    public function create(int $customerId): Order
    {
        return $this->model->create([
            'customer_id' => $customerId,
        ]);
    }

    /**
     * @param int $id
     * @param array $input
     * @return mixed
     */
    public function update(int $id, array $input)
    {
        return $this->model->where('id', $id)->update($input);
    }
}
