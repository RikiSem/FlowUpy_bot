<?php

namespace App\Repositories;

use App\Models\Bot;

class BotRepository
{
    public function createBot(array $data): Bot
    {
        $bot = new Bot();
        $bot->fill($data);
        $bot->name = $data['name'];
        $bot->url = $data['url'];
        $bot->user_id = $data['user_id'];
        $bot->save();
        return $bot;
    }
}
