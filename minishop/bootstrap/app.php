<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Auth\AuthenticationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . "/../routes/web.php",
        api: __DIR__ . "/../routes/api.php",
        commands: __DIR__ . "/../routes/console.php",
        health: "/up",
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) => $request->is("api/*") || $request->expectsJson(),
        );

        $exceptions->render(function (
            InvalidArgumentException $e,
            Request $request
        ) {

            if ($request->is("api/*")) {
                return response()->json([
                    "code" => 422,
                    "message" => $e->getMessage(),
                    "data" => null,
                ], 422);
            }
        });

        $exceptions->render(function (
            ValidationException $e,
            Request $request
        ) {

            if ($request->is("api/*")) {
                return response()->json([
                    "code" => 422,
                    "message" => $e->getMessage(),
                    "data" => $e->errors(),
                ], 422);
            }
        });

        $exceptions->render(function (NotFoundHttpException  $e, Request $request) {
            if ($request->is("api/*")) {
                return response()->json([
                    "code" => 404,
                    "message" => "请求的数据不存在",
                    "data" => null,
                ], 404);
            }
        });

        $exceptions->render(function (
            AuthenticationException $e,
            Request $request
        ) {
            if ($request->is("api/*")) {
                return response()->json([
                    "code" => 401,
                    "message" => "未登录或登录凭证无效",
                    "data" => null,
                ], 401);
            }
        });

        $exceptions->render(function (
            RuntimeException $e,
            Request $request
        ) {
            if ($request->is('api/*')) {
                return response()->json([
                    'code' => 409,
                    'message' => $e->getMessage(),
                    'data' => null,
                ], 409);
            }
        });
    })->create();
