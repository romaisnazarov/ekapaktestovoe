<?php

namespace App\Http\Controllers;

use App\Http\Repositories\ProductRepository;
use App\Http\Resources\ProductResource;
use App\Http\Filters\ProductFilter;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

class ProductController extends Controller
{
    public function __construct(
        private ProductRepository $productRepository
    )
    {}

    #[OA\Get(
        path: '/product',
        summary: 'Получить список продуктов',
        tags: ['Products'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успешный ответ со списком продуктов'
            ),
        ],
    )]
    public function index(ProductFilter $filter): AnonymousResourceCollection
    {
        return ProductResource::collection($this->productRepository->getByFilter($filter));
    }
}
