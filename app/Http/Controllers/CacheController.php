<?php

namespace App\Http\Controllers;

use App\Models\Bot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;

class CacheController extends Controller
{
    public function setUserContext(int $userId, string $context)
    {
        Redis::set(
            sprintf('context_%s', $userId),
            $context,
            'EX',
            900
        );
    }

    public function getUserContext(int $userId)
    {
        return Redis::get(sprintf('context_%s', $userId));
    }

    public function setNewBotContext(int $userId, array $newContext)
    {
        $context = json_encode($newContext);
        Redis::set(
            sprintf('new_bot_%s', $userId),
            $context,
            'EX',
            900
        );
    }

    public function getNewBotContext(int $userId): array
    {
        return json_decode(Redis::get(sprintf('new_bot_%s', $userId)), true);
    }

    public function deleteNewBotContext(int $userId)
    {
        return Redis::del(sprintf('new_bot_%s', $userId));
    }
}
