<?php
namespace App\Controllers;
use App\Services\UserService;

class HomeController
{
    public function __construct(
        protected UserService $userService
    ) {}
    public function index(): string
    {
        return view('home');
    }

    public function about(): string
    {
        return env('APP_NAME');
    }
}