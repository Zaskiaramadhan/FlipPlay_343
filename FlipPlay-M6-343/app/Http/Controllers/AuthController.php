<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        // password otomatis di-hash oleh cast 'hashed' di model User
        $user = User::create($request->validated());

        return response()->json(['message' => 'Registrasi berhasil', 'user' => $user], 201);
    }

    public function login(LoginRequest $request)
    {
        $token = auth('api')->attempt($request->validated());

        if (! $token) {
            return response()->json(['message' => 'Email atau password salah'], 401);
        }

        return response()->json([
            'message' => 'Login berhasil',
            'user' => auth('api')->user(),
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
        ]);
    }

    public function me()
    {
        return response()->json(['user' => auth('api')->user()]);
    }

    public function logout()
    {
        auth('api')->logout(); // token masuk blacklist

        return response()->json(['message' => 'Logout berhasil']);
    }
}
