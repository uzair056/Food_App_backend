<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\OtpService;
use Illuminate\Http\Request;

class OtpController extends Controller
{
    public function __construct(protected OtpService $otp) {}

    public function send(Request $request)
    {
        $request->validate(['phone' => 'required|string']);
        $result = $this->otp->send($request->phone);
        return response()->json($result);
    }

    public function verify(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'otp' => 'required|string',
        ]);

        $result = $this->otp->verify($request->phone, $request->otp);

        if (!$result['success']) {
            return response()->json($result, 400);
        }

        return response()->json(['message' => 'OTP verify ho gaya']);
    }
}