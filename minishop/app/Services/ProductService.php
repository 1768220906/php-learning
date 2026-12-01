<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class ProductService
{
    /**
     * Create a new class instance.
     */
    public function __construct() {}

    private function refreshProductCacheVersion()
    {
        // 获取当前版本号，没有则默认为 1
        $version = Cache::get('products_version', 1);

        // 版本号增加 1
        $version = $version + 1;

        // 永久保存新版本号
        Cache::forever('products_version', $version);
    }


    // 获取商品列表
    public function getProducts(int $page, int $perPage)
    {
        $version = Cache::get('products_version', 1);

        $cacheKey = 'products_v' . $version
            . '_page_' . $page
            . '_per_page_' . $perPage;

        $data = Cache::remember($cacheKey, 60, function () use ($page, $perPage) {
            $result = Product::query()->with("category")->paginate(page: $page, perPage: $perPage);

            $pagination = [
                'current_page' => $result->currentPage(),
                'per_page' => $result->perPage(),
                'total' => $result->total(),
                'last_page' => $result->lastPage(),
            ];

            return [
                'items' => $result->items(),
                'pagination' => $pagination,
            ];
        });

        return $data;
    }

    // 创建商品
    public function createProduct(
        int $categoryId,
        string $name,
        ?string $description,
        float $price,
        int $stock
    ) {
        $category = Category::query()->findOrFail($categoryId);

        $productParams = [
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'stock' => $stock,
        ];

        $product = $category->products()->create($productParams);

        $this->refreshProductCacheVersion();

        // 记录商品创建成功日志
        Log::info('商品创建成功', [
            'product_id' => $product->id,
            'product_name' => $product->name,
            'category_id' => $product->category_id,
            'price' => $product->price,
        ]);

        return $product;
    }
}
