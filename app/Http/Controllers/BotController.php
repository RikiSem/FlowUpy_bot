<?php

namespace App\Http\Controllers;

use App\Repositories\BotRepository;
use Illuminate\Http\Request;

class BotController extends Controller
{
    protected BotRepository $botRepository;
    public function __construct()
    {
        $this->botRepository = new BotRepository();
    }

    public function addBot(array $botData)
    {
        $this->botRepository->createBot($botData);
    }
}
