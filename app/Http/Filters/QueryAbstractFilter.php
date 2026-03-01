<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

abstract class QueryAbstractFilter
{
    protected Builder $builder;

    public function __construct(
        protected Request $request
    ) {}

    /**
     * @param Builder $builder
     */
    public function apply(Builder $builder): void
    {
        $this->builder = $builder;

        foreach ($this->request->array() as $field => $value) {
            $method = Str::camel($field);
            if (method_exists($this, $method))
                call_user_func([$this, $method],$value);
        }
    }

    /**
     * @return array
     */
    public function getRequest(): array
    {
        return $this->request->toArray();
    }
}
