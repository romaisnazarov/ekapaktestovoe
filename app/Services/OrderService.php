<?php

namespace App\Services;

use App\DTO\CreateOrderDTO;
use App\DTO\OrderUpdateStatusDTO;
use App\Enums\OrderExportStatusEnum;
use App\Http\Repositories\OrderRepository;
use App\Http\Repositories\OrderItemRepository;
use App\Http\Repositories\ProductRepository;
use App\Http\Repositories\OrderExportRepository;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Exception;
use App\Events\OrderConfirmed;

class OrderService
{
    public function __construct(
        private OrderRepository $orderRepository,
        private OrderItemRepository $orderItemRepository,
        private ProductRepository $productRepository,
        private OrderExportRepository $orderExportRepository,
    )
    {}

    /**
     * @param CreateOrderDTO $dto
     * @return Order
     */
    public function createOrder(CreateOrderDTO $dto): Order
    {
        return DB::transaction(function () use ($dto) {

            $order = $this->orderRepository->create($dto->customerId);
            $totalAmount = 0;

            foreach ($dto->items as $item) {
                $product = $this->productRepository->getById($item->productId);

                if ($product->stock_quantity < $item->quantity) {
                    throw new Exception(
                        "Недостаточно товара на складе: ID продукта {$item->productId}. ",
                        400
                    );
                }

                $orderItem['order_id'] = $order->id;
                $orderItem['product_id'] = $item->productId;
                $orderItem['quantity'] = $item->quantity;
                $orderItem['unit_price'] = $product->price;
                $orderItem['total_price'] = $product->price * $item->quantity;
                $totalAmount += $orderItem['total_price'];
                $product->update(['stock_quantity' => $product->stock_quantity - $item->quantity]);
                $this->orderItemRepository->create($orderItem);
            }

            $order->update(['total_amount' => $totalAmount]);
            $order->load(['customer', 'items.product']);

            return $order;
        });
    }

    public function updateStatus(OrderUpdateStatusDTO $dto): Order
    {
        $order = $this->orderRepository->getById($dto->orderId);
        switch ($dto->status->value) {
            case 'cancelled':
                if (in_array($order->status, ['new', 'confirmed']))
                {
                    $order->update(['status' => $dto->status->value]);
                } else {
                    throw new Exception(
                        "Заказ невозможно отменить.",
                        400
                    );
                }
                break;
            case 'confirmed':
                $order->update(['status' => $dto->status->value, 'confirmed_at' => Carbon::now()]);
                $orderExport = $this->orderExportRepository->create([
                    'order_id' => $order->id,
                    'status' => OrderExportStatusEnum::PENDING->value,
                ]);

                OrderConfirmed::dispatch($order->id, $orderExport->id);
                break;
            case 'shipped':
                $order->update(['status' => $dto->status->value, 'shipped_at' => Carbon::now()]);
                break;
            default:
                $order->update(['status' => $dto->status->value]);
        }

        return $order;
    }
}
