<?php

declare(strict_types=1);

namespace App\Dispatcher;

use App\Controller\AuthController;
use App\Database\Database;
use App\Route\Route;
use App\Services\ControllerManager;
use App\View\View;
use Closure;

class Dispatcher
{
    public function __construct(
        public View $view,
        public ControllerManager $controllerManager,
        public Database $database,
    ) {}

    public function dispatch(Route $route): mixed
    {
        if ($route->getHandler() instanceof Closure) {
            return $route->getHandler()();
        }

        [$handler, $method] = $route->getHandler();

        $needDb = $this->controllerManager->handle($handler);

        if ($needDb) {
            $controller = new $handler(
                $this->view,
                $this->database,
            );
        } else {
            $controller = new $handler($this->view,);
        }

        return $controller->$method();
    }
}
