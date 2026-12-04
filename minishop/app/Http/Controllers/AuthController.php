<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    private AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * 用户注册
     */
    public function register(Request $request)
    {
        // 验证注册参数
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        // 调用 Service 创建用户
        $user = $this->authService->register(
            $validated['name'],
            $validated['email'],
            $validated['password']
        );

        // 返回用户信息
        return response()->json([
            'code' => 201,
            'message' => '注册成功',
            'data' => $user,
        ], 201);
    }

    /**
     * 用户登录
     */
    public function login(Request $request)
    {
        // 验证登录参数
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        // 调用 Service 验证用户
        $data = $this->authService->login(
            $validated['email'],
            $validated['password']
        );

        // 返回用户信息
        return response()->json([
            'code' => 200,
            'message' => '登录成功',
            'data' => $data,
        ], 200);
    }

    /**
     * 用户登出
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'code' => 200,
            'message' => '退出成功',
            'data' => null,
        ], 200);
    }
}
