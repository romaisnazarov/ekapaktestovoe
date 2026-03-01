<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $categories = ['Электроника', 'Книги', 'Одежда', 'Дом', 'Спорт'];

        $products = collect($categories)->flatMap(
            fn (string $category) => Product::factory()
                ->count(5)
                ->state(['category' => $category])
                ->create()
        );

        $customers = Customer::factory()->count(5)->create();

        $customers->each(function (Customer $customer) use ($products): void {
            $orders = Order::factory()
                ->count(3)
                ->state(['customer_id' => $customer->id])
                ->create();

            $orders->each(function (Order $order) use ($products): void {
                $items = collect(range(1, random_int(1, 4)))->map(function () use ($order, $products) {
                    $product = $products->random();
                    $quantity = random_int(1, 3);
                    $unitPrice = $product->price;

                    return OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'total_price' => $unitPrice * $quantity,
                    ]);
                });

                $order->update([
                    'total_amount' => $items->sum('total_price'),
                ]);
            });
        });
    }
}
