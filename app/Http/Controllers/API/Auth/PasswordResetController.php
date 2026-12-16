<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\PasswordResetService;
use Illuminate\Http\Request;

class PasswordResetController extends Controller
{
    public function __construct(protected PasswordResetService $reset) {}

    public function forgot(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $this->reset->sendResetLink($request->email);
        return response()->json(['message' => 'Agar email registered hai to reset link bhej diya']);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $ok = $this->reset->resetPassword($request->email, $request->token, $request->password);

        if (!$ok) {
            return response()->json(['message' => 'Token ghalat ya expire ho gaya'], 400);
        }

        return response()->json(['message' => 'Password change ho gaya, ab login karo']);
    }
}