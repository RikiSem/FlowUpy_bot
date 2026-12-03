<?php

namespace App\Services;

class Texts
{
    public const array START_TEXT = [
        'ru' => "Привет, %s!\nЭто бот для покупки и продажи трафика. Источником трафика может выступать как канал, так и телеграм бот. Рекламируемый сервис может быть любым.",
    ];

    public static function startText(string $username, string $languageCode = 'ru'): string
    {
        return sprintf(self::START_TEXT[$languageCode], $username);
    }
}
