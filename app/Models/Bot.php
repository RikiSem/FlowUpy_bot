<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bot extends Model
{
    protected $guarded = [];

    public const array NEW_BOT_DATA_ARRAY = [
        'name' => '',
        'url' => '',
        'user_id' => '',
        'users_count' => 0,
    ];
}
