<?php

namespace App\Services\Auth;

use App\Repositories\PasswordResetTokenRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class PasswordResetService
{
    public function __construct(
        protected PasswordResetTokenRepository $resetTokens,
        protected UserRepository $users
    ) {}

    public function sendResetLink(string $email): array
    {
        $user = $this->users->findByEmail($email);
        if (!$user) return ['success' => true]; // Email exist karta hai ya nahi, ye mat batao

        $this->resetTokens->deleteByEmail($email);

        $token = Str::random(64);

        $this->resetTokens->create([
            'email' => $email,
            'token' => Hash::make($token),
            'created_at' => now(),
        ]);

        // Dev me log, baad me email job yahan
        Log::info("Password reset for {$email}: {$token}");

        return ['success' => true];
    }

    public function resetPassword(string $email, string $token, string $newPassword): bool
    {
        $record = $this->resetTokens->findByEmail($email);
        if (!$record) return false;

        // 60 min expiry
        if ($record->created_at->addMinutes(60)->isPast()) return false;
        if (!Hash::check($token, $record->token)) return false;

        $user = $this->users->findByEmail($email);
        if (!$user) return false;

        $this->users->update($user, ['password' => $newPassword]);
        $this->resetTokens->deleteByEmail($email);

        return true;
    }
}