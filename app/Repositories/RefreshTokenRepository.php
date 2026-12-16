<?php

namespace App\Repositories;

use App\Models\RefreshToken;
use Illuminate\Support\Facades\Hash;

class RefreshTokenRepository
{
public function create(array $data): RefreshToken
{
    $plainToken = $data['token'] ?? $data['refresh_token'] ?? $data['token_hash'] ?? null;
    $expiresAt = $data['expires_at'] ?? $data['expiry'] ?? now()->addDays(30);

    return RefreshToken::create([
        'user_id' => $data['user_id'],
        'token_hash' => Hash::make($plainToken),
        'device_info' => $data['device_info'] ?? $data['device_name'] ?? $data['user_agent'] ?? null,
        'expires_at' => $expiresAt,
    ]);
}

public function revoke(string $plainToken): void
{
    $token = $this->findByHash($plainToken);
    if ($token) {
        // Purana refresh token rotation me khatam kar do
        $token->update(['revoked_at' => now()]);
        // Agar delete wala system chahiye to upar wali line hata ke ye lagao:
        // $token->delete();
    }
}

public function revokeByHash(string $plainToken): void
{
    $this->revoke($plainToken);
}

   public function findByHash(string $plainToken): ?RefreshToken
{
    foreach (RefreshToken::all() as $token) {
        if (Hash::check($plainToken, $token->token_hash)) {
            return $token;
        }
    }
    return null;
}

    public function findByToken(string $plainToken): ?RefreshToken
    {
        return $this->findByHash($plainToken);
    }

    public function deleteByHash(string $plainToken): void
    {
        $token = $this->findByHash($plainToken);
        if ($token) $token->delete();
    }

    public function deleteByUserId(int $userId): void
    {
        RefreshToken::where('user_id', $userId)->delete();
    }

    public function deleteByUser(int $userId): void
    {
        $this->deleteByUserId($userId);
    }

    public function deleteExpired(): void
    {
        RefreshToken::where('expires_at', '<', now())->delete();
    }
}