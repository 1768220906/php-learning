<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;

class AuthService
{
    /**
     * 用户注册
     */
    public function register(
        string $name,
        string $email,
        string $password
    ): User {
        $user = User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);

        return $user;
    }

    /**
     * 用户登录
     */
    public function login(
        string $email,
        string $password
    ): array {

        // 根据邮箱查询用户
        $user = User::query()->where("email", $email)->first();

        // 验证用户是否存在，以及密码是否正确
        if ($user === null || !Hash::check($password, $user->password)) {
            throw new InvalidArgumentException("邮箱或密码错误");
        }

        // 创建 Sanctum Token
        $newToken = $user->createToken("minishop-api");

        // 返回用户信息和明文 Token
        return [
            "user" => $user,
            "token" => $newToken->plainTextToken,
        ];
    }
}
