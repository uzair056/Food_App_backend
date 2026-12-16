<?php

namespace App\Services\Auth;

use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function __construct(
        protected UserRepository $users,
        protected TokenService $tokens,
        protected OtpService $otp
    ) {}

    public function register(array $data, ?string $deviceInfo = null): array
    {
        // OTP verify pehle hona chahiye - Controller pehle verify karega
        // Yahan sirf user create + tokens
        $user = $this->users->create([
            'name' => $data['name'] ?? null,
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'] ?? null,
            'password' => $data['password'] ?? null,
            'user_type' => 'customer', // Role kabhi request se nahi
            'is_verified' => 1,
            'status' => 'active',
        ]);

        $tokens = $this->tokens->issuePair($user, $deviceInfo);

        return ['user' => $user, 'tokens' => $tokens];
    }

    public function login(string $phone, string $password, ?string $deviceInfo = null): ?array
    {
        $user = $this->users->findByPhone($phone);

        if (!$user || !$user->password) return null;
        if (!Hash::check($password, $user->password)) return null;
        if ($user->status !== 'active') return null;

        $tokens = $this->tokens->issuePair($user, $deviceInfo);

        return ['user' => $user, 'tokens' => $tokens];
    }

  public function logout($user): void
{
    // Logout-All - saare refresh tokens delete
    $this->tokens->revokeAll($user);
}
}