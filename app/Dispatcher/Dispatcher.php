<?php

declare(strict_types=1);

namespace App\Dispatcher;

use App\Route\Route;
use Closure;

class Dispatcher
{
    public function dispatch(Route $route): mixed
    {
        if ($route->getHandler() instanceof Closure) {
            return $route->getHandler()();
        }

        [$handler, $method] = $route->getHandler();

        $controller = new $handler;

        return $controller->$method();
    }
}
