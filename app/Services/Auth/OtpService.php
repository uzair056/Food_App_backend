<?php

namespace App\Services\Auth;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class OtpService
{
    // OTP bhejo - Cache me save
    public function send(string $destination): array
    {
        // 60 sec cooldown check
        if (Cache::has("otp_cd:{$destination}")) {
            return ['success' => false, 'message' => '60 sec wait karo, phir resend karna'];
        }

        $code = (string) rand(100000, 999999);

        // Dev me log me dikhega, baad me SMS API yahan lagegi
        Log::info("OTP for {$destination}: {$code}");

        Cache::put("otp:{$destination}", hash('sha256', $code), now()->addMinutes(5));
        Cache::put("otp:{$destination}:att", 0, now()->addMinutes(5));
        Cache::put("otp_cd:{$destination}", 1, now()->addSeconds(60));

        return ['success' => true, 'message' => 'OTP bhej diya'];
    }

    public function verify(string $destination, string $code): array
    {
        $storedHash = Cache::get("otp:{$destination}");

        if (!$storedHash) {
            return ['success' => false, 'message' => 'OTP expire ho gaya ya bheja hi nahi'];
        }

        $attempts = (int) Cache::get("otp:{$destination}:att", 0);

        if ($attempts >= 5) {
            Cache::forget("otp:{$destination}");
            return ['success' => false, 'message' => '5 ghalat tries - naya OTP mango'];
        }

        if (!hash_equals($storedHash, hash('sha256', $code))) {
            Cache::put("otp:{$destination}:att", $attempts + 1, now()->addMinutes(5));
            return ['success' => false, 'message' => 'Ghalat OTP'];
        }

        // Verify ho gaya - clean karo
        Cache::forget("otp:{$destination}");
        Cache::forget("otp:{$destination}:att");

        return ['success' => true];
    }
}