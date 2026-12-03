<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TelegraphBot extends \DefStudio\Telegraph\Models\TelegraphBot
{
    protected $connection = 'mainDB';
}
