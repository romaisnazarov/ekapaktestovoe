<?php

namespace App\Http\Requests;

use App\DTO\OrderUpdateStatusDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\OrderStatusEnum;

class OrderUpdateStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => [
                'required',
                Rule::enum(OrderStatusEnum::class),
            ],
        ];
    }

    public function toDto(int $id): OrderUpdateStatusDTO
    {
        $data = $this->validated();
        return new OrderUpdateStatusDTO(
            orderId: $id,
            status: OrderStatusEnum::from($data['status']),
        );
    }
}
