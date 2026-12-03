<?php

namespace App\Services;

use App\Models\User;
use DefStudio\Telegraph\Keyboard\Button;
use DefStudio\Telegraph\Keyboard\Keyboard;

class TelegramButtons
{
    public static function getStartButtons(): Keyboard
    {
        return Keyboard::make()->row([
            Button::make('🤖 Мои боты')->action('showBots'),
            // Вызовет метод showBots() в этом же хэндлере
            Button::make('➕ Добавить бота')->action('addBot')->param('st', User::START_CREATE_BOT_CONTEXT),
        ])->row([
            // Вызовет метод botStats() и передаст параметр id=5
            Button::make('📊 Статистика')->action('botStats')->param('id', 5),
            // Обычная кнопка-ссылка (откроет URL)
            //Button::make('📖 Инструкция')->url('https://docs.defstudio.it/telegraph/v1/features/keyboards'),
        ]);
    }
}
