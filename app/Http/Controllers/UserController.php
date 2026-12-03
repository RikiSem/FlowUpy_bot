<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Repositories\UserRepository;

class UserController extends Controller
{
    protected UserRepository $userRepository;
    public function __construct()
    {
        $this->userRepository = new UserRepository();
    }

    public function getOrCreate(string $username, int $telegramId, string $languageCode): User
    {
        return $this->userRepository->firstOrCreate($username, $telegramId, $languageCode);
    }
}
