<?php

namespace App\Services\Auth;

use App\Models\RefreshToken;
use App\Models\User;
use App\Repositories\RefreshTokenRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tymon\JWTAuth\Facades\JWTAuth;

class TokenService
{
    public function __construct(
        protected RefreshTokenRepository $refreshTokens
    ) {}

    public function issuePair(User $user, ?string $deviceInfo = null): array
    {
        $accessToken = JWTAuth::fromUser($user);

        $refreshToken = Str::random(64);

        $this->refreshTokens->create([
            'user_id' => $user->id,
            'token' => $refreshToken,
            'device_info' => $deviceInfo,
            'expires_at' => now()->addDays(30),
        ]);

        return [
            'access_token' => $accessToken,
            'refresh_token' => $refreshToken,
            'token_type' => 'Bearer',
            'expires_in' => 15 * 60,
        ];
    }

    public function refresh(string $plainToken, ?string $deviceInfo = null): ?array
    {
        return DB::transaction(function () use ($plainToken, $deviceInfo): ?array {
            $candidate = $this->refreshTokens->findByHash($plainToken);

            if (! $candidate) {
                return null;
            }

            $stored = RefreshToken::query()
                ->whereKey($candidate->getKey())
                ->lockForUpdate()
                ->first();

            if (! $stored) {
                return null;
            }

            if ($stored->revoked_at !== null) {
                $this->revokeAllActive($stored->user_id);

                return null;
            }

            if (! $stored->expires_at || $stored->expires_at->isPast()) {
                return null;
            }

            $stored->update(['revoked_at' => now()]);

            return $this->issuePair($stored->user, $deviceInfo);
        });
    }

    public function revokeAll(User $user): void
    {
        $this->revokeAllActive($user->id);
    }

    private function revokeAllActive(int|string $userId): void
    {
        RefreshToken::query()
            ->where('user_id', $userId)
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now()]);
    }
}
