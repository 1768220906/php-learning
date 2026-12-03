<?php

namespace App\Services;

use App\Exceptions\Category\CategoryHasProductsException;
use App\Models\Category;
use Illuminate\Support\Facades\Log;
use App\Services\ProductService;

class CategoryService
{

    private ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    // 获取分类列表
    public function getCategories(int $page, int $perPage): array
    {
        $result = Category::query()->with("products:id,category_id,name,price")->paginate(page: $page, perPage: $perPage);

        $pagination = [
            "current_page" => $result->currentPage(),
            "per_page" => $result->perPage(),
            "total" => $result->total(),
            "last_page" => $result->lastPage(),
        ];

        return [
            "items" => $result->items(),
            "pagination" => $pagination,
        ];
    }

    // 查询单个分类
    public function getCategoryById(int $id): Category
    {
        return Category::query()->with("products:id,category_id,name,price")->findOrFail($id);
    }

    // 创建单个分类
    public function createCategory(string $name, ?string $description): Category
    {
        $categoryParams = [
            "name" => $name,
            "description" => $description,
            'is_active' => true,
        ];

        $category = Category::query()->create($categoryParams);

        // 记录分类创建成功日志
        Log::info("分类创建成功", $categoryParams);

        return $category;
    }

    // 更新单个分类
    public function updateCategory(int $id, string $name, ?string $description, bool $isActive): Category
    {
        $category = Category::query()->findOrFail($id);

        $category->update([
            "name" => $name,
            "description" => $description,
            "is_active" => $isActive,
        ]);

        $this->productService->refreshProductCacheVersion();

        return $category;
    }

    // 删除单个分类
    public function deleteCategory(int $id): bool
    {
        $category = Category::query()->findOrFail($id);

        if ($category->products()->exists()) {
            throw new CategoryHasProductsException();
        }

        return $category->delete();
    }
}
