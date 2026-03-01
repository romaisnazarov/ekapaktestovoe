<?php

namespace App\Http\Filters;

class OrderFilter extends QueryAbstractFilter
{
    /**
     * @param string $status
     * @return void
     */
    public function status(string $status): void
    {
        $this->builder->where('status', $status);
    }

    /**
     * @param int $customerId
     * @return void
     */
    public function customerId(int $customerId): void
    {
        $this->builder->where('customer_id', $customerId);
    }

    /**
     * @param string $start
     * @return void
     */
    public function confirmedStart(string $start): void
    {
        $this->builder->where('confirmed_at', '>=', $start);
    }

    /**
     * @param string $end
     * @return void
     */
    public function confirmedEnd(string $end): void
    {
        $this->builder->where('confirmed_at', '<=', $end);
    }

    /**
     * @param string $start
     * @return void
     */
    public function shippedStart(string $start): void
    {
        $this->builder->where('shipped_at', '>=', $start);
    }

    /**
     * @param string $end
     * @return void
     */
    public function shippedEnd(string $end): void
    {
        $this->builder->where('shipped_at', '<=', $end);
    }
}
