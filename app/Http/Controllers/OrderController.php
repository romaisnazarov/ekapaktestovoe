<?php

namespace App\Http\Controllers;

use App\Http\Filters\OrderFilter;
use Exception;
use Illuminate\Http\JsonResponse;
use App\Http\Repositories\OrderRepository;
use App\Http\Resources\OrderResourse;
use App\Http\Requests\OrderRequest;
use App\Services\OrderService;
use App\Http\Requests\OrderUpdateStatusRequest;
use OpenApi\Attributes as OA;

class OrderController extends Controller
{
    public function __construct(
        private OrderRepository $orderRepository,
        private OrderService $orderService,
    )
    {}

    #[OA\Get(
        path: '/order',
        summary: 'Получить список заказов',
        tags: ['Orders'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успешный ответ со списком заказов'
            ),
        ],
    )]
    public function index(OrderFilter $filter): JsonResponse
    {
        return response()->json(
            OrderResourse::collection($this->orderRepository->getByFilter($filter))
        );
    }

    #[OA\Post(
        path: '/order',
        summary: 'Создать заказ',
        tags: ['Orders'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
            ),
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Заказ успешно создан'
            ),
            new OA\Response(
                response: 400,
                description: 'Ошибка валидации или бизнес-логики'
            ),
        ],
    )]
    public function store(OrderRequest $request): JsonResponse
    {
        try {
            return response()->json(
                new OrderResourse($this->orderService->createOrder($request->toDto()))
            );
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], $e->getCode());
        }
    }

    #[OA\Get(
        path: '/order/{order}',
        summary: 'Получить заказ по ID',
        tags: ['Orders'],
        parameters: [
            new OA\Parameter(
                name: 'order',
                in: 'path',
                required: true,
                description: 'ID заказа',
                schema: new OA\Schema(type: 'string'),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успешный ответ с данными заказа'
            ),
            new OA\Response(
                response: 404,
                description: 'Заказ не найден'
            ),
        ],
    )]
    public function show(string $order): JsonResponse
    {
        return response()->json(
            new OrderResourse($this->orderRepository->getById($order))
        );
    }

    #[OA\Patch(
        path: '/order/{id}/status',
        summary: 'Обновить статус заказа',
        tags: ['Orders'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'ID заказа',
                schema: new OA\Schema(type: 'string'),
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
            ),
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Статус заказа успешно обновлён'
            ),
            new OA\Response(
                response: 400,
                description: 'Ошибка валидации или бизнес-логики'
            ),
            new OA\Response(
                response: 404,
                description: 'Заказ не найден'
            ),
        ],
    )]
    public function updateStatus(OrderUpdateStatusRequest $request, string $id): JsonResponse
    {
        try {
            return response()->json(
                new OrderResourse($this->orderService->updateStatus($request->toDto($id)))
            );
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], $e->getCode());
        }
    }
}
