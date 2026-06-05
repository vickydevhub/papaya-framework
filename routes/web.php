<?php
use Core\Routing\Route;
use App\Controllers\HomeController;
use App\Controllers\TestController;

Route::get('/', [HomeController::class, 'index']);

Route::get('/about', [HomeController::class, 'about']);    

Route::get('/contact', fn () => 'Contact page');

Route::get('/database', [
    TestController::class,
    'database'
]);