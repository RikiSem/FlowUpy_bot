<?php

namespace App\Http\Webhooks;

use App\Http\Controllers\BotController;
use App\Http\Controllers\CacheController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\UserController;
use App\Models\Bot;
use App\Models\User;
use App\Services\TelegramButtons;
use App\Services\Texts;
use DefStudio\Telegraph\Handlers\WebhookHandler;
use Illuminate\Support\Stringable;

class CommandHandler extends WebhookHandler
{
    protected UserController $userController;
    protected BotController $botController;
    protected CacheController $cacheController;

    protected PaymentController $paymentController;
    protected User $user;

    public function __construct()
    {
        parent::__construct();
        $this->userController = new UserController;
        $this->paymentController = new PaymentController;
        $this->botController = new BotController;
        $this->cacheController = new CacheController;
    }

    protected function handleChatMessage(Stringable $messageText): void
    {
        $userContext = $this->cacheController->getUserContext($this->user->id());
        switch ($userContext) {
            case User::START_CREATE_BOT_CONTEXT:
                $botContext = Bot::NEW_BOT_DATA_ARRAY;
                $botContext['name'] = $messageText;
                $botContext['user_id'] = $this->user->id();
                $this->cacheController->setNewBotContext($this->user->id(), $botContext);
                $this->chat
                    ->html('Отлично, введите никнейм бота, начиная с символа @')
                    ->send();
                $this->cacheController->setUserContext($this->user->id(), User::SET_URL_CREATE_BOT_CONTEXT);
                break;
            case User::SET_URL_CREATE_BOT_CONTEXT:
                $botContext = $this->cacheController->getNewBotContext($this->user->id());
                $botContext['url'] = $messageText;
                $this->botController->addBot($botContext);
                $this->chat
                    ->html('Бот сохранен!')
                    ->keyboard(TelegramButtons::getStartButtons())
                    ->send();
                $this->cacheController->setUserContext($this->user->id(), User::FINISH_CREATE_BOT_CONTEXT);
                $this->cacheController->deleteNewBotContext($this->user->id());
                break;
        }
    }

    protected function setupChat(): void
    {
        parent::setupChat();
        $userTgData = $this->message?->from() ?? $this->callbackQuery?->from();
        $this->user = $this->userController->getOrCreate(
            $userTgData->username(),
            $userTgData->id(),
            $userTgData->languageCode()
        );
    }

    public function start(): void
    {
        $this->chat
            ->html(Texts::startText($this->user->username()))
            ->keyboard(TelegramButtons::getStartButtons())
            ->send();
    }

    public function showBots(): void
    {
        $this->chat->html('test')->send();
    }

    public function addBot(): void
    {
        $context = $this->data->get('st');
        $this->cacheController->setUserContext($this->user->id(), $context);
        $this->chat
            ->html('Введите название бота.')
            ->send();
    }
}
