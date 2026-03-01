<?php

namespace App\Http\Traits;

use App\Http\Filters\QueryAbstractFilter;
use Illuminate\Database\Eloquent\Builder;

trait QueryFilterable
{
    /**
     * @param Builder $builder
     * @param QueryAbstractFilter $filter
     */
    public function scopeFilter(Builder $builder, QueryAbstractFilter $filter): void
    {
        $filter->apply($builder);
    }
}
