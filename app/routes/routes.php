<?php

declare(strict_types=1);

use App\Controller\AuthController;
use App\Controller\HomeController;
use App\Controller\TestController;
use App\Route\Route;

return [
    Route::get('/', [HomeController::class, 'index']),
    Route::get('/about', fn() => 'AboutPage'),
    Route::get('/test', [TestController::class, 'index']),
    Route::get('/auth/register', [AuthController::class, 'create']),
    Route::post('/auth/register', [AuthController::class, 'store']),
];
