<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Cache;

class ProductService
{
    protected const CACHE_TAG = 'products';
    protected const TTL = 300; // 5 минут (в секундах)

    public function getPaginatedProducts(array $params)
    {
        $cacheKey = 'products_list_' . md5(serialize($params));

        // Используем теги, чтобы потом легко "хлопнуть" только кэш продуктов
        return Cache::tags([self::CACHE_TAG])->remember($cacheKey, self::TTL, function () use ($params) {
            $query = Product::query()->with('category');

            if (!empty($params['category_id'])) {
                $query->where('category_id', $params['category_id']);
            }
            if (!empty($params['price_min'])) {
                $query->where('price', '>=', $params['price_min']);
            }
            if (!empty($params['price_max'])) {
                $query->where('price', '<=', $params['price_max']);
            }
            if (!empty($params['name'])) {
                $query->where('name', 'LIKE', "%{$params['name']}%");
            }

            $sortBy = $params['sort_by'] ?? 'created_at';
            $sortOrder = $params['sort_order'] ?? 'desc';
            
            return $query->orderBy($sortBy, $sortOrder)->paginate(15);
        });
    }

    public function createProduct(array $data)
    {
        $product = Product::create($data);
        $this->clearCache();
        return $product;
    }

    public function updateProduct(Product $product, array $data)
    {
        $product->update($data);
        $this->clearCache();
        return $product;
    }

    public function deleteProduct(Product $product)
    {
        $product->delete();
        $this->clearCache();
    }

    public function clearCache(): void
    {
        Cache::tags([self::CACHE_TAG])->flush();
    }
}