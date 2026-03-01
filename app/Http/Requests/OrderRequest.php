<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\DTO\CreateOrderDTO;
use App\DTO\OrderItemDTO;

class OrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => [
                'required',
                'exists:customers,id',
            ],
            'items' => [
                'required',
                'array',
            ],
            'items.*.product_id' => [
                'required',
                'exists:products,id',
            ],
            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ];
    }

    public function toDto(): CreateOrderDTO
    {
        $data = $this->validated();
        $items = collect($data['items'])
            ->map(fn (array $item) => new OrderItemDTO(
                productId: $item['product_id'],
                quantity: $item['quantity'],
            ))
            ->all();

        return new CreateOrderDTO(
            customerId: $data['customer_id'],
            items: $items,
        );
    }
}
