<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['Электроника', 'Книги', 'Одежда', 'Дом', 'Спорт'];

        return [
            'name' => fake()->sentence(3),
            'sku' => Str::upper(Str::random(8)),
            'price' => fake()->randomFloat(2, 10, 1000),
            'stock_quantity' => fake()->numberBetween(0, 100),
            'category' => fake()->randomElement($categories),
        ];
    }
}

