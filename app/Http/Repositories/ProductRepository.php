<?php

namespace App\Http\Repositories;

use App\Http\Filters\ProductFilter;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;

class ProductRepository extends BaseRepository
{
    public function __construct(Product $product)
    {
        parent::__construct($product);
    }

    /**
     * @param ProductFilter $filter
     * @return mixed
     */
    public function getByFilter(ProductFilter $filter)
    {
        $request = $filter->getRequest();
        ksort($request);

        $cacheKey = 'products:' . md5(json_encode($request, JSON_THROW_ON_ERROR));

        return Cache::tags(['products'])
            ->remember($cacheKey, 300, function () use ($filter) {
                return $this->model->filter($filter)->paginate();
            });
    }

    /**
     * @param $id
     * @return Product
     */
    public function getById($id): Product
    {
        return $this->model->where('id', $id)->firstOrFail();
    }
}
