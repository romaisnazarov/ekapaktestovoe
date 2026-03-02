<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_order_creation_decreases_stock_and_calculates_total_and_returns_correct_response(): void
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create([
            'price' => 100,
            'stock_quantity' => 10,
        ]);

        $payload = [
            'customer_id' => $customer->id,
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 2,
                ],
            ],
        ];

        $response = $this->postJson('/api/order', $payload);

        $response->assertStatus(200)
            ->assertJsonPath('customer.id', $customer->id)
            ->assertJsonPath('total_amount', 200)
            ->assertJsonStructure([
                'id',
                'customer' => [
                    'id',
                    'name',
                    'email',
                    'phone',
                ],
                'status',
                'total_amount',
                'confirmed_at',
                'shipped_at',
                'items' => [
                    [
                        'product' => [
                            'id',
                            'name',
                            'sku',
                            'price',
                            'stock_quantity',
                            'category',
                        ],
                        'quantity',
                        'unit_price',
                        'total_price',
                    ],
                ],
            ]);

        $this->assertDatabaseHas('orders', [
            'id' => $response->json('id'),
            'customer_id' => $customer->id,
            'total_amount' => 200,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock_quantity' => 8,
        ]);
    }
}

