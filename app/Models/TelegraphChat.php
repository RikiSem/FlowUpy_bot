<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TelegraphChat extends \DefStudio\Telegraph\Models\TelegraphChat
{
    protected $connection = 'mainDB';
}
