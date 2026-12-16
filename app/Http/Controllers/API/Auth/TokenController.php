<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\TokenService;
use Illuminate\Http\Request;

class TokenController extends Controller
{
    public function __construct(protected TokenService $tokens) {}

    public function refresh(Request $request)
    {
        $request->validate(['refresh_token' => 'required|string']);

        $tokens = $this->tokens->refresh($request->refresh_token, $request->userAgent());

        if (!$tokens) {
            return response()->json(['message' => 'Refresh token expire ya ghalat hai, dobara login karo'], 401);
        }

        return response()->json([
            'message' => 'Naya token mil gaya',
            'tokens' => $tokens,
        ]);
    }
}