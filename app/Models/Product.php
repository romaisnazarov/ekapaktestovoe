<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Http\Traits\QueryFilterable;
use Illuminate\Support\Facades\Cache;

class Product extends Model
{
    use HasFactory, QueryFilterable;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'sku',
        'price',
        'stock_quantity',
        'category',
    ];

    protected static function booted(): void
    {
        static::saved(static function (): void {
            self::flushProductsCache();
        });

        static::deleted(static function (): void {
            self::flushProductsCache();
        });
    }

    protected static function flushProductsCache(): void
    {
        Cache::tags(['products'])
            ->flush();
    }
}

