<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Repositories\RefreshTokenRepository;
use Illuminate\Support\Str;
use Tymon\JWTAuth\Facades\JWTAuth;

class TokenService
{
    public function __construct(
        protected RefreshTokenRepository $refreshTokens
    ) {}

    // Dono tokens ek saath issue karo
    public function issuePair(User $user, ?string $deviceInfo = null): array
    {
        $accessToken = JWTAuth::fromUser($user);

        $refreshToken = Str::random(64);

        $this->refreshTokens->create([
            'user_id' => $user->id,
            'token_hash' => hash('sha256', $refreshToken),
            'device_info' => $deviceInfo,
            'expires_at' => now()->addDays(30),
            'created_at' => now(),
        ]);

        return [
            'access_token' => $accessToken,
            'refresh_token' => $refreshToken,
            'token_type' => 'Bearer',
            'expires_in' => 15 * 60, // 15 min in seconds
        ];
    }

    // Refresh + Rotation + Reuse Detection
    public function refresh(string $plainToken, ?string $deviceInfo = null): ?array
    {
        $hash = hash('sha256', $plainToken);
        $stored = $this->refreshTokens->findByHash($hash);

        if (!$stored) return null;

        // Reuse Detection - agar revoked token dobara aaya to saare revoke
        if (!is_null($stored->revoked_at)) {
            $this->refreshTokens->revokeAllByUser($stored->user_id);
            return null;
        }

        // Expired?
        if ($stored->expires_at->isPast()) return null;

        // Rotation - purana revoke, naya pair issue
        $this->refreshTokens->revoke($stored);

        return $this->issuePair($stored->user, $deviceInfo);
    }

    public function revokeAll(User $user): void
    {
        $this->refreshTokens->revokeAllByUser($user->id);
    }
}