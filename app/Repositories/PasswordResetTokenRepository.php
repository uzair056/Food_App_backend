<?php

namespace App\Repositories;

use App\Models\PasswordResetToken;

class PasswordResetTokenRepository
{
    public function create(array $data): PasswordResetToken
    {
        return PasswordResetToken::create([
            'email' => $data['email'],
            'token' => $data['token'],
            'created_at' => $data['created_at'] ?? now(),
        ]);
    }

    public function findByEmail(string $email): ?PasswordResetToken
    {
        return PasswordResetToken::where('email', $email)->first();
    }

    public function deleteByEmail(string $email): void
    {
        PasswordResetToken::where('email', $email)->delete();
    }
}