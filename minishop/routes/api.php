<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\AuthController;

// users
Route::get('/user', function (Request $request) {
  $user = $request->user();

  return response()->json([
    "code" => 200,
    "message" => "获取当前用户成功",
    "data" => $user,
  ]);
})->middleware('auth:sanctum');

// categories
Route::get("/categories", [CategoryController::class, "index"]);
Route::get("/categories/{id}", [CategoryController::class, "show"]);
Route::post("/categories", [CategoryController::class, "create"]);
Route::put("/categories/{id}", [CategoryController::class, "update"]);
Route::delete("/categories/{id}", [CategoryController::class, "delete"]);

// produces
Route::get("/products", [ProductController::class, "index"]);
Route::get("/products/{id}", [ProductController::class, "show"]);
Route::post("/products", [ProductController::class, "create"]);
Route::put("/products/{id}", [ProductController::class, "update"]);
Route::delete("/products/{id}", [ProductController::class, "delete"]);

// auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// log
Route::get("/log-test", function () {
  // Log::info("这是一条 Laravel 测试日志");

  // Log::info("商品创建成功", [
  //   "product_id" => 1,
  //   "product_name" => "机械键盘",
  //   "price" => 299,
  // ]);

  Log::debug("商品创建调试信息");

  Log::info("商品创建成功", [
    "product_id" => 1,
    "product_name" => "机械键盘",
  ]);

  Log::warning("商品库存不足", [
    "product_id" => 1,
    "stock" => 2,
  ]);

  Log::error("商品创建失败", [
    "product_id" => 1,
    "reason" => "数据库写入失败",
  ]);

  return response()->json([
    "code" => 200,
    "message" => "日志写入成功",
    "data" => null,
  ]);
});

// cache
Route::get("/cache-test", function () {
  // // 读取缓存
  // $value = Cache::get("cache-test", "default-string");
  // // 设置缓存
  // Cache::put("cache-test", "mini-shop", 60);

  // return response()->json([
  //   "code" => 200,
  //   "message" => "缓存设置成功",
  //   "data" => [
  //     "value" => $value
  //   ],
  // ]);

  // 1. 写入缓存
  Cache::put("cache-test", "mini-shop", 60);

  // 2. 判断缓存是否存在
  $existsBefore = Cache::has("cache-test");

  // 3. 读取缓存
  $value = Cache::get("cache-test");

  // 4. 删除缓存
  Cache::forget("cache-test");

  // 5. 再次判断缓存是否存在
  $existsAfter = Cache::has("cache-test");

  return response()->json([
    "code" => 200,
    "message" => "缓存操作成功",
    "data" => [
      "exists_before" => $existsBefore,
      "value" => $value,
      "exists_after" => $existsAfter,
    ],
  ]);
});
Route::get("/cache-remember-test", function () {

  $value = Cache::remember("remember-test", 60, function () {

    Log::info("执行了缓存回调函数");

    return "MiniShop Cache";
  });

  return response()->json([
    "code" => 200,
    "message" => "缓存读取成功",
    "data" => [
      "value" => $value,
    ],
  ]);
});
Route::get("/cache-version-test", function () {

  // 获取当前版本号，没有则默认为 1
  $version = Cache::get("products_version", 1);

  // 版本号增加 1
  $version = $version + 1;

  // 永久保存新版本号
  Cache::forever("products_version", $version);

  // 生成缓存 Key
  $cacheKey = "products_v" . $version . "_page_1_per_page_10";

  return response()->json([
    "code" => 200,
    "message" => "缓存版本升级成功",
    "data" => [
      "version" => $version,
      "cache_key" => $cacheKey,
    ],
  ]);
});
