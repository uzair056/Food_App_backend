<?php

namespace App\Services\Auth;

use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Http;

class GoogleAuthService
{
    public function __construct(
        protected UserRepository $users,
        protected TokenService $tokens
    ) {}

    public function loginWithGoogle(string $idToken, ?string $deviceInfo = null): ?array
    {
        // Google se verify karo
        $res = Http::get('https://oauth2.googleapis.com/tokeninfo', [
            'id_token' => $idToken,
        ]);

        if (!$res->successful()) return null;

        $googleUser = $res->json();

        // Pehle google_id se dhoondo, phir email se
        $user = $this->users->findByGoogleId($googleUser['sub'])
            ?? $this->users->findByEmail($googleUser['email'] ?? '');

        if (!$user) {
            // Auto-register - OTP skip, Google email already verified hai
            $user = $this->users->create([
                'name' => $googleUser['name'] ?? null,
                'email' => $googleUser['email'] ?? null,
                'google_id' => $googleUser['sub'],
                'avatar' => $googleUser['picture'] ?? null,
                'user_type' => 'customer',
                'is_verified' => 1,
                'status' => 'active',
            ]);
        } else {
            // Purane user ka google_id link kar do
            if (!$user->google_id) {
                $this->users->update($user, ['google_id' => $googleUser['sub']]);
            }
        }

        $tokens = $this->tokens->issuePair($user, $deviceInfo);

        return ['user' => $user, 'tokens' => $tokens];
    }
}