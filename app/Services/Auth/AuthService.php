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

   public function register(array $data, ?string $userAgent = null)
{
    return $this->users->create([
        'name' => $data['name'],
        'phone' => $data['phone'],
        'email' => $data['email'] ?? null,
        'password' => $data['password'],
    ]);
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