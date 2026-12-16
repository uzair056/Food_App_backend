<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(protected AuthService $auth) {}

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20|unique:users,phone',
            'email' => 'nullable|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        $result = $this->auth->register($data, $request->userAgent());

        return response()->json([
            'message' => 'Register ho gaya',
            'user' => $result['user'],
            'tokens' => $result['tokens'],
        ], 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'phone' => 'required|string',
            'password' => 'required|string',
        ]);

        $result = $this->auth->login($data['phone'], $data['password'], $request->userAgent());

        if (!$result) {
            return response()->json(['message' => 'Phone ya password ghalat hai'], 401);
        }

        return response()->json([
            'message' => 'Login ho gaya',
            'user' => $result['user'],
            'tokens' => $result['tokens'],
        ]);
    }

    public function logout(Request $request)
    {
        $this->auth->logout($request->user());
        return response()->json(['message' => 'Saari devices se logout ho gaya']);
    }

    public function me(Request $request)
    {
        return response()->json(['user' => $request->user()]);
    }
}