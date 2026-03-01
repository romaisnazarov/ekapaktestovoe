<?php

namespace App\Http\Filters;

class ProductFilter extends QueryAbstractFilter
{
    /**
     * @param string $category
     * @return void
     */
    public function category(string $category): void
    {
        $this->builder->where('category', 'like', '%' . $category . '%');
    }

    public function name(string $name): void
    {
        $this->builder->where('name', 'like', '%' . $name . '%');
    }

    public function sku(string $sku): void
    {
        $this->builder->where('sku', 'like', '%' . $sku . '%');
    }
}
