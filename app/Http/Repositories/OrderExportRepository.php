<?php

namespace App\Http\Repositories;

use App\Models\OrderExport;

class OrderExportRepository extends BaseRepository
{
    public function __construct(OrderExport $order)
    {
        parent::__construct($order);
    }

    public function create(array $data): OrderExport
    {
        return $this->model->create($data);
    }

    public function getById(int $id): OrderExport
    {
        return $this->model->where('id', $id)->firstOrFail();
    }
}
