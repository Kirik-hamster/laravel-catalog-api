<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductCacheTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_list_is_cached(): void
    {
        // Очистим кэш перед тестом, чтобы старые запуски не мешали
        Cache::tags(['products'])->flush();

        \App\Models\Category::factory(1)->has(\App\Models\Product::factory()->count(5))->create();

        // 1. Делаем запрос и ПРОВЕРЯЕМ, что он прошел (200 OK)
        $response = $this->getJson('/api/products');
        $response->assertStatus(200);

        // 2. Проверяем кэш. 
        // В сервисе ключ строится из параметров. Если их нет, md5(serialize([]))
        $expectedKey = 'products_list_' . md5(serialize([]));
        
        $this->assertNotNull(
            Cache::tags(['products'])->get($expectedKey),
            "Кэш по ключу {$expectedKey} не найден"
        );
    }
}