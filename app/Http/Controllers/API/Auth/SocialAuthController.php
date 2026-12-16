<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\GoogleAuthService;
use Illuminate\Http\Request;

class SocialAuthController extends Controller
{
    public function __construct(protected GoogleAuthService $google) {}

    public function google(Request $request)
    {
        $request->validate(['id_token' => 'required|string']);

        $result = $this->google->loginWithGoogle($request->id_token, $request->userAgent());

        if (!$result) {
            return response()->json(['message' => 'Google token ghalat hai'], 401);
        }

        return response()->json([
            'message' => 'Google se login ho gaya',
            'user' => $result['user'],
            'tokens' => $result['tokens'],
        ]);
    }
}