<?php

declare(strict_types=1);

namespace App\Services;

use App\Controller\AuthController;

class ControllerManager
{
    public function handle(string $controller): bool
    {
        if ($controller === (AuthController::class)) {
            return true;
        }

        return false;
    }
}
