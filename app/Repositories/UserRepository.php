<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository
{
    public function firstOrCreate(string $username, int $telegramId, string $languageCode): User
    {
        return User::firstOrCreate(
            [
                'name' => $username,
                'telegram_id' => $telegramId
            ],
            [
                'language_code' => $languageCode,
            ]
        );
    }
}
