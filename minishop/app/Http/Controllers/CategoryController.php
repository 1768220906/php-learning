<?php

namespace App\Http\Controllers;

use App\Services\CategoryService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    private CategoryService $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function index(Request $request)
    {
        // 验证分页参数
        $validated = $request->validate([
            "page" => ["sometimes", "integer", "min:1"],
            "per_page" => ["sometimes", "integer", "min:1", "max:100"],
        ]);

        // 获取分页参数
        $page = (int) ($validated["page"] ?? 1);
        $perPage = (int) ($validated["per_page"] ?? 10);

        $data = $this->categoryService->getCategories(page: $page, perPage: $perPage);

        return response()->json([
            "code" => 200,
            "message" => "分类列表获取成功",
            "data" => $data,
        ]);
    }

    public function show(int $id)
    {
        $category = $this->categoryService->getCategoryById($id);
        return response()->json([
            "code" => 200,
            "message" => "分类详情获取成功",
            "data" => $category,
        ]);
    }

    public function create(Request $request)
    {
        $validated = $request->validate([
            "name" => ["required", "string", "max:50"],
            "description" => ["nullable", "string", "max:255"],
        ]);

        $name = $validated["name"];
        $description = $validated["description"] ?? null;

        $data = $this->categoryService->createCategory(
            name: $name,
            description: $description,
        );

        return response()->json([
            "code" => 201,
            "message" => "分类创建成功",
            "data" => $data,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            "name" => ["required", "string", "max:50"],
            "description" => ["nullable", "string", "max:255"],
            "is_active" => ["required", "boolean"],
        ]);

        $name = $validated["name"];
        $description = $validated["description"] ?? null;
        $isActive = (bool)$validated["is_active"];

        $data = $this->categoryService->updateCategory(
            id: $id,
            name: $name,
            description: $description,
            isActive: $isActive
        );

        return response()->json([
            "code" => 200,
            "message" => "分类更新成功",
            "data" => $data,
        ]);
    }

    public function delete(int $id)
    {
        $result = $this->categoryService->deleteCategory($id);
        return response()->json([
            "code" => 200,
            "message" => "分类成功删除",
            "data" => $result,
        ]);
    }
}
