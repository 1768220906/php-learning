<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class ProductService
{

    private function refreshProductCacheVersion(): void
    {
        // 获取当前版本号，没有则默认为 1
        $version = Cache::get('products_version', 1);

        // 版本号增加 1
        $version = $version + 1;

        // 永久保存新版本号
        Cache::forever('products_version', $version);
    }


    // 获取商品列表
    public function getProducts(int $page, int $perPage): array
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

    // 获取单个商品
    public function getProductById(int $id): Product
    {
        return Product::query()->with("category")->findOrFail($id);
    }

    // 创建商品
    public function createProduct(
        int $categoryId,
        string $name,
        ?string $description,
        float $price,
        int $stock
    ): Product {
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

    // 更新商品
    public function updateProduct(
        int $id,
        int $categoryId,
        string $name,
        ?string $description,
        float $price,
        int $stock
    ): Product {
        $product = Product::query()->findOrFail($id);

        $product->update([
            "category_id" => $categoryId,
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'stock' => $stock,
        ]);

        $this->refreshProductCacheVersion();

        return $product;
    }

    // 删除商品
    public function deleteProduct(int $id): bool
    {
        $product = Product::query()->findOrFail($id);

        $product->delete();

        $this->refreshProductCacheVersion();

        return true;
    }
}
