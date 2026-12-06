<?php

declare(strict_types=1);

namespace App\Dispatcher;

use App\Route\Route;
use App\View\View;
use Closure;

class Dispatcher
{
    public function __construct(public View $view) {}

    public function dispatch(Route $route): mixed
    {
        if ($route->getHandler() instanceof Closure) {
            return $route->getHandler()();
        }

        [$handler, $method] = $route->getHandler();

        $controller = new $handler($this->view);

        return $controller->$method();
    }
}
