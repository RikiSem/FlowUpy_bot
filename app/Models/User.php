<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class User extends Model
{
    protected $guarded = [];

    public const string START_CREATE_BOT_CONTEXT = 'start_create';
    public const string SET_URL_CREATE_BOT_CONTEXT = 'set_url';
    public const string FINISH_CREATE_BOT_CONTEXT = 'finish';

    public function username()
    {
        return $this->name;
    }

    public function id()
    {
        return $this->id;
    }

    public function telegramId()
    {
        return $this->telegram_id;
    }

    public function languageCode()
    {
        return $this->language_code;
    }

    public function balance()
    {
        return $this->balance;
    }
}
